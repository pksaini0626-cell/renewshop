@extends('layouts.storefront')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="mb-6">
            <nav class="text-xs text-slate-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-emerald-700">Home</a>
                <span class="mx-1.5">/</span>
                <span class="text-slate-800 font-medium">All Renewed Devices</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Renewed Laptops, Tablets &amp; Smartphones</h1>
            <p class="text-sm text-slate-600 mt-1">100% Prepaid Only (No COD) • Pan-India Self-Shipping from Delhi • WhatsApp/Call: 7900040080</p>
        </div>

        @livewire('catalog-filter', ['initialFilters' => $filters ?? []])
    </section>
@endsection
