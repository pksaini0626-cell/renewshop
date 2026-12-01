@extends('layouts.storefront')

@section('content')
    @php
        $waUrl = $contact['whatsapp_url'] ?? 'https://wa.me/917900040080';
        $callUrl = $contact['call_url'] ?? 'tel:+917900040080';
        $phoneDisplay = $contact['phone_display'] ?? '7900040080';
    @endphp

    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-slate-900 via-slate-900 to-emerald-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <div class="lg:col-span-7 space-y-5 animate-fade-up">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-semibold">
                        Delhi-Based • Pan-India Self-Shipping • 100% Prepaid Only (No COD)
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        Certified Renewed Laptops, Tablets &amp; Smartphones across India
                    </h1>
                    <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
                        Sourced B2B from verified partner vendors, multi-point tested in Delhi, and shipped directly to your doorstep across India.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('catalog.index') }}"
                           class="px-5 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm sm:text-base shadow-sm transition">
                            Browse Renewed Devices
                        </a>
                    </div>
                </div>

                {{-- Refurbished Laptops Banner --}}
                <div class="lg:col-span-5 animate-fade-up">
                    <div class="relative rounded-2xl bg-gradient-to-br from-emerald-900/60 to-slate-800/90 border border-emerald-500/30 p-6 sm:p-7 shadow-xl overflow-hidden">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="px-2.5 py-1 rounded-md bg-emerald-500/20 text-emerald-300 text-xs font-bold uppercase tracking-wider">
                                Featured Category
                            </span>
                            <span class="text-xs text-slate-300 font-medium">Grade A / B / C</span>
                        </div>

                        <div class="flex items-center gap-4 mb-4">
                            <div class="h-14 w-14 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center shrink-0">
                                <svg class="w-8 h-8 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-white leading-snug">Refurbished Business Laptops</h2>
                                <p class="text-xs text-slate-300 mt-0.5">ThinkPad, Latitude, EliteBook &amp; MacBook</p>
                            </div>
                        </div>

                        <ul class="space-y-2 text-xs sm:text-sm text-slate-200 mb-5">
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Multi-point hardware, battery &amp; display tested
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Seller warranty &amp; transparent condition notes
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Pan-India self-shipping from Delhi hub
                            </li>
                        </ul>

                        <a href="{{ route('catalog.index', ['category' => 'laptops']) }}"
                           class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-xl bg-white text-slate-900 hover:bg-slate-100 font-semibold text-sm transition">
                            Shop Refurbished Laptops &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Policy Highlights --}}
    <section class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            <div class="flex items-start gap-3">
                <span class="h-8 w-8 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center font-bold shrink-0">1</span>
                <div>
                    <h2 class="font-semibold text-slate-900">100% Prepaid Policy (No COD)</h2>
                    <p class="text-slate-600 text-xs mt-0.5">All orders are 100% prepaid via direct confirmation on WhatsApp/Call. No Cash on Delivery.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="h-8 w-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold shrink-0">2</span>
                <div>
                    <h2 class="font-semibold text-slate-900">Delhi-Based Self-Shipping</h2>
                    <p class="text-slate-600 text-xs mt-0.5">Dispatched from our Delhi hub with tracked pan-India delivery to your pincode.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="h-8 w-8 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center font-bold shrink-0">3</span>
                <div>
                    <h2 class="font-semibold text-slate-900">B2B-Sourced &amp; Quality Graded</h2>
                    <p class="text-slate-600 text-xs mt-0.5">Transparent grading, clear condition notes, and seller warranty on every device.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    @if(!empty($categories))
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Shop by Category</h2>
                <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">View All &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @foreach($categories as $category)
                    <a href="{{ $category['url'] }}"
                       class="group bg-white rounded-xl border border-slate-200 p-6 hover:border-emerald-500 hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-700 transition">{{ $category['name'] }}</h3>
                            @if(isset($category['products_count']))
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">
                                    {{ $category['products_count'] }} devices
                                </span>
                            @endif
                        </div>
                        @if(!empty($category['description']))
                            <p class="text-sm text-slate-600 mt-2 line-clamp-2">{{ $category['description'] }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Featured Devices --}}
    @if(!empty($featured_products))
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Featured Renewed Devices</h2>
                <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Explore Catalog &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($featured_products as $product)
                    @include('storefront.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Latest Arrivals --}}
    @if(!empty($latest_products))
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Latest Arrivals</h2>
                <a href="{{ route('catalog.index', ['sort' => 'newest']) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">See Newest &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($latest_products as $product)
                    @include('storefront.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Quality Grading Guide --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-2">Explicit Quality Grading Guide</h2>
            <p class="text-sm text-slate-600 mb-6">Every device undergoes hardware, battery, display, and port diagnostics before listing.</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                    <span class="inline-block px-2.5 py-0.5 rounded bg-emerald-700 text-white text-xs font-bold mb-2">Grade A / Like New</span>
                    <p class="text-slate-700">Minimal to no visible signs of use. 100% functional hardware, healthy battery, crisp display.</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="inline-block px-2.5 py-0.5 rounded bg-slate-800 text-white text-xs font-bold mb-2">Grade B / Very Good</span>
                    <p class="text-slate-700">Light cosmetic micro-scratches on body/chassis. 100% tested and verified for daily performance.</p>
                </div>
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                    <span class="inline-block px-2.5 py-0.5 rounded bg-amber-700 text-white text-xs font-bold mb-2">Grade C / Good Value</span>
                    <p class="text-slate-700">Visible wear or minor scuffs at maximum value pricing. Fully functional and warranty-backed.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Dedicated Apple MacBook Showcase Section --}}
    <section class="bg-slate-900 text-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-semibold uppercase tracking-wider mb-2">
                        Apple MacBook Showcase
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Renewed MacBook Air &amp; MacBook Pro</h2>
                    <p class="text-sm text-slate-300 mt-1">Apple Silicon &amp; Intel MacBooks with verified battery health, explicit grading, and pan-India warranty.</p>
                </div>
                <a href="{{ route('catalog.index', ['q' => 'MacBook']) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition shrink-0">
                    Explore All MacBooks &rarr;
                </a>
            </div>

            @if(isset($macbooks) && $macbooks->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($macbooks as $macbook)
                        <div class="bg-slate-800/80 border border-slate-700 rounded-2xl p-4 flex flex-col justify-between hover:border-emerald-500/60 transition">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300">
                                        {{ $macbook->quality_grade?->getLabel() ?? 'Certified' }}
                                    </span>
                                    <span class="text-xs text-slate-400">{{ $macbook->warranty_months }}M Warranty</span>
                                </div>
                                <h3 class="font-bold text-white text-base line-clamp-2">{{ $macbook->title }}</h3>
                                <p class="text-xs text-slate-400 mt-1">{{ $macbook->brand }} • {{ $macbook->model_name }}</p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-700/80 flex items-center justify-between gap-2">
                                <span class="text-lg font-extrabold text-emerald-400">&#8377;{{ number_format($macbook->effectivePrice(), 0) }}</span>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('products.show', $macbook->slug) }}"
                                       class="px-3 py-1.5 rounded-lg bg-white text-slate-900 hover:bg-slate-100 text-xs font-semibold transition">
                                        View
                                    </a>
                                    <a href="{{ $waUrl }}?text={{ urlencode('Hi RenewShop, I am interested in ' . $macbook->title) }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition">
                                        WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl bg-slate-800/70 border border-slate-700 p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-white">Fresh MacBook Air &amp; Pro Stock Arriving Weekly</h3>
                        <p class="text-sm text-slate-300 mt-1">Message us on WhatsApp ({{ $phoneDisplay }}) for live MacBook photos, battery cycle counts, and instant quotes.</p>
                    </div>
                    <a href="{{ $waUrl }}?text={{ urlencode('Hi RenewShop, please share current MacBook Air / Pro stock & prices.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition shrink-0">
                        Check MacBook Stock on WhatsApp
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- 4. B2B Bulk & Corporate Supply Section + B2B Inquiry Form --}}
    <section id="b2b-bulk" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-6 space-y-4">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase tracking-wider">
                    B2B Bulk &amp; Institutional Supply
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                    Bulk Renewed Laptops, Desktop Computers &amp; Accessories Across India
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    <strong>renewshop.in</strong> supplies certified renewed laptops, desktop computers, and computer accessories in bulk to <strong>educational institutes, schools, colleges, startups, small businesses, corporates, and offices across India</strong> with best bulk offers, <strong>GST billing</strong>, and reliable warranty support.
                </p>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm text-slate-700">
                    <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-600"></span>GST Invoice &amp; Bulk Pricing</li>
                    <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-600"></span>Uniform Grade A/B/C Batches</li>
                    <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-600"></span>Custom RAM / SSD Upgrades</li>
                    <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-600"></span>Pan-India Insured Dispatch</li>
                </ul>
            </div>

            <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900 mb-1">Request a B2B Bulk Quote</h3>
                <p class="text-xs text-slate-500 mb-4">Submit your institutional or corporate requirement for priority pricing.</p>

                <form method="POST" action="{{ route('inquiries.store') }}" class="space-y-3"
                      x-data="{
                        company: '',
                        reqType: 'Laptops',
                        notes: '',
                        buildMessage() {
                            return '[B2B BULK] Company/Institute: ' + this.company + ' | Type: ' + this.reqType + (this.notes ? ' | ' + this.notes : '');
                        }
                      }">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Contact Person *</label>
                            <input type="text" name="customer_name" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Company / Institute Name *</label>
                            <input type="text" x-model="company" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Phone / WhatsApp *</label>
                            <input type="tel" name="phone" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">City / State</label>
                            <input type="text" name="city" placeholder="e.g. Delhi, Bengaluru" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Requirement Type</label>
                            <select x-model="reqType" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="Laptops">Laptops</option>
                                <option value="Computers">Desktop Computers</option>
                                <option value="Accessories">Accessories</option>
                                <option value="Mixed">Mixed</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Estimated Qty *</label>
                            <input type="number" name="quantity" min="1" value="10" required class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Requirement Details</label>
                            <input type="text" x-model="notes" placeholder="e.g. 16GB RAM / 512GB SSD, GST invoice needed" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>
                    </div>
                    <input type="hidden" name="message" :value="buildMessage()">
                    <button type="submit" class="w-full py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition cursor-pointer">
                        Submit B2B Bulk Inquiry
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- 5. Customer & B2B Testimonials Section --}}
    <section class="bg-slate-100 py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Trusted by Buyers &amp; Institutes Across India</h2>
                <p class="text-sm text-slate-600 mt-1">Verified feedback on our quality grading, packaging from Delhi, and warranty support.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-sm text-slate-700 leading-relaxed">"Ordered a Grade A MacBook Air M1 for my design work. Battery health was 94% and packaging from Delhi to Pune was rock solid."</p>
                    <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-semibold text-slate-900">Rohan Kulkarni • Pune</div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-sm text-slate-700 leading-relaxed">"We procured 25 renewed ThinkPad laptops for our coaching institute with GST billing. Every unit matched the Grade B/A spec sheet."</p>
                    <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-semibold text-slate-900">Ananya Verma • Jaipur (B2B Institute)</div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-sm text-slate-700 leading-relaxed">"Upgraded to 16GB RAM / 512GB SSD before dispatch. Transparent prepaid process and quick WhatsApp support on 7900040080."</p>
                    <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-semibold text-slate-900">Siddharth Nair • Bengaluru</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Interactive FAQ Section + FAQPage JSON-LD --}}
    @php
        $faqs = [
            ['q' => 'What do Grade A, Grade B, and Grade C mean?', 'a' => 'Grade A devices are Like New with minimal to no visible wear. Grade B devices have light cosmetic micro-scratches. Grade C devices show visible wear at maximum value pricing. All grades are 100% functionally tested.'],
            ['q' => 'Why does renewshop.in follow a 100% Prepaid Only (No COD) policy?', 'a' => '100% prepaid orders prevent fake/return-in-transit damage on high-value electronics and let us offer sharper pricing with insured self-shipping from Delhi across India.'],
            ['q' => 'Do renewed laptops and MacBooks come with a warranty?', 'a' => 'Yes, every device includes a clearly stated warranty period (typically 3 to 12 months) covering hardware defects.'],
            ['q' => 'Can I customize RAM, Storage, or Screen Size?', 'a' => 'Yes! Many listings offer interactive RAM, Storage, and Screen Size variants directly on the product page, or you can request a custom configuration on WhatsApp (7900040080).'],
            ['q' => 'Do you supply bulk laptops for schools, colleges, and offices?', 'a' => 'Yes, we supply bulk renewed laptops, desktop computers, and accessories across India with GST billing and dedicated B2B pricing.'],
        ];
    @endphp
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16" x-data="{ open: 0 }">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 text-center mb-8">Frequently Asked Questions</h2>
        <div class="space-y-3">
            @foreach($faqs as $idx => $faq)
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <button type="button" @click="open = open === {{ $idx }} ? null : {{ $idx }}"
                            class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-semibold text-slate-900 text-sm sm:text-base cursor-pointer">
                        <span>{{ $faq['q'] }}</span>
                        <span class="text-emerald-700 font-bold" x-text="open === {{ $idx }} ? '−' : '+'">+</span>
                    </button>
                    <div x-show="open === {{ $idx }}" x-cloak class="px-5 pb-4 text-sm text-slate-600 leading-relaxed">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $f['a'],
                ],
            ])->values()->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    </section>

    {{-- 7. Mid/Bottom Conversion CTA Banner --}}
    <section class="bg-emerald-700 text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold">Want Live Device Photos, Videos, or Custom Specs?</h2>
                <p class="text-sm text-emerald-100 mt-1">Connect directly with our Delhi team on WhatsApp or Call ({{ $phoneDisplay }}) for instant stock confirmation.</p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   class="px-5 py-3 rounded-xl bg-white text-emerald-800 hover:bg-emerald-50 font-bold text-sm transition">
                    WhatsApp {{ $phoneDisplay }}
                </a>
                <a href="{{ $callUrl }}"
                   class="px-5 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition">
                    Call {{ $phoneDisplay }}
                </a>
            </div>
        </div>
    </section>

    {{-- 8. General Query / Contact Form & 9. Stock Alert Subscribe CTA --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-900 mb-1">Have a Question? Send a Quick Query</h2>
                <p class="text-xs text-slate-500 mb-4">Our Delhi team responds promptly on WhatsApp and phone.</p>
                <form method="POST" action="{{ route('inquiries.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @csrf
                    <input type="text" name="customer_name" placeholder="Your Name *" required class="rounded-lg border-slate-300 text-sm">
                    <input type="tel" name="phone" placeholder="Phone / WhatsApp *" required class="rounded-lg border-slate-300 text-sm">
                    <input type="text" name="city" placeholder="City" class="rounded-lg border-slate-300 text-sm">
                    <input type="text" name="message" placeholder="Device / Topic of interest *" required class="rounded-lg border-slate-300 text-sm">
                    <button type="submit" class="sm:col-span-2 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition cursor-pointer">
                        Send Query
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5 bg-slate-900 text-white rounded-2xl p-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-xl font-bold">Subscribe for New Stock &amp; Deals Alerts</h2>
                    <p class="text-xs text-slate-300 mt-1">Get notified when fresh MacBooks, ThinkPads, and bulk lots arrive.</p>
                </div>
                @if(session('subscriber_success'))
                    <div class="mt-4 p-3 rounded-lg bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 text-xs font-medium">
                        {{ session('subscriber_success') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('subscribers.store') }}" class="mt-4 space-y-3">
                    @csrf
                    <input type="email" name="email" placeholder="Email address (optional)" class="w-full rounded-lg border-slate-700 bg-slate-800 text-white text-sm placeholder-slate-400">
                    <input type="tel" name="whatsapp" placeholder="WhatsApp number (optional)" class="w-full rounded-lg border-slate-700 bg-slate-800 text-white text-sm placeholder-slate-400">
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition cursor-pointer">
                        Subscribe for Alerts
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
