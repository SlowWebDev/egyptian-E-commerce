<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderObserver
{
    /**
     * Handle the Order "updating" event.
     */
    public function updating(Order $order): void
    {
        // Check if status is changing to canceled
        if ($order->isDirty('status') && $order->status === 'canceled') {
            $originalStatus = $order->getOriginal('status');
            
            // Only restore stock if order was not previously canceled
            if ($originalStatus !== 'canceled') {
                $this->restoreStock($order);
            }
        }
    }

    /**
     * Restore stock for canceled orders
     */
    private function restoreStock(Order $order): void
    {
        DB::beginTransaction();
        try {
            // Get order items
            $items = DB::table('order_items')->where('order_id', $order->id)->get();
            
            foreach ($items as $item) {
                $product = Product::where('slug', $item->product_slug)->lockForUpdate()->first();
                
                if ($product) {
                    $newStock = $product->stock + $item->qty;
                    $product->update([
                        'stock' => $newStock,
                        'in_stock' => $newStock > 0
                    ]);
                }
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Failed to restore stock for order {$order->id}: {$e->getMessage()}");
        }
    }
}
