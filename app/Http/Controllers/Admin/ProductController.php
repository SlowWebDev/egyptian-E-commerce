<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $products = $query->withCount('reviews')->latest()->paginate(10)->withQueryString();

        // Get categories for filter dropdown
        $categories = $this->productService->getCategories();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(StoreProductRequest $request)
    {
        $validatedData = $request->validated();

        // Normalize category
        $validatedData['category'] = $this->normalizeCategory($validatedData['category'] ?? null);

        try {
            $this->productService->createProduct(
                $validatedData,
                $request->file('image'),
                $request->file('gallery')
            );

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully.');
        } catch (\Exception $e) {
            Log::error('Product creation failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to create product. Please try again.');
        }
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $validatedData = $request->validated();

        // Normalize category
        $validatedData['category'] = $this->normalizeCategory($validatedData['category'] ?? null);

        try {
            $this->productService->updateProduct(
                $product,
                $validatedData,
                $request->file('image'),
                $request->file('gallery')
            );

            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            Log::error('Product update failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update product. Please try again.');
        }
    }

    public function destroy(Product $product)
    {
        try {
            $this->productService->deleteProduct($product);
            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Product deletion failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete product.');
        }
    }

    public function bulk(Request $request)
    {
        $action = $request->input('action');
        $ids = $request->input('selected_products', []);

        if (empty($ids)) {
            return back()->with('error', 'No products selected.');
        }

        if ($action === 'delete') {
            $products = Product::whereIn('id', $ids)->get();
            $deleted = 0;

            foreach ($products as $product) {
                try {
                    $this->productService->deleteProduct($product);
                    $deleted++;
                } catch (\Exception $e) {
                    Log::error('Bulk product delete failed', [
                        'product_id' => $product->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            return back()->with('success', "{$deleted} products deleted successfully.");
        }

        if ($action === 'export') {
            return back()->with('info', 'Export feature coming soon.');
        }

        if ($action === 'publish') {
            Product::whereIn('id', $ids)->update(['status' => 'published']);
            return back()->with('success', count($ids) . ' products published successfully.');
        }

        if ($action === 'draft') {
            Product::whereIn('id', $ids)->update(['status' => 'draft']);
            return back()->with('success', count($ids) . ' products set to draft successfully.');
        }

        return back()->with('error', 'Invalid action.');
    }

    private function normalizeCategory(?string $category): ?string
    {
        if (!$category)
            return null;
        return strtolower(trim($category));
    }
}
