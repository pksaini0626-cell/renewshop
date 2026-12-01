<?php

return [
    'brand' => [
        'name' => 'RenewShop',
        'domain' => 'renewshop.in',
        'url' => env('APP_URL', 'https://renewshop.in'),
        'tagline' => 'Certified Renewed Laptops, Tablets & Smartphones in India',
        'city' => 'Delhi',
        'state' => 'Delhi',
        'country' => 'India',
        'country_code' => 'IN',
        'currency' => 'INR',
    ],

    'contact' => [
        'whatsapp_number' => env('RENEWSHOP_WHATSAPP_NUMBER', '7900040080'),
        'call_number' => env('RENEWSHOP_CALL_NUMBER', '7900040080'),
        'phone_country_code' => '91',
        'email' => env('RENEWSHOP_SUPPORT_EMAIL', 'support@renewshop.in'),
        'address' => 'Delhi, India',
    ],

    'policy' => [
        'prepaid_only' => true,
        'prepaid_notice' => '100% Prepaid Orders Only (UPI / Bank Transfer / Card). Cash on Delivery (COD) is not available. Orders are quality-verified and dispatched directly from our Delhi hub across India.',
        'shipping_origin' => 'Delhi, India',
        'service_area' => 'India Only',
    ],

    'catalog' => [
        'per_page' => 12,
        'max_per_page' => 48,
        'featured_limit' => 8,
        'related_limit' => 4,
    ],

    'seo' => [
        'title_suffix' => 'RenewShop India',
        'default_title' => 'RenewShop | Certified Renewed Laptops, Tablets & Smartphones in India',
        'default_description' => 'Buy quality-tested renewed laptops, tablets, and smartphones from RenewShop (Delhi, India). B2B sourced, multi-point inspected, 100% prepaid pan-India delivery.',
        'default_robots' => 'index, follow',
        'default_og_image' => '/images/og-banner.png',
    ],

    /*
    |--------------------------------------------------------------------------
    | Indian States & Union Territories (India-only shipping & inquiry scope)
    |--------------------------------------------------------------------------
    */
    'indian_states' => [
        'Andhra Pradesh',
        'Arunachal Pradesh',
        'Assam',
        'Bihar',
        'Chhattisgarh',
        'Goa',
        'Gujarat',
        'Haryana',
        'Himachal Pradesh',
        'Jharkhand',
        'Karnataka',
        'Kerala',
        'Madhya Pradesh',
        'Maharashtra',
        'Manipur',
        'Meghalaya',
        'Mizoram',
        'Nagaland',
        'Odisha',
        'Punjab',
        'Rajasthan',
        'Sikkim',
        'Tamil Nadu',
        'Telangana',
        'Tripura',
        'Uttar Pradesh',
        'Uttarakhand',
        'West Bengal',
        'Andaman and Nicobar Islands',
        'Chandigarh',
        'Dadra and Nagar Haveli and Daman and Diu',
        'Delhi',
        'Jammu and Kashmir',
        'Ladakh',
        'Lakshadweep',
        'Puducherry',
    ],

    'indian_state_aliases' => [
        'new delhi' => 'Delhi',
        'nct of delhi' => 'Delhi',
        'delhi ncr' => 'Delhi',
        'orissa' => 'Odisha',
        'pondicherry' => 'Puducherry',
        'uttaranchal' => 'Uttarakhand',
        'andaman & nicobar islands' => 'Andaman and Nicobar Islands',
        'jammu & kashmir' => 'Jammu and Kashmir',
        'dadra & nagar haveli and daman & diu' => 'Dadra and Nagar Haveli and Daman and Diu',
    ],
];
