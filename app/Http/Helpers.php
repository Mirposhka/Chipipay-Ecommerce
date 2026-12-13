<?php

use App\Models\Message;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Shipping;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Settings;
use Illuminate\Support\Facades\Auth;

class Helper
{
    private static $cachedSettings = null;
    private static $cachedMessages = null;

    public static function settings()
    {
        if (self::$cachedSettings === null) {
            self::$cachedSettings = Settings::first();
        }
        return self::$cachedSettings;
    }

    public static function messageList()
    {
        if (self::$cachedMessages === null) {
            self::$cachedMessages = Message::whereNull('read_at')->orderBy('created_at', 'desc')->get();
        }
        return self::$cachedMessages;
    }

    public static function getAllCategory()
    {
        $category = new Category();
        return $category->getAllParentWithChild();
    }

    public static function getHeaderCategory()
    {
        $category = new Category();
        $menu = $category->getAllParentWithChild();

        if ($menu && count($menu) > 0) {
            ?>
            <li>
                <a href="javascript:void(0);">Category<i class="ti-angle-down"></i></a>
                <ul class="dropdown border-0 shadow">
                <?php foreach ($menu as $cat_info) : ?>
                    <?php if ($cat_info->child_cat->count() > 0) : ?>
                        <li>
                            <a href="<?php echo e(route('product-cat', $cat_info->slug)); ?>"><?php echo e($cat_info->title); ?></a>
                            <ul class="dropdown sub-dropdown border-0 shadow">
                                <?php foreach ($cat_info->child_cat as $sub_menu) : ?>
                                    <li><a href="<?php echo e(route('product-sub-cat', [$cat_info->slug, $sub_menu->slug])); ?>"><?php echo e($sub_menu->title); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php else : ?>
                        <li><a href="<?php echo e(route('product-cat', $cat_info->slug)); ?>"><?php echo e($cat_info->title); ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
                </ul>
            </li>
            <?php
        }
    }

    public static function productCategoryList($option = 'all')
    {
        if ($option === 'all') {
            return Category::where('status', 'active')->orderBy('id', 'DESC')->get();
        }
        return Category::where('status', 'active')->has('products')->orderBy('id', 'DESC')->get();
    }

    public static function postTagList($option = 'all')
    {
        if ($option === 'all') {
            return PostTag::where('status', 'active')->orderBy('id', 'desc')->get();
        }
        return PostTag::where('status', 'active')->has('posts')->orderBy('id', 'desc')->get();
    }

    public static function postCategoryList($option = 'all')
    {
        if ($option === 'all') {
            return PostCategory::where('status', 'active')->orderBy('id', 'DESC')->get();
        }
        return PostCategory::where('status', 'active')->has('posts')->orderBy('id', 'DESC')->get();
    }

    // Cart Count (supports authenticated DB cart + guest session cart)
    public static function cartCount($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id === '') {
                $user_id = auth()->id();
            }
            return (int) Cart::where('user_id', $user_id)->whereNull('order_id')->sum('quantity');
        }

        $guestCart = session('guest_cart', []);
        return is_array($guestCart) ? (int) array_sum($guestCart) : 0;
    }

    public static function getAllProductFromCart($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id === '') {
                $user_id = auth()->id();
            }
            return Cart::with(['product', 'variant'])->where('user_id', $user_id)->whereNull('order_id')->get();
        }

        $guestCart = session('guest_cart', []);
        if (empty($guestCart) || !is_array($guestCart)) {
            return collect();
        }

        $productIds = [];
        $variantIds = [];
        $entries = [];
        foreach ($guestCart as $rawKey => $qty) {
            $parts = explode(':', (string) $rawKey);
            $pid = (int) $parts[0];
            $vid = isset($parts[1]) && (int) $parts[1] > 0 ? (int) $parts[1] : null;
            if ($pid > 0) {
                $entries[] = ['key' => (string) $rawKey, 'pid' => $pid, 'vid' => $vid, 'qty' => max(1, (int) $qty)];
                $productIds[] = $pid;
                if ($vid) {
                    $variantIds[] = $vid;
                }
            }
        }

        $products = Product::whereIn('id', array_unique($productIds))
            ->where('status', 'active')
            ->get()
            ->keyBy('id');

        $variants = !empty($variantIds)
            ? ProductVariant::whereIn('id', array_unique($variantIds))->where('status', 'active')->get()->keyBy('id')
            : collect();

        $items = collect();
        foreach ($entries as $entry) {
            $product = $products->get($entry['pid']);
            if (!$product) {
                continue;
            }
            $variant = $entry['vid'] ? $variants->get($entry['vid']) : null;
            $unitPrice = $variant
                ? $variant->effectivePrice($product)
                : round((float) $product->price * (1 - ((float) ($product->discount ?? 0)) / 100), 2);

            $items->push((object) [
                'id' => $entry['key'],
                'product_id' => $product->id,
                'variant_id' => $variant ? $variant->id : null,
                'product' => $product,
                'variant' => $variant,
                'price' => $unitPrice,
                'quantity' => $entry['qty'],
                'amount' => round($unitPrice * $entry['qty'], 2),
            ]);
        }

        return $items;
    }

    // Total amount cart
    public static function totalCartPrice($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id === '') {
                $user_id = auth()->id();
            }
            return (float) Cart::where('user_id', $user_id)->whereNull('order_id')->sum('amount');
        }

        return (float) self::getAllProductFromCart()->sum('amount');
    }

    // Wishlist Count
    public static function wishlistCount($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id === '') {
                $user_id = auth()->id();
            }
            return (int) Wishlist::where('user_id', $user_id)->whereNull('cart_id')->sum('quantity');
        }
        return 0;
    }

    public static function getAllProductFromWishlist($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id === '') {
                $user_id = auth()->id();
            }
            return Wishlist::with('product')->where('user_id', $user_id)->whereNull('cart_id')->get();
        }
        return collect();
    }

    public static function totalWishlistPrice($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id === '') {
                $user_id = auth()->id();
            }
            return (float) Wishlist::where('user_id', $user_id)->whereNull('cart_id')->sum('amount');
        }
        return 0.0;
    }

    // Total price with shipping and coupon
    public static function grandPrice($id, $user_id = null)
    {
        $order = Order::with('shipping')->find($id);
        if (!$order) {
            return 0;
        }
        $shipping_price = (float) optional($order->shipping)->price;
        $order_price = (float) $order->sub_total - (float) ($order->coupon ?? 0);
        return number_format(max(0, $order_price + $shipping_price), 2, '.', '');
    }

    // Admin home
    public static function earningPerMonth()
    {
        $now = now();
        $total = Order::where('status', 'delivered')
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->sum('total_amount');

        return number_format((float) $total, 2, '.', '');
    }

    public static function shipping()
    {
        return Shipping::where('status', 'active')->orderBy('id', 'DESC')->get();
    }

    public static function shippingCost($shipping, float $subtotal): float
    {
        if (!$shipping) {
            return 0.0;
        }
        if ($subtotal >= 1500.0 && stripos((string) $shipping->type, 'standard') !== false) {
            return 0.0;
        }
        return round(max(0.0, (float) $shipping->price), 2);
    }

    public static function couponDiscount(?float $subtotal = null): float
    {
        if (!session()->has('coupon')) {
            return 0.0;
        }

        $subtotal = $subtotal !== null ? $subtotal : self::totalCartPrice();
        if ($subtotal <= 0) {
            return 0.0;
        }

        $sessionCoupon = session('coupon');
        $coupon = !empty($sessionCoupon['id'])
            ? \App\Models\Coupon::where('id', $sessionCoupon['id'])->where('status', 'active')->first()
            : null;

        if (!$coupon && !empty($sessionCoupon['code'])) {
            $coupon = \App\Models\Coupon::whereRaw('UPPER(code) = ?', [strtoupper((string) $sessionCoupon['code'])])
                ->where('status', 'active')
                ->first();
        }

        if (!$coupon) {
            session()->forget('coupon');
            return 0.0;
        }

        $discount = min($subtotal, round(max(0.0, (float) $coupon->discount($subtotal)), 2));
        if (($sessionCoupon['value'] ?? null) !== $discount) {
            session()->put('coupon', [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'value' => $discount,
            ]);
        }

        return $discount;
    }
}
