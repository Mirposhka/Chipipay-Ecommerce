<?php

use App\Models\Message;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Shipping;
use App\Models\Cart;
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

    // Cart Count
    public static function cartCount($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id === '') {
                $user_id = auth()->id();
            }
            return (int) Cart::where('user_id', $user_id)->whereNull('order_id')->sum('quantity');
        }
        return 0;
    }

    public static function getAllProductFromCart($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id === '') {
                $user_id = auth()->id();
            }
            return Cart::with('product')->where('user_id', $user_id)->whereNull('order_id')->get();
        }
        return collect();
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
        return 0.0;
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
}
