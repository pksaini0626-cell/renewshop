@props(['class' => 'text-2xl sm:text-[26px]'])

<span {{ $attributes->merge(['class' => "inline-flex items-baseline font-extrabold tracking-tight leading-none select-none text-slate-900 dark:text-white {$class}"]) }} style="display: inline-flex; align-items: baseline; font-weight: 800; letter-spacing: -0.025em; line-height: 1; user-select: none;" aria-label="renewshop">
    <span class="text-emerald-600 dark:text-emerald-400" style="color: #059669;">renew</span><span>sh</span><svg
        class="inline-block w-[0.68em] h-[0.68em] mx-[0.02em] translate-y-[0.04em] text-emerald-600 dark:text-emerald-400 shrink-0"
        style="display: inline-block; width: 0.68em; height: 0.68em; margin-left: 0.02em; margin-right: 0.02em; transform: translateY(0.04em); color: #059669; flex-shrink: 0;"
        viewBox="0 0 24 24"
        fill="none"
        aria-hidden="true"
    >
        <circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="3.2" />
        <circle cx="9.2" cy="10" r="1.35" fill="currentColor" />
        <circle cx="14.8" cy="10" r="1.35" fill="currentColor" />
        <path d="M8.5 14.2C9.5 15.8 10.7 16.4 12 16.4C13.3 16.4 14.5 15.8 15.5 14.2" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" />
    </svg><span>p</span>
</span>
