@php
    $inStock = $product['in_stock'] ?? false;
    $grade = $product['quality_grade_label'] ?? ($product['quality_grade'] ?? 'Renewed');
    $conditionType = $product['condition_type'] ?? 'refurbished';
    $conditionLabel = match ($conditionType) {
        'openbox' => 'Open Box',
        'new' => 'Brand New / New',
        default => 'Refurbished',
    };
    $conditionBadgeClass = match ($conditionType) {
        'openbox' => 'bg-amber-500 text-white',
        'new' => 'bg-emerald-600 text-white',
        default => 'bg-sky-600 text-white',
    };
@endphp

<article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm card-hover flex flex-col">
    <a href="{{ $product['url'] }}" class="relative block aspect-[4/3] bg-slate-100 overflow-hidden">
        @if(!empty($product['primary_image_url']))
            <img src="{{ $product['primary_image_url'] }}" alt="{{ $product['title'] }}"
                 class="w-full h-full object-cover hover:scale-105 transition duration-300" loading="lazy">
        @else
            <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs">No Image</div>
        @endif

        <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
            <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-900/85 text-white backdrop-blur-sm">
                {{ $grade }}
            </span>
            <span class="px-2.5 py-1 rounded-md text-xs font-semibold {{ $conditionBadgeClass }}">
                {{ $conditionLabel }}
            </span>
        </div>

        @if(!empty($product['discount_percentage']))
            <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md text-xs font-bold bg-emerald-600 text-white">
                -{{ $product['discount_percentage'] }}%
            </span>
        @endif
    </a>

    <div class="p-4 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-1">
            <span>{{ $product['brand'] }}</span>
            <span class="{{ $inStock ? 'text-emerald-700 font-medium' : 'text-rose-600 font-medium' }}">
                {{ $inStock ? 'In Stock' : 'Out of Stock' }}
            </span>
        </div>

        <h3 class="font-semibold text-slate-900 text-sm sm:text-base leading-snug line-clamp-2 mb-2">
            <a href="{{ $product['url'] }}" class="hover:text-emerald-700 transition">
                {{ $product['title'] }}
            </a>
        </h3>

        <div class="mt-auto pt-2">
            <div class="flex items-baseline gap-2 mb-3">
                <span class="text-lg font-bold text-slate-900">
                    &#8377;{{ number_format((float) $product['price'], 0) }}
                </span>
                @if(!empty($product['compare_at_price']) && $product['compare_at_price'] > $product['price'])
                    <span class="text-xs text-slate-400 line-through">
                        &#8377;{{ number_format((float) $product['compare_at_price'], 0) }}
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-2">
                <a href="{{ $product['url'] }}"
                   class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Details
                </a>
                <a href="{{ $product['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-.984-.328-1.688-.641-2.969-1.281-4.906-4.281-5.063-4.484-.141-.203-1.203-1.609-1.203-3.063 0-1.453.766-2.172 1.031-2.469.266-.297.594-.375.797-.375h.563c.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.094.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.188.313.813 1.344 1.75 2.172 1.203 1.078 2.219 1.406 2.531 1.563.313.156.5.125.688-.078.188-.219.797-.922 1.016-1.234.203-.313.422-.266.703-.156.297.109 1.844.875 2.156 1.031.313.156.516.234.594.359.078.141.078.797-.172 1.5z"/>
                    </svg>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
</article>
