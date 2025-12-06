<div id="cart-overlay" class="fixed inset-0 bg-black/50 opacity-0 invisible transition-opacity duration-300 z-[90]">
</div>
<aside id="cart-drawer"
  class="fixed top-0 right-0 h-full w-[360px] max-w-[92vw] bg-white shadow-2xl translate-x-full transition-transform duration-300 z-[95] flex flex-col">
  <div class="p-4 border-b flex items-center justify-between">
    <div class="flex items-center gap-2">
      <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m5-9v9m4-9v9m4-9l2 9" />
      </svg>
      <h3 class="font-semibold">سلتك</h3>
      <span id="cart-count-badge" class="text-xs bg-amber-500 text-white px-2 py-0.5 rounded-full ml-2">0</span>
    </div>
    <button id="cart-close" aria-label="إغلاق السلة" class="p-2 rounded hover:bg-gray-100">
      <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
  <div id="cart-items" class="p-4 overflow-y-auto flex-1 space-y-3">
    <!-- Items injected by JS -->
  </div>
  <div class="p-4 border-t">
    <div class="flex items-center justify-between mb-3">
      <span class="text-gray-600">المجموع</span>
      <span id="cart-total" class="font-bold">EGP 0</span>
    </div>
    <div class="flex gap-2">
      <form id="cart-clear-form" class="flex-1" onsubmit="return false;">
        <button id="cart-clear" class="w-full h-11 rounded-lg border text-gray-700 hover:bg-gray-50">مسح</button>
      </form>
      <a href="{{ route('checkout.form') }}" id="cart-checkout"
        class="flex-1 inline-flex items-center justify-center h-11 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white font-semibold">الدفع</a>
    </div>
  </div>
</aside>