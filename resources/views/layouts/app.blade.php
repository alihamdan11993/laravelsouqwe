<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Souqwe Store</title>

    {{-- Vite --}}
    @vite(['resources/css/app.css','resources/js/app.js'])

    {{-- Tailwind via CDN كـ fallback --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">

    {{-- Header --}}
    <header class="bg-white shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="/" class="text-xl font-bold text-orange-600">Souqwe</a>

            <!-- Search -->
            <div class="flex-1 px-6">
                <input type="text" placeholder="{{ __('messages.search') }}..." 
                    class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring focus:border-orange-500">
            </div>

            <!-- Icons -->
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-orange-500">👤</a>
                <a href="#" class="hover:text-orange-500">🛒</a>
                <a href="#" class="hover:text-orange-500">❤️</a>

                {{-- Language Switcher --}}
                <div>
                    <a href="{{ url('lang/ar') }}" class="px-2 {{ app()->getLocale() === 'ar' ? 'font-bold text-orange-600' : '' }}">🇸🇦</a>
                    <a href="{{ url('lang/en') }}" class="px-2 {{ app()->getLocale() === 'en' ? 'font-bold text-orange-600' : '' }}">🇺🇸</a>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 py-10 mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
            <h3 class="text-lg font-bold mb-4">{{ __('messages.about') }}</h3>
            <p>{{ __('messages.about_text') }}</p>
        </div>
        <div>
            <h3 class="text-lg font-bold mb-4">{{ __('messages.quick_links') }}</h3>
            <ul class="space-y-2">
                <li><a href="/" class="hover:text-white">{{ __('messages.home') }}</a></li>
                <li><a href="#" class="hover:text-white">{{ __('messages.categories') }}</a></li>
                <li><a href="#" class="hover:text-white">{{ __('messages.offers') }}</a></li>
                <li><a href="#" class="hover:text-white">{{ __('messages.contact') }}</a></li>
            </ul>
        </div>
        <div>
            <h3 class="text-lg font-bold mb-4">{{ __('messages.follow_us') }}</h3>
            <div class="flex space-x-4 {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }}">
                <a href="#" class="hover:text-white">🌐</a>
                <a href="#" class="hover:text-white">📘</a>
                <a href="#" class="hover:text-white">🐦</a>
                <a href="#" class="hover:text-white">📸</a>
            </div>
        </div>
    </div>
    <div class="text-center text-sm text-gray-500 mt-6">
        © {{ date('Y') }} Souqwe. {{ __('messages.rights') }}
    </div>
</footer>

</body>
</html>
