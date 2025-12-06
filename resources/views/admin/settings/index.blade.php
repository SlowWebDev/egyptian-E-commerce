@extends('admin.layouts.admin')

@section('title', 'Site Settings')
@section('description', 'Manage website settings')

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Site Settings</h2>
            <p class="admin-page-description">Configure your website logos, footer content, and social media links</p>
        </div>
    </div>

    @if(session('success'))
        <div
            class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-6 flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6 flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-xl"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6">
            <div class="flex items-center gap-3 mb-2">
                <i class="fas fa-exclamation-triangle text-xl"></i>
                <span class="font-semibold">Please fix the following errors:</span>
            </div>
            <ul class="list-disc list-inside space-y-1 text-sm ml-8">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Logo Management --}}
    <div class="admin-card mb-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                <i class="fas fa-image text-blue-500"></i>
            </div>
            <h3 class="text-xl font-semibold text-white">Website Logos</h3>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Main Logo --}}
            <div class="bg-gray-700/30 rounded-xl p-6 border border-gray-600 hover:border-gray-500 transition-colors">
                <div class="flex items-center gap-2 mb-4">
                    <i class="fas fa-sun text-yellow-400"></i>
                    <h4 class="text-lg font-medium text-white">Main Logo</h4>
                </div>
                <div
                    class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-lg p-6 flex items-center justify-center mb-4 min-h-[120px]">
                    <img src="{{ \App\Models\Setting::getLogo('logo') }}" alt="Main Logo" class="max-h-20 w-auto">
                </div>
                <form action="{{ route('admin.settings.logo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type" value="logo">
                    <label class="admin-btn-secondary w-full justify-center cursor-pointer">
                        <i class="fas fa-upload"></i>
                        <span>Upload New Logo</span>
                        <input type="file" name="logo" accept="image/*" class="hidden" onchange="this.form.submit()">
                    </label>
                </form>
                <p class="text-xs text-gray-400 mt-3 text-center">PNG, JPG, SVG • Max 2MB</p>
            </div>

            {{-- Footer Logo --}}
            <div class="bg-gray-700/30 rounded-xl p-6 border border-gray-600 hover:border-gray-500 transition-colors">
                <div class="flex items-center gap-2 mb-4">
                    <i class="fas fa-moon text-blue-400"></i>
                    <h4 class="text-lg font-medium text-white">Footer Logo</h4>
                </div>
                <div class="bg-white rounded-lg p-6 flex items-center justify-center mb-4 min-h-[120px]">
                    <img src="{{ \App\Models\Setting::getLogo('logo-footer') }}" alt="Footer Logo" class="max-h-20 w-auto">
                </div>
                <form action="{{ route('admin.settings.logo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type" value="logo-footer">
                    <label class="admin-btn-secondary w-full justify-center cursor-pointer">
                        <i class="fas fa-upload"></i>
                        <span>Upload New Logo</span>
                        <input type="file" name="logo" accept="image/*" class="hidden" onchange="this.form.submit()">
                    </label>
                </form>
                <p class="text-xs text-gray-400 mt-3 text-center">PNG, JPG, SVG • Max 2MB</p>
            </div>
        </div>
    </div>

    {{-- Footer Content & Social Media --}}
    <form action="{{ route('admin.settings.footer') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- Footer Content --}}
            <div class="admin-card">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center">
                        <i class="fas fa-align-left text-purple-500"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white">Footer Content</h3>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="admin-label">Footer Description</label>
                        <textarea name="footer_description" rows="4" class="admin-input" required
                            placeholder="Your company description...">{{ \App\Models\Setting::get('footer_description', 'Your trusted destination for premium furniture.') }}</textarea>
                        <p class="text-xs text-gray-400 mt-1">This appears in the footer of your website</p>
                    </div>

                    <div>
                        <label class="admin-label">Copyright Text</label>
                        <input type="text" name="copyright_text"
                            value="{{ \App\Models\Setting::get('copyright_text', '© 2025 Company. All rights reserved.') }}"
                            class="admin-input" required placeholder="© 2025 Your Company">
                        <p class="text-xs text-gray-400 mt-1">Copyright notice at the bottom of footer</p>
                    </div>
                </div>
            </div>

            {{-- Quick Preview --}}
            <div class="admin-card">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center">
                        <i class="fas fa-eye text-green-500"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white">Preview</h3>
                </div>

                <div class="bg-gray-700/30 rounded-lg p-6 border border-gray-600">
                    <div class="mb-4">
                        <img src="{{ \App\Models\Setting::getLogo('logo-footer') }}" alt="Logo" class="h-12 w-auto mb-3">
                        <p class="text-sm text-gray-300 leading-relaxed">
                            {{ \App\Models\Setting::get('footer_description', 'Your trusted destination for premium furniture.') }}
                        </p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-gray-600">
                        <p class="text-xs text-gray-400 text-center">
                            {{ \App\Models\Setting::get('copyright_text', '© 2025 Company. All rights reserved.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Social Media Links --}}
        <div class="admin-card mb-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-full bg-pink-500/20 flex items-center justify-center">
                    <i class="fas fa-share-alt text-pink-500"></i>
                </div>
                <h3 class="text-xl font-semibold text-white">Social Media Links</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="admin-label flex items-center gap-2">
                        <i class="fab fa-facebook-f text-blue-500 w-5"></i>
                        Facebook URL
                    </label>
                    <input type="url" name="facebook_url" value="{{ \App\Models\Setting::get('social_facebook') }}"
                        class="admin-input" placeholder="https://facebook.com/yourpage">
                </div>

                <div>
                    <label class="admin-label flex items-center gap-2">
                        <i class="fab fa-instagram text-pink-500 w-5"></i>
                        Instagram URL
                    </label>
                    <input type="url" name="instagram_url" value="{{ \App\Models\Setting::get('social_instagram') }}"
                        class="admin-input" placeholder="https://instagram.com/yourprofile">
                </div>

                <div>
                    <label class="admin-label flex items-center gap-2">
                        <i class="fab fa-linkedin-in text-blue-600 w-5"></i>
                        LinkedIn URL
                    </label>
                    <input type="url" name="linkedin_url" value="{{ \App\Models\Setting::get('social_linkedin') }}"
                        class="admin-input" placeholder="https://linkedin.com/company/yourcompany">
                </div>

                <div>
                    <label class="admin-label flex items-center gap-2">
                        <i class="fab fa-tiktok text-gray-400 w-5"></i>
                        TikTok URL
                    </label>
                    <input type="url" name="tiktok_url" value="{{ \App\Models\Setting::get('social_tiktok') }}"
                        class="admin-input" placeholder="https://tiktok.com/@yourprofile">
                </div>

                <div class="md:col-span-2">
                    <label class="admin-label flex items-center gap-2">
                        <i class="fab fa-whatsapp text-green-500 w-5"></i>
                        WhatsApp URL
                    </label>
                    <input type="url" name="whatsapp_url" value="{{ \App\Models\Setting::get('social_whatsapp') }}"
                        class="admin-input" placeholder="https://wa.me/1234567890">
                    <p class="text-xs text-gray-400 mt-1">Format: https://wa.me/YOUR_PHONE_NUMBER</p>
                </div>
            </div>
        </div>

        {{-- Save Button --}}
        <div class="flex flex-col sm:flex-row justify-end gap-3">
            <a href="{{ route('admin.dashboard') }}" class="admin-btn-secondary">
                <i class="fas fa-times"></i>
                <span>Cancel</span>
            </a>
            <button type="submit" class="admin-btn-primary">
                <i class="fas fa-save"></i>
                <span>Save All Settings</span>
            </button>
        </div>
    </form>
@endsection