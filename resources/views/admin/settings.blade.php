@extends('layouts.admin')
@section('title', 'Settings')
@section('page_title', 'Settings')

@section('content')

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-8">
    @csrf

    {{-- Brand Logo & Favicon --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center space-x-2">
            <span class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 text-sm">🎨</span>
            <span>Logo & Favicon</span>
        </h3>
        <div class="grid sm:grid-cols-2 gap-8">
            <div x-data="{ preview: null }">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Brand Logo</label>
                @if(!empty($settings['brand_logo']))
                    <div class="mb-3 flex items-center space-x-4">
                        <div class="w-20 h-20 rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                            <img src="{{ asset('storage/' . $settings['brand_logo']) }}" alt="Current logo" class="w-full h-full object-contain p-1">
                        </div>
                        <label class="flex items-center space-x-2 text-sm text-red-500 cursor-pointer">
                            <input type="checkbox" name="remove_logo" value="1" class="rounded border-gray-300 text-red-500 focus:ring-red-400">
                            <span>Remove logo</span>
                        </label>
                    </div>
                @endif
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-indigo-400 transition-colors">
                    <template x-if="preview">
                        <img :src="preview" class="mx-auto max-h-24 rounded-lg mb-3 object-contain">
                    </template>
                    <input type="file" name="brand_logo" accept="image/*"
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 file:cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG, SVG, WebP - Max 2MB. Recommended: 200x60px</p>
                </div>
                @error('brand_logo') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div x-data="{ preview: null }">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Favicon</label>
                @if(!empty($settings['brand_favicon']))
                    <div class="mb-3 flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 border border-gray-200">
                            <img src="{{ asset('storage/' . $settings['brand_favicon']) }}" alt="Current favicon" class="w-full h-full object-contain p-1">
                        </div>
                        <label class="flex items-center space-x-2 text-sm text-red-500 cursor-pointer">
                            <input type="checkbox" name="remove_favicon" value="1" class="rounded border-gray-300 text-red-500 focus:ring-red-400">
                            <span>Remove favicon</span>
                        </label>
                    </div>
                @endif
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-indigo-400 transition-colors">
                    <template x-if="preview">
                        <img :src="preview" class="mx-auto max-h-16 rounded-lg mb-3 object-contain">
                    </template>
                    <input type="file" name="brand_favicon" accept="image/png,image/x-icon,image/svg+xml"
                           @change="preview = URL.createObjectURL($event.target.files[0])"
                           class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 file:cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1">PNG, ICO, SVG - Max 1MB. Recommended: 32x32 or 64x64px</p>
                </div>
                @error('brand_favicon') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    {{-- Brand Info --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center space-x-2">
            <span class="w-8 h-8 bg-brand-primary/10 rounded-lg flex items-center justify-center text-brand-primary text-sm">🏪</span>
            <span>Brand Information</span>
        </h3>
        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Brand Name</label>
                <input type="text" name="brand_name" value="{{ $settings['brand_name'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tagline</label>
                <input type="text" name="brand_tagline" value="{{ $settings['brand_tagline'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Brand Description</label>
                <textarea name="brand_description" rows="2" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all resize-none">{{ $settings['brand_description'] ?? '' }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Currency Symbol</label>
                <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] ?? 'Rs.' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
            </div>
        </div>
    </div>

    {{-- Contact Info --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center space-x-2">
            <span class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 text-sm">📞</span>
            <span>Contact Information</span>
        </h3>
        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="03XX-XXXXXXX">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="info@example.com">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                <input type="text" name="contact_address" value="{{ $settings['contact_address'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="Your business address">
            </div>
        </div>
    </div>

    {{-- Opening Hours --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center space-x-2">
            <span class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600 text-sm">🕐</span>
            <span>Opening Hours</span>
        </h3>
        <div class="grid sm:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mon - Thu</label>
                <input type="text" name="hours_weekday" value="{{ $settings['hours_weekday'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="12:00 PM - 11:00 PM">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Fri - Sat</label>
                <input type="text" name="hours_weekend" value="{{ $settings['hours_weekend'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="12:00 PM - 12:00 AM">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Sunday</label>
                <input type="text" name="hours_sunday" value="{{ $settings['hours_sunday'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="2:00 PM - 11:00 PM">
            </div>
        </div>
    </div>

    {{-- Social Links --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center space-x-2">
            <span class="w-8 h-8 bg-violet-100 rounded-lg flex items-center justify-center text-violet-600 text-sm">🔗</span>
            <span>Social Media Links</span>
        </h3>
        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Facebook</label>
                <input type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="https://facebook.com/...">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Instagram</label>
                <input type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="https://instagram.com/...">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">WhatsApp</label>
                <input type="url" name="social_whatsapp" value="{{ $settings['social_whatsapp'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="https://wa.me/92...">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">TikTok</label>
                <input type="url" name="social_tiktok" value="{{ $settings['social_tiktok'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="https://tiktok.com/@...">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">X (Twitter)</label>
                <input type="url" name="social_twitter" value="{{ $settings['social_twitter'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="https://x.com/...">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">LinkedIn</label>
                <input type="url" name="social_linkedin" value="{{ $settings['social_linkedin'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="https://linkedin.com/company/...">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">YouTube</label>
                <input type="url" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="https://youtube.com/@...">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pinterest</label>
                <input type="url" name="social_pinterest" value="{{ $settings['social_pinterest'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="https://pinterest.com/...">
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-4">Leave a field empty to hide that icon from the footer and the sticky side bar.</p>
    </div>

    {{-- Hero Section --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center space-x-2">
            <span class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center text-pink-600 text-sm">🎯</span>
            <span>Hero Section Content</span>
        </h3>
        <div class="space-y-6">
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Hero Title</label>
                    <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="Every Scoop, Pure Happiness">
                    <p class="text-xs text-gray-400 mt-1">Use a comma to split into two lines</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="Premium Gelato & Desserts">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Hero Description</label>
                <textarea name="hero_description" rows="2" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all resize-none">{{ $settings['hero_description'] ?? '' }}</textarea>
            </div>
        </div>
    </div>

    {{-- About Section --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center space-x-2">
            <span class="w-8 h-8 bg-cyan-100 rounded-lg flex items-center justify-center text-cyan-600 text-sm">ℹ️</span>
            <span>About Section</span>
        </h3>
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">About Title</label>
                <input type="text" name="about_title" value="{{ $settings['about_title'] ?? '' }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">About Description</label>
                <textarea name="about_description" rows="3" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all resize-none">{{ $settings['about_description'] ?? '' }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex items-center space-x-4">
        <button type="submit" class="bg-gradient-to-r from-brand-primary to-pink-500 text-white px-10 py-3.5 rounded-xl font-semibold hover:shadow-lg transition-all">
            Save All Settings
        </button>
    </div>
</form>

@endsection
