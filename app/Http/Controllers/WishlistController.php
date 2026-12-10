<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    protected $product = null;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function wishlist(Request $request)
    {
        if (empty($request->slug)) {
            return back()->with('error', 'Invalid product.');
        }

        $product = Product::where('slug', $request->slug)->where('status', 'active')->first();
        if (!$product) {
            return back()->with('error', 'Product not found.');
        }

        $alreadyWishlist = Wishlist::where('user_id', auth()->id())
            ->whereNull('cart_id')
            ->where('product_id', $product->id)
            ->first();

        if ($alreadyWishlist) {
            return back()->with('error', 'This product is already in your wishlist.');
        }

        if ($product->stock <= 0) {
            return back()->with('error', 'This product is currently out of stock.');
        }

        $unitPrice = round((float) $product->price * (1 - ((float) ($product->discount ?? 0)) / 100), 2);

        $wishlist = new Wishlist();
        $wishlist->user_id = auth()->id();
        $wishlist->product_id = $product->id;
        $wishlist->price = $unitPrice;
        $wishlist->quantity = 1;
        $wishlist->amount = $unitPrice;
        $wishlist->save();

        return back()->with('success', 'Product added to wishlist.');
    }

    public function wishlistDelete(Request $request)
    {
        $wishlist = Wishlist::where('user_id', auth()->id())->find($request->id);
        if ($wishlist) {
            $wishlist->delete();
            return back()->with('success', 'Item removed from wishlist.');
        }

        return back()->with('error', 'Wishlist item not found.');
    }
}
