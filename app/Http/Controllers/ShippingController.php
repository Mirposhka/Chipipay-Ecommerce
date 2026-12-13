<?php

namespace App\Http\Controllers;

use App\Models\Shipping;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $shipping = Shipping::orderBy('id', 'DESC')->paginate(10);
        return view('backend.shipping.index')->with('shippings', $shipping);
    }

    public function create()
    {
        return view('backend.shipping.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:150',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $status = Shipping::create($validated);
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Shipping created successfully.' : 'Error creating shipping method. Please try again.'
        );

        return redirect()->route('shipping.index');
    }

    public function show($id)
    {
        return redirect()->route('shipping.index');
    }

    public function edit($id)
    {
        $shipping = Shipping::findOrFail($id);
        return view('backend.shipping.edit')->with('shipping', $shipping);
    }

    public function update(Request $request, $id)
    {
        $shipping = Shipping::findOrFail($id);
        $validated = $request->validate([
            'type' => 'required|string|max:150',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $status = $shipping->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Shipping updated.' : 'Error updating shipping method. Please try again.'
        );

        return redirect()->route('shipping.index');
    }

    public function destroy($id)
    {
        $shipping = Shipping::find($id);
        if (!$shipping) {
            return redirect()->back()->with('error', 'Shipping not found.');
        }

        $status = $shipping->delete();
        return redirect()->route('shipping.index')->with(
            $status ? 'success' : 'error',
            $status ? 'Shipping deleted.' : 'Error deleting shipping method. Please try again.'
        );
    }
}
