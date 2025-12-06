<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    /**
     * Cache duration in seconds
     */
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * Get published products with filters (for frontend)
     */
    public function getPublishedProducts(Request $request, int $perPage = 12): LengthAwarePaginator
    {
        $query = Product::where('status', 'published');

        $this->applyFilters($query, $request);
        $this->applySorting($query, $request);

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get product categories with counts (cached)
     */
    public function getCategoriesWithCounts(): array
    {
        return Cache::remember('product_categories_counts', self::CACHE_TTL, function () {
            return Product::where('status', 'published')
                ->select('category')
                ->selectRaw('COUNT(*) as count')
                ->whereNotNull('category')
                ->groupBy('category')
                ->pluck('count', 'category')
                ->toArray();
        });
    }

    /**
     * Get all distinct categories (cached)
     */
    public function getCategories(): array
    {
        return Cache::remember('product_categories', self::CACHE_TTL, function () {
            return Product::select('category')
                ->whereNotNull('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->toArray();
        });
    }

    /**
     * Get latest products (cached, for homepage)
     */
    public function getLatestProducts(int $limit = 8): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("products_latest_{$limit}", self::CACHE_TTL, function () use ($limit) {
            return Product::where('status', 'published')
                ->with('reviews')
                ->latest()
                ->take($limit)
                ->get();
        });
    }

    /**
     * Get featured products (cached)
     */
    public function getFeaturedProducts(int $limit = 4): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("products_featured_{$limit}", self::CACHE_TTL, function () use ($limit) {
            return Product::where('status', 'published')
                ->where('in_stock', true)
                ->with('reviews')
                ->latest()
                ->take($limit)
                ->get();
        });
    }

    /**
     * Get product by slug with reviews
     */
    public function getProductBySlug(string $slug): ?Product
    {
        return Product::where('slug', $slug)
            ->with([
                'reviews' => function ($q) {
                    $q->where('status', 'approved')->latest()->take(20);
                }
            ])
            ->first();
    }

    /**
     * Get approved reviews for a product
     */
    public function getProductReviews(int $productId, int $limit = 20): \Illuminate\Database\Eloquent\Collection
    {
        return Review::where('product_id', $productId)
            ->where('status', 'approved')
            ->latest()
            ->take($limit)
            ->get();
    }

    /**
     * Create a new product
     */
    public function createProduct(array $data, ?object $mainImage = null, ?array $galleryImages = null): Product
    {
        // Generate unique slug
        $data['slug'] = $this->generateUniqueSlug($data['title']);

        // Set stock status
        $data['in_stock'] = ($data['stock'] ?? 0) > 0;

        // Handle main image upload
        if ($mainImage && $mainImage->isValid()) {
            $data['image'] = $mainImage->store('products', 'public');
        }

        // Handle gallery images
        if ($galleryImages) {
            $galleryPaths = [];
            foreach ($galleryImages as $image) {
                if ($image->isValid()) {
                    $galleryPaths[] = $image->store('products/gallery', 'public');
                }
            }
            $data['gallery'] = $galleryPaths;
        }

        $product = Product::create($data);

        $this->clearCache();

        return $product;
    }

    /**
     * Update a product
     */
    public function updateProduct(Product $product, array $data, ?object $mainImage = null, ?array $galleryImages = null): Product
    {
        // Update slug if title changed
        if (isset($data['title']) && $product->title !== $data['title']) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $product->id);
        }

        // Set stock status
        if (isset($data['stock'])) {
            $data['in_stock'] = $data['stock'] > 0;
        }

        // Handle main image upload
        if ($mainImage && $mainImage->isValid()) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $mainImage->store('products', 'public');
        }

        // Handle gallery images
        if ($galleryImages) {
            $galleryPaths = $data['existing_gallery'] ?? $product->gallery ?? [];
            foreach ($galleryImages as $image) {
                if ($image->isValid()) {
                    $galleryPaths[] = $image->store('products/gallery', 'public');
                }
            }
            $data['gallery'] = array_values(array_filter($galleryPaths));
        }

        unset($data['existing_gallery']);

        $product->update($data);

        $this->clearCache();

        return $product;
    }

    /**
     * Delete a product and its images
     */
    public function deleteProduct(Product $product): bool
    {
        // Delete main image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Delete gallery images
        if (is_array($product->gallery)) {
            foreach ($product->gallery as $galleryImage) {
                Storage::disk('public')->delete($galleryImage);
            }
        }

        $product->delete();

        $this->clearCache();

        return true;
    }

    /**
     * Update stock for a product
     */
    public function updateStock(Product $product, int $quantity, bool $decrement = true): void
    {
        if ($decrement) {
            $newStock = max(0, $product->stock - $quantity);
        } else {
            $newStock = $product->stock + $quantity;
        }

        $product->update([
            'stock' => $newStock,
            'in_stock' => $newStock > 0
        ]);
    }

    /**
     * Check if product has sufficient stock
     */
    public function hasStock(Product $product, int $quantity): bool
    {
        return $product->stock >= $quantity;
    }

    /**
     * Generate unique slug
     */
    private function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        $query = Product::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;

            $query = Product::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    /**
     * Apply filters to query
     */
    private function applyFilters($query, Request $request): void
    {
        // Category filter
        if ($request->filled('types')) {
            $types = array_filter((array) $request->input('types'));
            if (!empty($types)) {
                $query->whereIn('category', $types);
            }
        } elseif ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        // Availability filter
        if ($request->filled('availability')) {
            if ($request->availability === 'in') {
                $query->where('in_stock', true);
            } elseif ($request->availability === 'out') {
                $query->where('in_stock', false);
            }
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->max_price);
        }

        // Search filter
        if ($request->filled('search')) {
            $this->applySearch($query, $request->input('search'));
        }
    }

    /**
     * Apply search with Arabic normalization
     */
    private function applySearch($query, string $searchTerm): void
    {
        $tokens = preg_split('/\s+/', trim($searchTerm)) ?: [];
        $variants = [];

        foreach ($tokens as $t) {
            $t = trim($t);
            if ($t === '')
                continue;
            $variants[] = $t;
            $variants[] = mb_strtolower($t, 'UTF-8');
            $variants[] = $this->normalizeArabic($t);
        }

        $variants = array_values(array_unique(array_filter($variants)));

        $query->where(function ($q) use ($variants) {
            foreach ($variants as $v) {
                $like = '%' . $v . '%';
                $q->orWhere('title', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('slug', 'like', $like)
                    ->orWhere('category', 'like', $like);
            }
        });

        // Relevance ordering
        $relevanceSelects = [];
        $bindings = [];
        foreach ($variants as $v) {
            $relevanceSelects[] = "(CASE WHEN title LIKE ? THEN 3 ELSE 0 END)";
            $bindings[] = '%' . $v . '%';
            $relevanceSelects[] = "(CASE WHEN description LIKE ? THEN 1 ELSE 0 END)";
            $bindings[] = '%' . $v . '%';
        }

        if (!empty($relevanceSelects)) {
            $relevanceExpr = implode(' + ', $relevanceSelects) . ' AS relevance';
            $query->select('*')->selectRaw($relevanceExpr, $bindings)->orderByDesc('relevance');
        }
    }

    /**
     * Apply sorting
     */
    private function applySorting($query, Request $request): void
    {
        $sort = $request->input('sort', 'best');

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                if (!$request->filled('search')) {
                    $query->orderBy('created_at', 'desc');
                }
        }
    }

    /**
     * Normalize Arabic text for search
     */
    private function normalizeArabic(string $text): string
    {
        $map = [
            'أ' => 'ا',
            'إ' => 'ا',
            'آ' => 'ا',
            'ى' => 'ي',
            'ئ' => 'ي',
            'ؤ' => 'و',
            'ة' => 'ه',
            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
        ];
        $text = strtr($text, $map);

        // Remove diacritics
        $diacritics = [
            "\u{064B}",
            "\u{064C}",
            "\u{064D}",
            "\u{064E}",
            "\u{064F}",
            "\u{0650}",
            "\u{0651}",
            "\u{0652}",
            "\u{0670}"
        ];
        $text = str_replace($diacritics, '', $text);

        return mb_strtolower($text, 'UTF-8');
    }

    /**
     * Clear product-related caches
     */
    public function clearCache(): void
    {
        Cache::forget('product_categories');
        Cache::forget('product_categories_counts');

        // Clear latest products caches
        foreach ([4, 6, 8, 10, 12] as $limit) {
            Cache::forget("products_latest_{$limit}");
            Cache::forget("products_featured_{$limit}");
        }
    }
}
