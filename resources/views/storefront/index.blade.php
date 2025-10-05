@extends('layouts.app')

@section('content')
    {{-- Hero Banner --}}
    <section class="bg-gradient-to-r from-orange-500 to-pink-500 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                {{ __('messages.welcome_title') }}
            </h1>
            <p class="text-lg md:text-xl mb-6">
                {{ __('messages.welcome_subtitle') }}
            </p>
            <a href="#categories" class="bg-white text-orange-600 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100">
                {{ __('messages.shop_now') }}
            </a>
        </div>
    </section>

    {{-- Categories --}}
    <section id="categories" class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">{{ __('messages.categories') }}</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg text-center">
                    📱 <h3 class="font-semibold mt-2">{{ __('messages.category_electronics') }}</h3>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg text-center">
                    👕 <h3 class="font-semibold mt-2">{{ __('messages.category_fashion') }}</h3>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg text-center">
                    🏠 <h3 class="font-semibold mt-2">{{ __('messages.category_home') }}</h3>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg text-center">
                    💄 <h3 class="font-semibold mt-2">{{ __('messages.category_beauty') }}</h3>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Products --}}
    <section id="products" class="py-12">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">{{ __('messages.featured_products') }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg">
                    <img src="https://via.placeholder.com/200" alt="Product" class="w-full rounded">
                    <h3 class="mt-2 font-semibold">{{ __('messages.product_sample') }} 1</h3>
                    <p class="text-orange-600 font-bold mt-1">$25</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg">
                    <img src="https://via.placeholder.com/200" alt="Product" class="w-full rounded">
                    <h3 class="mt-2 font-semibold">{{ __('messages.product_sample') }} 2</h3>
                    <p class="text-orange-600 font-bold mt-1">$30</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg">
                    <img src="https://via.placeholder.com/200" alt="Product" class="w-full rounded">
                    <h3 class="mt-2 font-semibold">{{ __('messages.product_sample') }} 3</h3>
                    <p class="text-orange-600 font-bold mt-1">$40</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg">
                    <img src="https://via.placeholder.com/200" alt="Product" class="w-full rounded">
                    <h3 class="mt-2 font-semibold">{{ __('messages.product_sample') }} 4</h3>
                    <p class="text-orange-600 font-bold mt-1">$50</p>
                </div>
            </div>
        </div>
    </section>
@endsection
