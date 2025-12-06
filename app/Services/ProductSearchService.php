<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ProductSearchService
{
    public function searchAndFilter(Request $request, int $perPage = 12)
    {
        $query = Product::query()->where('status', 'published');

        $this->applyTypeFilter($query, $request);
        $this->applyAvailabilityFilter($query, $request);
        $this->applyPriceFilter($query, $request);
        $this->applySearch($query, $request);
        $this->applySorting($query, $request);

        return $query->paginate($perPage)->withQueryString();
    }

    protected function applyTypeFilter(Builder $query, Request $request): void
    {
        if ($request->filled('types')) {
            $types = array_filter((array) $request->input('types'));
            if (!empty($types)) {
                $query->whereIn('category', $types);
            }
        } elseif ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }
    }

    protected function applyAvailabilityFilter(Builder $query, Request $request): void
    {
        if (Schema::hasColumn('products', 'in_stock') && $request->filled('availability')) {
            if ($request->availability === 'in') {
                $query->where('in_stock', true);
            } elseif ($request->availability === 'out') {
                $query->where('in_stock', false);
            }
        }
    }

    protected function applyPriceFilter(Builder $query, Request $request): void
    {
        if (Schema::hasColumn('products', 'price')) {
            if ($request->filled('min_price')) {
                $query->where('price', '>=', (int) $request->min_price);
            }
            if ($request->filled('max_price')) {
                $query->where('price', '<=', (int) $request->max_price);
            }
        }
    }

    protected function applySearch(Builder $query, Request $request): void
    {
        if (!$request->filled('search')) {
            return;
        }

        $raw = trim((string) $request->input('search', ''));
        $tokens = preg_split('/\s+/', $raw) ?: [];
        $variants = [];

        foreach ($tokens as $t) {
            $t = trim($t);
            if ($t === '')
                continue;
            $variants[] = $t;
            $variants[] = mb_strtolower($t, 'UTF-8');
            $variants[] = $this->normalizeArabic($t);
        }

        // Deduplicate variants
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

    protected function applySorting(Builder $query, Request $request): void
    {
        $sort = $request->input('sort', 'best');

        if ($sort === 'price_asc') {
            if (Schema::hasColumn('products', 'price')) {
                $query->orderBy('price', 'asc');
            } else {
                $query->orderBy('created_at', 'asc');
            }
        } elseif ($sort === 'price_desc') {
            if (Schema::hasColumn('products', 'price')) {
                $query->orderBy('price', 'desc');
            } else {
                $query->orderBy('created_at', 'desc');
            }
        } elseif ($sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } else {
            // 'best' – keep relevance if present, otherwise newest
            if (!$request->filled('search')) {
                $query->orderBy('created_at', 'desc');
            }
        }
    }

    public function normalizeArabic(string $text): string
    {
        // Normalize Arabic letters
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

        // Remove diacritics (tashkeel)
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

    public function getCategories()
    {
        return Product::select('category')->distinct()->pluck('category');
    }

    public function getCategoryCounts()
    {
        return Product::where('status', 'published')
            ->select('category')
            ->selectRaw('COUNT(*) as cnt')
            ->groupBy('category')
            ->pluck('cnt', 'category');
    }
}
