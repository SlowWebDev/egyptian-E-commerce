<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    protected CartService $cartService;
    protected OrderService $orderService;

    public function __construct(CartService $cartService, OrderService $orderService)
    {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
    }

    public function checkoutForm(Request $request)
    {
        return view('pages.checkout');
    }

    public function checkout(\App\Http\Requests\StoreOrderRequest $request)
    {
        $validated = $request->validated();

        // Get cart
        $cart = $this->cartService->getCart($request);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'سلة التسوق فارغة.');
        }

        // Customer identification
        $customerCode = $request->cookie('customer_code');
        $fingerprint = $this->orderService->getCustomerFingerprint($customerCode);

        // Ensure cookie is set if new
        if (!$customerCode) {
            cookie()->queue(cookie('customer_code', $fingerprint, 60 * 24 * 180, null, null, false, false));
        }

        // Cooldown check
        if (!$this->orderService->canPlaceOrder($fingerprint)) {
            $mins = (int) env('ORDER_COOLDOWN_MINUTES', 5);
            return back()->with('error', "لقد قمت بإرسال طلب مؤخراً. من فضلك حاول مرة أخرى بعد {$mins} دقيقة.");
        }

        try {
            $this->orderService->createFromCart(
                $validated,
                $cart,
                $fingerprint,
                $request->ip()
            );

            $this->cartService->clearCart($request);
            $this->orderService->blockCustomer($fingerprint);

            return redirect()->route('products.index')
                ->with('success', 'تم إرسال طلبك بنجاح، وسنتواصل معك خلال 1–3 أيام عمل.');

        } catch (\Exception $e) {
            Log::error('Checkout failed: ' . $e->getMessage());
            return redirect()->route('products.index')
                ->with('error', $e->getMessage() ?: 'حدث خطأ أثناء معالجة طلبك. من فضلك حاول مرة أخرى.');
        }
    }

    public function store(\App\Http\Requests\StoreOrderRequest $request, string $slug)
    {
        $validated = $request->validated();

        // Customer identification
        $customerCode = $request->cookie('customer_code');
        $fingerprint = $this->orderService->getCustomerFingerprint($customerCode);

        // Ensure cookie is set if new
        if (!$customerCode) {
            cookie()->queue(cookie('customer_code', $fingerprint, 60 * 24 * 180, null, null, false, false));
        }

        // Cooldown check
        if (!$this->orderService->canPlaceOrder($fingerprint)) {
            $mins = (int) env('ORDER_COOLDOWN_MINUTES', 5);
            return redirect()->back()->with('error', "لقد قمت بإرسال طلب مؤخراً. من فضلك حاول مرة أخرى بعد {$mins} دقيقة.");
        }

        // Resolve product
        $product = Product::where('slug', $slug)->first();
        if (!$product) {
            return redirect()->back()->with('error', 'المنتج غير موجود.');
        }

        try {
            $this->orderService->createSingleProduct(
                $validated,
                $product,
                (int) $validated['quantity'],
                $fingerprint,
                $request->ip()
            );

            $this->orderService->blockCustomer($fingerprint);

            return redirect()->route('products.index')
                ->with('success', 'تم إرسال طلبك بنجاح، وسنتواصل معك خلال 1–3 أيام عمل.');

        } catch (\Exception $e) {
            Log::error('Order failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', $e->getMessage() ?: 'حدث خطأ أثناء معالجة طلبك. من فضلك حاول مرة أخرى.');
        }
    }
}
