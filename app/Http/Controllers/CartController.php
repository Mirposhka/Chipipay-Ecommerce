<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\Cart;

class CartController extends Controller
{
    protected $product = null;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    private function unitPrice(Product $product): float
    {
        $discount = (float) ($product->discount ?? 0);
        return round((float) $product->price * (1 - $discount / 100), 2);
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

        $userId = auth()->id();
        $unitPrice = $this->unitPrice($product);

        $alreadyCart = Cart::where('user_id', $userId)
            ->whereNull('order_id')
            ->where('product_id', $product->id)
            ->first();

        if ($alreadyCart) {
            $newQty = $alreadyCart->quantity + 1;
            if ($product->stock < $newQty || $product->stock <= 0) {
                return back()->with('error', 'Insufficient stock for this product.');
            }
            $alreadyCart->price = $unitPrice;
            $alreadyCart->quantity = $newQty;
            $alreadyCart->amount = round($unitPrice * $newQty, 2);
            $alreadyCart->save();
        } else {
            if ($product->stock < 1) {
                return back()->with('error', 'This product is out of stock.');
            }
            $cart = new Cart();
            $cart->user_id = $userId;
            $cart->product_id = $product->id;
            $cart->price = $unitPrice;
            $cart->quantity = 1;
            $cart->amount = $unitPrice;
            $cart->save();

            Wishlist::where('user_id', $userId)
                ->where('product_id', $product->id)
                ->whereNull('cart_id')
                ->update(['cart_id' => $cart->id]);
        }

        return back()->with('success', 'Product added to cart.');
    }

    public function singleAddToCart(Request $request)
    {
        $request->validate([
            'slug' => 'required|string',
            'quant' => 'required|array',
            'quant.1' => 'required|integer|min:1',
        ]);

        $qty = (int) $request->input('quant.1');
        $product = Product::where('slug', $request->slug)->where('status', 'active')->first();

        if (!$product) {
            return back()->with('error', 'Product not found.');
        }

        $userId = auth()->id();
        $unitPrice = $this->unitPrice($product);

        $alreadyCart = Cart::where('user_id', $userId)
            ->whereNull('order_id')
            ->where('product_id', $product->id)
            ->first();

        if ($alreadyCart) {
            $newQty = $alreadyCart->quantity + $qty;
            if ($product->stock < $newQty || $product->stock <= 0) {
                return back()->with('error', 'Insufficient stock. Only ' . max(0, $product->stock) . ' available.');
            }
            $alreadyCart->price = $unitPrice;
            $alreadyCart->quantity = $newQty;
            $alreadyCart->amount = round($unitPrice * $newQty, 2);
            $alreadyCart->save();
        } else {
            if ($product->stock < $qty || $product->stock <= 0) {
                return back()->with('error', 'Out of stock. Only ' . max(0, $product->stock) . ' available.');
            }
            $cart = new Cart();
            $cart->user_id = $userId;
            $cart->product_id = $product->id;
            $cart->price = $unitPrice;
            $cart->quantity = $qty;
            $cart->amount = round($unitPrice * $qty, 2);
            $cart->save();

            Wishlist::where('user_id', $userId)
                ->where('product_id', $product->id)
                ->whereNull('cart_id')
                ->update(['cart_id' => $cart->id]);
        }

        return back()->with('success', 'Product added to cart.');
    }

    public function cartDelete(Request $request)
    {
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
            'qty_id.*' => 'required|integer',
        ]);

        $userId = auth()->id();
        $quantities = $request->input('quant', []);
        $ids = $request->input('qty_id', []);

        $errorMsg = null;

        DB::transaction(function () use ($quantities, $ids, $userId, &$errorMsg) {
            $carts = Cart::with('product')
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
                if ($cart->product->stock < $qty || $cart->product->stock <= 0) {
                    $errorMsg = 'Insufficient stock for "' . $cart->product->title . '" (' . max(0, $cart->product->stock) . ' left).';
                    return;
                }
            }

            foreach ($quantities as $k => $quant) {
                $cart = $carts->get($ids[$k]);
                $qty = (int) $quant;
                $unitPrice = $this->unitPrice($cart->product);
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

        return view('frontend.pages.checkout');
    }
}
