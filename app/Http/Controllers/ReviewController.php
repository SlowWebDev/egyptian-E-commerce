<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // simple anti-spam per product: 2 minutes per IP
        $key = 'review_block_'.md5($request->ip().'|'.$product->id);
        if (cache()->has($key)) {
            return redirect()->back()->with('error', 'Please wait a moment before sending another review.');
        }

        Review::create([
            'product_id' => $product->id,
            'name' => $validated['name'],
            'rating' => (int)$validated['rating'],
            'comment' => $validated['comment'] ?? '',
            'status' => 'approved',
        ]);

        cache()->put($key, true, now()->addMinutes(2));
        
        // If AJAX request, return JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thanks! Your review has been added successfully.',
                'review' => [
                    'name' => $validated['name'],
                    'rating' => (int)$validated['rating'],
                    'comment' => $validated['comment'] ?? ''
                ]
            ]);
        }
        
        return redirect()->back()->with('success', 'Thanks! Your review has been added successfully.');
    }
}
