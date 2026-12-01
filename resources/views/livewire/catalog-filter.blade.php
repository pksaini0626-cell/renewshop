<div class="space-y-6">
    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Search Devices</label>
                <input type="text" wire:model.live.debounce.300ms="search"
                       placeholder="Search ThinkPad, MacBook, iPad, iPhone..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            </div>

            @if($lockedCategory === null)
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Category</label>
                    <select wire:model.live="category"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat['slug'] }}">{{ $cat['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Brand</label>
                <select wire:model.live="brand"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600">
                    <option value="">All Brands</option>
                    @foreach($facets['brands'] ?? [] as $b)
                        <option value="{{ $b }}">{{ $b }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Quality Grade</label>
                <select wire:model.live="qualityGrade"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600">
                    <option value="">All Grades</option>
                    @foreach($facets['quality_grades'] ?? [] as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Sort By</label>
                <select wire:model.live="sort"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-emerald-600">
                    @foreach($facets['sort_options'] ?? [] as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2">
                    <input type="number" wire:model.live.debounce.400ms="minPrice" placeholder="Min &#8377;"
                           class="w-24 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                    <span class="text-slate-400 text-xs">to</span>
                    <input type="number" wire:model.live.debounce.400ms="maxPrice" placeholder="Max &#8377;"
                           class="w-24 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" wire:model.live="inStockOnly"
                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                    In Stock Only
                </label>
            </div>

            <div class="flex items-center gap-3">
                <span wire:loading class="text-xs text-emerald-600 font-medium">Updating...</span>
                <button type="button" wire:click="resetFilters"
                        class="text-xs font-semibold text-slate-600 hover:text-slate-900 underline">
                    Reset Filters
                </button>
            </div>
        </div>
    </div>

    {{-- Results --}}
    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($products as $product)
                @include('storefront.partials.product-card', ['product' => $product])
            @endforeach
        </div>

        <div class="pt-4">
            {{ $products->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl border border-slate-200 p-10 text-center">
            <p class="text-slate-700 font-medium mb-2">No renewed devices match your current filters.</p>
            <p class="text-sm text-slate-500 mb-4">Try clearing filters or message us on WhatsApp (7900040080) for custom B2B/bulk availability.</p>
            <button type="button" wire:click="resetFilters"
                    class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                Clear All Filters
            </button>
        </div>
    @endif
</div>
