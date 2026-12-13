<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Settings;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Post;
use App\User;
use App\Rules\MatchOldPassword;
use Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $orderCounts = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $deliveredOrders = (int) ($orderCounts['delivered'] ?? 0);
        $deliveredRevenue = (float) Order::where('status', 'delivered')->sum('total_amount');
        $pipelineRevenue = (float) Order::whereIn('status', ['new', 'process'])->sum('total_amount');

        $stats = [
            'total_orders' => (int) $orderCounts->sum(),
            'new_orders' => (int) ($orderCounts['new'] ?? 0),
            'processing_orders' => (int) ($orderCounts['process'] ?? 0),
            'delivered_orders' => $deliveredOrders,
            'cancelled_orders' => (int) ($orderCounts['cancel'] ?? 0),
            'delivered_revenue' => $deliveredRevenue,
            'pipeline_revenue' => $pipelineRevenue,
            'avg_order_value' => $deliveredOrders > 0
                ? round($deliveredRevenue / $deliveredOrders, 2)
                : round((float) Order::where('status', '!=', 'cancel')->avg('total_amount'), 2),
            'active_products' => Product::countActiveProduct(),
            'low_stock_products' => (int) Product::where('status', 'active')->where('stock', '<=', 5)->count(),
            'active_categories' => Category::countActiveCategory(),
            'active_posts' => Post::countActivePost(),
            'total_customers' => (int) User::where('role', 'user')->count(),
            'active_coupons' => (int) Coupon::where('status', 'active')->count(),
        ];

        $recentOrders = Order::orderBy('id', 'DESC')->take(6)->get();
        $lowStockProducts = Product::with('cat_info')
            ->where('status', 'active')
            ->orderBy('stock', 'ASC')
            ->take(5)
            ->get();

        return view('backend.index')
            ->with('stats', $stats)
            ->with('recentOrders', $recentOrders)
            ->with('lowStockProducts', $lowStockProducts);
    }

    public function profile()
    {
        $profile = auth()->user();
        return view('backend.users.profile')->with('profile', $profile);
    }

    public function profileUpdate(Request $request, $id = null)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'photo' => 'nullable|string|max:255',
        ]);

        $user = $request->user();
        $status = $user->fill($validated)->save();

        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Profile updated successfully.' : 'Unable to update profile. Please try again.'
        );

        return redirect()->back();
    }

    public function settings()
    {
        $data = Settings::firstOrNew([]);
        return view('backend.setting')->with('data', $data);
    }

    public function settingsUpdate(Request $request)
    {
        $validated = $request->validate([
            'short_des' => 'required|string',
            'description' => 'required|string',
            'photo' => 'required|string',
            'logo' => 'required|string',
            'address' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
        ]);

        $settings = Settings::firstOrNew([]);
        $status = $settings->fill($validated)->save();

        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Settings updated successfully.' : 'Unable to update settings. Please try again.'
        );

        return redirect()->route('admin');
    }

    public function changePassword()
    {
        return view('backend.layouts.changePassword');
    }

    public function changPasswordStore(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required', 'string', 'min:6'],
            'new_confirm_password' => ['required', 'same:new_password'],
        ]);

        $request->user()->update(['password' => Hash::make($request->new_password)]);

        return redirect()->route('admin')->with('success', 'Password changed successfully.');
    }
}
