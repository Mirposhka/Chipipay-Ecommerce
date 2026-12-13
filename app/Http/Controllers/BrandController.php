<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index()
    {
        $brand = Brand::orderBy('id', 'DESC')->paginate(10);
        return view('backend.brand.index')->with('brands', $brand);
    }

    public function create()
    {
        return view('backend.brand.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'status' => 'required|in:active,inactive',
        ]);

        $slug = Str::slug($validated['title']);
        if (Brand::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . date('ymdis') . '-' . rand(0, 999);
        }
        $validated['slug'] = $slug;

        $status = Brand::create($validated);
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Brand created successfully.' : 'Error creating brand. Please try again.'
        );

        return redirect()->route('brand.index');
    }

    public function show($id)
    {
        return redirect()->route('brand.index');
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('backend.brand.edit')->with('brand', $brand);
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'status' => 'required|in:active,inactive',
        ]);

        $status = $brand->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Brand updated successfully.' : 'Error updating brand. Please try again.'
        );

        return redirect()->route('brand.index');
    }

    public function destroy($id)
    {
        $brand = Brand::find($id);
        if (!$brand) {
            return redirect()->back()->with('error', 'Brand not found.');
        }

        $status = $brand->delete();
        return redirect()->route('brand.index')->with(
            $status ? 'success' : 'error',
            $status ? 'Brand deleted successfully.' : 'Error deleting brand. Please try again.'
        );
    }
}
