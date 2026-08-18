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
                    <div class="flex space-x-3">
                        @if(!empty($globalSettings['social_facebook']))
                        <a href="{{ $globalSettings['social_facebook'] }}" target="_blank" rel="noopener" class="w-10 h-10 bg-white/10 hover:bg-brand-primary rounded-xl flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        @endif
                        @if(!empty($globalSettings['social_instagram']))
                        <a href="{{ $globalSettings['social_instagram'] }}" target="_blank" rel="noopener" class="w-10 h-10 bg-white/10 hover:bg-gradient-to-br hover:from-purple-500 hover:to-pink-500 rounded-xl flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        @endif
                        @if(!empty($globalSettings['social_whatsapp']))
                        <a href="{{ $globalSettings['social_whatsapp'] }}" target="_blank" rel="noopener" class="w-10 h-10 bg-white/10 hover:bg-green-500 rounded-xl flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                        @endif
                    </div>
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
                <p>Developed by <a href="mailto:info@clickpayshop.com" class="text-brand-primary hover:text-brand-secondary transition-colors font-medium">ClickPayShop</a></p>
            </div>
        </div>
    </footer>

    <style>[x-cloak] { display: none !important; }</style>
</body>
</html>
