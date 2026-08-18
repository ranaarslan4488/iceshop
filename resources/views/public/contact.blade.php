@extends('layouts.app')
@section('title', 'Contact Us')
@section('meta_description', 'Get in touch with ' . ($globalSettings['brand_name'] ?? '') . '. We would love to hear from you!')
@section('dark_hero', true)

@section('content')

{{-- Page Header --}}
<section class="pt-32 pb-20 bg-brand-dark relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,_var(--color-brand-accent)_0%,_transparent_50%)] opacity-15"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_right,_var(--color-brand-primary)_0%,_transparent_50%)] opacity-10"></div>
    <div class="absolute top-24 left-[20%] w-3 h-3 bg-brand-accent rounded-full animate-bounce-soft opacity-40"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center space-x-2 bg-white/[0.08] backdrop-blur-sm text-white px-5 py-2 rounded-full text-sm font-medium mb-6 border border-white/[0.12] animate-fade-in">
            <span class="w-2 h-2 bg-brand-accent rounded-full animate-pulse"></span>
            <span>Get in Touch</span>
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white animate-fade-in-up">Contact Us</h1>
        <p class="text-gray-400 mt-4 text-lg max-w-2xl mx-auto animate-fade-in-up" style="animation-delay: 0.1s">Have a question or want to place an order? We would love to hear from you!</p>
    </div>

    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" class="w-full" preserveAspectRatio="none">
            <path d="M0,30 C480,60 960,0 1440,30 L1440,60 L0,60Z" fill="#faf7f2"/>
        </svg>
    </div>
</section>

<section class="py-20 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-10">
            {{-- Contact Form --}}
            <div class="lg:col-span-3 scroll-reveal">
                <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-xl border border-gray-100">
                    <h2 class="text-2xl font-black text-brand-dark mb-2">Send us a Message</h2>
                    <p class="text-gray-400 text-sm mb-8">Fill out the form and we'll get back to you shortly.</p>

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                        @csrf
                        <input type="text" name="honeypot" value="" class="hidden" tabindex="-1" autocomplete="off">

                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Name <span class="text-brand-primary">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                       class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary focus:bg-white outline-none transition-all duration-300"
                                       placeholder="Your name">
                                @error('name') <p class="text-brand-primary text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                       class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary focus:bg-white outline-none transition-all duration-300"
                                       placeholder="your@email.com">
                                @error('email') <p class="text-brand-primary text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">Phone</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                       class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary focus:bg-white outline-none transition-all duration-300"
                                       placeholder="03XX-XXXXXXX">
                                @error('phone') <p class="text-brand-primary text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-bold text-gray-700 mb-2">Subject</label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                                       class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary focus:bg-white outline-none transition-all duration-300"
                                       placeholder="What's this about?">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-bold text-gray-700 mb-2">Message <span class="text-brand-primary">*</span></label>
                            <textarea name="message" id="message" rows="5" required
                                      class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary focus:bg-white outline-none transition-all duration-300 resize-none"
                                      placeholder="Tell us what you need...">{{ old('message') }}</textarea>
                            @error('message') <p class="text-brand-primary text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <p class="text-xs text-gray-400">* Email or Phone is required so we can get back to you.</p>

                        <button type="submit"
                                class="group relative overflow-hidden w-full sm:w-auto bg-gradient-to-r from-brand-primary to-brand-secondary text-white px-10 py-4 rounded-2xl font-bold text-lg transition-all duration-500 hover:shadow-2xl hover:shadow-brand-primary/25 hover:scale-[1.02]">
                            <span class="relative z-10 flex items-center justify-center space-x-2">
                                <span>Send Message</span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-brand-secondary to-brand-primary opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-6 scroll-reveal">
                <div class="bg-white rounded-3xl p-8 shadow-xl border border-gray-100">
                    <h2 class="text-xl font-black text-brand-dark mb-6">Visit Us</h2>
                    <div class="space-y-5">
                        @php
                            $contactItems = [
                                ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Address', 'value' => $globalSettings['contact_address'] ?? 'Lahore, Pakistan', 'gradient' => 'from-blue-500 to-cyan-500'],
                                ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'title' => 'Phone', 'value' => $globalSettings['contact_phone'] ?? '0300-0000000', 'gradient' => 'from-emerald-500 to-teal-500'],
                                ['icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'title' => 'Email', 'value' => $globalSettings['contact_email'] ?? 'info@alphagelato.com', 'gradient' => 'from-violet-500 to-purple-500'],
                            ];
                        @endphp

                        @foreach($contactItems as $item)
                            <div class="flex items-start space-x-4 group">
                                <div class="w-12 h-12 bg-gradient-to-br {{ $item['gradient'] }} rounded-2xl flex items-center justify-center shrink-0 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-brand-dark text-sm">{{ $item['title'] }}</h3>
                                    <p class="text-gray-500 text-sm mt-0.5">{{ $item['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-8 shadow-xl border border-gray-100">
                    <h2 class="text-xl font-black text-brand-dark mb-6">Opening Hours</h2>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Mon - Thu</span>
                            <span class="font-bold text-brand-dark bg-gray-50 px-3 py-1 rounded-lg">{{ $globalSettings['hours_weekday'] ?? '12-11 PM' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-50">
                            <span class="text-gray-500">Fri - Sat</span>
                            <span class="font-bold text-brand-dark bg-gray-50 px-3 py-1 rounded-lg">{{ $globalSettings['hours_weekend'] ?? '12-12 AM' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-500">Sunday</span>
                            <span class="font-bold text-brand-dark bg-gray-50 px-3 py-1 rounded-lg">{{ $globalSettings['hours_sunday'] ?? '2-11 PM' }}</span>
                        </div>
                    </div>
                </div>

                <div class="relative overflow-hidden bg-gradient-to-br from-brand-primary to-brand-secondary rounded-3xl p-8 text-white text-center shadow-xl">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <div class="text-5xl mb-4 animate-bounce-soft">🍨</div>
                        <h3 class="font-black text-xl mb-2">Craving Something Sweet?</h3>
                        <p class="text-white/80 text-sm mb-5">Visit our store and try our freshly made gelato today!</p>
                        <a href="{{ route('products') }}" class="inline-block bg-white text-brand-primary px-6 py-2.5 rounded-xl font-bold text-sm hover:shadow-lg transition-all">
                            View Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
