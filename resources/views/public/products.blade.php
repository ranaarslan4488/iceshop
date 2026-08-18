@extends('layouts.app')
@section('title', 'Our Menu')
@section('meta_description', 'Browse our delicious range of ice cream, falooda, and shakes at ' . ($globalSettings['brand_name'] ?? '') . '.')
@section('dark_hero', true)

@section('content')

{{-- Page Header --}}
<section class="pt-32 pb-20 bg-brand-dark relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--color-brand-secondary)_0%,_transparent_50%)] opacity-20"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--color-brand-primary)_0%,_transparent_50%)] opacity-15"></div>
    <div class="absolute top-20 right-[15%] w-3 h-3 bg-brand-primary rounded-full animate-bounce-soft opacity-40"></div>
    <div class="absolute bottom-10 left-[20%] w-2 h-2 bg-brand-gold rounded-full animate-bounce-soft opacity-30" style="animation-delay: 0.5s"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center space-x-2 bg-white/[0.08] backdrop-blur-sm text-white px-5 py-2 rounded-full text-sm font-medium mb-6 border border-white/[0.12] animate-fade-in">
            <span class="w-2 h-2 bg-brand-gold rounded-full animate-pulse"></span>
            <span>Our Menu</span>
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white animate-fade-in-up">
            @if($currentCategory)
                {{ $currentCategory }}
            @else
                All Products
            @endif
        </h1>
        <p class="text-gray-400 mt-4 text-lg max-w-2xl mx-auto animate-fade-in-up" style="animation-delay: 0.1s">
            Explore our handcrafted selection of premium treats.
        </p>
    </div>

    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" class="w-full" preserveAspectRatio="none">
            <path d="M0,30 C480,60 960,0 1440,30 L1440,60 L0,60Z" fill="#faf7f2"/>
        </svg>
    </div>
</section>

{{-- Category Filter --}}
@if($categories->count())
<section class="bg-brand-cream pt-8 pb-2">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-3 justify-center">
            <a href="{{ route('products') }}"
               class="px-6 py-2.5 rounded-2xl font-semibold text-sm transition-all duration-300
               {{ !$currentCategory ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-lg shadow-brand-primary/20' : 'bg-white text-gray-600 hover:text-brand-primary hover:shadow-md border border-gray-100' }}">
                All
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('products', ['category' => $cat->name]) }}"
                   class="px-6 py-2.5 rounded-2xl font-semibold text-sm transition-all duration-300 flex items-center space-x-2
                   {{ $currentCategory == $cat->name ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-lg shadow-brand-primary/20' : 'bg-white text-gray-600 hover:text-brand-primary hover:shadow-md border border-gray-100' }}">
                    <span>{{ $cat->icon }}</span>
                    <span>{{ $cat->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Products Grid --}}
<section class="py-16 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($products->count())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $i => $product)
                    <div class="scroll-reveal" style="transition-delay: {{ ($i % 6) * 80 }}ms">
                        <a href="{{ route('products.show', $product->slug) }}" class="block group">
                            <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 hover:border-brand-primary/20 shadow-sm hover:shadow-2xl transition-all duration-700 hover:-translate-y-3 card-glow">
                                <div class="relative h-72 overflow-hidden bg-gray-50">
                                    @if(file_exists(public_path('storage/' . $product->image_path)))
                                        <img src="{{ $product->image_url }}" alt="{{ $product->image_alt ?? $product->name }}"
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 ease-out" loading="lazy">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-brand-pink to-brand-lavender flex items-center justify-center">
                                            <span class="text-7xl group-hover:scale-125 transition-transform duration-500">🍨</span>
                                        </div>
                                    @endif

                                    @if($product->category)
                                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-brand-dark text-xs font-bold px-4 py-1.5 rounded-xl shadow-sm">
                                            {{ $product->category }}
                                        </span>
                                    @endif

                                    @if($product->is_featured)
                                        <span class="absolute top-4 right-4 bg-gradient-to-r from-brand-gold to-amber-400 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-sm flex items-center space-x-1">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            <span>Featured</span>
                                        </span>
                                    @endif

                                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                </div>

                                <div class="p-6">
                                    <h3 class="font-bold text-xl text-brand-dark group-hover:text-brand-primary transition-colors duration-300">
                                        {{ $product->name }}
                                    </h3>
                                    @if($product->short_description)
                                        <p class="text-gray-400 mt-2 line-clamp-2 text-sm">{{ $product->short_description }}</p>
                                    @endif
                                    <div class="flex items-center justify-between mt-5 pt-5 border-t border-gray-50">
                                        <span class="text-brand-primary font-black text-2xl">{{ $product->formatted_price }}</span>
                                        <span class="w-10 h-10 bg-brand-primary/10 rounded-xl flex items-center justify-center group-hover:bg-brand-primary group-hover:text-white text-brand-primary transition-all duration-300 group-hover:rotate-0 -rotate-45">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-24 scroll-reveal">
                <div class="w-24 h-24 bg-brand-pink rounded-3xl flex items-center justify-center text-5xl mx-auto mb-6 animate-bounce-soft">🍦</div>
                <h2 class="text-3xl font-black text-brand-dark mb-4">
                    @if($currentCategory)
                        No {{ $currentCategory }} Products Yet
                    @else
                        Coming Soon!
                    @endif
                </h2>
                <p class="text-gray-500 text-lg mb-8 max-w-md mx-auto">We are preparing something delicious. Check back soon!</p>
                <div class="flex flex-wrap justify-center gap-4">
                    @if($currentCategory)
                        <a href="{{ route('products') }}" class="bg-gradient-to-r from-brand-primary to-brand-secondary text-white px-8 py-3 rounded-2xl font-bold hover:shadow-xl transition-all">View All Products</a>
                    @endif
                    <a href="{{ route('home') }}" class="bg-white border border-gray-200 text-gray-700 px-8 py-3 rounded-2xl font-bold hover:shadow-md transition-all">Back to Home</a>
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
