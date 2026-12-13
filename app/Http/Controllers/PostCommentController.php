<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostComment;
use App\Notifications\StatusNotification;
use App\User;
use Illuminate\Http\Request;
use Notification;

class PostCommentController extends Controller
{
    public function index()
    {
        $comments = PostComment::getAllComments();
        return view('backend.comment.index')->with('comments', $comments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'comment' => 'required|string|min:2|max:1000',
            'parent_id' => 'nullable|integer|exists:post_comments,id',
        ]);

        $post_info = Post::getPostBySlug($request->slug);
        abort_if(!$post_info, 404);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId && !PostComment::where('id', $parentId)->where('post_id', $post_info->id)->exists()) {
            return redirect()->back()->with('error', 'Invalid parent comment selected.');
        }

        $status = PostComment::create([
            'user_id' => $request->user()->id,
            'post_id' => $post_info->id,
            'comment' => $validated['comment'],
            'parent_id' => $parentId,
            'status' => 'active',
        ]);

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            $details = [
                'title' => 'New Comment Posted',
                'actionURL' => route('blog.detail', $post_info->slug),
                'fas' => 'fas fa-comment',
            ];
            Notification::send($admins, new StatusNotification($details));
        }

        return redirect()->back()->with(
            $status ? 'success' : 'error',
            $status ? 'Comment posted.' : 'Unable to post comment. Please try again.'
        );
    }

    public function edit($id)
    {
        $comment = PostComment::with(['user_info', 'post'])->findOrFail($id);
        return view('backend.comment.edit')->with('comment', $comment);
    }

    public function update(Request $request, $id)
    {
        $comment = PostComment::findOrFail($id);
        $validated = $request->validate([
            'comment' => 'required|string|min:2|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        $status = $comment->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Comment updated.' : 'Unable to update comment. Please try again.'
        );

        return redirect()->route('comment.index');
    }

    public function destroy($id)
    {
        $comment = PostComment::find($id);
        if (!$comment) {
            return redirect()->back()->with('error', 'Post comment not found.');
        }

        $status = $comment->delete();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Post comment deleted.' : 'Error occurred, please try again.'
        );

        return back();
    }
}
