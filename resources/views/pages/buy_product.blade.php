@extends('layouts.app')

@section('title', 'شراء ' . $product->title)
@section('description', \Illuminate\Support\Str::limit($product->description ?? 'اطلب الآن مع الدفع عند الاستلام', 150))

@section('hide_chrome', 'true')
@section('content')
<section class="py-6 sm:py-10 bg-white">
  <div class="max-w-7xl mx-auto px-3 sm:px-6">
    <!-- Back Navigation -->
    <div class="flex items-center justify-between mb-4 sm:mb-6">
      <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-amber-600 text-sm transition-colors">
        <i class="fas fa-arrow-left"></i> رجوع
      </a>
      <div class="text-xs sm:text-sm text-gray-500 flex items-center gap-2">
        <i class="fas fa-shield-alt text-amber-500"></i> دفع آمن
      </div>
    </div>

    <!-- Product Details Grid -->
    <div class="grid grid-cols-12 gap-6">
      <!-- Product Images -->
      <div class="col-span-12 md:col-span-6">
        <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-white shadow-lg border border-amber-100">
          <img id="buy-main-img" 
               src="{{ $product->image ? Storage::url($product->image) : 'https://placehold.co/800x1000/1f2937/fbbf24?text='.urlencode($product->title) }}" 
               alt="{{ $product->title }}"
               class="w-full h-full object-cover cursor-pointer hover:scale-105 transition-transform duration-500" />
        </div>
        
        @if($product->gallery && count($product->gallery))
          <div class="grid grid-cols-4 gap-3 mt-3">
            @foreach(array_slice($product->gallery, 0, 4) as $galleryImg)
              <button type="button" 
                      class="aspect-square rounded-xl overflow-hidden bg-white shadow border border-amber-100 hover:border-amber-400 transition-all" 
                      onclick="document.getElementById('buy-main-img').src='{{ Storage::url($galleryImg) }}'">
                <img src="{{ Storage::url($galleryImg) }}" 
                     alt="{{ $product->title }}" 
                     class="w-full h-full object-cover"/>
              </button>
            @endforeach
          </div>
        @endif
      </div>

      <!-- Product Info & Order Form -->
      <div class="col-span-12 md:col-span-6">
        <div class="bg-white rounded-2xl shadow-lg border border-amber-100 p-6 md:sticky md:top-6">
          <!-- Product Title -->
          <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ $product->title }}</h1>
          
          <!-- Category & Rating -->
          <div class="flex items-center flex-wrap gap-3 mb-4">
            @if($product->category)
            <span class="px-3 py-1 rounded-full text-xs bg-amber-50 text-amber-700 border border-amber-200 font-semibold">
              {{ ucfirst($product->category) }}
            </span>
            @endif
            @php
              $reviewCount = count($reviews);
              $avgRatingProduct = $reviewCount > 0 ? round(array_sum(array_column($reviews->toArray(), 'rating')) / $reviewCount, 1) : 0;
            @endphp
            @if($reviewCount > 0)
            <div class="flex items-center gap-2 text-amber-500 text-sm">
              @for($i=1;$i<=5;$i++)<i class="{{ $i <= $avgRatingProduct ? 'fas' : 'far' }} fa-star"></i>@endfor
              <span class="text-gray-700 font-semibold">{{ number_format($avgRatingProduct, 1) }}</span>
              <span class="text-gray-500">({{ $reviewCount }} مراجعات)</span>
            </div>
            @else
            <div class="text-sm text-gray-500">لا توجد مراجعات بعد</div>
            @endif
          </div>

          <!-- Price -->
          @php 
            $basePrice = $product->hasDiscount() ? (int)$product->sale_price : (!empty($product->price) ? (int)$product->price : 0); 
            $originalPrice = (int)$product->price;
          @endphp
          <div class="mb-4">
            @if($product->hasDiscount())
              <div class="flex items-center gap-3">
                <span class="text-2xl text-gray-400 line-through">
                  EGP {{ number_format($originalPrice) }}
                </span>
                <span class="px-3 py-1 bg-red-500 text-white text-sm font-bold rounded-full">
                  -{{ $product->discount_percentage }}%
                </span>
              </div>
              <span id="price-amount" class="text-3xl font-extrabold text-red-600">
                EGP {{ number_format($basePrice) }}
              </span>
            @else
              <span id="price-amount" class="text-3xl font-extrabold bg-gradient-to-r from-amber-600 to-yellow-500 bg-clip-text text-transparent">
                EGP {{ number_format($basePrice) }}
              </span>
            @endif
          </div>

          <!-- Description -->
          <p class="text-gray-700 leading-relaxed mb-5">
            {{ \Illuminate\Support\Str::limit($product->description ?? 'قطعة أثاث فاخرة مصنوعة يدوياً بتصميم خالد وبناء متين.', 200) }}
          </p>

          <!-- Features -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5">
            <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
              <i class="fas fa-truck text-amber-500"></i>
              <span class="text-sm">الدفع عند الاستلام</span>
            </div>
            <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
              <i class="fas fa-exchange-alt text-amber-500"></i>
              <span class="text-sm">إرجاع سهل</span>
            </div>
            <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
              <i class="fas fa-shield-alt text-amber-500"></i>
              <span class="text-sm">طلب آمن</span>
            </div>
          </div>

          <!-- Add to Cart Button -->
          <div class="mb-6">
            <button type="button" 
                    class="w-full h-12 px-4 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white font-bold shadow-md transition-colors" 
                    data-add-to-cart 
                    data-slug="{{ $product->slug }}" 
                    data-qty="1">
              أضف إلى السلة
            </button>
          </div>

          <!-- Review & Confirm Order: add to cart then go to main checkout page -->
          <button id="open-confirm" type="button" class="w-full h-12 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white rounded-lg font-bold shadow-lg transition-all duration-300 hover:scale-[1.02]">
            <i class="fas fa-check-circle mr-2"></i> مراجعة وتأكيد الطلب
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Reviews Section - Full Width & Separate -->
<section class="py-12 bg-gray-50">
  <div class="max-w-7xl mx-auto px-3 sm:px-6">
    <div class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-3xl p-6 sm:p-10 shadow-xl border border-amber-100">
      <h2 class="text-3xl sm:text-4xl font-bold text-center mb-10 bg-gradient-to-r from-amber-600 to-yellow-500 bg-clip-text text-transparent">
        دع عملائنا يتحدثون عنا
      </h2>
      
      <!-- Reviews Summary -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <!-- Average Rating -->
        <div class="text-center bg-white rounded-2xl p-6 shadow-md">
          @php
            $totalReviews = count($reviews ?? []);
            $avgRating = $totalReviews > 0 ? round(array_sum(array_column(($reviews ?? [])->toArray(), 'rating')) / $totalReviews, 2) : 5.0;
            $ratingsCount = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
            foreach(($reviews ?? []) as $r) {
              if(isset($ratingsCount[$r->rating])) $ratingsCount[$r->rating]++;
            }
          @endphp
          <div class="text-amber-500 text-2xl mb-3">
            @for($i=0;$i<5;$i++)<i class="{{ $i < $avgRating ? 'fas' : 'far' }} fa-star"></i>@endfor
          </div>
          <div class="text-3xl font-bold text-gray-900 mb-1">{{ number_format($avgRating, 2) }} من 5</div>
          <div class="text-gray-600">بناءً على {{ $totalReviews }} مراجعات</div>
        </div>
        
        <!-- Rating Breakdown -->
        <div class="space-y-3 bg-white rounded-2xl p-6 shadow-md">
          @foreach([5,4,3,2,1] as $star)
            <div class="flex items-center gap-3">
              <div class="flex text-amber-500">
                @for($i=0;$i<5;$i++)<i class="{{ $i < $star ? 'fas' : 'far' }} fa-star text-sm"></i>@endfor
              </div>
              <div class="flex-1 h-3 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-amber-500 to-yellow-500 transition-all duration-500" 
                     style="width: {{ $totalReviews > 0 ? ($ratingsCount[$star] / $totalReviews * 100) : 0 }}%"></div>
              </div>
              <div class="text-gray-600 font-semibold w-8 text-right">{{ $ratingsCount[$star] }}</div>
            </div>
          @endforeach
        </div>
        
        <!-- Write Review Button -->
        <div class="flex items-center justify-center bg-white rounded-2xl p-6 shadow-md">
          <button type="button" 
                  onclick="document.getElementById('review-form-section').scrollIntoView({behavior: 'smooth'})" 
                  class="px-10 py-4 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white rounded-full font-bold shadow-lg transition-all duration-300 hover:scale-105 text-lg">
            <i class="fas fa-pen-fancy mr-2"></i> اكتب مراجعة
          </button>
        </div>
      </div>
      
      <!-- Sort Dropdown -->
      <div class="mb-8">
        <label class="block text-sm font-semibold text-gray-700 mb-2">ترتيب حسب:</label>
        <select class="px-4 py-2 border-2 border-amber-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none max-w-xs">
          <option>الأعلى تقييماً</option>
          <option>الأقل تقييماً</option>
          <option>الأحدث</option>
          <option>الأقدم</option>
        </select>
      </div>
      
      <!-- Reviews List -->
      <div id="reviews-list" class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
        @forelse(($reviews ?? []) as $rev)
          <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center gap-3 mb-4">
              <div class="text-amber-500 text-xl">
                @for($i=0;$i<5;$i++)<i class="{{ $i < $rev->rating ? 'fas' : 'far' }} fa-star"></i>@endfor
              </div>
            </div>
            <div class="font-bold text-lg text-gray-900 mb-3">{{ $rev->name }}</div>
            @if($rev->comment)
              <p class="text-gray-700 leading-relaxed mb-3">{{ $rev->comment }}</p>
            @endif
            <div class="text-sm text-gray-500 flex items-center gap-2">
              <i class="far fa-clock"></i>
              <span>{{ $rev->created_at->diffForHumans() }}</span>
            </div>
          </div>
        @empty
          <div id="no-reviews" class="col-span-2 text-center text-gray-500 py-16 bg-white rounded-2xl">
            <i class="fas fa-comments text-5xl text-gray-300 mb-4"></i>
            <p class="text-xl font-semibold">لا توجد مراجعات بعد</p>
            <p class="text-gray-400 mt-2">كن أول من يراجع هذا المنتج!</p>
          </div>
        @endforelse
      </div>
      
      <!-- Review Form -->
      <div id="review-form-section" class="bg-white rounded-2xl p-8 shadow-xl border-4 border-amber-200">
        <div class="text-center mb-6">
          <h3 class="text-2xl font-bold text-gray-900 mb-2">شارك تجربتك</h3>
          <p class="text-gray-600">ملاحظاتك تساعد الآخرين على اتخاذ قرارات أفضل</p>
        </div>
        <form id="review-form" action="{{ route('products.reviews.store', $product->slug) }}" method="POST" class="space-y-5">
          @csrf
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">اسمك *</label>
              <input type="text" name="name" id="review-name" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all" required placeholder="أدخل اسمك">
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">التقييم *</label>
              <select name="rating" id="review-rating" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all" required>
                @for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} ⭐ {{ $i == 5 ? 'ممتاز' : ($i == 4 ? 'جيد جداً' : ($i == 3 ? 'جيد' : ($i == 2 ? 'مقبول' : 'سيء'))) }}</option>@endfor
              </select>
            </div>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">مراجعتك (اختياري)</label>
            <textarea name="comment" id="review-comment" rows="5" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition-all resize-none" placeholder="شارك تجربتك مع هذا المنتج..."></textarea>
          </div>
          <button type="submit" id="review-submit" class="w-full py-4 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white rounded-lg font-bold shadow-lg transition-all duration-300 hover:scale-[1.02] text-lg">
            <i class="fas fa-paper-plane mr-2"></i> إرسال المراجعة
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 z-[85] hidden">
  <div class="absolute inset-0 bg-black/90" onclick="document.getElementById('lightbox').classList.add('hidden')"></div>
  <button id="lb-close" class="absolute top-4 right-4 z-[86] w-12 h-12 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition-colors">
    <i class="fas fa-times text-xl"></i>
  </button>
  <div class="absolute inset-0 z-[85] flex items-center justify-center p-4">
    <img id="lb-img" src="" alt="preview" class="max-w-[95vw] max-h-[90vh] object-contain rounded-lg shadow-2xl">
  </div>
</div>

<script>
(function(){
  // Lightbox
  const lightbox = document.getElementById('lightbox');
  const lbImg = document.getElementById('lb-img');
  const lbClose = document.getElementById('lb-close');
  const mainImg = document.getElementById('buy-main-img');

  mainImg?.addEventListener('click', () => {
    lbImg.src = mainImg.src;
    lightbox.classList.remove('hidden');
  });

  lbClose?.addEventListener('click', () => lightbox.classList.add('hidden'));

  // Quick "Review & Confirm" button: add product to cart then go to checkout page
  const confirmBtn = document.getElementById('open-confirm');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  function showToastSafe(message, type) {
    if (typeof showToast === 'function') {
      showToast(message, type);
    }
  }

  confirmBtn?.addEventListener('click', async () => {
    if (!csrf) {
      window.location.href = '{{ route('checkout.form') }}';
      return;
    }

    const btn = confirmBtn;
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> جاري المعالجة...';

    try {
      const response = await fetch('{{ route('cart.add') }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ slug: '{{ $product->slug }}', qty: 1 })
      });

      if (!response.ok) {
        const result = await response.json().catch(() => ({}));
        showToastSafe(result.message || 'فشل إضافة المنتج إلى طلبك.', 'error');
        btn.disabled = false;
        btn.innerHTML = originalHtml;
        return;
      }

      showToastSafe('تم إضافة المنتج إلى طلبك. جاري التحويل للدفع...', 'success');
      window.location.href = '{{ route('checkout.form') }}';
    } catch (error) {
      console.error('Add to cart error:', error);
      showToastSafe('حدث خطأ ما. يرجى المحاولة مرة أخرى.', 'error');
      btn.disabled = false;
      btn.innerHTML = originalHtml;
    }
  });

  // Review Form AJAX
  const reviewForm = document.getElementById('review-form');
  const reviewsList = document.getElementById('reviews-list');
  const noReviews = document.getElementById('no-reviews');

  reviewForm?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitBtn = document.getElementById('review-submit');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> جاري الإرسال...';

    const formData = new FormData(reviewForm);
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    try {
      const response = await fetch(reviewForm.action, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(data)
      });

      const result = await response.json();

      if (result.success) {
        if (noReviews) noReviews.remove();

        const reviewDiv = document.createElement('div');
        reviewDiv.className = 'bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-shadow duration-300';
        let stars = '';
        for (let i = 0; i < 5; i++) {
          stars += `<i class="${i < result.review.rating ? 'fas' : 'far'} fa-star"></i>`;
        }
        reviewDiv.innerHTML = `
          <div class="flex items-center gap-3 mb-4">
            <div class="text-amber-500 text-xl">${stars}</div>
          </div>
          <div class="font-bold text-lg text-gray-900 mb-3">${result.review.name}</div>
          ${result.review.comment ? `<p class="text-gray-700 leading-relaxed mb-3">${result.review.comment}</p>` : ''}
          <div class="text-sm text-gray-500 flex items-center gap-2">
            <i class="far fa-clock"></i>
            <span>الآن</span>
          </div>
        `;

        reviewsList.insertBefore(reviewDiv, reviewsList.firstChild);
        reviewForm.reset();

        showToastSafe(result.message, 'success');
      } else {
        showToastSafe(result.message || 'فشل إرسال المراجعة', 'error');
      }
    } catch (error) {
      console.error('Review submission error:', error);
      showToastSafe('يرجى الانتظار لحظة قبل إرسال مراجعة أخرى.', 'error');
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    }
  });
})();
</script>
@endsection
