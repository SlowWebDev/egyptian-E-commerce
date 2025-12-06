<?php

namespace App\Services;

use Illuminate\Http\Request;

class CartService
{
    /**
     * Retrieve cart from session or cookie
     */
    public function getCart(Request $request): array
    {
        // Try session first
        $cart = $request->session()->get('cart');
        if (is_array($cart) && !empty($cart)) {
            return $cart;
        }

        // Fallback to cookie
        $cookie = (string) $request->cookie('cart_data', '');
        if ($cookie !== '') {
            try {
                $data = json_decode($cookie, true, 512, JSON_THROW_ON_ERROR);
                if (is_array($data) && !empty($data)) {
                    return $data;
                }
            } catch (\Throwable $e) {
            }
        }
        return [];
    }

    /**
     * Update cart in session and cookie
     */
    public function updateCart(Request $request, array $cart): void
    {
        // Persist to session
        $request->session()->put('cart', $cart);
        
        // Persist to cookie for 30 days
        cookie()->queue(cookie('cart_data', json_encode($cart), 60 * 24 * 30, null, null, false, false));
    }

    /**
     * Clear cart from session and cookie
     */
    public function clearCart(Request $request): void
    {
        $request->session()->forget('cart');
        cookie()->queue(cookie('cart_data', json_encode([]), 60 * 24 * 30, null, null, false, false));
    }
}
