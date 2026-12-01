<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#059669">
    <title>{{ $seo['meta_title'] ?? 'RenewShop.in — Renewed Laptops, Tablets & Smartphones in India' }}</title>
    @if(!empty($seo['meta_description']))
        <meta name="description" content="{{ $seo['meta_description'] }}">
    @endif
    @if(!empty($seo['robots']))
        <meta name="robots" content="{{ $seo['robots'] }}">
    @endif
    @if(!empty($seo['canonical_url']))
        <link rel="canonical" href="{{ $seo['canonical_url'] }}">
    @endif

    {{-- OpenGraph --}}
    @php
        $ogImage = $seo['og_image'] ?? asset('images/og-banner.png');
        $ogTitle = $seo['og_title'] ?? ($seo['meta_title'] ?? 'RenewShop.in');
        $ogDescription = $seo['og_description'] ?? ($seo['meta_description'] ?? 'Certified renewed laptops, tablets & smartphones in India.');
    @endphp
    <meta property="og:site_name" content="RenewShop.in">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
    @if(!empty($seo['canonical_url']))
        <meta property="og:url" content="{{ $seo['canonical_url'] }}">
    @endif
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:alt" content="{{ $ogTitle }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    {{-- JSON-LD Structured Data --}}
    @foreach($seo['json_ld'] ?? [] as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900">
    @php
        $waUrl = $contact['whatsapp_url'] ?? 'https://wa.me/917900040080';
        $callUrl = $contact['call_url'] ?? 'tel:+917900040080';
        $phoneDisplay = $contact['phone_display'] ?? '7900040080';
    @endphp

    {{-- Top Policy & Quick-Connect Bar --}}
    <div class="bg-slate-900 text-slate-100 text-xs sm:text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                <span class="inline-flex items-center gap-1.5 font-semibold text-amber-300">
                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                    100% Prepaid Only (No COD)
                </span>
                <span class="hidden sm:inline text-slate-500">|</span>
                <span class="text-slate-300">Delhi-Based Pan-India Self-Shipping</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1 text-emerald-400 hover:text-emerald-300 font-medium">
                    WhatsApp: {{ $phoneDisplay }}
                </a>
                <span class="text-slate-600">|</span>
                <a href="{{ $callUrl }}" class="inline-flex items-center gap-1 text-slate-200 hover:text-white font-medium">
                    Call: {{ $phoneDisplay }}
                </a>
            </div>
        </div>
    </div>

    {{-- Main Header --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center shrink-0">
                <x-brand-logo />
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-700">
                <a href="{{ route('home') }}" class="hover:text-emerald-600 transition {{ request()->routeIs('home') ? 'text-emerald-600 font-semibold' : '' }}">Home</a>
                <a href="{{ route('catalog.index') }}" class="hover:text-emerald-600 transition {{ request()->routeIs('catalog.*') ? 'text-emerald-600 font-semibold' : '' }}">All Devices</a>
                <a href="{{ route('policies.warranty') }}" class="hover:text-emerald-600 transition {{ request()->routeIs('policies.warranty') ? 'text-emerald-600 font-semibold' : '' }}">Warranty</a>
            </nav>

            <div class="hidden sm:flex items-center gap-2.5">
                <a href="{{ $callUrl }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium transition">
                    <svg class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    Call {{ $phoneDisplay }}
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition hover:scale-[1.02]">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-.984-.328-1.688-.641-2.969-1.281-4.906-4.281-5.063-4.484-.141-.203-1.203-1.609-1.203-3.063 0-1.453.766-2.172 1.031-2.469.266-.297.594-.375.797-.375h.563c.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.094.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.188.313.813 1.344 1.75 2.172 1.203 1.078 2.219 1.406 2.531 1.563.313.156.5.125.688-.078.188-.219.797-.922 1.016-1.234.203-.313.422-.266.703-.156.297.109 1.844.875 2.156 1.031.313.156.516.234.594.359.078.141.078.797-.172 1.5z"/>
                    </svg>
                    WhatsApp Us
                </a>
            </div>

            <button type="button" data-mobile-menu-toggle aria-expanded="false" aria-label="Toggle Menu"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        {{-- Mobile Nav --}}
        <div data-mobile-menu class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2 text-sm">
            <a href="{{ route('home') }}" class="block py-1.5 font-medium text-slate-700 hover:text-emerald-600">Home</a>
            <a href="{{ route('catalog.index') }}" class="block py-1.5 font-medium text-slate-700 hover:text-emerald-600">All Devices</a>
            <a href="{{ route('policies.warranty') }}" class="block py-1.5 font-medium text-slate-700 hover:text-emerald-600">Warranty & Returns</a>
            <div class="pt-2 flex gap-2">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   class="flex-1 text-center py-2 rounded-lg bg-emerald-600 text-white font-semibold">WhatsApp</a>
                <a href="{{ $callUrl }}"
                   class="flex-1 text-center py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold">Call</a>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gradient-to-br from-slate-50 via-white to-emerald-50/70 text-slate-700 mt-16 border-t border-slate-200 pb-16 sm:pb-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2 space-y-3">
                <a href="{{ route('home') }}" class="inline-block">
                    <x-brand-logo class="text-2xl" />
                </a>
                <p class="text-sm text-slate-600 max-w-md leading-relaxed">
                    Quality-checked renewed laptops, tablets, and smartphones sourced B2B from verified partner vendors.
                    Based in Delhi, India — serving pan-India customers via tracked self-shipping.
                </p>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-amber-50 border border-amber-200 text-xs text-amber-800 font-medium">
                    100% Prepaid Policy (No COD) • Direct WhatsApp &amp; Call Support
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-3">Policies</h3>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li><a href="{{ route('policies.warranty') }}" class="hover:text-emerald-700 transition">Warranty &amp; Replacement</a></li>
                    <li><a href="{{ route('policies.terms') }}" class="hover:text-emerald-700 transition">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('policies.privacy') }}" class="hover:text-emerald-700 transition">Privacy Policy</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-slate-900 uppercase tracking-wider mb-3">Connect (Delhi, India)</h3>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp {{ $phoneDisplay }}" title="WhatsApp {{ $phoneDisplay }}"
                           class="inline-flex items-center gap-2 text-emerald-700 hover:text-emerald-800 font-medium transition">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.19-1.18-1.57-1.18-3 0-1.43.75-2.13 1.01-2.42.26-.29.58-.36.77-.36.19 0 .38 0 .55.01.18.01.42-.07.65.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.19-.15.32-.29.49-.14.17-.3.38-.43.51-.14.14-.29.29-.12.58.17.29.75 1.24 1.61 2.01 1.11.99 2.04 1.3 2.33 1.44.29.15.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.64-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.7-.17 1.38z"/>
                            </svg>
                            <span>{{ $phoneDisplay }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ $callUrl }}" aria-label="Call {{ $phoneDisplay }}" title="Call {{ $phoneDisplay }}"
                           class="inline-flex items-center gap-2 text-slate-700 hover:text-slate-900 transition">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <span>{{ $phoneDisplay }}</span>
                        </a>
                    </li>
                </ul>

                @php
                    $socialByPlatform = collect($social_links ?? [])->keyBy(fn ($item) => strtolower($item['platform'] ?? ''));
                    $instagramUrl = $socialByPlatform->get('instagram')['url'] ?? 'https://instagram.com/renewshop.in';
                    $facebookUrl = $socialByPlatform->get('facebook')['url'] ?? 'https://facebook.com/renewshop.in';
                    $linkedinUrl = $socialByPlatform->get('linkedin')['url'] ?? 'https://linkedin.com/company/renewshop';
                @endphp
                <div class="mt-4">
                    <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Social</h4>
                    <div class="flex items-center gap-2.5">
                        <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-emerald-700 transition shadow-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                            </svg>
                        </a>
                        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-emerald-700 transition shadow-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/>
                            </svg>
                        </a>
                        <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 hover:border-emerald-300 hover:text-emerald-700 transition shadow-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/>
                                <circle cx="4" cy="4" r="2"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-slate-200/80 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} renewshop.in — Delhi, India. India-Only Storefront.
        </div>
    </footer>

    {{-- Mobile Sticky Bottom CTA Bar --}}
    <div class="sm:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-slate-200 px-3 py-2 flex gap-2 shadow-lg">
        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
           class="flex-1 text-center py-2.5 rounded-lg bg-emerald-600 text-white text-sm font-semibold">
            WhatsApp {{ $phoneDisplay }}
        </a>
        <a href="{{ $callUrl }}"
           class="flex-1 text-center py-2.5 rounded-lg bg-slate-900 text-white text-sm font-semibold">
            Call Now
        </a>
    </div>

    @livewireScripts
</body>
</html>
