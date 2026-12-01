@props([
    'productId',
])

@php
    $variants = \App\Models\ProductVariant::query()
        ->where('product_id', $productId)
        ->active()
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get()
        ->map(fn ($v) => [
            'id' => $v->id,
            'ram' => $v->ram,
            'storage' => $v->storage,
            'screen_size' => $v->screen_size,
            'price' => (float) $v->price,
            'compare_at_price' => $v->compare_at_price ? (float) $v->compare_at_price : null,
            'stock_quantity' => (int) $v->stock_quantity,
            'is_default' => (bool) $v->is_default,
            'summary' => $v->summary(),
        ])
        ->values();

    $rams = $variants->pluck('ram')->filter()->unique()->values();
    $storages = $variants->pluck('storage')->filter()->unique()->values();
    $screens = $variants->pluck('screen_size')->filter()->unique()->values();
    $defaultVariant = $variants->firstWhere('is_default', true) ?? $variants->first();
@endphp

@if($variants->isNotEmpty())
<div class="rounded-xl bg-white border border-slate-200 p-4 space-y-3"
     x-data="{
        variants: @js($variants),
        ram: @js($defaultVariant['ram'] ?? null),
        storage: @js($defaultVariant['storage'] ?? null),
        screen: @js($defaultVariant['screen_size'] ?? null),
        get matched() {
            return this.variants.find(v =>
                (!this.ram || v.ram === this.ram) &&
                (!this.storage || v.storage === this.storage) &&
                (!this.screen || v.screen_size === this.screen)
            ) || null;
        },
        notify() {
            const v = this.matched;
            window.dispatchEvent(new CustomEvent('variant-selected', {
                detail: v ? v : { id: null, summary: '', unavailable: true }
            }));
        }
     }"
     x-init="notify()">

    @if($rams->isNotEmpty())
        <div>
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">RAM</span>
            <div class="flex flex-wrap gap-2">
                @foreach($rams as $option)
                    <button type="button"
                            @click="ram = @js($option); notify()"
                            :class="ram === @js($option) ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-slate-400'"
                            class="px-3 py-1.5 rounded-lg border text-xs font-semibold transition cursor-pointer">
                        {{ $option }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    @if($storages->isNotEmpty())
        <div>
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Storage</span>
            <div class="flex flex-wrap gap-2">
                @foreach($storages as $option)
                    <button type="button"
                            @click="storage = @js($option); notify()"
                            :class="storage === @js($option) ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-slate-400'"
                            class="px-3 py-1.5 rounded-lg border text-xs font-semibold transition cursor-pointer">
                        {{ $option }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    @if($screens->isNotEmpty())
        <div>
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Screen Size</span>
            <div class="flex flex-wrap gap-2">
                @foreach($screens as $option)
                    <button type="button"
                            @click="screen = @js($option); notify()"
                            :class="screen === @js($option) ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-slate-400'"
                            class="px-3 py-1.5 rounded-lg border text-xs font-semibold transition cursor-pointer">
                        {{ $option }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    <div class="pt-1 text-xs">
        <template x-if="matched">
            <span class="inline-flex items-center gap-1.5 font-medium text-emerald-700">
                <span x-text="matched.summary"></span>
                <span x-text="matched.stock_quantity > 0 ? '• In Stock (' + matched.stock_quantity + ')' : '• Out of Stock'"
                      :class="matched.stock_quantity > 0 ? 'text-emerald-700' : 'text-rose-600'"></span>
            </span>
        </template>
        <template x-if="!matched">
            <span class="font-medium text-amber-700">This combination is currently unavailable. Please choose another option.</span>
        </template>
    </div>
</div>
@endif
