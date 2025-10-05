<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Souqwe Admin') }}</title>
    @filamentStyles
</head>
<body class="min-h-screen bg-surface text-gray-800 dark:bg-darksurface dark:text-gray-100 transition-colors duration-300">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-64 bg-gradient-to-b from-primary to-secondary text-white flex flex-col shadow-lg">
            <div class="p-6 text-2xl font-semibold border-b border-white/10">
                🛍️ Souqwe
            </div>
            <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-2">
                @foreach (filament()->getNavigation() as $group)
                    <div>
                        <p class="uppercase text-xs text-white/60 mb-1">{{ $group->getLabel() }}</p>
                        @foreach ($group->getItems() as $item)
                            <a href="{{ $item->getUrl() }}" class="flex items-center gap-2 p-2 rounded-lg hover:bg-white/10 transition">
                                <x-filament::icon :icon="$item->getIcon()" class="w-5 h-5"/>
                                <span>{{ $item->getLabel() }}</span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>
        </aside>

        {{-- Content --}}
        <main class="flex-1 bg-surface dark:bg-darksurface p-8">
            <header class="flex justify-between items-center mb-8 border-b border-gray-200 dark:border-gray-700 pb-4">
                <h1 class="text-2xl font-bold text-primary">لوحة التحكم - Souqwe</h1>
                <div class="flex items-center gap-4">
                    {{-- وضع ليلي --}}
                    <button 
                        x-data="{ dark: $store.darkMode }"
                        x-on:click="$store.darkMode = !$store.darkMode"
                        class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800"
                        title="Toggle Dark Mode">
                        <x-filament::icon icon="heroicon-o-moon" class="w-5 h-5"/>
                    </button>

                    {{-- صورة المستخدم --}}
                    <x-filament::dropdown>
                        <x-slot name="trigger">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" class="w-9 h-9 rounded-full border border-gray-300 dark:border-gray-700"/>
                        </x-slot>
                        <x-filament::dropdown.list>
                            <x-filament::dropdown.list.item>الملف الشخصي</x-filament::dropdown.list.item>
                            <x-filament::dropdown.list.item>تسجيل الخروج</x-filament::dropdown.list.item>
                        </x-filament::dropdown.list>
                    </x-filament::dropdown>
                </div>
            </header>

            {{-- المحتوى --}}
            <div class="grid gap-6 fade-in-up fade-delay-1">
    {{ $slot }}
</div>
        </main>
    </div>

    @filamentScripts
</body>
</html>
