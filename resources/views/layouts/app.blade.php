<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', ($globalSettings['brand_description'] ?? ''))">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($globalSettings['brand_name'] ?? '')) - {{ $globalSettings['brand_tagline'] ?? '' }}</title>

    <meta property="og:title" content="@yield('title', ($globalSettings['brand_name'] ?? ''))">
    <meta property="og:description" content="@yield('meta_description', ($globalSettings['brand_description'] ?? ''))">
    <meta property="og:type" content="website">

    @if(!empty($globalSettings['brand_favicon']))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $globalSettings['brand_favicon']) }}">
        <link rel="apple-touch-icon" href="{{ asset('storage/' . $globalSettings['brand_favicon']) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-cream text-gray-800 font-sans antialiased overflow-x-hidden">

    {{-- Header --}}
    @php $darkHero = View::getSection('dark_hero', false); @endphp
    <header x-data="{ open: false, scrolled: false, darkHero: {{ $darkHero ? 'true' : 'false' }} }"
            x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
            :class="scrolled ? 'bg-white/90 backdrop-blur-xl shadow-[0_4px_30px_rgba(0,0,0,0.08)]' : 'bg-transparent'"
            class="fixed top-0 left-0 right-0 z-50 transition-all duration-500">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    @if(!empty($globalSettings['brand_logo']))
                        <img src="{{ asset('storage/' . $globalSettings['brand_logo']) }}" alt="{{ $globalSettings['brand_name'] ?? '' }}" class="h-12 w-auto object-contain group-hover:scale-110 transition-transform duration-500" :class="darkHero && !scrolled ? 'brightness-0 invert' : ''">
                    @else
                        @php $brandInitials = collect(explode(' ', $globalSettings['brand_name'] ?? 'B'))->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->join(''); @endphp
                        <div class="relative">
                            <div class="w-12 h-12 bg-gradient-to-br from-brand-primary via-brand-secondary to-brand-accent rounded-2xl flex items-center justify-center text-white font-black text-lg shadow-lg group-hover:shadow-brand-primary/40 group-hover:scale-110 transition-all duration-500 rotate-3 group-hover:rotate-0">
                                {{ $brandInitials }}
                            </div>
                            <div class="absolute -inset-1 bg-gradient-to-br from-brand-primary to-brand-secondary rounded-2xl blur opacity-30 group-hover:opacity-50 transition-opacity"></div>
                        </div>
                    @endif
                    <div>
                        <span class="text-xl font-black block leading-tight tracking-tight transition-colors duration-500" :class="darkHero && !scrolled ? 'text-white' : 'text-brand-dark'">{{ $globalSettings['brand_name'] ?? '' }}</span>
                        @if(!empty($globalSettings['brand_tagline']))
                            <span class="text-[10px] font-semibold uppercase tracking-[0.2em] hidden sm:block transition-colors duration-500" :class="darkHero && !scrolled ? 'text-brand-primary/80' : 'text-brand-primary'">{{ $globalSettings['brand_tagline'] }}</span>
                        @endif
                    </div>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center space-x-1">
                    @php
                        $navItems = [
                            ['route' => 'home', 'label' => 'Home'],
                            ['route' => 'products', 'label' => 'Menu'],
                            ['route' => 'contact', 'label' => 'Contact'],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="relative px-5 py-2.5 rounded-xl font-medium text-sm transition-all duration-300 group"
                           :class="darkHero && !scrolled
                               ? '{{ request()->routeIs($item['route'] . '*') ? 'text-white bg-white/20' : 'text-white/80 hover:text-white hover:bg-white/10' }}'
                               : '{{ request()->routeIs($item['route'] . '*') ? 'text-brand-primary bg-brand-pink' : 'text-gray-600 hover:text-brand-primary hover:bg-brand-pink/50' }}'">
                            {{ $item['label'] }}
                            @if(request()->routeIs($item['route'] . '*'))
                                <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full" :class="darkHero && !scrolled ? 'bg-white' : 'bg-brand-primary'"></span>
                            @endif
                        </a>
                    @endforeach
                    <a href="{{ route('products') }}"
                       class="ml-4 relative overflow-hidden bg-gradient-to-r from-brand-primary to-brand-secondary text-white px-7 py-2.5 rounded-2xl font-bold text-sm hover:shadow-xl hover:shadow-brand-primary/25 hover:scale-105 transition-all duration-500 group">
                        <span class="relative z-10">Order Now</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-brand-secondary to-brand-primary opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </a>
                </div>

                {{-- Mobile Menu Button --}}
                <button @click="open = !open" class="md:hidden p-2.5 rounded-xl transition-colors" :class="darkHero && !scrolled ? 'hover:bg-white/10' : 'hover:bg-brand-pink'" aria-label="Toggle menu">
                    <svg x-show="!open" class="w-6 h-6 transition-colors duration-500" :class="darkHero && !scrolled ? 'text-white' : 'text-brand-dark'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" x-cloak class="w-6 h-6 transition-colors duration-500" :class="darkHero && !scrolled ? 'text-white' : 'text-brand-dark'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu --}}
            <div x-show="open" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 -translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95 -translate-y-4"
                 class="md:hidden bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl mt-2 p-5 space-y-1 mb-4 border border-gray-100">
                <a href="{{ route('home') }}" class="block px-5 py-3.5 rounded-2xl font-medium transition-all {{ request()->routeIs('home') ? 'bg-gradient-to-r from-brand-primary/10 to-brand-secondary/10 text-brand-primary' : 'hover:bg-gray-50' }}">Home</a>
                <a href="{{ route('products') }}" class="block px-5 py-3.5 rounded-2xl font-medium transition-all {{ request()->routeIs('products*') ? 'bg-gradient-to-r from-brand-primary/10 to-brand-secondary/10 text-brand-primary' : 'hover:bg-gray-50' }}">Menu</a>
                <a href="{{ route('contact') }}" class="block px-5 py-3.5 rounded-2xl font-medium transition-all {{ request()->routeIs('contact') ? 'bg-gradient-to-r from-brand-primary/10 to-brand-secondary/10 text-brand-primary' : 'hover:bg-gray-50' }}">Contact</a>
                <a href="{{ route('products') }}" class="block text-center bg-gradient-to-r from-brand-primary to-brand-secondary text-white px-6 py-3.5 rounded-2xl font-bold mt-3">Order Now</a>
            </div>
        </nav>
    </header>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="fixed top-24 right-4 z-50 bg-gradient-to-r from-emerald-500 to-teal-500 text-white px-6 py-4 rounded-2xl shadow-2xl shadow-emerald-500/25 flex items-center space-x-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="relative bg-brand-dark overflow-hidden">
        {{-- Decorative gradient --}}
        <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-brand-primary/50 to-transparent"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-primary/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-brand-secondary/5 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8">
                {{-- Brand --}}
                <div class="lg:col-span-1">
                    <div class="flex items-center space-x-3 mb-5">
                        @if(!empty($globalSettings['brand_logo']))
                            <img src="{{ asset('storage/' . $globalSettings['brand_logo']) }}" alt="{{ $globalSettings['brand_name'] ?? '' }}" class="h-11 w-auto object-contain brightness-0 invert">
                        @else
                            @php $footerInitials = collect(explode(' ', $globalSettings['brand_name'] ?? 'B'))->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->join(''); @endphp
                            <div class="w-11 h-11 bg-gradient-to-br from-brand-primary to-brand-secondary rounded-2xl flex items-center justify-center text-white font-black text-sm shadow-lg">{{ $footerInitials }}</div>
                        @endif
                        <span class="text-xl font-black text-white">{{ $globalSettings['brand_name'] ?? '' }}</span>
                    </div>
                    @if(!empty($globalSettings['brand_description']))
                        <p class="text-gray-400 text-sm leading-relaxed mb-6">{{ $globalSettings['brand_description'] }}</p>
                    @endif
                    {{-- Social Links --}}
                    @include('partials.social-links', ['style' => 'footer'])
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="font-bold text-white mb-5 text-sm uppercase tracking-wider">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-brand-primary transition-colors duration-300 text-sm flex items-center space-x-2 group"><span class="w-1.5 h-1.5 bg-gray-600 rounded-full group-hover:bg-brand-primary transition-colors"></span><span>Home</span></a></li>
                        <li><a href="{{ route('products') }}" class="text-gray-400 hover:text-brand-primary transition-colors duration-300 text-sm flex items-center space-x-2 group"><span class="w-1.5 h-1.5 bg-gray-600 rounded-full group-hover:bg-brand-primary transition-colors"></span><span>Our Menu</span></a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-brand-primary transition-colors duration-300 text-sm flex items-center space-x-2 group"><span class="w-1.5 h-1.5 bg-gray-600 rounded-full group-hover:bg-brand-primary transition-colors"></span><span>Contact Us</span></a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h3 class="font-bold text-white mb-5 text-sm uppercase tracking-wider">Contact</h3>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start space-x-3 text-gray-400">
                            <svg class="w-5 h-5 mt-0.5 text-brand-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $globalSettings['contact_address'] ?? '' }}</span>
                        </li>
                        <li class="flex items-center space-x-3 text-gray-400">
                            <svg class="w-5 h-5 text-brand-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $globalSettings['contact_phone'] ?? '' }}</span>
                        </li>
                        <li class="flex items-center space-x-3 text-gray-400">
                            <svg class="w-5 h-5 text-brand-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ $globalSettings['contact_email'] ?? '' }}</span>
                        </li>
                    </ul>
                </div>

                {{-- Hours --}}
                <div>
                    <h3 class="font-bold text-white mb-5 text-sm uppercase tracking-wider">Opening Hours</h3>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex justify-between"><span>Mon - Thu</span><span class="text-white font-medium">{{ $globalSettings['hours_weekday'] ?? '' }}</span></li>
                        <li class="flex justify-between"><span>Fri - Sat</span><span class="text-white font-medium">{{ $globalSettings['hours_weekend'] ?? '' }}</span></li>
                        <li class="flex justify-between"><span>Sunday</span><span class="text-white font-medium">{{ $globalSettings['hours_sunday'] ?? '' }}</span></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 mt-16 pt-8 flex flex-col sm:flex-row justify-between items-center text-gray-500 text-sm space-y-4 sm:space-y-0">
                <p>&copy; {{ date('Y') }} {{ $globalSettings['brand_name'] ?? '' }}. All rights reserved.</p>
                <p>Developed by <a href="https://clickpayshop.com" target="_blank" rel="noopener noreferrer" class="text-brand-primary hover:text-brand-secondary transition-colors font-medium">ClickPayShop</a></p>
            </div>
        </div>
    </footer>

    {{-- Sticky vertical social bar (right edge) --}}
    @include('partials.social-links', ['style' => 'sticky'])

    <style>[x-cloak] { display: none !important; }</style>
</body>
</html>
