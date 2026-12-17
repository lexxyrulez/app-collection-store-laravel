<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('app')->latest()->paginate(30);

        return view('admin.reviews', compact('reviews'));
    }

    public function toggle(Review $review)
    {
        $review->update(['is_hidden' => ! $review->is_hidden]);

        return back()->with('status', $review->is_hidden ? 'Review hidden from the store.' : 'Review is visible again.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('status', 'Review deleted.');
    }
}
