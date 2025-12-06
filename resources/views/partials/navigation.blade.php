<!-- Main Navigation -->
<nav class="fixed top-0 left-0 right-0 z-50" id="main-nav"
    style="transition: box-shadow 0.3s ease, border-color 0.3s ease;">
    <div class="container mx-auto px-4 md:px-6">
        <div class="flex items-center justify-between py-2">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}" class="flex items-center group">
                    <div
                        class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-white/30 group-hover:ring-amber-400 transition-all duration-300 shadow-lg">
                        <img src="{{ \App\Models\Setting::getLogo('logo') }}" class="w-full h-full object-cover"
                            alt="Mansour Furniture Logo" fetchpriority="high" decoding="async">
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center">
                <div class="flex items-center gap-1">
                    <a href="{{ route('home') }}"
                        class="nav-link px-4 py-2 text-sm font-bold tracking-wide rounded-md transition-all duration-300 {{ request()->routeIs('home') ? 'nav-link-active text-yellow-500' : 'text-white hover:text-yellow-400' }}">
                        الرئيسية
                    </a>
                    <a href="{{ route('about') }}"
                        class="nav-link px-4 py-2 text-sm font-bold tracking-wide rounded-md transition-all duration-300 {{ request()->routeIs('about') ? 'nav-link-active text-yellow-500' : 'text-white hover:text-yellow-400' }}">
                        من نحن
                    </a>
                    <a href="{{ route('products.index') }}"
                        class="nav-link px-4 py-2 text-sm font-bold tracking-wide rounded-md transition-all duration-300 {{ request()->routeIs('products.*') ? 'nav-link-active text-yellow-500' : 'text-white hover:text-yellow-400' }}">
                        منتجاتنا
                    </a>
                    <a href="{{ route('contact.index') }}"
                        class="nav-link px-4 py-2 text-sm font-bold tracking-wide rounded-md transition-all duration-300 {{ request()->routeIs('contact.*') ? 'nav-link-active text-yellow-500' : 'text-white hover:text-yellow-400' }}">
                        اتصل بنا
                    </a>
                </div>
            </div>

            <!-- Phone Number -->
            <div class="hidden md:flex">
                <a href="tel:16497"
                    class="flex items-center gap-2 px-5 py-2 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white text-sm font-bold rounded-full shadow-md hover:shadow-lg transition-all duration-200">
                    <i class="fas fa-phone-alt w-4 h-4" aria-hidden="true"></i>
                    <span>16497</span>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="lg:hidden">
                <button aria-label="Open Menu"
                    class="mobile-menu-toggle p-2 text-amber-500 hover:text-amber-600 bg-white/10 backdrop-blur-sm rounded-lg transition-all duration-300 border border-white/20">
                    <i class="fas fa-bars w-6 h-6" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div
        class="mobile-menu-overlay fixed inset-0 bg-black/50 backdrop-blur-sm opacity-0 invisible transition-all duration-300 ease-in-out z-40">
    </div>

    <div
        class="mobile-menu fixed inset-y-0 right-0 w-[320px] bg-gradient-to-b from-white to-amber-50/30 shadow-2xl transform translate-x-full transition-all duration-300 ease-in-out z-50">
        <!-- Header -->
        <div class="bg-gradient-to-r from-amber-500 to-yellow-500 px-6 py-5 relative">
            <div class="flex items-center justify-between">
                <div class="text-xl font-bold tracking-tight text-white"
                    style="font-family: 'Playfair Display', serif;">منصور للأثاث</div>
                <button aria-label="Close Menu"
                    class="mobile-menu-close p-2 bg-white/20 hover:bg-white/30 rounded-full transition-all duration-200">
                    <i class="fas fa-times w-5 h-5 text-white" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Navigation Links -->
        <div class="overflow-y-auto h-[calc(100vh-80px)] py-4">
            <nav class="flex flex-col space-y-1 px-4">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('home') ? 'bg-gradient-to-r from-amber-500 to-yellow-500 text-white shadow-lg' : 'text-gray-700 hover:bg-amber-50 hover:text-amber-600' }}">
                    <i class="fas fa-home w-5 h-5"></i>
                    <span class="font-semibold">الرئيسية</span>
                </a>

                <a href="{{ route('about') }}"
                    class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('about') ? 'bg-gradient-to-r from-amber-500 to-yellow-500 text-white shadow-lg' : 'text-gray-700 hover:bg-amber-50 hover:text-amber-600' }}">
                    <i class="fas fa-info-circle w-5 h-5"></i>
                    <span class="font-semibold">من نحن</span>
                </a>

                <a href="{{ route('products.index') }}"
                    class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('products.*') ? 'bg-gradient-to-r from-amber-500 to-yellow-500 text-white shadow-lg' : 'text-gray-700 hover:bg-amber-50 hover:text-amber-600' }}">
                    <i class="fas fa-boxes w-5 h-5"></i>
                    <span class="font-semibold">منتجاتنا</span>
                </a>

                <a href="{{ route('contact.index') }}"
                    class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all duration-200 {{ request()->routeIs('contact') ? 'bg-gradient-to-r from-amber-500 to-yellow-500 text-white shadow-lg' : 'text-gray-700 hover:bg-amber-50 hover:text-amber-600' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span>اتصل بنا</span>
                </a>
            </nav>

            <!-- Phone Number in Mobile Menu -->
            <div class="px-4 mt-6">
                <a href="tel:16497"
                    class="flex items-center justify-center gap-2 w-full px-5 py-3 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white font-bold rounded-xl shadow-lg transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                        </path>
                    </svg>
                    <span>اتصل بنا: ١٦٤٩٧</span>
                </a>
            </div>
        </div>
    </div>
</nav>