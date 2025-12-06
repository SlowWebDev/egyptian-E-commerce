@extends('layouts.app')

@section('title', 'الدفع - أكمل طلبك')
@section('description', 'أكمل طلب الأثاث الخاص بك مع دفع آمن')

@section('hide_chrome', 'true')
@section('content')
  <section class="py-6 sm:py-10 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-3 sm:px-6">
      <!-- Back Navigation -->
      <div class="flex items-center justify-between mb-6">
        <a href="{{ route('products.index') }}"
          class="inline-flex items-center gap-2 text-gray-600 hover:text-amber-600 text-sm transition-colors">
          <i class="fas fa-arrow-left"></i> متابعة التسوق
        </a>
        <div class="text-xs sm:text-sm text-gray-500 flex items-center gap-2">
          <i class="fas fa-shield-alt text-amber-500"></i> دفع آمن
        </div>
      </div>

      <!-- Empty Cart Message -->
      <div id="empty-cart-message" class="hidden">
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
          <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
          <h2 class="text-2xl font-bold text-gray-900 mb-2">سلتك فارغة</h2>
          <p class="text-gray-600 mb-6">أضف بعض الأثاث إلى سلتك لمتابعة التسوق</p>
          <a href="{{ route('products.index') }}"
            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white rounded-lg font-bold shadow-lg transition-all">
            <i class="fas fa-shopping-bag"></i> تصفح المنتجات
          </a>
        </div>
      </div>

      <!-- Checkout Grid -->
      <div id="checkout-content" class="grid grid-cols-12 gap-6">
        <!-- Cart Items Summary -->
        <div class="col-span-12 lg:col-span-7">
          <div class="bg-white rounded-2xl shadow-lg border border-amber-100 p-6">
            <h2 class="text-xl font-bold mb-5 flex items-center gap-2">
              <i class="fas fa-shopping-bag text-amber-500"></i>
              منتجاتك
            </h2>
            <div id="checkout-items" class="space-y-4 mb-6">
              <!-- Filled by JavaScript -->
            </div>
            <div class="border-t-2 border-gray-200 pt-4">
              <div class="flex items-center justify-between text-lg">
                <span class="font-semibold text-gray-700">المبلغ الإجمالي:</span>
                <span id="checkout-total"
                  class="text-2xl font-extrabold bg-gradient-to-r from-amber-600 to-yellow-500 bg-clip-text text-transparent">EGP
                  0</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Shipping Form -->
        <div class="col-span-12 lg:col-span-5">
          <div class="bg-white rounded-2xl shadow-lg border border-amber-100 p-6 lg:sticky lg:top-6">
            <h2 class="text-xl font-bold mb-5 flex items-center gap-2">
              <i class="fas fa-truck text-amber-500"></i>
              تفاصيل الشحن
            </h2>

            <form id="checkout-form" action="{{ route('checkout.submit') }}" method="POST" class="space-y-4 no-ajax">
              @csrf

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-2">الاسم الأول *</label>
                  <input type="text" name="first_name"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all"
                    required value="{{ old('first_name') }}">
                </div>
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-2">اسم العائلة *</label>
                  <input type="text" name="last_name"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all"
                    required value="{{ old('last_name') }}">
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-2">البريد الإلكتروني *</label>
                  <input type="email" name="email"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all"
                    required value="{{ old('email') }}">
                </div>
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-2">الهاتف *</label>
                  <input type="tel" name="phone"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all phone-input"
                    required value="{{ old('phone') }}">
                </div>
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">المحافظة *</label>
                <select name="governorate"
                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all bg-white"
                  required>
                  <option value="">اختر المحافظة</option>
                  @foreach(config('governorates.egypt') as $en => $ar)
                    <option value="{{ $en }}" {{ old('governorate') == $en ? 'selected' : '' }}>{{ $ar }} - {{ $en }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">عنوان التوصيل *</label>
                <textarea name="address" rows="3"
                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all resize-none"
                  placeholder="الشارع، المبنى، الطابق، الشقة، علامات مميزة..." required>{{ old('address') }}</textarea>
                <p class="text-xs text-gray-500 mt-1">يرجى تقديم عنوان مفصل لتوصيل دقيق</p>
              </div>

              <!-- Features -->
              <div class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-lg p-4 space-y-3 border border-amber-200">
                <div class="flex items-center gap-3 text-sm">
                  <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-truck text-white text-xs"></i>
                  </div>
                  <span class="font-semibold text-gray-700">الدفع عند الاستلام متاح</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                  <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exchange-alt text-white text-xs"></i>
                  </div>
                  <span class="font-semibold text-gray-700">إرجاع سهل خلال 7 أيام</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                  <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-shield-alt text-white text-xs"></i>
                  </div>
                  <span class="font-semibold text-gray-700">معالجة طلب آمنة</span>
                </div>
              </div>

              <button id="checkout-submit" type="submit"
                class="w-full py-4 bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-600 hover:to-green-600 text-white rounded-lg font-bold shadow-lg transition-all duration-300 hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
                disabled>
                <i class="fas fa-check-circle mr-2"></i> إتمام الطلب
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    (function () {
      const $ = (s) => document.querySelector(s);
      const emptyMessage = $('#empty-cart-message');
      const checkoutContent = $('#checkout-content');
      const checkoutItems = $('#checkout-items');
      const checkoutTotal = $('#checkout-total');
      const submitBtn = $('#checkout-submit');

      function fmt(n) { return 'EGP ' + new Intl.NumberFormat('en-EG').format(Math.round(n || 0)); }

      async function loadCart() {
        try {
          const res = await fetch('/cart/summary', { credentials: 'same-origin' });
          const data = await res.json();

          if (!data.items || data.items.length === 0) {
            emptyMessage.classList.remove('hidden');
            checkoutContent.classList.add('hidden');
            return;
          }

          emptyMessage.classList.add('hidden');
          checkoutContent.classList.remove('hidden');

          // Render items
          checkoutItems.innerHTML = data.items.map(item => {
            const img = item.image ? (window.location.origin + '/storage/' + item.image) : '';
            return `
                <div class="flex gap-4 items-center bg-gray-50 rounded-xl p-4 border border-gray-200">
                  <img src="${img}" 
                       alt="${item.title}" 
                       class="w-20 h-20 object-cover rounded-lg bg-white" 
                       onerror="this.src='https://placehold.co/80x80/1f2937/fbbf24?text=P'">
                  <div class="flex-1 min-w-0">
                    <div class="font-bold text-gray-900 truncate mb-1">${item.title}</div>
                    <div class="text-sm text-gray-600">
                      ${fmt(item.price)} × 
                      <span class="font-semibold text-amber-600">${item.qty}</span>
                    </div>
                  </div>
                  <div class="text-right">
                    <div class="font-bold text-lg text-gray-900">${fmt(item.price * item.qty)}</div>
                  </div>
                </div>
              `;
          }).join('');

          // Update total
          checkoutTotal.textContent = fmt(data.total || 0);

          // Enable submit button
          submitBtn.disabled = false;

        } catch (error) {
          console.error('Failed to load cart:', error);
          emptyMessage.classList.remove('hidden');
          checkoutContent.classList.add('hidden');
        }
      }

      loadCart();
    })();
  </script>
@endsection