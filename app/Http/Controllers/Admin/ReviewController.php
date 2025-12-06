<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display reviews for a specific product
     */
    public function index(Request $request, $productId)
    {
        $product = \App\Models\Product::findOrFail($productId);
        
        $query = Review::where('product_id', $productId)
            ->orderBy('created_at', 'desc');

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by name or comment
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('comment', 'like', "%{$search}%");
            });
        }

        $reviews = $query->paginate(20);
        
        // Get statistics for this product
        $stats = [
            'total' => Review::where('product_id', $productId)->count(),
            'approved' => Review::where('product_id', $productId)->where('status', 'approved')->count(),
            'pending' => Review::where('product_id', $productId)->where('status', 'pending')->count(),
            'avg_rating' => round(Review::where('product_id', $productId)->avg('rating'), 1) ?: 0,
        ];

        return view('admin.reviews.index', compact('reviews', 'stats', 'product'));
    }

    /**
     * Update review status
     */
    public function updateStatus(Request $request, Review $review)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,pending,rejected'
        ]);

        $review->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Review status updated successfully'
        ]);
    }

    /**
     * Delete a review
     */
    public function destroy(Review $review)
    {
        $productName = $review->product->title ?? 'Unknown';
        $review->delete();

        return redirect()->back()->with('success', "Review for '{$productName}' has been deleted successfully.");
    }

    /**
     * Bulk delete reviews
     */
    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'review_ids' => 'required|array',
            'review_ids.*' => 'exists:reviews,id'
        ]);

        $count = Review::whereIn('id', $validated['review_ids'])->delete();

        return response()->json([
            'success' => true,
            'message' => "{$count} review(s) deleted successfully"
        ]);
    }
}
