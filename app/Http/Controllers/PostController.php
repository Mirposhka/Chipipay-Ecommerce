<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTag;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::getAllPost();
        return view('backend.post.index')->with('posts', $posts);
    }

    public function create()
    {
        $categories = PostCategory::get();
        $tags = PostTag::get();
        $users = User::get();
        return view('backend.post.create')->with('users', $users)->with('categories', $categories)->with('tags', $tags);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'quote' => 'nullable|string',
            'summary' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'nullable|string',
            'tags' => 'nullable',
            'added_by' => 'nullable|exists:users,id',
            'post_cat_id' => 'required|exists:post_categories,id',
            'status' => 'required|in:active,inactive',
        ]);

        $slug = Str::slug($validated['title']);
        if (Post::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . date('ymdis') . '-' . rand(0, 999);
        }

        $tags = $request->input('tags');
        $validated['slug'] = $slug;
        $validated['added_by'] = $validated['added_by'] ?? auth()->id();
        $validated['tags'] = is_array($tags) ? implode(',', array_filter($tags)) : (string) ($tags ?? '');

        $status = Post::create($validated);
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Post added.' : 'Please try again.'
        );

        return redirect()->route('post.index');
    }

    public function show($id)
    {
        return redirect()->route('post.index');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = PostCategory::get();
        $tags = PostTag::get();
        $users = User::get();
        return view('backend.post.edit')->with('categories', $categories)->with('users', $users)->with('tags', $tags)->with('post', $post);
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'quote' => 'nullable|string',
            'summary' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'nullable|string',
            'tags' => 'nullable',
            'added_by' => 'nullable|exists:users,id',
            'post_cat_id' => 'required|exists:post_categories,id',
            'status' => 'required|in:active,inactive',
        ]);

        $tags = $request->input('tags');
        $validated['tags'] = is_array($tags) ? implode(',', array_filter($tags)) : (string) ($tags ?? '');

        $status = $post->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Post updated.' : 'Please try again.'
        );

        return redirect()->route('post.index');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $status = $post->delete();

        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Post deleted.' : 'Error while deleting post.'
        );

        return redirect()->route('post.index');
    }
}
