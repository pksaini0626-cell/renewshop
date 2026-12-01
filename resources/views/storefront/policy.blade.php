@extends('layouts.storefront')

@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="text-xs text-slate-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-emerald-700">Home</a>
            <span class="mx-1.5">/</span>
            <span class="text-slate-800 font-medium">{{ $policyTitle }}</span>
        </nav>

        <article class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm space-y-5 text-slate-700 text-sm sm:text-base leading-relaxed">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $policyTitle }}</h1>

            @if($policySlug === 'prepaid')
                <p><strong>100% Prepaid Policy (No COD):</strong> RenewShop.in operates strictly on a 100% prepaid basis. Cash on Delivery (COD) is not available for any order.</p>
                <p><strong>No Third-Party Payment Gateways:</strong> After you submit an order request on our website, you confirm your order directly with our Delhi team via WhatsApp or Call (<strong>7900040080</strong>) for prepaid verification.</p>
                <p><strong>Delhi-Based Pan-India Self-Shipping:</strong> All devices are inspected, packed, and dispatched directly from our Delhi hub to serviceable Indian pincodes.</p>
            @elseif($policySlug === 'warranty')
                <p><strong>Seller Warranty:</strong> Every renewed laptop, tablet, and smartphone carries the warranty duration specified on its product page.</p>
                <p><strong>Replacement &amp; Support:</strong> In case of a covered hardware issue within the warranty window, contact us on WhatsApp or Call (<strong>7900040080</strong>) with your order number.</p>
                <p>Physical damage, liquid damage, or unauthorized third-party repairs are not covered under warranty.</p>
            @elseif($policySlug === 'terms')
                <p>RenewShop.in serves customers exclusively within India. All prices are in Indian Rupees (INR).</p>
                <p>Devices are renewed/refurbished and graded transparently (Grade A, B, or C) with condition notes provided on each listing.</p>
                <p>Orders are processed only after 100% prepaid confirmation via WhatsApp/Call (<strong>7900040080</strong>).</p>
            @else
                <p>We collect only the contact and Indian shipping details you provide when submitting an inquiry or prepaid order request.</p>
                <p>Your information is used solely to process your order, arrange self-shipping from Delhi, and provide WhatsApp/Call support.</p>
                <p>We do not sell or share your personal data with third-party marketing networks.</p>
            @endif
        </article>
    </section>
@endsection
