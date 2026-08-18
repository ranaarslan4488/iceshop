@extends('layouts.app')
@section('title', ($settings['brand_name'] ?? ''))
@section('meta_description', ($settings['brand_description'] ?? 'Premium ice cream, falooda, and shakes.'))
@section('dark_hero', true)

@section('content')

{{-- Hero Section --}}
<section class="relative min-h-screen flex items-center overflow-hidden bg-brand-dark">
    {{-- Animated Background --}}
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--color-brand-secondary)_0%,_transparent_50%)] opacity-30"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--color-brand-primary)_0%,_transparent_50%)] opacity-20"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--color-brand-accent)_0%,_transparent_40%)] opacity-10"></div>
    </div>

    {{-- Floating Orbs --}}
    <div class="absolute top-20 left-[10%] w-72 h-72 bg-brand-primary/20 rounded-full blur-[100px] animate-float"></div>
    <div class="absolute bottom-20 right-[10%] w-96 h-96 bg-brand-secondary/15 rounded-full blur-[120px] animate-float-delayed"></div>
    <div class="absolute top-1/2 left-1/2 w-64 h-64 bg-brand-accent/10 rounded-full blur-[80px] animate-float-slow"></div>

    {{-- Decorative dots --}}
    <div class="absolute top-[20%] right-[15%] w-3 h-3 bg-brand-primary rounded-full animate-bounce-soft opacity-60"></div>
    <div class="absolute top-[40%] left-[20%] w-2 h-2 bg-brand-gold rounded-full animate-bounce-soft opacity-50" style="animation-delay: 0.5s"></div>
    <div class="absolute bottom-[30%] right-[25%] w-4 h-4 bg-brand-accent rounded-full animate-bounce-soft opacity-40" style="animation-delay: 1s"></div>
    <div class="absolute top-[60%] left-[10%] w-2.5 h-2.5 bg-pink-400 rounded-full animate-bounce-soft opacity-50" style="animation-delay: 1.5s"></div>

    {{-- Grid Pattern --}}
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 40px 40px;"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="animate-fade-in-up">
                    <span class="inline-flex items-center space-x-2 bg-white/[0.08] backdrop-blur-sm text-white px-5 py-2 rounded-full text-sm font-medium mb-8 border border-white/[0.12]">
                        <span class="w-2 h-2 bg-brand-primary rounded-full animate-pulse-glow"></span>
                        <span>{{ $settings['hero_subtitle'] ?? 'Premium Gelato & Desserts' }}</span>
                    </span>
                </div>

                <h1 class="animate-fade-in-up text-5xl sm:text-6xl lg:text-7xl font-black text-white leading-[1.1] mb-8" style="animation-delay: 0.1s">
                    @php
                        $title = $settings['hero_title'] ?? 'Every Scoop, Pure Happiness';
                        $words = explode(',', $title);
                    @endphp
                    {{ trim($words[0] ?? '') }}{{ count($words) > 1 ? ',' : '' }}
                    @if(count($words) > 1)
                        <span class="text-gradient block mt-2">{{ trim($words[1] ?? '') }}</span>
                    @endif
                </h1>

                <p class="animate-fade-in-up text-lg text-gray-400 mb-10 max-w-lg leading-relaxed" style="animation-delay: 0.2s">
                    {{ $settings['hero_description'] ?? 'Indulge in our handcrafted gelato, rich faloodas, and creamy shakes.' }}
                </p>

                <div class="animate-fade-in-up flex flex-wrap gap-4" style="animation-delay: 0.3s">
                    <a href="{{ route('products') }}"
                       class="group relative overflow-hidden bg-gradient-to-r from-brand-primary to-brand-secondary text-white px-9 py-4 rounded-2xl font-bold text-lg transition-all duration-500 hover:shadow-2xl hover:shadow-brand-primary/30 hover:scale-105">
                        <span class="relative z-10 flex items-center space-x-2">
                            <span>Explore Menu</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-brand-secondary to-brand-primary opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </a>
                    <a href="{{ route('contact') }}"
                       class="bg-white/[0.08] backdrop-blur-sm border border-white/[0.15] text-white px-9 py-4 rounded-2xl font-bold text-lg hover:bg-white/[0.15] hover:border-white/[0.25] transition-all duration-500">
                        Contact Us
                    </a>
                </div>

                {{-- Stats Row --}}
                <div class="animate-fade-in-up flex items-center space-x-8 mt-14 pt-8 border-t border-white/[0.08]" style="animation-delay: 0.4s">
                    <div><span class="text-3xl font-black text-white">50+</span><p class="text-gray-500 text-sm mt-0.5">Flavors</p></div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div><span class="text-3xl font-black text-white">10K+</span><p class="text-gray-500 text-sm mt-0.5">Happy Customers</p></div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div><span class="text-3xl font-black text-white">4.9</span><p class="text-gray-500 text-sm mt-0.5">Rating</p></div>
                </div>
            </div>

            {{-- Hero Visual --}}
            <div class="relative hidden lg:flex items-center justify-center">
                <div class="relative animate-fade-in" style="animation-delay: 0.3s">
                    {{-- Glow ring --}}
                    <div class="absolute -inset-8 bg-gradient-to-br from-brand-primary/20 via-brand-secondary/20 to-brand-accent/20 rounded-full blur-3xl animate-float"></div>

                    {{-- Main circle --}}
                    <div class="relative w-[420px] h-[420px] rounded-full overflow-hidden border-2 border-white/10 shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br from-brand-primary/40 via-brand-secondary/30 to-brand-accent/40"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="text-center">
                                <div class="text-[120px] leading-none animate-bounce-soft">🍨</div>
                                <p class="text-white font-black text-2xl mt-4 tracking-tight">{{ $settings['brand_name'] ?? '' }}</p>
                                <p class="text-white/60 text-sm mt-1">Since 2024</p>
                            </div>
                        </div>
                    </div>

                    {{-- Floating badges --}}
                    <div class="absolute -top-4 -right-4 bg-white/10 backdrop-blur-xl rounded-2xl px-4 py-3 border border-white/20 animate-float shadow-xl">
                        <div class="flex items-center space-x-2">
                            <span class="text-2xl">🍦</span>
                            <div><p class="text-white font-bold text-sm">Ice Cream</p><p class="text-white/60 text-xs">Fresh Daily</p></div>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-white/10 backdrop-blur-xl rounded-2xl px-4 py-3 border border-white/20 animate-float-delayed shadow-xl">
                        <div class="flex items-center space-x-2">
                            <span class="text-2xl">🥤</span>
                            <div><p class="text-white font-bold text-sm">Falooda</p><p class="text-white/60 text-xs">Royal Blend</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Wave --}}
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 100" fill="none" class="w-full" preserveAspectRatio="none">
            <path d="M0,40 C360,100 720,0 1080,60 C1260,90 1380,50 1440,40 L1440,100 L0,100Z" fill="#faf7f2"/>
        </svg>
    </div>
</section>

{{-- Categories / Specialties --}}
@if($categories->count())
<section class="py-24 bg-brand-cream relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block bg-brand-primary/10 text-brand-primary px-5 py-2 rounded-full text-sm font-bold uppercase tracking-wider mb-4">What We Offer</span>
            <h2 class="text-4xl sm:text-5xl font-black text-brand-dark">Our Specialties</h2>
            <p class="text-gray-500 mt-4 max-w-xl mx-auto">Tap on a category to explore all products in that range.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-{{ min($categories->count(), 4) }} gap-6">
            @foreach($categories as $i => $cat)
                <a href="{{ route('products', ['category' => $cat->name]) }}"
                   class="scroll-reveal group relative bg-white rounded-3xl p-8 text-center shadow-md hover:shadow-2xl transition-all duration-700 hover:-translate-y-3 overflow-hidden card-glow" style="transition-delay: {{ $i * 80 }}ms">
                    {{-- Gradient background on hover --}}
                    <div class="absolute inset-0 bg-gradient-to-br {{ $cat->color }} opacity-0 group-hover:opacity-100 transition-opacity duration-700 rounded-3xl"></div>

                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-gradient-to-br {{ $cat->color }} rounded-3xl flex items-center justify-center text-4xl mx-auto mb-6 shadow-lg group-hover:bg-white/20 group-hover:shadow-2xl group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                            {{ $cat->icon }}
                        </div>
                        <h3 class="text-2xl font-bold text-brand-dark group-hover:text-white transition-colors duration-500">{{ $cat->name }}</h3>
                        <p class="text-gray-500 group-hover:text-white/80 mt-3 leading-relaxed transition-colors duration-500 text-sm">{{ $cat->description }}</p>

                        <div class="mt-6 inline-flex items-center space-x-2 text-brand-primary group-hover:text-white font-semibold text-sm transition-all duration-500">
                            <span>View Products</span>
                            <svg class="w-4 h-4 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Featured Products --}}
@if($featuredProducts->count())
<section class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-brand-primary/[0.03] rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-brand-secondary/[0.03] rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-16 scroll-reveal">
            <div>
                <span class="inline-block bg-brand-gold/10 text-brand-gold px-5 py-2 rounded-full text-sm font-bold uppercase tracking-wider mb-4">Customer Favorites</span>
                <h2 class="text-4xl sm:text-5xl font-black text-brand-dark">Featured Products</h2>
            </div>
            <a href="{{ route('products') }}" class="mt-6 sm:mt-0 inline-flex items-center space-x-2 text-brand-primary hover:text-brand-secondary font-bold group transition-colors">
                <span>View All</span>
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-7">
            @foreach($featuredProducts as $i => $product)
                <div class="scroll-reveal" style="transition-delay: {{ $i * 100 }}ms">
                    <a href="{{ route('products.show', $product->slug) }}" class="block group">
                        <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 hover:border-brand-primary/20 shadow-sm hover:shadow-2xl transition-all duration-700 hover:-translate-y-3 card-glow">
                            <div class="relative h-60 overflow-hidden bg-gray-50">
                                @if(file_exists(public_path('storage/' . $product->image_path)))
                                    <img src="{{ $product->image_url }}" alt="{{ $product->image_alt ?? $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 ease-out" loading="lazy">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-brand-pink to-brand-lavender flex items-center justify-center">
                                        <span class="text-6xl group-hover:scale-125 transition-transform duration-500">🍨</span>
                                    </div>
                                @endif
                                @if($product->category)
                                    <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-brand-dark text-xs font-bold px-3 py-1.5 rounded-xl shadow-sm">
                                        {{ $product->category }}
                                    </span>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            </div>
                            <div class="p-5">
                                <h3 class="font-bold text-lg text-brand-dark group-hover:text-brand-primary transition-colors duration-300">{{ $product->name }}</h3>
                                @if($product->short_description)
                                    <p class="text-gray-400 text-sm mt-1.5 line-clamp-2">{{ $product->short_description }}</p>
                                @endif
                                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-50">
                                    <span class="text-brand-primary font-black text-xl">{{ $product->formatted_price }}</span>
                                    <span class="w-9 h-9 bg-brand-primary/10 rounded-xl flex items-center justify-center group-hover:bg-brand-primary group-hover:text-white text-brand-primary transition-all duration-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Why Choose Us --}}
<section class="py-24 bg-brand-cream relative overflow-hidden">
    <div class="absolute top-1/2 left-0 w-96 h-96 bg-brand-primary/5 rounded-full blur-3xl -translate-x-1/2"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-20 items-center">
            <div class="scroll-reveal">
                <span class="inline-block bg-brand-secondary/10 text-brand-secondary px-5 py-2 rounded-full text-sm font-bold uppercase tracking-wider mb-4">Why {{ $settings['brand_name'] ?? 'Us' }}</span>
                <h2 class="text-4xl sm:text-5xl font-black text-brand-dark mb-4 leading-tight">{{ $settings['about_title'] ?? 'Crafted with Passion' }}</h2>
                <p class="text-gray-500 text-lg leading-relaxed mb-10">{{ $settings['about_description'] ?? '' }}</p>

                @php
                    $features = [
                        ['icon' => '✨', 'title' => 'Premium Ingredients', 'desc' => 'Only the finest, freshest ingredients sourced from trusted suppliers.', 'gradient' => 'from-pink-500 to-rose-500'],
                        ['icon' => '🎨', 'title' => 'Unique Flavors', 'desc' => 'From classic favorites to innovative creations that surprise.', 'gradient' => 'from-violet-500 to-purple-500'],
                        ['icon' => '❤️', 'title' => 'Made with Love', 'desc' => 'Every scoop is handcrafted with care and attention.', 'gradient' => 'from-red-500 to-pink-500'],
                        ['icon' => '🏆', 'title' => 'Customer Favorite', 'desc' => 'Trusted by thousands of happy customers.', 'gradient' => 'from-amber-500 to-orange-500'],
                    ];
                @endphp

                <div class="space-y-5">
                    @foreach($features as $j => $feature)
                        <div class="scroll-reveal flex items-start space-x-4 group bg-white rounded-2xl p-5 shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-x-1" style="transition-delay: {{ $j * 80 }}ms">
                            <div class="w-12 h-12 bg-gradient-to-br {{ $feature['gradient'] }} rounded-2xl flex items-center justify-center text-xl shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-500 shrink-0">
                                {{ $feature['icon'] }}
                            </div>
                            <div>
                                <h3 class="font-bold text-brand-dark text-lg">{{ $feature['title'] }}</h3>
                                <p class="text-gray-500 text-sm mt-1">{{ $feature['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="scroll-reveal">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-br from-brand-primary/10 via-brand-secondary/10 to-brand-accent/10 rounded-[2rem] blur-2xl"></div>
                    <div class="relative bg-white rounded-[2rem] p-8 shadow-xl border border-gray-100">
                        <div class="grid grid-cols-2 gap-5">
                            @php
                                $stats = [
                                    ['emoji' => '🍨', 'value' => '50+', 'label' => 'Flavors', 'bg' => 'from-pink-50 to-rose-100'],
                                    ['emoji' => '😊', 'value' => '10K+', 'label' => 'Happy Customers', 'bg' => 'from-amber-50 to-orange-100'],
                                    ['emoji' => '⭐', 'value' => '4.9', 'label' => 'Rating', 'bg' => 'from-violet-50 to-purple-100'],
                                    ['emoji' => '🏪', 'value' => 'Fresh', 'label' => 'Daily Made', 'bg' => 'from-emerald-50 to-teal-100'],
                                ];
                            @endphp
                            @foreach($stats as $stat)
                                <div class="bg-gradient-to-br {{ $stat['bg'] }} rounded-2xl p-6 text-center group hover:scale-105 transition-transform duration-500">
                                    <span class="text-4xl block mb-3 group-hover:scale-125 transition-transform duration-300">{{ $stat['emoji'] }}</span>
                                    <span class="font-black text-2xl text-brand-dark block">{{ $stat['value'] }}</span>
                                    <p class="text-sm text-gray-500 mt-1">{{ $stat['label'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-28 relative overflow-hidden bg-brand-dark">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--color-brand-primary)_0%,_transparent_70%)] opacity-10"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-brand-primary/50 to-transparent"></div>

    <div class="absolute top-10 left-[15%] w-3 h-3 bg-brand-primary rounded-full animate-bounce-soft opacity-40"></div>
    <div class="absolute bottom-20 right-[20%] w-4 h-4 bg-brand-gold rounded-full animate-bounce-soft opacity-30" style="animation-delay: 1s"></div>

    <div class="max-w-4xl mx-auto px-4 text-center relative z-10 scroll-reveal">
        <span class="text-6xl mb-6 block animate-bounce-soft">🍦</span>
        <h2 class="text-4xl sm:text-6xl font-black text-white mb-6 leading-tight">Ready to Taste <span class="text-gradient">Happiness?</span></h2>
        <p class="text-xl text-gray-400 mb-12 max-w-2xl mx-auto leading-relaxed">Visit us today or reach out to learn more. We are here to make your day sweeter!</p>
        <div class="flex flex-wrap justify-center gap-5">
            <a href="{{ route('products') }}" class="group relative overflow-hidden bg-gradient-to-r from-brand-primary to-brand-secondary text-white px-10 py-5 rounded-2xl font-bold text-lg transition-all duration-500 hover:shadow-2xl hover:shadow-brand-primary/30 hover:scale-105">
                <span class="relative z-10">Browse Menu</span>
                <div class="absolute inset-0 bg-gradient-to-r from-brand-secondary to-brand-primary opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </a>
            <a href="{{ route('contact') }}" class="bg-white/[0.08] backdrop-blur-sm border border-white/[0.15] text-white px-10 py-5 rounded-2xl font-bold text-lg hover:bg-white/[0.15] transition-all duration-500">
                Get in Touch
            </a>
        </div>
    </div>
</section>

@endsection
