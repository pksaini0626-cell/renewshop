@extends('layouts.storefront')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="mb-6">
            <nav class="text-xs text-slate-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-emerald-700">Home</a>
                <span class="mx-1.5">/</span>
                <a href="{{ route('catalog.index') }}" class="hover:text-emerald-700">Catalog</a>
                <span class="mx-1.5">/</span>
                <span class="text-slate-800 font-medium">{{ $category['name'] }}</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Renewed {{ $category['name'] }}</h1>
            @if(!empty($category['description']))
                <p class="text-sm text-slate-600 mt-1 max-w-3xl">{{ $category['description'] }}</p>
            @endif
        </div>

        @livewire('catalog-filter', [
            'lockedCategory' => $category['slug'],
            'initialFilters' => $filters ?? [],
        ])
    </section>
@endsection
