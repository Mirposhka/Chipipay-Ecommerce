<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\User;
use App\Models\Order;
use App\Models\ProductReview;
use App\Models\PostComment;
use App\Rules\MatchOldPassword;
use Hash;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = Order::with('shipping')
            ->where('user_id', auth()->id())
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('user.index')->with('orders', $orders);
    }

    public function profile()
    {
        $profile = auth()->user();
        return view('user.users.profile')->with('profile', $profile);
    }

    public function profileUpdate(Request $request, $id = null)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'photo' => 'nullable|string|max:255',
        ]);

        $user = $request->user();
        $status = $user->fill($validated)->save();

        if ($status) {
            request()->session()->flash('success', 'Profile updated successfully.');
        } else {
            request()->session()->flash('error', 'Unable to update profile. Please try again.');
        }

        return redirect()->back();
    }

    // Order
    public function orderIndex()
    {
        $orders = Order::with('shipping')
            ->where('user_id', auth()->id())
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('user.order.index')->with('orders', $orders);
    }

    public function userOrderDelete($id)
    {
        $order = Order::with('cart.product')
            ->where('user_id', auth()->id())
            ->find($id);

        if (!$order) {
            request()->session()->flash('error', 'Order not found.');
            return redirect()->back();
        }

        if (in_array($order->status, ['process', 'delivered', 'cancel'], true)) {
            return redirect()->back()->with('error', 'You cannot delete an order that is already in progress, delivered, or cancelled.');
        }

        $status = DB::transaction(function () use ($order) {
            foreach ($order->cart as $cartItem) {
                if ($cartItem->product) {
                    $cartItem->product->increment('stock', $cartItem->quantity);
                }
            }
            $order->cart()->delete();
            return $order->delete();
        });

        if ($status) {
            request()->session()->flash('success', 'Order deleted successfully.');
        } else {
            request()->session()->flash('error', 'Order could not be deleted.');
        }

        return redirect()->route('user.order.index');
    }

    public function orderShow($id)
    {
        $order = Order::with(['shipping', 'cart_info.product'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('user.order.show')->with('order', $order);
    }

    // Product Review
    public function productReviewIndex()
    {
        $reviews = ProductReview::getAllUserReview();
        return view('user.review.index')->with('reviews', $reviews);
    }

    public function productReviewEdit($id)
    {
        $review = ProductReview::where('user_id', auth()->id())->findOrFail($id);
        return view('user.review.edit')->with('review', $review);
    }

    public function productReviewUpdate(Request $request, $id)
    {
        $review = ProductReview::where('user_id', auth()->id())->find($id);
        if (!$review) {
            request()->session()->flash('error', 'Review not found.');
            return redirect()->route('user.productreview.index');
        }

        $validated = $request->validate([
            'rate' => 'sometimes|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        $status = $review->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Review updated successfully.' : 'Unable to update review. Please try again.'
        );

        return redirect()->route('user.productreview.index');
    }

    public function productReviewDelete($id)
    {
        $review = ProductReview::where('user_id', auth()->id())->find($id);
        if (!$review) {
            request()->session()->flash('error', 'Review not found.');
            return redirect()->route('user.productreview.index');
        }

        $status = $review->delete();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Review deleted.' : 'Something went wrong. Please try again.'
        );

        return redirect()->route('user.productreview.index');
    }

    public function userComment()
    {
        $comments = PostComment::getAllUserComments();
        return view('user.comment.index')->with('comments', $comments);
    }

    public function userCommentDelete($id)
    {
        $comment = PostComment::where('user_id', auth()->id())->find($id);
        if (!$comment) {
            request()->session()->flash('error', 'Comment not found.');
            return redirect()->back();
        }

        $status = $comment->delete();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Comment deleted.' : 'Unable to delete comment. Please try again.'
        );

        return back();
    }

    public function userCommentEdit($id)
    {
        $comment = PostComment::where('user_id', auth()->id())->find($id);
        if (!$comment) {
            request()->session()->flash('error', 'Comment not found.');
            return redirect()->back();
        }

        return view('user.comment.edit')->with('comment', $comment);
    }

    public function userCommentUpdate(Request $request, $id)
    {
        $comment = PostComment::where('user_id', auth()->id())->find($id);
        if (!$comment) {
            request()->session()->flash('error', 'Comment not found.');
            return redirect()->back();
        }

        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $status = $comment->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Comment updated.' : 'Unable to update comment. Please try again.'
        );

        return redirect()->route('user.post-comment.index');
    }

    public function changePassword()
    {
        return view('user.layouts.userPasswordChange');
    }

    public function changPasswordStore(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required', 'string', 'min:6'],
            'new_confirm_password' => ['required', 'same:new_password'],
        ]);

        $request->user()->update(['password' => Hash::make($request->new_password)]);

        return redirect()->route('user')->with('success', 'Password changed successfully.');
    }
}
