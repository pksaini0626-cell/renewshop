@props([
    'title',
    'url' => url()->current(),
    'price' => null,
])

@php
    $priceText = $price ? ' - ₹' . number_format((float) $price) : '';
    $shareText = "Check out {$title}{$priceText} on RenewShop (renewshop.in): {$url}";
    $encodedUrl = urlencode($url);
    $encodedText = urlencode($shareText);
    $encodedTitle = urlencode("{$title}{$priceText} | RenewShop");
@endphp

<div class="pt-4 border-t border-slate-200/80" x-data="{ copied: false }">
    <div class="flex flex-wrap items-center gap-2">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 mr-1">Share:</span>

        {{-- WhatsApp --}}
        <a href="https://wa.me/?text={{ $encodedText }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Share on WhatsApp"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold transition">
            WhatsApp
        </a>

        {{-- Facebook --}}
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Share on Facebook"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold transition">
            Facebook
        </a>

        {{-- X / Twitter --}}
        <a href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $encodedUrl }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Share on X"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold transition">
            X
        </a>

        {{-- LinkedIn --}}
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $encodedUrl }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Share on LinkedIn"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-semibold transition">
            LinkedIn
        </a>

        {{-- Copy Link --}}
        <button type="button"
                @click="navigator.clipboard.writeText(@js($url)); copied = true; setTimeout(() => copied = false, 2000)"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition cursor-pointer">
            <span x-show="!copied">Copy Link</span>
            <span x-show="copied" x-cloak class="text-emerald-700">Copied!</span>
        </button>
    </div>
</div>
