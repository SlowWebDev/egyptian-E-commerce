<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CartService;
use App\Models\Product;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function summary(Request $request)
    {
        $cart = $this->cartService->getCart($request);
        $total = 0;
        $count = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] ?? 0) * ($item['qty'] ?? 1);
            $count += ($item['qty'] ?? 1);
        }
        return response()->json([
            'items' => array_values($cart),
            'count' => $count,
            'total' => $total,
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string',
            'qty' => 'nullable|integer|min:1|max:10'
        ]);
        $slug = $validated['slug'];
        $qty = $validated['qty'] ?? 1;

        // Use row locking to prevent race conditions
        \DB::beginTransaction();
        try {
            $product = Product::where('slug', $slug)->lockForUpdate()->first();
            if (!$product) {
                \DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Product not found'], 404);
            }

            $unitPrice = (int) ($product->final_price ?? $product->price ?? 0);

            $cart = $this->cartService->getCart($request);
            $currentQty = isset($cart[$slug]) ? $cart[$slug]['qty'] : 0;
            $requestedTotal = $currentQty + $qty;

            if ($product->stock < $requestedTotal) {
                \DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Not enough stock available. Max: ' . $product->stock], 400);
            }

            if (isset($cart[$slug])) {
                $cart[$slug]['qty'] = min(10, ($cart[$slug]['qty'] ?? 1) + $qty);
            } else {
                $cart[$slug] = [
                    'slug' => $slug,
                    'title' => $product->title,
                    'price' => $unitPrice,
                    'image' => $product->image,
                    'qty' => $qty,
                ];
            }
            $this->cartService->updateCart($request, $cart);
            
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'An error occurred. Please try again.'], 500);
        }
        
        return $this->summary($request);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string',
            'qty' => 'required|integer|min:1|max:10'
        ]);
        $cart = $this->cartService->getCart($request);
        if (!isset($cart[$validated['slug']])) {
            return response()->json(['success' => false, 'message' => 'Item not in cart'], 404);
        }

        // Use row locking to check stock atomically
        \DB::beginTransaction();
        try {
            $product = Product::where('slug', $validated['slug'])->lockForUpdate()->first();
            if ($product && $product->stock < $validated['qty']) {
                \DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Not enough stock available. Max: ' . $product->stock], 400);
            }
            $cart[$validated['slug']]['qty'] = $validated['qty'];
            $this->cartService->updateCart($request, $cart);
            
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'An error occurred. Please try again.'], 500);
        }
        
        return $this->summary($request);
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string',
        ]);
        $cart = $this->cartService->getCart($request);
        unset($cart[$validated['slug']]);
        $this->cartService->updateCart($request, $cart);
        return $this->summary($request);
    }

    public function clear(Request $request)
    {
        $this->cartService->clearCart($request);
        return $this->summary($request);
    }
}
