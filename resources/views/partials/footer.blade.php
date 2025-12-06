<footer class="relative bg-white border-t border-amber-100">
    <!-- Container -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 items-start">

            <!-- Logo + Description -->
            <div class="lg:col-span-4">
                <div class="w-28 h-28 rounded-full overflow-hidden border-2 border-amber-100 shadow-sm mb-4 bg-white">
                    <img src="{{ \App\Models\Setting::getLogo('logo-footer') }}"
                        class="site-logo w-full h-full object-cover" data-type="logo-footer" alt="شعار الشركة"
                        loading="lazy" decoding="async" data-logo-type="logo-footer">
                </div>

                <p class="text-gray-600 text-sm leading-relaxed max-w-sm">
                    {{ \App\Models\Setting::get('footer_description', 'وجهتك الموثوقة للأثاث الفاخر. حول مساحتك مع مجموعتنا الأنيقة.') }}
                </p>
            </div>

            <!-- Quick Links -->
            <div class="lg:col-span-3">
                <h3 class="text-lg font-bold text-amber-700 mb-4">روابط سريعة</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('about') }}"
                            class="text-gray-700 hover:text-amber-600 transition-colors duration-200 flex items-center gap-2 group">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full group-hover:w-3 transition-all" aria-hidden="true"></span>
                            من نحن
                        </a></li>
                    <li><a href="{{ route('products.index') }}"
                            class="text-gray-700 hover:text-amber-600 transition-colors duration-200 flex items-center gap-2 group">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full group-hover:w-3 transition-all"></span>
                            منتجاتنا
                        </a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="lg:col-span-3">
                <h3 class="text-lg font-bold text-amber-700 mb-4">الأقسام</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('products.index') }}"
                            class="text-gray-700 hover:text-amber-600 transition-colors duration-200 flex items-center gap-2 group">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full group-hover:w-3 transition-all"></span>
                            غرف نوم
                        </a></li>
                    <li><a href="{{ route('products.index') }}"
                            class="text-gray-700 hover:text-amber-600 transition-colors duration-200 flex items-center gap-2 group">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full group-hover:w-3 transition-all"></span>
                            غرف معيشة
                        </a></li>
                    <li><a href="{{ route('products.index') }}"
                            class="text-gray-700 hover:text-amber-600 transition-colors duration-200 flex items-center gap-2 group">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full group-hover:w-3 transition-all"></span>
                            غرف سفرة
                        </a></li>
                    <li><a href="{{ route('products.index') }}"
                            class="text-gray-700 hover:text-amber-600 transition-colors duration-200 flex items-center gap-2 group">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full group-hover:w-3 transition-all"></span>
                            مكاتب
                        </a></li>
                </ul>
            </div>

            <!-- Scroll Up Button -->
            <div class="lg:col-span-2 flex justify-start lg:justify-end">
                <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
                    class="group bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center gap-2">
                    <svg class="w-5 h-5 group-hover:-translate-y-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                    </svg>
                    العودة للأعلى
                </button>
            </div>

        </div>

        <!-- Social Media -->
        <div class="flex justify-center gap-4 mt-12 mb-8">
            @if($facebookUrl = \App\Models\Setting::get('social_facebook'))
                <a href="{{ $facebookUrl }}" target="_blank" rel="noopener" aria-label="Facebook"
                    class="w-10 h-10 ring-1 ring-amber-200 hover:ring-amber-400 rounded-full flex items-center justify-center text-amber-600 hover:bg-amber-50 transition-all duration-200">
                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                </a>
            @endif
            @if($instagramUrl = \App\Models\Setting::get('social_instagram'))
                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener" aria-label="Instagram"
                    class="w-10 h-10 ring-1 ring-amber-200 hover:ring-amber-400 rounded-full flex items-center justify-center text-amber-600 hover:bg-amber-50 transition-all duration-200">
                    <i class="fab fa-instagram" aria-hidden="true"></i>
                </a>
            @endif
            @if($linkedinUrl = \App\Models\Setting::get('social_linkedin'))
                <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener" aria-label="LinkedIn"
                    class="w-10 h-10 ring-1 ring-amber-200 hover:ring-amber-400 rounded-full flex items-center justify-center text-amber-600 hover:bg-amber-50 transition-all duration-200">
                    <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                </a>
            @endif
            @if($tiktokUrl = \App\Models\Setting::get('social_tiktok'))
                <a href="{{ $tiktokUrl }}" target="_blank" rel="noopener" aria-label="TikTok"
                    class="w-10 h-10 ring-1 ring-amber-200 hover:ring-amber-400 rounded-full flex items-center justify-center text-amber-600 hover:bg-amber-50 transition-all duration-200">
                    <i class="fab fa-tiktok" aria-hidden="true"></i>
                </a>
            @endif
            @if($whatsappUrl = \App\Models\Setting::get('social_whatsapp'))
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp"
                    class="w-10 h-10 ring-1 ring-amber-200 hover:ring-amber-400 rounded-full flex items-center justify-center text-amber-600 hover:bg-amber-50 transition-all duration-200">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                </a>
            @endif
        </div>

        <!-- Copyright -->
        <div class="text-center text-gray-500 border-t border-amber-100 pt-6 mt-8">
            <p class="text-sm">
                {{ \App\Models\Setting::get('copyright_text', '© 2025 منصور للأثاث. جميع الحقوق محفوظة.') }}
            </p>
        </div>
    </div>
</footer>