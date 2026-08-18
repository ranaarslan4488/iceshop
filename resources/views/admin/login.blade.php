<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login - {{ $globalSettings['brand_name'] ?? '' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-brand-dark via-brand-accent to-brand-secondary min-h-screen flex items-center justify-center font-sans p-4">

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            @if(!empty($globalSettings['brand_logo']))
                <img src="{{ asset('storage/' . $globalSettings['brand_logo']) }}" alt="{{ $globalSettings['brand_name'] ?? '' }}" class="h-16 w-auto object-contain mx-auto mb-4 brightness-0 invert">
            @else
                @php $loginInitials = collect(explode(' ', $globalSettings['brand_name'] ?? 'B'))->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->join(''); @endphp
                <div class="w-16 h-16 bg-gradient-to-br from-brand-primary to-brand-gold rounded-full flex items-center justify-center text-white font-bold text-2xl mx-auto shadow-2xl mb-4">{{ $loginInitials }}</div>
            @endif
            <h1 class="text-2xl font-bold text-white">{{ $globalSettings['brand_name'] ?? '' }}</h1>
            <p class="text-gray-400 text-sm mt-1">Admin Panel</p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-2xl">
            <h2 class="text-xl font-bold text-brand-dark mb-6">Sign In</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-xl mb-6">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all"
                           placeholder="your@email.com">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all"
                           placeholder="Enter your password">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                    <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-brand-primary to-pink-500 text-white py-3.5 rounded-xl font-bold text-lg hover:shadow-xl transition-all duration-300">
                    Sign In
                </button>
            </form>
        </div>

        <p class="text-center text-gray-500 text-sm mt-6">
            <a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition-colors">&larr; Back to website</a>
        </p>
    </div>
</body>
</html>
