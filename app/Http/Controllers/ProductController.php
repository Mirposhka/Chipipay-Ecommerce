<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::getAllProduct();
        return view('backend.product.index')->with('products', $products);
    }

    public function create()
    {
        $brand = Brand::get();
        $category = Category::where('is_parent', 1)->get();
        return view('backend.product.create')->with('categories', $category)->with('brands', $brand);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'summary' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'required|string',
            'size' => 'nullable',
            'stock' => 'required|integer|min:0',
            'cat_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'child_cat_id' => 'nullable|exists:categories,id',
            'is_featured' => 'sometimes|in:0,1',
            'status' => 'required|in:active,inactive',
            'condition' => 'required|in:default,new,hot',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);

        $slug = Str::slug($validated['title']);
        if (Product::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . date('ymdis') . '-' . rand(0, 999);
        }

        $size = $request->input('size');
        $validated['slug'] = $slug;
        $validated['is_featured'] = $request->boolean('is_featured') ? 1 : 0;
        $validated['discount'] = $request->filled('discount') ? (float) $request->input('discount') : 0;
        $validated['size'] = is_array($size) ? implode(',', array_filter($size)) : (string) ($size ?? '');

        $status = Product::create($validated);
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Product added.' : 'Unable to add product. Please try again.'
        );

        return redirect()->route('product.index');
    }

    public function show($id)
    {
        return redirect()->route('product.index');
    }

    public function edit($id)
    {
        $brand = Brand::get();
        $product = Product::with('variants')->findOrFail($id);
        $category = Category::where('is_parent', 1)->get();
        $items = Product::where('id', $id)->get();

        return view('backend.product.edit')
            ->with('product', $product)
            ->with('brands', $brand)
            ->with('categories', $category)
            ->with('items', $items);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'summary' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'required|string',
            'size' => 'nullable',
            'stock' => 'required|integer|min:0',
            'cat_id' => 'required|exists:categories,id',
            'child_cat_id' => 'nullable|exists:categories,id',
            'is_featured' => 'sometimes|in:0,1',
            'brand_id' => 'nullable|exists:brands,id',
            'status' => 'required|in:active,inactive',
            'condition' => 'required|in:default,new,hot',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);

        // Pre-validate optional variant SKUs before modifying the database
        $variantRows = [];
        if ($request->has('variants') && is_array($request->input('variants'))) {
            $seenSkus = [];
            foreach ($request->input('variants') as $row) {
                $label = trim((string) ($row['label'] ?? ''));
                $sku = strtoupper(trim((string) ($row['sku'] ?? '')));
                if ($label === '' || $sku === '') {
                    continue;
                }
                if (isset($seenSkus[$sku])) {
                    return redirect()->back()->withInput()->with('error', 'Duplicate variant SKU "' . $sku . '" in form.');
                }
                $seenSkus[$sku] = true;

                $conflictQuery = ProductVariant::where('sku', $sku)->where('product_id', '!=', $product->id);
                if ($conflictQuery->exists()) {
                    return redirect()->back()->withInput()->with('error', 'SKU "' . $sku . '" is already used by another product.');
                }

                $variantRows[] = [
                    'id' => !empty($row['id']) ? (int) $row['id'] : null,
                    'sku' => $sku,
                    'label' => $label,
                    'price_override' => (isset($row['price_override']) && $row['price_override'] !== '') ? max(0, round((float) $row['price_override'], 2)) : null,
                    'stock' => max(0, (int) ($row['stock'] ?? 0)),
                    'status' => in_array($row['status'] ?? 'active', ['active', 'inactive'], true) ? $row['status'] : 'active',
                ];
            }
        }

        $size = $request->input('size');
        $validated['is_featured'] = $request->boolean('is_featured') ? 1 : 0;
        $validated['discount'] = $request->filled('discount') ? (float) $request->input('discount') : 0;
        $validated['size'] = is_array($size) ? implode(',', array_filter($size)) : (string) ($size ?? '');

        $status = DB::transaction(function () use ($request, $product, $validated, $variantRows) {
            $saved = $product->fill($validated)->save();

            if ($request->has('variants') && is_array($request->input('variants'))) {
                $keptIds = [];
                $totalVariantStock = 0;

                // Clear removed variants first so reassigned SKUs within the same product never collide
                $incomingExistingIds = array_values(array_filter(array_column($variantRows, 'id')));
                ProductVariant::where('product_id', $product->id)
                    ->whereNotIn('id', $incomingExistingIds)
                    ->delete();

                foreach ($variantRows as $vRow) {
                    $variant = $vRow['id']
                        ? ProductVariant::where('product_id', $product->id)->find($vRow['id'])
                        : null;

                    $payload = [
                        'sku' => $vRow['sku'],
                        'label' => $vRow['label'],
                        'price_override' => $vRow['price_override'],
                        'stock' => $vRow['stock'],
                        'status' => $vRow['status'],
                    ];

                    if ($variant) {
                        $variant->update($payload);
                    } else {
                        $variant = ProductVariant::create($payload + ['product_id' => $product->id]);
                    }

                    $keptIds[] = $variant->id;
                    if ($vRow['status'] === 'active') {
                        $totalVariantStock += $vRow['stock'];
                    }
                }

                if (!empty($keptIds)) {
                    $product->stock = $totalVariantStock;
                    $product->save();
                }
            }

            return $saved;
        });

        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Product updated.' : 'Unable to update product. Please try again.'
        );

        return redirect()->route('product.index');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $status = $product->delete();

        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Product deleted.' : 'Error while deleting product.'
        );

        return redirect()->route('product.index');
    }
}
