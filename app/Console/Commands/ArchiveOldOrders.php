<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\ArchivedOrder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ArchiveOldOrders extends Command
{
    protected $signature = 'orders:archive {--days=7 : Archive orders older than this many days}';

    protected $description = 'Archive orders older than specified days (default: 7 days)';

    public function handle()
    {
        $days = (int) $this->option('days');
        $cutoffDate = now()->subDays($days);

        $this->info("Archiving orders older than {$days} days (before {$cutoffDate->format('Y-m-d H:i:s')})...");

        DB::beginTransaction();
        try {
            // Get orders to archive (delivered or canceled only)
            $ordersToArchive = Order::whereIn('status', ['delivered', 'canceled'])
                ->where('created_at', '<', $cutoffDate)
                ->get();

            if ($ordersToArchive->isEmpty()) {
                $this->info('No orders to archive.');
                DB::commit();
                return 0;
            }

            $count = 0;
            foreach ($ordersToArchive as $order) {
                // Create archived order
                ArchivedOrder::create([
                    'original_order_id' => $order->id,
                    'product_id' => $order->product_id,
                    'product_slug' => $order->product_slug,
                    'product_title' => $order->product_title,
                    'first_name' => $order->first_name,
                    'last_name' => $order->last_name,
                    'email' => $order->email,
                    'phone' => $order->phone,
                    'quantity' => $order->quantity,
                    'governorate' => $order->governorate,
                    'address' => $order->address,
                    'total' => $order->total,
                    'message' => $order->message,
                    'source_ip' => $order->source_ip,
                    'fingerprint' => $order->fingerprint,
                    'status' => $order->status,
                    'order_created_at' => $order->created_at,
                    'archived_at' => now(),
                ]);

                // Delete associated order items
                DB::table('order_items')->where('order_id', $order->id)->delete();

                $order->delete();

                $count++;
            }

            DB::commit();
            $this->info("Successfully archived {$count} orders.");
            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Error archiving orders: {$e->getMessage()}");
            return 1;
        }
    }
}
