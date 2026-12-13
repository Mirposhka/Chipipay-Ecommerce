<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $category = Category::getAllCategory();
        return view('backend.category.index')->with('categories', $category);
    }

    public function create()
    {
        $parent_cats = Category::where('is_parent', 1)->orderBy('title', 'ASC')->get();
        return view('backend.category.create')->with('parent_cats', $parent_cats);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'summary' => 'nullable|string',
            'photo' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'is_parent' => 'sometimes|in:0,1',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $slug = Str::slug($validated['title']);
        if (Category::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . date('ymdis') . '-' . rand(0, 999);
        }

        $isParent = $request->boolean('is_parent') ? 1 : 0;
        $validated['slug'] = $slug;
        $validated['is_parent'] = $isParent;
        $validated['parent_id'] = $isParent ? null : ($validated['parent_id'] ?? null);

        $status = Category::create($validated);
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Category added successfully.' : 'Error occurred, please try again.'
        );

        return redirect()->route('category.index');
    }

    public function show($id)
    {
        return redirect()->route('category.index');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $parent_cats = Category::where('is_parent', 1)->where('id', '!=', $category->id)->orderBy('title', 'ASC')->get();
        return view('backend.category.edit')->with('category', $category)->with('parent_cats', $parent_cats);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'summary' => 'nullable|string',
            'photo' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'is_parent' => 'sometimes|in:0,1',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $isParent = $request->boolean('is_parent') ? 1 : 0;
        if (!$isParent && !empty($validated['parent_id']) && (int) $validated['parent_id'] === (int) $category->id) {
            return redirect()->back()->withInput()->with('error', 'A category cannot be its own parent.');
        }

        $validated['is_parent'] = $isParent;
        $validated['parent_id'] = $isParent ? null : ($validated['parent_id'] ?? null);

        $status = $category->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Category updated successfully.' : 'Error occurred, please try again.'
        );

        return redirect()->route('category.index');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $childCatIds = Category::where('parent_id', $id)->pluck('id');
        $status = $category->delete();

        if ($status) {
            if ($childCatIds->isNotEmpty()) {
                Category::shiftChild($childCatIds);
            }
            request()->session()->flash('success', 'Category deleted.');
        } else {
            request()->session()->flash('error', 'Error while deleting category.');
        }

        return redirect()->route('category.index');
    }

    public function getChildByParent(Request $request)
    {
        Category::findOrFail($request->id);
        $child_cat = Category::getChildByParentID($request->id);

        if (count($child_cat) <= 0) {
            return response()->json(['status' => false, 'msg' => '', 'data' => null]);
        }

        return response()->json(['status' => true, 'msg' => '', 'data' => $child_cat]);
    }
}
