<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipping;
use App\User;
use PDF;
use Notification;
use Illuminate\Support\Str;
use App\Notifications\StatusNotification;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('shipping')->orderBy('id', 'DESC')->paginate(10);
        return view('backend.order.index')->with('orders', $orders);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'address1' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'country' => 'required|string|max:100',
            'phone' => 'required|string|min:6|max:25',
            'post_code' => 'nullable|string|max:30',
            'email' => 'required|email|max:150',
            'shipping' => 'nullable|exists:shippings,id',
            'payment_method' => 'nullable|string',
        ]);

        $userId = auth()->id();
        $shipping = $request->filled('shipping')
            ? Shipping::where('status', 'active')->find($request->shipping)
            : null;
        $shippingPrice = $shipping ? (float) $shipping->price : 0.0;

        $errorMsg = null;
        $order = null;

        DB::transaction(function () use ($request, $validated, $userId, $shipping, $shippingPrice, &$errorMsg, &$order) {
            $cartItems = Cart::where('user_id', $userId)
                ->whereNull('order_id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                $errorMsg = 'Your cart is empty.';
                return;
            }

            $products = Product::whereIn('id', $cartItems->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subTotal = 0.0;
            $totalQty = 0;

            foreach ($cartItems as $item) {
                $product = $products->get($item->product_id);
                if (!$product || $product->status !== 'active') {
                    $errorMsg = 'One or more products in your cart are no longer available.';
                    return;
                }
                if ($product->stock < $item->quantity) {
                    $errorMsg = 'Insufficient stock for "' . $product->title . '" (' . max(0, $product->stock) . ' available).';
                    return;
                }
                $unitPrice = round((float) $product->price * (1 - ((float) ($product->discount ?? 0)) / 100), 2);
                $lineAmount = round($unitPrice * $item->quantity, 2);
                if ((float) $item->price !== $unitPrice || (float) $item->amount !== $lineAmount) {
                    $item->price = $unitPrice;
                    $item->amount = $lineAmount;
                    $item->save();
                }
                $subTotal += $lineAmount;
                $totalQty += (int) $item->quantity;
            }

            $couponDiscount = 0.0;
            if (session()->has('coupon') && !empty(session('coupon')['id'])) {
                $coupon = Coupon::where('id', session('coupon')['id'])
                    ->where('status', 'active')
                    ->first();
                if ($coupon) {
                    $couponDiscount = min($subTotal, round((float) $coupon->discount($subTotal), 2));
                }
            }

            $totalAmount = max(0, round($subTotal + $shippingPrice - $couponDiscount, 2));

            $orderData = [
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'user_id' => $userId,
                'shipping_id' => $shipping ? $shipping->id : null,
                'sub_total' => round($subTotal, 2),
                'quantity' => $totalQty,
                'coupon' => $couponDiscount > 0 ? $couponDiscount : null,
                'total_amount' => $totalAmount,
                'status' => 'new',
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'country' => $validated['country'],
                'post_code' => $validated['post_code'] ?? null,
                'address1' => $validated['address1'],
                'address2' => $validated['address2'] ?? null,
            ];

            // Payment method handling preserved for dedicated payment deep-dive
            if ($request->input('payment_method') == 'paypal') {
                $orderData['payment_method'] = 'paypal';
                $orderData['payment_status'] = 'paid';
            } elseif ($request->input('payment_method') == 'cardpay') {
                $orderData['payment_method'] = 'cardpay';
                $orderData['payment_status'] = 'paid';
            } else {
                $orderData['payment_method'] = 'cod';
                $orderData['payment_status'] = 'unpaid';
            }

            $order = Order::create($orderData);

            foreach ($cartItems as $item) {
                $products->get($item->product_id)->decrement('stock', $item->quantity);
            }

            if ($request->input('payment_method') !== 'paypal') {
                Cart::whereIn('id', $cartItems->pluck('id'))->update(['order_id' => $order->id]);
            }
        });

        if ($errorMsg || !$order) {
            return back()->withInput()->with('error', $errorMsg ?: 'Unable to place order. Please try again.');
        }

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            $details = [
                'title' => 'New Order Received',
                'actionURL' => route('order.show', $order->id),
                'fas' => 'fa-file-alt',
            ];
            Notification::send($admins, new StatusNotification($details));
        }

        if ($request->input('payment_method') == 'paypal') {
            return redirect()->route('payment')->with(['id' => $order->id]);
        }

        session()->forget('cart');
        session()->forget('coupon');

        return redirect()->route('user.order.show', $order->id)
            ->with('success', 'Order ' . $order->order_number . ' placed successfully.');
    }

    public function show($id)
    {
        $order = Order::with(['shipping', 'cart_info.product'])->findOrFail($id);
        return view('backend.order.show')->with('order', $order);
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        return view('backend.order.edit')->with('order', $order);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,process,delivered,cancel',
        ]);

        $status = DB::transaction(function () use ($id, $validated) {
            $order = Order::with('cart.product')->lockForUpdate()->findOrFail($id);
            $previousStatus = $order->status;
            $nextStatus = $validated['status'];

            // Stock is deducted atomically at checkout; restore once if cancelling
            if ($nextStatus === 'cancel' && $previousStatus !== 'cancel') {
                foreach ($order->cart as $cartItem) {
                    if ($cartItem->product) {
                        $cartItem->product->increment('stock', $cartItem->quantity);
                    }
                }
            }

            $order->status = $nextStatus;
            return $order->save();
        });

        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Order updated successfully.' : 'Error while updating order.'
        );

        return redirect()->route('order.index');
    }

    public function destroy($id)
    {
        $order = Order::with('cart.product')->find($id);
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found.');
        }

        $status = DB::transaction(function () use ($order) {
            if (!in_array($order->status, ['delivered', 'cancel'], true)) {
                foreach ($order->cart as $cartItem) {
                    if ($cartItem->product) {
                        $cartItem->product->increment('stock', $cartItem->quantity);
                    }
                }
            }
            // Delete order's cart rows so ON DELETE SET NULL never resurrects them into active cart
            $order->cart()->delete();
            return $order->delete();
        });

        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Order deleted successfully.' : 'Order could not be deleted.'
        );

        return redirect()->route('order.index');
    }

    public function orderTrack()
    {
        return view('frontend.pages.order-track');
    }

    public function productTrackOrder(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string|max:50',
        ]);

        $query = Order::with(['shipping', 'cart_info.product'])
            ->where('order_number', trim($request->order_number));

        if (auth()->check() && auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        } elseif (!auth()->check()) {
            $request->validate([
                'email' => 'required|email',
            ]);
            $query->where('email', trim($request->email));
        }

        $order = $query->first();

        if (!$order) {
            return back()->withInput()->with('error', 'No matching order found. Check your order number and try again.');
        }

        return view('frontend.pages.order-track', compact('order'));
    }

    public function pdf(Request $request)
    {
        $order = Order::with(['shipping', 'cart_info.product'])->findOrFail($request->id);

        if (auth()->user()->role !== 'admin' && (int) $order->user_id !== (int) auth()->id()) {
            abort(403, 'Unauthorized access to invoice.');
        }

        $file_name = $order->order_number . '-' . Str::slug($order->first_name) . '.pdf';
        $pdf = PDF::loadview('backend.order.pdf', compact('order'));
        return $pdf->download($file_name);
    }

    public function incomeChart(Request $request)
    {
        $year = \Carbon\Carbon::now()->year;
        $orders = Order::whereYear('created_at', $year)
            ->where('status', 'delivered')
            ->get(['created_at', 'total_amount']);

        $result = [];
        foreach ($orders as $order) {
            $month = (int) \Carbon\Carbon::parse($order->created_at)->format('n');
            $result[$month] = ($result[$month] ?? 0.0) + (float) $order->total_amount;
        }

        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthName = date('F', mktime(0, 0, 0, $i, 1));
            $data[$monthName] = isset($result[$i]) ? number_format((float) $result[$i], 2, '.', '') : '0.00';
        }

        return $data;
    }
}
