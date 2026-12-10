<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Settings;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Post;
use App\User;
use App\Rules\MatchOldPassword;
use Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    private function buildRecentUserChart(): array
    {
        $since = Carbon::today()->subDays(6);
        $dates = User::where('created_at', '>=', $since)
            ->orderBy('created_at')
            ->pluck('created_at');

        $countsByDay = [];
        foreach ($dates as $createdAt) {
            $dayName = Carbon::parse($createdAt)->format('l');
            $countsByDay[$dayName] = ($countsByDay[$dayName] ?? 0) + 1;
        }

        $array = [['Name', 'Number']];
        foreach ($countsByDay as $dayName => $count) {
            $array[] = [$dayName, $count];
        }

        return $array;
    }

    public function index()
    {
        $usersChart = $this->buildRecentUserChart();

        $orderCounts = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total_orders' => (int) $orderCounts->sum(),
            'new_orders' => (int) ($orderCounts['new'] ?? 0),
            'processing_orders' => (int) ($orderCounts['process'] ?? 0),
            'delivered_orders' => (int) ($orderCounts['delivered'] ?? 0),
            'cancelled_orders' => (int) ($orderCounts['cancel'] ?? 0),
            'active_products' => Product::countActiveProduct(),
            'active_categories' => Category::countActiveCategory(),
            'active_posts' => Post::countActivePost(),
        ];

        return view('backend.index')
            ->with('users', json_encode($usersChart))
            ->with('stats', $stats);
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
        $data = Settings::first();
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

    public function userPieChart(Request $request)
    {
        return view('backend.index')->with('course', json_encode($this->buildRecentUserChart()));
    }
}
