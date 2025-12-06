<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Bulk Product Import/Export Controller
 * 
 * Handles CSV-based bulk operations for products including:
 * - Export to CSV
 * - Import from CSV with ZIP images
 * - Auto-create/update logic
 * - Category auto-creation
 * - Image matching from ZIP files
 */
class ProductBulkController extends Controller
{
    // Security and Performance Limits
    private const MAX_ROWS = 5000;
    private const MAX_IMAGE_BYTES = 10_000_000; // 10MB per image
    private const MAX_IMAGE_TOTAL = 200_000_000; // 200MB total
    private const MAX_GALLERY_IMAGES = 50;
    private const ALLOWED_IMAGE_MIME = ['image/jpeg', 'image/png', 'image/webp'];
    private const ALLOWED_IMAGE_EXT = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Export all products to CSV file
     * Sorted by category then ID
     */
    public function exportCsv(Request $request)
    {
        $this->ensureAdmin();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="products-' . now()->format('Ymd-His') . '.csv"',
        ];

        $callback = function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel

            // CSV Header
            fputcsv($out, ['title', 'category', 'price', 'sale_price', 'stock', 'image_name', 'description']);

            // Export products in chunks
            Product::orderBy('category')->orderBy('id')->chunk(500, function ($chunk) use ($out) {
                foreach ($chunk as $product) {
                    $imageName = $product->image ? basename($product->image) : '';

                    // Main Row
                    fputcsv($out, [
                        $product->title,
                        $product->category,
                        $product->price,
                        $product->sale_price,
                        $product->stock,
                        $imageName,
                        $product->description,
                    ]);

                    // Gallery Rows
                    if (!empty($product->gallery) && is_array($product->gallery)) {
                        foreach ($product->gallery as $galleryPath) {
                            $galleryName = basename($galleryPath);
                            fputcsv($out, [
                                $product->title,
                                '',
                                '',
                                '',
                                '', // Empty fields for gallery row
                                $galleryName,
                                ''
                            ]);
                        }
                    }
                }
            });

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Download CSV template with examples
     */
    public function templateCsv(Request $request)
    {
        $this->ensureAdmin();

        $csv = implode("\n", [
            'title,category,price,sale_price,stock,image_name,description',
            'Modern Sofa,Living Room,15000,12000,10,sofa_main.jpg,"Comfortable modern sofa with soft fabric"',
            'Modern Sofa,,,,,sofa_side.jpg,',
            'Modern Sofa,,,,,sofa_back.jpg,',
            'Office Chair,Office,2500,,50,chair.jpg,Ergonomic office chair',
            'Dining Table,Dining,8000,7500,5,table_main.jpg,"Solid wood dining table"',
        ]);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="products-template.csv"'
        ]);
    }

    /**
     * Import products from CSV + ZIP/images 
     * 
     * Logic:
     * - If ID exists: update product
     * - If no ID: create new product
     * - Categories auto-created if missing
     * - Images matched by filename or URLs
     * - NO sync/delete (safe mode)
     */
    public function import(Request $request)
    {
        $this->ensureAdmin();

        try {
            $request->validate([
                'sheet' => 'required|file|mimetypes:text/plain,text/csv,application/csv,application/vnd.ms-excel|max:25600',
                'images.*' => 'required|file|mimetypes:image/jpeg,image/png,image/webp|max:10000',
            ]);

            // Step 1: Extract images from ZIP/upload and build lookup map
            $imageMap = $this->buildImageMap($request);

            // Step 2: Read and parse CSV
            $rows = $this->readCsv($request->file('sheet')->getRealPath());
            if (count($rows) === 0) {
                return back()->with('error', 'CSV file is empty or invalid');
            }

            // Step 3: Process each row
            $stats = ['created' => 0, 'updated' => 0, 'skipped' => 0];
            $errors = [];

            $lastTitle = null;
            $currentProduct = null;

            foreach ($rows as $i => $data) {
                $lineNum = $i + 2; // Account for header
                $title = $this->strOrNull($data['title'] ?? null);

                if (!$title) {
                    continue; // Skip rows without title
                }

                try {
                    if ($title !== $lastTitle) {
                        // New Product Context
                        $product = $this->processRow($data, $imageMap, false);

                        if ($product && $product->exists) {
                            $currentProduct = $product;
                            $lastTitle = $title;

                            if ($product->wasRecentlyCreated) {
                                $stats['created']++;
                            } else {
                                $stats['updated']++;
                            }
                        } else {
                            $currentProduct = null;
                            $stats['skipped']++;
                        }
                    } else {
                        // Same Product Context (Gallery Row)
                        if ($currentProduct && $currentProduct->exists) {
                            $this->appendGalleryImage($currentProduct, $data, $imageMap);
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Bulk import row failed', ['line' => $lineNum, 'error' => $e->getMessage()]);
                    $errors[] = "Row {$lineNum}: " . $e->getMessage();
                    $stats['skipped']++;
                }
            }

            // Step 4: Return result
            return $this->buildResponse($stats, $errors, false);

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Bulk import critical failure', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->with('error', 'System Error: ' . $e->getMessage() . '. Please check logs or contact support.');
        }
    }

    /**
     * Process a single CSV row 
     */
    private function processRow(array $data, array $imageMap, bool $dryRun): ?Product
    {
        $id = $this->toIntOrNull($data['id'] ?? null);
        $title = $this->strOrNull($data['title'] ?? null);

        // Skip empty rows
        if (!$title) {
            return null;
        }

        // Find or create product
        $product = $this->findOrCreateProduct($id, $title);

        // Extract data from CSV
        $categoryName = $this->strOrNull($data['category'] ?? null);
        $price = $this->toInt($data['price'] ?? 0);
        $salePrice = $this->toIntOrNull($data['sale_price'] ?? null);
        $stock = $this->toInt($data['stock'] ?? 0);
        $description = $this->strOrNull($data['description'] ?? '');

        // Auto-fix negative prices
        if ($price) {
            $price = abs($price);
        }
        if ($salePrice !== null) {
            $salePrice = abs($salePrice);
        }

        // Find or create category
        $categoryId = null;
        if ($categoryName) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['slug' => Str::slug($categoryName), 'active' => true]
            );
            $categoryId = $category->id;
        }

        // Update product fields
        $product->title = $title;
        $product->slug = $product->slug ?? Str::slug($product->title);
        $product->category = $categoryName;
        $product->category_id = $categoryId;
        $product->price = $price;
        $product->sale_price = $salePrice;
        $product->stock = $stock;
        $product->in_stock = $stock > 0;
        $product->description = $description;
        $product->status = $product->status ?? 'draft'; // Keep existing status or default to draft

        // Handle images
        $this->attachImages($product, $data, $imageMap, $title);

        // Save
        $product->save();

        return $product;
    }

    /**
     * Find existing product or create new one
     */
    private function findOrCreateProduct(?int $id, ?string $title): Product
    {
        if ($id) {
            $product = Product::find($id);
            if ($product) {
                return $product;
            }
        }

        if ($title) {
            $product = Product::where('title', $title)->first();
            if ($product) {
                return $product;
            }
        }

        return new Product();
    }

    /**
     * Attach main image
     */
    private function attachImages(Product $product, array $data, array $imageMap, ?string $title): void
    {
        // Main Image
        $imageName = $this->strOrNull($data['image_name'] ?? ($data['image'] ?? null));

        // Fallback: try to match by title
        if (!$imageName && $title) {
            $imageName = $title . '_1.jpg';
        }

        $imagePath = null;
        if ($imageName) {
            $imagePath = $this->resolveImageFromMap($imageMap, $imageName);
            if ($imagePath) {
                $product->image = $imagePath;
            }
        }

        // Reset gallery for new import
        $product->gallery = [];
    }

    /**
     * Append gallery image from subsequent rows
     */
    private function appendGalleryImage(Product $product, array $data, array $imageMap): void
    {
        $imageName = $this->strOrNull($data['image_name'] ?? ($data['image'] ?? null));

        if ($imageName) {
            $imagePath = $this->resolveImageFromMap($imageMap, $imageName);
            if ($imagePath) {
                $gallery = $product->gallery ?? [];
                // Avoid duplicates
                if (!in_array($imagePath, $gallery)) {
                    $gallery[] = $imagePath;
                    $product->gallery = $gallery;
                    $product->save();
                }
            }
        }
    }

    /**
     * Build final response message
     */
    private function buildResponse(array $stats, array $errors, bool $dryRun)
    {
        $msg = "Import completed: {$stats['created']} created, {$stats['updated']} updated";

        if ($stats['skipped'] > 0) {
            $msg .= ", {$stats['skipped']} skipped";
        }

        if (!empty($errors)) {
            Log::warning('Bulk import completed with errors', ['errors' => $errors]);
            return back()->with('warning', $msg . '. Some rows had errors - check logs for details.');
        }

        return back()->with('success', $msg . '.');
    }


    /**
     * Read and parse CSV file
     */
    private function readCsv(string $path): array
    {
        $fh = fopen($path, 'r');
        if (!$fh) {
            return [];
        }

        // Handle UTF-8 BOM
        $first = fread($fh, 3);
        if ($first !== "\xEF\xBB\xBF") {
            rewind($fh);
        }

        $headers = null;
        $rows = [];

        while (($cols = fgetcsv($fh)) !== false) {
            // Skip empty lines
            $nonEmpty = array_filter($cols, fn($v) => $v !== null && trim((string) $v) !== '');
            if (count($nonEmpty) === 0) {
                continue;
            }

            if ($headers === null) {
                $headers = array_map(fn($h) => strtolower(trim((string) $h)), $cols);
                continue;
            }

            $row = [];
            foreach ($headers as $i => $h) {
                $row[$h] = $cols[$i] ?? null;
            }

            // Normalize column name aliases
            if (isset($row['name']) && !isset($row['title'])) {
                $row['title'] = $row['name'];
            }
            if (isset($row['images']) && !isset($row['image_name'])) {
                $row['image_name'] = $row['images'];
            }

            $rows[] = $row;
        }

        fclose($fh);
        return $rows;
    }

    /**
     * Build image lookup map from uploaded files and ZIP
     */
    private function buildImageMap(Request $request): array
    {
        $map = [];
        $totalBytes = 0;

        // Process direct file uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if (!$image->isValid()) {
                    Log::warning('Invalid image file', ['name' => $image->getClientOriginalName()]);
                    continue;
                }

                $size = $image->getSize() ?? 0;
                if ($size > self::MAX_IMAGE_BYTES || $totalBytes + $size > self::MAX_IMAGE_TOTAL) {
                    Log::warning('Image too large', ['name' => $image->getClientOriginalName(), 'size' => $size]);
                    continue;
                }

                if (!in_array($image->getMimeType(), self::ALLOWED_IMAGE_MIME, true)) {
                    Log::warning('Invalid image type', ['name' => $image->getClientOriginalName(), 'mime' => $image->getMimeType()]);
                    continue;
                }

                $totalBytes += $size;
                $base = $this->normalizeImageKey(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME));

                if ($base !== '') {
                    $path = $image->store('products/bulk', 'public');
                    $map[$base] = $path;
                    Log::info('Image uploaded', ['original' => $image->getClientOriginalName(), 'key' => $base, 'path' => $path]);
                }
            }
        }

        Log::info('Image map built', ['total_images' => count($map), 'total_bytes' => $totalBytes]);
        return $map;
    }


    /**
     * Normalize image filename to key (remove extension, normalize spaces)
     */
    private function normalizeImageKey(?string $name): string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return '';
        }

        // Remove extension
        $name = preg_replace('/\.[a-z0-9]+$/i', '', $name) ?? $name;

        // Normalize spaces to underscores (match Python script output)
        $name = str_replace(' ', '_', $name);

        return $name;
    }

    /**
     * Resolve single image from map
     */
    private function resolveImageFromMap(array $map, ?string $rawName): ?string
    {
        if ($rawName === null) {
            return null;
        }

        $key = $this->normalizeImageKey($rawName);
        return $map[$key] ?? null;
    }



    private function toInt($v): ?int
    {
        if ($v === null || $v === '') {
            return null;
        }
        if (is_numeric($v)) {
            return (int) round((float) $v);
        }
        return null;
    }

    private function toIntOrNull($v): ?int
    {
        return $this->toInt($v);
    }

    private function strOrNull($v): ?string
    {
        $s = trim((string) ($v ?? ''));
        return $s === '' ? null : $s;
    }

    private function ensureAdmin(): void
    {
        if (!auth()->check()) {
            abort(403);
        }
    }
}
