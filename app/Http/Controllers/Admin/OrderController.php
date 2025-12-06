<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\ArchivedOrder;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    public function index(Request $request)
    {
        // Show only new orders by default
        $query = Order::where('status', 'new');

        $this->applySearch($query, $request);

        $orders = $query->latest()->paginate(15)->withQueryString();
        $countsByStatus = Order::select('status', DB::raw('COUNT(*) as cnt'))
            ->groupBy('status')->pluck('cnt', 'status');

        return view('admin.orders.index', compact('orders','countsByStatus'));
    }

    /**
     * Show new orders
     */
    public function newOrders(Request $request)
    {
        $query = Order::where('status', 'new');

        $this->applySearch($query, $request);

        $orders = $query->latest()->paginate(15)->withQueryString();
        $total = Order::where('status', 'new')->count();

        return view('admin.orders.new', compact('orders', 'total'));
    }

    /**
     * Show processing orders
     */
    public function processingOrders(Request $request)
    {
        $query = Order::where('status', 'processing');

        $this->applySearch($query, $request);

        $orders = $query->latest()->paginate(15)->withQueryString();
        $total = Order::where('status', 'processing')->count();

        return view('admin.orders.processing', compact('orders', 'total'));
    }

    /**
     * Show delivered orders
     */
    public function deliveredOrders(Request $request)
    {
        $query = Order::where('status', 'delivered');

        $this->applySearch($query, $request);

        $orders = $query->latest()->paginate(15)->withQueryString();
        $total = Order::where('status', 'delivered')->count();

        return view('admin.orders.delivered', compact('orders', 'total'));
    }

    /**
     * Show canceled orders
     */
    public function canceledOrders(Request $request)
    {
        $query = Order::where('status', 'canceled');

        $this->applySearch($query, $request);

        $orders = $query->latest()->paginate(15)->withQueryString();
        $total = Order::where('status', 'canceled')->count();

        return view('admin.orders.canceled', compact('orders', 'total'));
    }

    /**
     * Show archived orders
     */
    public function archivedOrders(Request $request)
    {
        $query = ArchivedOrder::query();

        $this->applySearch($query, $request);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $orders = $query->latest('archived_at')->paginate(15)->withQueryString();
        $total = ArchivedOrder::count();

        return view('admin.orders.archived', compact('orders', 'total'));
    }

    public function show(Order $order)
    {
        $items = DB::table('order_items')->where('order_id', $order->id)->get();
        return view('admin.orders.show', compact('order','items'));
    }

    /**
     * Accept order (move to processing)
     */
    public function accept(Order $order)
    {
        DB::beginTransaction();
        try {
            $order->update(['status' => 'processing']);
            DB::commit();
            return back()->with('success', 'Order accepted and moved to processing.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to accept order: ' . $e->getMessage());
        }
    }

    /**
     * Reject order (cancel and restore stock)
     */
    public function reject(Order $order)
    {
        DB::beginTransaction();
        try {
            // Observer will handle stock restoration automatically
            $order->update(['status' => 'canceled']);
            DB::commit();
            return back()->with('success', 'Order rejected and stock restored.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to reject order: ' . $e->getMessage());
        }
    }

    /**
     * Mark order as delivered
     */
    public function markDelivered(Order $order)
    {
        $order->update(['status' => 'delivered']);
        return back()->with('success', 'Order marked as delivered.');
    }

    /**
     * Send order details to WhatsApp
     */
    public function sendWhatsApp(Request $request, Order $order)
    {
        $validated = $request->validate([
            'phone_number' => 'required|string|max:20',
        ]);

        $result = $this->whatsappService->sendOrderNotification(
            $order,
            $validated['phone_number']
        );

        if ($result['success']) {
            return back()->with('success', 'Order details sent to WhatsApp successfully.');
        }

        return back()->with('error', $result['message']);
    }

    /**
     * Get WhatsApp link for manual sending
     */
    public function getWhatsAppLink(Request $request, Order $order)
    {
        $phoneNumber = $request->get('phone_number', env('WHATSAPP_DEFAULT_NUMBER', ''));
        $link = $this->whatsappService->generateWhatsAppLink($order, $phoneNumber);
        
        return response()->json([
            'success' => true,
            'link' => $link
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,processing,delivered,canceled',
        ]);
        
        DB::beginTransaction();
        try {
            $order->update(['status' => $validated['status']]);
            DB::commit();
            return back()->with('success', 'Order status updated.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update order: ' . $e->getMessage());
        }
    }

    public function destroy(Order $order)
    {
        DB::beginTransaction();
        try {
            DB::table('order_items')->where('order_id', $order->id)->delete();
            $order->delete();
            DB::commit();
            return redirect()->route('admin.orders.index')->with('success', 'Order deleted.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete order: ' . $e->getMessage());
        }
    }
    private function applySearch($query, Request $request)
    {
        if ($s = trim((string) $request->get('search', ''))) {
            $query->where(function($q) use ($s) {
                $like = "%{$s}%";
                $q->where('first_name', 'like', $like)
                  ->orWhere('last_name', 'like', $like)
                  ->orWhere('email', 'like', $like)
                  ->orWhere('phone', 'like', $like)
                  ->orWhere('product_title', 'like', $like)
                  ->orWhere('product_slug', 'like', $like);
            });
        }
    }
}
