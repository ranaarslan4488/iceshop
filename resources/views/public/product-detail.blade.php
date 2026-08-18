@extends('layouts.app')
@section('title', $product->name)
@section('meta_description', $product->short_description ?? Str::limit($product->description, 155))

@section('content')

<section class="pt-28 pb-20 bg-brand-cream min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-8 flex items-center space-x-2 text-sm animate-fade-in">
            <a href="{{ route('home') }}" class="text-gray-400 hover:text-brand-primary transition-colors">Home</a>
            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('products') }}" class="text-gray-400 hover:text-brand-primary transition-colors">Menu</a>
            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-brand-primary font-semibold">{{ $product->name }}</span>
        </nav>

        <div class="grid lg:grid-cols-2 gap-12 items-start">
            {{-- Product Image --}}
            <div class="animate-fade-in">
                <div class="relative group">
                    <div class="absolute -inset-3 bg-gradient-to-br from-brand-primary/10 via-brand-secondary/10 to-brand-accent/10 rounded-[2rem] blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative bg-white rounded-3xl overflow-hidden shadow-xl border border-gray-100">
                        <div class="relative h-80 sm:h-[500px] bg-gray-50">
                            @if(file_exists(public_path('storage/' . $product->image_path)))
                                <img src="{{ $product->image_url }}" alt="{{ $product->image_alt ?? $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-brand-pink to-brand-lavender flex items-center justify-center">
                                    <span class="text-9xl">🍨</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Product Info --}}
            <div class="animate-fade-in-up">
                <div class="flex flex-wrap items-center gap-2 mb-5">
                    @if($product->category)
                        <a href="{{ route('products', ['category' => $product->category]) }}" class="bg-brand-primary/10 text-brand-primary text-sm font-bold px-4 py-1.5 rounded-xl hover:bg-brand-primary/20 transition-colors">{{ $product->category }}</a>
                    @endif
                    @if($product->is_featured)
                        <span class="bg-brand-gold/10 text-brand-gold text-sm font-bold px-4 py-1.5 rounded-xl flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>Featured</span>
                        </span>
                    @endif
                </div>

                <h1 class="text-4xl sm:text-5xl font-black text-brand-dark mb-5 leading-tight">{{ $product->name }}</h1>

                <div class="flex items-center space-x-4 mb-8">
                    <span class="text-4xl font-black text-gradient">{{ $product->formatted_price }}</span>
                    <span class="bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1.5 rounded-lg">In Stock</span>
                </div>

                <div class="prose prose-lg text-gray-500 mb-10 leading-relaxed">
                    {!! nl2br(e($product->description)) !!}
                </div>

                <div class="flex flex-wrap gap-4 mb-10">
                    <a href="{{ route('contact') }}" class="group relative overflow-hidden bg-gradient-to-r from-brand-primary to-brand-secondary text-white px-9 py-4 rounded-2xl font-bold text-lg transition-all duration-500 hover:shadow-2xl hover:shadow-brand-primary/25 hover:scale-105">
                        <span class="relative z-10 flex items-center space-x-2">
                            <span>Order Now</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-brand-secondary to-brand-primary opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </a>
                    <a href="{{ route('products') }}" class="bg-white border-2 border-gray-200 text-gray-700 px-9 py-4 rounded-2xl font-bold text-lg hover:border-brand-primary hover:text-brand-primary transition-all duration-300">
                        Back to Menu
                    </a>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($related->count())
            <div class="mt-24">
                <h2 class="text-3xl font-black text-brand-dark mb-10 scroll-reveal">You May Also Like</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($related as $i => $item)
                        <div class="scroll-reveal" style="transition-delay: {{ $i * 100 }}ms">
                            <a href="{{ route('products.show', $item->slug) }}" class="block group">
                                <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-700 hover:-translate-y-3 card-glow">
                                    <div class="relative h-52 overflow-hidden bg-gray-50">
                                        @if(file_exists(public_path('storage/' . $item->image_path)))
                                            <img src="{{ $item->image_url }}" alt="{{ $item->image_alt ?? $item->name }}"
                                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" loading="lazy">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-brand-pink to-brand-lavender flex items-center justify-center">
                                                <span class="text-5xl">🍨</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-5">
                                        <h3 class="font-bold text-lg text-brand-dark group-hover:text-brand-primary transition-colors">{{ $item->name }}</h3>
                                        <span class="text-brand-primary font-black text-xl mt-2 block">{{ $item->formatted_price }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
