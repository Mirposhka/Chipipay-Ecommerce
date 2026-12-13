<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupon = Coupon::orderBy('id', 'DESC')->paginate(10);
        return view('backend.coupon.index')->with('coupons', $coupon);
    }

    public function create()
    {
        return view('backend.coupon.create');
    }

    public function store(Request $request)
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:coupons,code',
            'type' => 'required|in:fixed,percent',
            'value' => ['required', 'numeric', 'min:0', function ($attr, $val, $fail) use ($request) {
                if ($request->input('type') === 'percent' && (float) $val > 100) {
                    $fail('Percentage discount cannot exceed 100%.');
                }
            }],
            'status' => 'required|in:active,inactive',
        ]);

        $status = Coupon::create($validated);
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Coupon added.' : 'Unable to add coupon. Please try again.'
        );

        return redirect()->route('coupon.index');
    }

    public function show($id)
    {
        return redirect()->route('coupon.index');
    }

    public function edit($id)
    {
        $coupon = Coupon::find($id);
        if ($coupon) {
            return view('backend.coupon.edit')->with('coupon', $coupon);
        }

        return redirect()->route('coupon.index')->with('error', 'Coupon not found.');
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:coupons,code,' . $coupon->id,
            'type' => 'required|in:fixed,percent',
            'value' => ['required', 'numeric', 'min:0', function ($attr, $val, $fail) use ($request) {
                if ($request->input('type') === 'percent' && (float) $val > 100) {
                    $fail('Percentage discount cannot exceed 100%.');
                }
            }],
            'status' => 'required|in:active,inactive',
        ]);

        $status = $coupon->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Coupon updated.' : 'Unable to update coupon. Please try again.'
        );

        return redirect()->route('coupon.index');
    }

    public function destroy($id)
    {
        $coupon = Coupon::find($id);
        if (!$coupon) {
            return redirect()->back()->with('error', 'Coupon not found.');
        }

        $status = $coupon->delete();
        return redirect()->route('coupon.index')->with(
            $status ? 'success' : 'error',
            $status ? 'Coupon deleted.' : 'Error deleting coupon. Please try again.'
        );
    }

    public function couponStore(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:100',
        ]);

        $normalized = strtoupper(trim((string) $request->code));
        $coupon = Coupon::whereRaw('UPPER(code) = ?', [$normalized])
            ->where('status', 'active')
            ->first();

        if (!$coupon) {
            return back()->with('error', 'Invalid or inactive coupon code.');
        }

        $totalPrice = (float) \Helper::totalCartPrice();
        if ($totalPrice <= 0) {
            return back()->with('error', 'Add items to your cart before applying a coupon.');
        }

        $discountValue = min($totalPrice, round(max(0.0, (float) $coupon->discount($totalPrice)), 2));

        session()->put('coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'value' => $discountValue,
        ]);

        return redirect()->back()->with('success', 'Coupon applied successfully.');
    }

    public function couponRemove()
    {
        session()->forget('coupon');
        return redirect()->back()->with('success', 'Coupon removed.');
    }
}
