<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} Admin</title>
    @filamentStyles
</head>
<body class="min-h-screen bg-surface text-gray-800 dark:bg-darksurface dark:text-gray-100">
    <div class="flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-gradient-to-b from-primary to-secondary text-white min-h-screen shadow-md">
            <div class="p-6 font-bold text-xl">🛍️ Slmne Store</div>
            <nav class="px-4 space-y-2">
                @foreach (filament()->getNavigation() as $group)
                    <div>
                        <p class="uppercase text-xs text-white/60 mb-1">{{ $group->getLabel() }}</p>
                        @foreach ($group->getItems() as $item)
                            <a href="{{ $item->getUrl() }}" class="flex items-center p-2 rounded-lg hover:bg-white/10 transition">
                                <x-filament::icon :icon="$item->getIcon()" class="w-5 h-5 mr-2"/>
                                <span>{{ $item->getLabel() }}</span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>
        </aside>

        {{-- Content --}}
        <main class="flex-1 p-8">
            <header class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-primary">Dashboard</h1>
                <div class="flex items-center gap-4">
                    <x-filament::button color="primary">+ New Product</x-filament::button>
                    <x-filament::dropdown>
                        <x-slot name="trigger">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" class="w-8 h-8 rounded-full" />
                        </x-slot>
                        <x-filament::dropdown.list>
                            <x-filament::dropdown.list.item>
                                Profile
                            </x-filament::dropdown.list.item>
                            <x-filament::dropdown.list.item>
                                Logout
                            </x-filament::dropdown.list.item>
                        </x-filament::dropdown.list>
                    </x-filament::dropdown>
                </div>
            </header>

            <div class="grid grid-cols-4 gap-6">
                {{ $slot }}
            </div>
        </main>
    </div>
    @filamentScripts
</body>
</html>
