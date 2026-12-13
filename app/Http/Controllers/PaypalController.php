<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaypalController extends Controller
{
    private function hasCredentials(): bool
    {
        $mode = config('paypal.mode', 'sandbox');
        $creds = config("paypal.{$mode}", []);
        return !empty($creds['client_id']) && !empty($creds['client_secret']);
    }

    private function makeClient(): PayPalClient
    {
        $provider = app(PayPalClient::class);
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        return $provider;
    }

    private function cancelOrderAndRestoreCart(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $locked = Order::with(['cart.product', 'cart.variant', 'items'])->lockForUpdate()->find($order->id);
            if (!$locked || $locked->payment_status === 'paid' || $locked->status === 'cancel') {
                return;
            }

            $locked->restoreReservedStock();
            $rows = $locked->cart->isNotEmpty() ? $locked->cart : $locked->items;

            foreach ($rows as $item) {
                if (!$locked->user_id || !$item->product_id) {
                    continue;
                }
                $unitPrice = (float) ($item->unit_price ?? $item->price);
                $lineTotal = (float) ($item->line_total ?? $item->amount);

                // Restore item into active cart so shopper can retry checkout
                $existingQuery = Cart::where('user_id', $locked->user_id)
                    ->whereNull('order_id')
                    ->where('product_id', $item->product_id);
                if ($item->variant_id) {
                    $existingQuery->where('variant_id', $item->variant_id);
                } else {
                    $existingQuery->whereNull('variant_id');
                }
                $existing = $existingQuery->first();

                if ($existing) {
                    $existing->quantity += $item->quantity;
                    $existing->amount = round((float) $existing->price * $existing->quantity, 2);
                    $existing->save();
                } else {
                    Cart::create([
                        'user_id' => $locked->user_id,
                        'product_id' => $item->product_id,
                        'variant_id' => $item->variant_id,
                        'order_id' => null,
                        'price' => $unitPrice,
                        'quantity' => $item->quantity,
                        'amount' => $lineTotal,
                        'status' => 'new',
                    ]);
                }
            }

            $previousStatus = $locked->status;
            $locked->status = 'cancel';
            $locked->payment_status = 'unpaid';
            $locked->save();
            $locked->recordStatus($previousStatus, 'cancel', auth()->id(), 'PayPal checkout cancelled or incomplete; stock and cart restored.');
        });
    }

    public function payment($orderId)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($orderId);

        if ($order->payment_method !== 'paypal') {
            return redirect()->route('user.order.show', $order->id);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('user.order.show', $order->id)
                ->with('success', 'Order ' . $order->order_number . ' is already paid.');
        }

        if ($order->status === 'cancel') {
            return redirect()->route('cart')->with('error', 'This order was cancelled. Please place a new order.');
        }

        // Handle 100% discounted zero-total orders without calling PayPal
        if ((float) $order->total_amount <= 0) {
            $order->payment_status = 'paid';
            $order->save();
            return redirect()->route('user.order.show', $order->id)
                ->with('success', 'Order ' . $order->order_number . ' confirmed.');
        }

        if (!$this->hasCredentials()) {
            $this->cancelOrderAndRestoreCart($order);
            return redirect()->route('checkout')
                ->with('error', 'PayPal credentials are not configured yet. Add PAYPAL_SANDBOX_CLIENT_ID and PAYPAL_SANDBOX_CLIENT_SECRET in .env, or select Cash on Delivery.');
        }

        try {
            $provider = $this->makeClient();
            $currency = config('paypal.currency', 'PHP');
            $amountValue = number_format((float) $order->total_amount, 2, '.', '');

            $response = $provider->createOrder([
                'intent' => 'CAPTURE',
                'application_context' => [
                    'return_url' => route('payment.success'),
                    'cancel_url' => route('payment.cancel'),
                    'brand_name' => config('app.name'),
                    'user_action' => 'PAY_NOW',
                ],
                'purchase_units' => [
                    [
                        'reference_id' => $order->order_number,
                        'description' => 'Order ' . $order->order_number,
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => $amountValue,
                        ],
                    ],
                ],
            ]);

            if (!empty($response['id']) && !empty($response['links'])) {
                foreach ($response['links'] as $link) {
                    if (($link['rel'] ?? null) === 'approve' && !empty($link['href'])) {
                        $order->payment_reference = $response['id'];
                        $order->save();
                        return redirect()->away($link['href']);
                    }
                }
            }

            Log::warning('PayPal createOrder missing approval link', ['order_id' => $order->id, 'response' => $response]);
            $this->cancelOrderAndRestoreCart($order);
            return redirect()->route('cart')->with('error', 'Unable to start PayPal checkout. Your cart has been restored.');
        } catch (\Throwable $e) {
            Log::error('PayPal createOrder failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);
            $this->cancelOrderAndRestoreCart($order);
            return redirect()->route('cart')->with('error', 'Could not connect to PayPal. Your cart has been restored.');
        }
    }

    public function success(Request $request)
    {
        $token = trim((string) $request->query('token'));
        if ($token === '') {
            return redirect()->route('cart')->with('error', 'Missing PayPal payment token.');
        }

        $order = Order::where('user_id', auth()->id())
            ->where('payment_reference', $token)
            ->firstOrFail();

        // Idempotent guard: repeated callbacks return cleanly without re-capturing
        if ($order->payment_status === 'paid') {
            return redirect()->route('user.order.show', $order->id)
                ->with('success', 'Payment confirmed for order ' . $order->order_number . '.');
        }

        if ($order->status === 'cancel') {
            return redirect()->route('cart')->with('error', 'This order was already cancelled.');
        }

        try {
            $provider = $this->makeClient();
            $response = $provider->capturePaymentOrder($token);

            if (strtoupper((string) ($response['status'] ?? '')) === 'COMPLETED') {
                $capturedValue = data_get($response, 'purchase_units.0.payments.captures.0.amount.value');
                $expectedValue = number_format((float) $order->total_amount, 2, '.', '');

                if ($capturedValue !== null && abs((float) $capturedValue - (float) $expectedValue) > 0.01) {
                    Log::error('PayPal captured amount mismatch', [
                        'order_id' => $order->id,
                        'expected' => $expectedValue,
                        'captured' => $capturedValue,
                    ]);
                    return redirect()->route('user.order.show', $order->id)
                        ->with('error', 'Payment verification flagged an amount mismatch. Please contact support.');
                }

                DB::transaction(function () use ($order) {
                    $locked = Order::lockForUpdate()->find($order->id);
                    if ($locked && $locked->payment_status !== 'paid') {
                        $locked->payment_status = 'paid';
                        $locked->save();
                        $locked->recordStatus($locked->status, $locked->status, auth()->id(), 'PayPal payment captured successfully.');
                    }
                });

                return redirect()->route('user.order.show', $order->id)
                    ->with('success', 'Payment successful! Order ' . $order->order_number . ' is confirmed.');
            }

            Log::warning('PayPal capturePaymentOrder not completed', ['order_id' => $order->id, 'response' => $response]);
            $this->cancelOrderAndRestoreCart($order);
            return redirect()->route('cart')->with('error', 'PayPal payment could not be completed. Your cart has been restored.');
        } catch (\Throwable $e) {
            Log::error('PayPal capturePaymentOrder failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);
            $this->cancelOrderAndRestoreCart($order);
            return redirect()->route('cart')->with('error', 'Payment verification failed. Your cart has been restored.');
        }
    }

    public function cancel(Request $request)
    {
        $token = trim((string) $request->query('token'));
        if ($token !== '') {
            $order = Order::where('user_id', auth()->id())
                ->where('payment_reference', $token)
                ->first();

            if ($order && $order->payment_status !== 'paid') {
                $this->cancelOrderAndRestoreCart($order);
            }
        }

        return redirect()->route('cart')->with('error', 'Payment was cancelled. Your cart items have been restored.');
    }

    /**
     * Asynchronous PayPal webhook handler for server-to-server payment reconciliation.
     * Ensures orders are marked paid or cancelled even if the shopper closes the browser mid-flow.
     */
    public function webhook(Request $request)
    {
        $payload = $request->all();
        $eventType = strtoupper((string) ($payload['event_type'] ?? ''));
        $webhookId = config('paypal.webhook_id') ?: env('PAYPAL_WEBHOOK_ID');

        // Verify signature via PayPal API whenever webhook ID and credentials are configured
        if (!empty($webhookId) && $this->hasCredentials()) {
            try {
                $provider = $this->makeClient();
                $verifyResult = $provider->verifyWebHook([
                    'auth_algo' => $request->header('PAYPAL-AUTH-ALGO'),
                    'cert_url' => $request->header('PAYPAL-CERT-URL'),
                    'transmission_id' => $request->header('PAYPAL-TRANSMISSION-ID'),
                    'transmission_sig' => $request->header('PAYPAL-TRANSMISSION-SIG'),
                    'transmission_time' => $request->header('PAYPAL-TRANSMISSION-TIME'),
                    'webhook_id' => $webhookId,
                    'webhook_event' => $payload,
                ]);

                if (strtoupper((string) ($verifyResult['verification_status'] ?? '')) !== 'SUCCESS') {
                    Log::warning('PayPal webhook signature verification failed', ['event_type' => $eventType]);
                    return response()->json(['status' => 'invalid_signature'], 400);
                }
            } catch (\Throwable $e) {
                Log::error('PayPal webhook verification error', ['error' => $e->getMessage()]);
                return response()->json(['status' => 'verification_error'], 500);
            }
        }

        $resource = $payload['resource'] ?? [];
        $paypalOrderId = data_get($resource, 'supplementary_data.related_ids.order_id')
            ?: data_get($resource, 'id');

        if (empty($paypalOrderId)) {
            return response()->json(['status' => 'ignored'], 200);
        }

        $order = Order::where('payment_reference', $paypalOrderId)->first();
        if (!$order) {
            return response()->json(['status' => 'order_not_found'], 200);
        }

        if (in_array($eventType, ['PAYMENT.CAPTURE.COMPLETED', 'CHECKOUT.ORDER.COMPLETED'], true)) {
            DB::transaction(function () use ($order, $eventType) {
                $locked = Order::lockForUpdate()->find($order->id);
                if ($locked && $locked->payment_status !== 'paid') {
                    $locked->payment_status = 'paid';
                    $locked->save();
                    $locked->recordStatus($locked->status, $locked->status, null, 'Payment reconciled via PayPal webhook (' . $eventType . ').');
                }
            });
        } elseif (in_array($eventType, ['PAYMENT.CAPTURE.DENIED', 'PAYMENT.CAPTURE.REFUNDED', 'PAYMENT.CAPTURE.REVERSED'], true)) {
            DB::transaction(function () use ($order, $eventType) {
                $locked = Order::lockForUpdate()->find($order->id);
                if ($locked && $locked->payment_status !== 'unpaid') {
                    $locked->payment_status = 'unpaid';
                    $locked->save();
                    $locked->recordStatus($locked->status, $locked->status, null, 'PayPal webhook event recorded: ' . $eventType . '.');
                }
            });
        }

        return response()->json(['status' => 'ok'], 200);
    }
}
