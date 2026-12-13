<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Notifications\StatusNotification;
use App\User;
use Illuminate\Http\Request;
use Notification;

class ProductReviewController extends Controller
{
    public function index()
    {
        $reviews = ProductReview::getAllReview();
        return view('backend.review.index')->with('reviews', $reviews);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rate' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $product_info = Product::getProductBySlug($request->slug);
        abort_if(!$product_info, 404);

        $status = ProductReview::updateOrCreate(
            [
                'product_id' => $product_info->id,
                'user_id' => $request->user()->id,
            ],
            [
                'rate' => $validated['rate'],
                'review' => $validated['review'] ?? null,
                'status' => 'active',
            ]
        );

        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            $details = [
                'title' => 'New Product Rating',
                'actionURL' => route('product-detail', $product_info->slug),
                'fas' => 'fa-star',
            ];
            Notification::send($admins, new StatusNotification($details));
        }

        return redirect()->back()->with(
            $status ? 'success' : 'error',
            $status ? 'Thank you for your review.' : 'Unable to submit review. Please try again.'
        );
    }

    public function edit($id)
    {
        $review = ProductReview::with(['user_info', 'product'])->findOrFail($id);
        return view('backend.review.edit')->with('review', $review);
    }

    public function update(Request $request, $id)
    {
        $review = ProductReview::findOrFail($id);
        $validated = $request->validate([
            'review' => 'nullable|string|max:1000',
            'rate' => 'sometimes|integer|min:1|max:5',
            'status' => 'required|in:active,inactive',
        ]);

        $status = $review->fill($validated)->save();
        request()->session()->flash(
            $status ? 'success' : 'error',
            $status ? 'Review updated.' : 'Unable to update review. Please try again.'
        );

        return redirect()->route('review.index');
    }

    public function destroy($id)
    {
        $review = ProductReview::find($id);
        if (!$review) {
            return redirect()->route('review.index')->with('error', 'Review not found.');
        }

        $status = $review->delete();
        return redirect()->route('review.index')->with(
            $status ? 'success' : 'error',
            $status ? 'Review deleted.' : 'Unable to delete review.'
        );
    }
}
