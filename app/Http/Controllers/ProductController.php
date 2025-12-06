<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Services\ProductSearchService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $searchService;

    public function __construct(ProductSearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function index(Request $request)
    {
        $products = $this->searchService->searchAndFilter($request);
        $categories = $this->searchService->getCategories();
        $categoryCounts = $this->searchService->getCategoryCounts();

        return view('pages.products', compact('products', 'categories', 'categoryCounts'));
    }

    public function buy($slug)
    {
        $product = Product::where('slug', $slug)->first();
        if (!$product)
            abort(404);

        // Load reviews
        $reviews = Review::where('product_id', $product->id)
            ->where('status', 'approved')
            ->latest()->take(20)->get();

        return view('pages.buy_product', compact('product', 'reviews'));
    }
}
