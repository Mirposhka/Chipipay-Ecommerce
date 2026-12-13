<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Wishlist;
use App\Models\Cart;

class CartController extends Controller
{
    protected $product = null;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    private function unitPrice(Product $product, ?ProductVariant $variant = null): float
    {
        if ($variant) {
            return $variant->effectivePrice($product);
        }
        $discount = (float) ($product->discount ?? 0);
        return round((float) $product->price * (1 - $discount / 100), 2);
    }

    private function resolveVariant(Product $product, $variantId = null): ?ProductVariant
    {
        if (!empty($variantId)) {
            return ProductVariant::where('product_id', $product->id)
                ->where('status', 'active')
                ->find((int) $variantId);
        }

        // Default to first active variant with stock (or first active variant) if the product has variants
        $variants = $product->activeVariants()->get();
        if ($variants->isEmpty()) {
            return null;
        }

        return $variants->firstWhere('stock', '>', 0) ?: $variants->first();
    }

    private function availableStock(Product $product, ?ProductVariant $variant = null): int
    {
        return $variant ? (int) $variant->stock : (int) $product->stock;
    }

    private static function guestCartKey(int $productId, ?int $variantId = null): string
    {
        return $productId . ':' . ($variantId ?: 0);
    }

    /**
     * Merge any session-backed guest cart into the authenticated user's database cart.
     */
    public static function mergeGuestCartForUser(int $userId): void
    {
        $guestCart = session('guest_cart', []);
        if (empty($guestCart) || !is_array($guestCart)) {
            return;
        }

        DB::transaction(function () use ($guestCart, $userId) {
            $parsed = [];
            $productIds = [];
            $variantIds = [];

            foreach ($guestCart as $rawKey => $qty) {
                $parts = explode(':', (string) $rawKey);
                $pid = (int) $parts[0];
                $vid = isset($parts[1]) && (int) $parts[1] > 0 ? (int) $parts[1] : null;
                $addQty = max(0, (int) $qty);
                if ($pid > 0 && $addQty > 0) {
                    $parsed[] = ['product_id' => $pid, 'variant_id' => $vid, 'qty' => $addQty];
                    $productIds[] = $pid;
                    if ($vid) {
                        $variantIds[] = $vid;
                    }
                }
            }

            $products = Product::whereIn('id', array_unique($productIds))
                ->where('status', 'active')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $variants = !empty($variantIds)
                ? ProductVariant::whereIn('id', array_unique($variantIds))->where('status', 'active')->lockForUpdate()->get()->keyBy('id')
                : collect();

            foreach ($parsed as $entry) {
                $product = $products->get($entry['product_id']);
                if (!$product) {
                    continue;
                }
                $variant = $entry['variant_id'] ? $variants->get($entry['variant_id']) : null;
                $maxStock = $variant ? (int) $variant->stock : (int) $product->stock;
                if ($maxStock <= 0) {
                    continue;
                }

                $unitPrice = $variant
                    ? $variant->effectivePrice($product)
                    : round((float) $product->price * (1 - ((float) ($product->discount ?? 0)) / 100), 2);

                $existingQuery = Cart::where('user_id', $userId)
                    ->whereNull('order_id')
                    ->where('product_id', $product->id);

                if ($variant) {
                    $existingQuery->where('variant_id', $variant->id);
                } else {
                    $existingQuery->whereNull('variant_id');
                }

                $existing = $existingQuery->lockForUpdate()->first();

                if ($existing) {
                    $newQty = min($maxStock, (int) $existing->quantity + $entry['qty']);
                    $existing->price = $unitPrice;
                    $existing->quantity = $newQty;
                    $existing->amount = round($unitPrice * $newQty, 2);
                    $existing->save();
                } else {
                    $finalQty = min($maxStock, $entry['qty']);
                    Cart::create([
                        'user_id' => $userId,
                        'product_id' => $product->id,
                        'variant_id' => $variant ? $variant->id : null,
                        'price' => $unitPrice,
                        'quantity' => $finalQty,
                        'amount' => round($unitPrice * $finalQty, 2),
                        'status' => 'new',
                    ]);
                }
            }
        });

        session()->forget('guest_cart');
    }

    private function addToGuestCart(Product $product, int $qty, ?ProductVariant $variant = null)
    {
        $guestCart = session('guest_cart', []);
        $key = self::guestCartKey($product->id, $variant ? $variant->id : null);
        $currentQty = (int) ($guestCart[$key] ?? 0);
        $newQty = $currentQty + $qty;
        $stock = $this->availableStock($product, $variant);

        if ($stock < $newQty || $stock <= 0) {
            return back()->with('error', 'Insufficient stock. Only ' . max(0, $stock) . ' available.');
        }

        $guestCart[$key] = $newQty;
        session()->put('guest_cart', $guestCart);

        return back()->with('success', 'Product added to your bag.');
    }

    public function addToCart(Request $request)
    {
        if (empty($request->slug)) {
            return back()->with('error', 'Invalid product.');
        }

        $product = Product::where('slug', $request->slug)->where('status', 'active')->first();
        if (!$product) {
            return back()->with('error', 'Product not found.');
        }

        $variant = $this->resolveVariant($product, $request->query('variant_id'));

        if (!auth()->check()) {
            return $this->addToGuestCart($product, 1, $variant);
        }

        return $this->upsertUserCart($product, 1, $variant);
    }

    public function singleAddToCart(Request $request)
    {
        $request->validate([
            'slug' => 'required|string',
            'quant' => 'required|array',
            'quant.1' => 'required|integer|min:1',
            'variant_id' => 'nullable|integer',
        ]);

        $qty = (int) $request->input('quant.1');
        $product = Product::where('slug', $request->slug)->where('status', 'active')->first();

        if (!$product) {
            return back()->with('error', 'Product not found.');
        }

        $variant = $this->resolveVariant($product, $request->input('variant_id'));
        if ($request->filled('variant_id') && !$variant) {
            return back()->with('error', 'Selected product option is unavailable.');
        }

        if (!auth()->check()) {
            return $this->addToGuestCart($product, $qty, $variant);
        }

        return $this->upsertUserCart($product, $qty, $variant);
    }

    private function upsertUserCart(Product $product, int $qty, ?ProductVariant $variant = null)
    {
        $userId = auth()->id();
        $unitPrice = $this->unitPrice($product, $variant);
        $errorMsg = null;

        DB::transaction(function () use ($userId, $product, $variant, $qty, $unitPrice, &$errorMsg) {
            $lockedProduct = Product::where('status', 'active')->lockForUpdate()->find($product->id);
            $lockedVariant = $variant
                ? ProductVariant::where('product_id', $product->id)->where('status', 'active')->lockForUpdate()->find($variant->id)
                : null;

            if (!$lockedProduct || ($variant && !$lockedVariant)) {
                $errorMsg = 'Product option is no longer available.';
                return;
            }

            $stock = $this->availableStock($lockedProduct, $lockedVariant);

            $alreadyQuery = Cart::where('user_id', $userId)
                ->whereNull('order_id')
                ->where('product_id', $product->id);

            if ($lockedVariant) {
                $alreadyQuery->where('variant_id', $lockedVariant->id);
            } else {
                $alreadyQuery->whereNull('variant_id');
            }

            $alreadyCart = $alreadyQuery->lockForUpdate()->first();

            if ($alreadyCart) {
                $newQty = $alreadyCart->quantity + $qty;
                if ($stock < $newQty || $stock <= 0) {
                    $errorMsg = 'Insufficient stock. Only ' . max(0, $stock) . ' available.';
                    return;
                }
                $alreadyCart->price = $unitPrice;
                $alreadyCart->quantity = $newQty;
                $alreadyCart->amount = round($unitPrice * $newQty, 2);
                $alreadyCart->save();
                $cartId = $alreadyCart->id;
            } else {
                if ($stock < $qty || $stock <= 0) {
                    $errorMsg = 'Out of stock. Only ' . max(0, $stock) . ' available.';
                    return;
                }
                $cart = new Cart();
                $cart->user_id = $userId;
                $cart->product_id = $product->id;
                $cart->variant_id = $lockedVariant ? $lockedVariant->id : null;
                $cart->price = $unitPrice;
                $cart->quantity = $qty;
                $cart->amount = round($unitPrice * $qty, 2);
                $cart->save();
                $cartId = $cart->id;
            }

            Wishlist::where('user_id', $userId)
                ->where('product_id', $product->id)
                ->whereNull('cart_id')
                ->update(['cart_id' => $cartId]);
        });

        if ($errorMsg) {
            return back()->with('error', $errorMsg);
        }

        return back()->with('success', 'Product added to cart.');
    }

    public function cartDelete(Request $request)
    {
        if (!auth()->check()) {
            $guestCart = session('guest_cart', []);
            $key = (string) $request->id;
            if (isset($guestCart[$key])) {
                unset($guestCart[$key]);
                session()->put('guest_cart', $guestCart);
                return back()->with('success', 'Item removed from bag.');
            }
            // Fallback for legacy numeric product_id key
            if (isset($guestCart[$key . ':0'])) {
                unset($guestCart[$key . ':0']);
                session()->put('guest_cart', $guestCart);
                return back()->with('success', 'Item removed from bag.');
            }
            return back()->with('error', 'Cart item not found.');
        }

        $cart = Cart::where('user_id', auth()->id())
            ->whereNull('order_id')
            ->find($request->id);

        if ($cart) {
            $cart->delete();
            return back()->with('success', 'Item removed from cart.');
        }

        return back()->with('error', 'Cart item not found.');
    }

    public function cartUpdate(Request $request)
    {
        $request->validate([
            'quant' => 'required|array|min:1',
            'quant.*' => 'required|integer|min:1',
            'qty_id' => 'required|array|min:1',
            'qty_id.*' => 'required',
        ]);

        $quantities = $request->input('quant', []);
        $ids = $request->input('qty_id', []);

        if (!auth()->check()) {
            $guestCart = session('guest_cart', []);
            foreach ($quantities as $k => $quant) {
                if (!isset($ids[$k])) {
                    return back()->with('error', 'Invalid cart item submitted.');
                }
                $key = (string) $ids[$k];
                if (!isset($guestCart[$key])) {
                    return back()->with('error', 'One or more bag items could not be found.');
                }
                $parts = explode(':', $key);
                $product = Product::where('status', 'active')->find((int) $parts[0]);
                $variant = isset($parts[1]) && (int) $parts[1] > 0
                    ? ProductVariant::where('status', 'active')->find((int) $parts[1])
                    : null;
                $qty = (int) $quant;
                $stock = $product ? $this->availableStock($product, $variant) : 0;
                if (!$product || $stock < $qty || $stock <= 0) {
                    return back()->with('error', 'Insufficient stock for "' . optional($product)->title . '" (' . max(0, $stock) . ' left).');
                }
            }

            foreach ($quantities as $k => $quant) {
                $guestCart[(string) $ids[$k]] = (int) $quant;
            }
            session()->put('guest_cart', $guestCart);

            return back()->with('success', 'Bag updated successfully.');
        }

        $userId = auth()->id();
        $errorMsg = null;

        DB::transaction(function () use ($quantities, $ids, $userId, &$errorMsg) {
            $carts = Cart::with(['product', 'variant'])
                ->where('user_id', $userId)
                ->whereNull('order_id')
                ->whereIn('id', $ids)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($quantities as $k => $quant) {
                if (!isset($ids[$k])) {
                    $errorMsg = 'Invalid cart item submitted.';
                    return;
                }
                $cart = $carts->get($ids[$k]);
                if (!$cart || !$cart->product) {
                    $errorMsg = 'One or more cart items could not be found.';
                    return;
                }
                $qty = (int) $quant;
                $stock = $this->availableStock($cart->product, $cart->variant);
                if ($stock < $qty || $stock <= 0) {
                    $errorMsg = 'Insufficient stock for "' . $cart->product->title . '" (' . max(0, $stock) . ' left).';
                    return;
                }
            }

            foreach ($quantities as $k => $quant) {
                $cart = $carts->get($ids[$k]);
                $qty = (int) $quant;
                $unitPrice = $this->unitPrice($cart->product, $cart->variant);
                $cart->price = $unitPrice;
                $cart->quantity = $qty;
                $cart->amount = round($unitPrice * $qty, 2);
                $cart->save();
            }
        });

        if ($errorMsg) {
            return back()->with('error', $errorMsg);
        }

        return back()->with('success', 'Cart updated successfully.');
    }

    public function checkout(Request $request)
    {
        if (Cart::where('user_id', auth()->id())->whereNull('order_id')->doesntExist()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        if (!session()->has('checkout_idempotency_key')) {
            session()->put('checkout_idempotency_key', (string) \Illuminate\Support\Str::uuid());
        }

        return view('frontend.pages.checkout', [
            'idempotencyKey' => session('checkout_idempotency_key'),
        ]);
    }
}
