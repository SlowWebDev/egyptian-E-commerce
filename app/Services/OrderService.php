<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    protected ProductService $productService;
    protected CartService $cartService;

    public function __construct(ProductService $productService, CartService $cartService)
    {
        $this->productService = $productService;
        $this->cartService = $cartService;
    }

    /**
     * Create order from cart checkout
     */
    public function createFromCart(array $customerData, array $cart, string $fingerprint, string $ip): Order
    {
        $items = $this->prepareCartItems($cart);
        
        if (empty($items)) {
            throw new \Exception('Cart is empty or products are not available.');
        }

        return DB::transaction(function () use ($customerData, $items, $fingerprint, $ip) {
            // Check stock availability
            $this->validateStock($items);

            // Calculate total
            $grandTotal = $this->calculateTotal($items);

            // Create order
            $order = Order::create([
                'product_id' => null,
                'product_slug' => $items[0]['product_slug'],
                'product_title' => $items[0]['title'],
                'first_name' => $customerData['first_name'],
                'last_name' => $customerData['last_name'],
                'email' => $customerData['email'],
                'phone' => $customerData['phone'],
                'quantity' => array_sum(array_column($items, 'qty')),
                'governorate' => $customerData['governorate'] ?? null,
                'address' => $customerData['address'],
                'total' => $grandTotal,
                'message' => $customerData['message'] ?? 'Cart checkout',
                'source_ip' => $ip,
                'fingerprint' => $fingerprint,
                'status' => 'new',
            ]);

            // Create order items and decrement stock
            $this->createOrderItems($order, $items);

            return $order;
        });
    }

    /**
     * Create order for single product
     */
    public function createSingleProduct(array $customerData, Product $product, int $quantity, string $fingerprint, string $ip): Order
    {
        return DB::transaction(function () use ($customerData, $product, $quantity, $fingerprint, $ip) {
            // Check stock
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->first();
            
            if (!$lockedProduct || $lockedProduct->stock < $quantity) {
                throw new \Exception('Product is not available or insufficient stock.');
            }

            $unitPrice = $lockedProduct->final_price ?? $lockedProduct->price ?? 0;
            $total = $unitPrice * $quantity;

            // Create order
            $order = Order::create([
                'product_id' => $lockedProduct->id,
                'product_slug' => $lockedProduct->slug,
                'product_title' => $lockedProduct->title,
                'first_name' => $customerData['first_name'],
                'last_name' => $customerData['last_name'],
                'email' => $customerData['email'],
                'phone' => $customerData['phone'],
                'quantity' => $quantity,
                'governorate' => $customerData['governorate'] ?? null,
                'address' => $customerData['address'],
                'total' => $total,
                'message' => $customerData['message'] ?? '',
                'source_ip' => $ip,
                'fingerprint' => $fingerprint,
                'status' => 'new',
            ]);

            // Create order item
            DB::table('order_items')->insert([
                'order_id' => $order->id,
                'product_slug' => $lockedProduct->slug,
                'title' => $lockedProduct->title,
                'price' => $unitPrice,
                'qty' => $quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Decrement stock
            $this->productService->updateStock($lockedProduct, $quantity, true);

            return $order;
        });
    }

    /**
     * Update order status
     */
    public function updateStatus(Order $order, string $status): Order
    {
        return DB::transaction(function () use ($order, $status) {
            $oldStatus = $order->status;
            $order->update(['status' => $status]);

            // Restore stock if canceled from non-canceled status
            if ($status === 'canceled' && $oldStatus !== 'canceled') {
                $this->restoreStock($order);
            }

            return $order;
        });
    }

    /**
     * Accept order (move to processing)
     */
    public function accept(Order $order): Order
    {
        return $this->updateStatus($order, 'processing');
    }

    /**
     * Reject order (cancel and restore stock)
     */
    public function reject(Order $order): Order
    {
        return $this->updateStatus($order, 'canceled');
    }

    /**
     * Mark order as delivered
     */
    public function markDelivered(Order $order): Order
    {
        return $this->updateStatus($order, 'delivered');
    }

    /**
     * Delete order and its items
     */
    public function delete(Order $order): bool
    {
        return DB::transaction(function () use ($order) {
            DB::table('order_items')->where('order_id', $order->id)->delete();
            return $order->delete();
        });
    }

    /**
     * Check if customer can place order (cooldown check)
     */
    public function canPlaceOrder(string $fingerprint): bool
    {
        $cacheKey = 'order_block_' . hash('sha256', $fingerprint);
        return !cache()->has($cacheKey);
    }

    /**
     * Block customer from placing orders for cooldown period
     */
    public function blockCustomer(string $fingerprint): void
    {
        $cacheKey = 'order_block_' . hash('sha256', $fingerprint);
        $minutes = (int) env('ORDER_COOLDOWN_MINUTES', 5);
        cache()->put($cacheKey, true, now()->addMinutes($minutes));
    }

    /**
     * Get or create customer fingerprint
     */
    public function getCustomerFingerprint(?string $existingCode): string
    {
        return $existingCode ?? (string) Str::uuid();
    }

    /**
     * Prepare cart items for order
     */
    private function prepareCartItems(array $cart): array
    {
        $items = [];
        
        foreach ($cart as $item) {
            $product = Product::where('slug', $item['slug'] ?? '')->first();
            
            if (!$product) {
                continue;
            }

            $items[] = [
                'product_slug' => $product->slug,
                'title' => $product->title,
                'price' => (int) ($product->final_price ?? $product->price ?? 0),
                'qty' => (int) ($item['qty'] ?? 1),
            ];
        }

        return $items;
    }

    /**
     * Validate stock for all items
     */
    private function validateStock(array $items): void
    {
        foreach ($items as $item) {
            $product = Product::where('slug', $item['product_slug'])->lockForUpdate()->first();
            
            if (!$product || $product->stock < $item['qty']) {
                throw new \Exception("Product \"{$item['title']}\" is not available or insufficient stock.");
            }
        }
    }

    /**
     * Calculate total for items
     */
    private function calculateTotal(array $items): int
    {
        return array_reduce($items, function ($carry, $item) {
            return $carry + ($item['price'] * $item['qty']);
        }, 0);
    }

    /**
     * Create order items and decrement stock
     */
    private function createOrderItems(Order $order, array $items): void
    {
        foreach ($items as $item) {
            DB::table('order_items')->insert([
                'order_id' => $order->id,
                'product_slug' => $item['product_slug'],
                'title' => $item['title'],
                'price' => $item['price'],
                'qty' => $item['qty'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Decrement stock atomically
            $product = Product::where('slug', $item['product_slug'])->lockForUpdate()->first();
            if ($product) {
                $this->productService->updateStock($product, $item['qty'], true);
            }
        }
    }

    /**
     * Restore stock when order is canceled
     */
    private function restoreStock(Order $order): void
    {
        $items = DB::table('order_items')->where('order_id', $order->id)->get();

        foreach ($items as $item) {
            $product = Product::where('slug', $item->product_slug)->first();
            if ($product) {
                $this->productService->updateStock($product, $item->qty, false);
            }
        }
    }
}
