@extends('layouts.storefront')

@section('content')
    @php
        $waUrl = $product['whatsapp_url'] ?? ($contact['whatsapp_url'] ?? 'https://wa.me/917900040080');
        $callUrl = $contact['call_url'] ?? 'tel:+917900040080';
        $phoneDisplay = $contact['phone_display'] ?? '7900040080';
        $images = $product['image_urls'] ?? [];
        if (empty($images) && !empty($product['primary_image_url'])) {
            $images = [$product['primary_image_url']];
        }
    @endphp

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        {{-- Breadcrumbs --}}
        <nav class="text-xs text-slate-500 mb-6 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="hover:text-emerald-700">Home</a>
            <span>/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-emerald-700">Catalog</a>
            @if(!empty($product['category']))
                <span>/</span>
                <a href="{{ $product['category']['url'] }}" class="hover:text-emerald-700">{{ $product['category']['name'] }}</a>
            @endif
            <span>/</span>
            <span class="text-slate-800 font-medium">{{ $product['title'] }}</span>
        </nav>

        {{-- Submission Confirmations --}}
        @if(session('order_submitted'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 sm:p-5">
                <h2 class="text-base font-bold text-emerald-900">Prepaid Order Request Created ({{ session('order_number') }})</h2>
                <p class="text-sm text-emerald-800 mt-1">
                    Total Amount: <strong>&#8377;{{ number_format((float) session('total_amount'), 0) }}</strong> (100% Prepaid Only — No COD).
                    Share your order summary on WhatsApp to complete prepaid verification.
                </p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                        Confirm Order on WhatsApp ({{ $phoneDisplay }})
                    </a>
                    <a href="{{ session('call_url') }}"
                       class="px-4 py-2 rounded-lg border border-emerald-300 text-emerald-900 text-sm font-semibold hover:bg-emerald-100">
                        Call {{ $phoneDisplay }}
                    </a>
                </div>
            </div>
        @endif

        @if(session('inquiry_submitted'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 sm:p-5">
                <h2 class="text-base font-bold text-emerald-900">Inquiry Received</h2>
                <p class="text-sm text-emerald-800 mt-1">
                    Thank you! Continue on WhatsApp or call us for instant assistance.
                </p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                        Chat on WhatsApp ({{ $phoneDisplay }})
                    </a>
                </div>
            </div>
        @endif

        {{-- Product Overview --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Gallery --}}
            <div class="lg:col-span-6 space-y-3">
                <div class="aspect-[4/3] bg-white rounded-2xl border border-slate-200 overflow-hidden flex items-center justify-center">
                    @if(!empty($images))
                        <img src="{{ $images[0] }}" alt="{{ $product['title'] }}" data-gallery-main
                             class="w-full h-full object-contain p-2">
                    @else
                        <span class="text-slate-400 text-sm">No Image Available</span>
                    @endif
                </div>

                @if(count($images) > 1)
                    <div class="grid grid-cols-5 gap-2">
                        @foreach($images as $idx => $imgUrl)
                            <button type="button" data-gallery-thumb="{{ $imgUrl }}"
                                    class="aspect-square rounded-lg border border-slate-200 bg-white overflow-hidden {{ $idx === 0 ? 'ring-2 ring-emerald-600' : '' }}">
                                <img src="{{ $imgUrl }}" alt="{{ $product['title'] }} thumbnail {{ $idx + 1 }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details & Quick Actions --}}
            <div class="lg:col-span-6 space-y-5">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="px-2.5 py-1 rounded-md bg-slate-900 text-white font-semibold">
                        {{ $product['quality_grade_label'] ?? $product['quality_grade'] }}
                    </span>
                    <span class="px-2.5 py-1 rounded-md font-semibold {{ ($product['in_stock'] ?? false) ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ ($product['in_stock'] ?? false) ? 'In Stock (' . $product['stock_quantity'] . ' available)' : 'Out of Stock' }}
                    </span>
                    @if(!empty($product['warranty_months']))
                        <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-semibold">
                            {{ $product['warranty_months'] }} Months Warranty
                        </span>
                    @endif
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $product['brand'] }} • SKU: {{ $product['sku'] }}</p>
                        @php
                            $cond = $product['condition_type'] ?? 'refurbished';
                            $condLabel = match ($cond) {
                                'openbox' => 'Open Box',
                                'new' => 'Brand New / New',
                                default => 'Refurbished',
                            };
                        @endphp
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider bg-slate-100 text-slate-800 border border-slate-200">
                            {{ $condLabel }}
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">{{ $product['title'] }}</h1>
                </div>

                <div class="flex items-baseline gap-3"
                     x-data="{
                        price: {{ (float) $product['price'] }},
                        compareAt: {{ !empty($product['compare_at_price']) ? (float) $product['compare_at_price'] : 'null' }}
                     }"
                     @variant-selected.window="if ($event.detail && $event.detail.price) { price = $event.detail.price; compareAt = $event.detail.compare_at_price || null; }">
                    <span class="text-3xl font-extrabold text-slate-900">&#8377;<span x-text="Number(price).toLocaleString('en-IN')">{{ number_format((float) $product['price'], 0) }}</span></span>
                    <template x-if="compareAt && compareAt > price">
                        <span class="text-base text-slate-400 line-through">&#8377;<span x-text="Number(compareAt).toLocaleString('en-IN')"></span></span>
                    </template>
                    @if(!empty($product['discount_percentage']))
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">
                            Save {{ $product['discount_percentage'] }}%
                        </span>
                    @endif
                </div>

                <x-variant-selector :product-id="$product['id']" />

                <div class="rounded-xl bg-amber-50 border border-amber-200 p-3.5 text-xs sm:text-sm text-amber-900">
                    <strong>100% Prepaid Only (No COD):</strong> Shipped from {{ $product['shipping_origin'] ?? 'Delhi, India' }} via tracked self-shipping across India.
                </div>

                @if(!empty($product['condition_notes']))
                    <div class="rounded-xl bg-white border border-slate-200 p-4">
                        <h2 class="text-sm font-bold text-slate-900 mb-1">Condition &amp; Grading Notes</h2>
                        <p class="text-sm text-slate-700 leading-relaxed">{{ $product['condition_notes'] }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <a href="{{ $waUrl }}"
                       x-data="{ baseWa: @js($waUrl), waHref: @js($waUrl) }"
                       @variant-selected.window="waHref = ($event.detail && $event.detail.summary) ? baseWa + (baseWa.includes('?') ? '&' : '?') + 'text=' + encodeURIComponent('Hi RenewShop, I am interested in ' + @js($product['title']) + ' (' + $event.detail.summary + ')') : baseWa"
                       :href="waHref"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-sm transition hover:scale-[1.01]">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-.984-.328-1.688-.641-2.969-1.281-4.906-4.281-5.063-4.484-.141-.203-1.203-1.609-1.203-3.063 0-1.453.766-2.172 1.031-2.469.266-.297.594-.375.797-.375h.563c.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.094.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.188.313.813 1.344 1.75 2.172 1.203 1.078 2.219 1.406 2.531 1.563.313.156.5.125.688-.078.188-.219.797-.922 1.016-1.234.203-.313.422-.266.703-.156.297.109 1.844.875 2.156 1.031.313.156.516.234.594.359.078.141.078.797-.172 1.5z"/>
                        </svg>
                        Order / Chat on WhatsApp ({{ $phoneDisplay }})
                    </a>
                    <a href="{{ $callUrl }}"
                       class="inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        Call {{ $phoneDisplay }}
                    </a>
                </div>

                <x-share-product :title="$product['title']" :price="$product['price'] ?? null" />
            </div>
        </div>

        {{-- Specifications --}}
        @if(!empty($product['specs']))
            <div class="mt-10 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Technical Specifications</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-2 text-sm">
                    @foreach($product['specs'] as $key => $val)
                        <div class="flex justify-between py-2 border-b border-slate-100 gap-4">
                            <span class="font-medium text-slate-500 capitalize">{{ str_replace('_', ' ', $key) }}</span>
                            <span class="font-semibold text-slate-900 text-right">{{ is_array($val) ? implode(', ', $val) : $val }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Order & Inquiry Forms --}}
        <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-8" id="order-inquiry-forms">
            {{-- 100% Prepaid Order Request Form --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Place 100% Prepaid Order Request</h2>
                <p class="text-xs text-slate-500 mt-1 mb-4">No COD. No online payment gateway — confirm directly on WhatsApp after submitting.</p>

                <form method="POST" action="{{ route('orders.store') }}" class="space-y-3 text-sm">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                    <input type="hidden" name="product_variant_id" x-data="{ val: '' }" :value="val" @variant-selected.window="val = $event.detail?.id || ''">
                    <input type="hidden" name="variant_summary" x-data="{ val: '' }" :value="val" @variant-selected.window="val = $event.detail?.summary || ''">
                    <input type="hidden" name="payment_method" value="prepaid_online">
                    <input type="hidden" name="country" value="India">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            @error('customer_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Indian Mobile Number *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="10-digit mobile" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            @error('customer_phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            @error('customer_email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Quantity *</label>
                            <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="50" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            @error('quantity') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Shipping Address Line 1 *</label>
                        <input type="text" name="shipping_address_line1" value="{{ old('shipping_address_line1') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        @error('shipping_address_line1') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Address Line 2 (Optional)</label>
                        <input type="text" name="shipping_address_line2" value="{{ old('shipping_address_line2') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">City *</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            @error('shipping_city') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">State *</label>
                            <input type="text" name="shipping_state" value="{{ old('shipping_state') }}" placeholder="e.g. Delhi" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            @error('shipping_state') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Pincode *</label>
                            <input type="text" name="shipping_pincode" value="{{ old('shipping_pincode') }}" placeholder="6-digit" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            @error('shipping_pincode') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <label class="flex items-start gap-2 text-xs text-slate-700 pt-1">
                        <input type="checkbox" required class="mt-0.5 rounded border-slate-300 text-emerald-600">
                        <span>I understand this is a <strong>100% Prepaid Only (No COD)</strong> order shipped from Delhi within India.</span>
                    </label>

                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition">
                        Submit Prepaid Order Request
                    </button>
                </form>
            </div>

            {{-- Inquiry / Lead Form --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Ask a Question / Bulk Inquiry</h2>
                <p class="text-xs text-slate-500 mt-1 mb-4">Need more photos, battery health report, or B2B bulk pricing? Send an inquiry.</p>

                <form method="POST" action="{{ route('inquiries.store') }}" class="space-y-3 text-sm">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                    <input type="hidden" name="product_variant_id" x-data="{ val: '' }" :value="val" @variant-selected.window="val = $event.detail?.id || ''">
                    <input type="hidden" name="variant_summary" x-data="{ val: '' }" :value="val" @variant-selected.window="val = $event.detail?.summary || ''">
                    <input type="hidden" name="country" value="India">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Your Name *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            @error('customer_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Phone / WhatsApp *</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                            @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">City</label>
                            <input type="text" name="city" value="{{ old('city') }}"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Quantity</label>
                            <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="500"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Message</label>
                        <textarea name="message" rows="3" placeholder="Ask about condition, specs, or bulk pricing..."
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold transition">
                        Send Inquiry
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
