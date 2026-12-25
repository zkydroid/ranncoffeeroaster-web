@extends('layouts.app')

@section('title', 'Rann Coffee Roasters — Espresso Bar & Roasted Beans Parepare')

@section('content')

@php

    $products = [

        [
            'name' => 'Toraja Natural',
            'origin' => 'Toraja, South Sulawesi',
            'process' => 'Natural Process',
            'roast' => 'Medium',
            'notes' => ['Chocolate', 'Caramel', 'Tropical Fruit'],
            'description' => 'Sweet dan kompleks dengan body yang nyaman serta fruity finish yang panjang.',
            'price' => 'Rp 85.000',
            'image' => 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=1200&q=85',
        ],

        [
            'name' => 'Enrekang Arabica',
            'origin' => 'Enrekang, South Sulawesi',
            'process' => 'Washed Process',
            'roast' => 'Light Medium',
            'notes' => ['Floral', 'Citrus', 'Brown Sugar'],
            'description' => 'Clean, bright dan aromatic. Cocok untuk V60, Japanese maupun manual brew.',
            'price' => 'Rp 80.000',
            'image' => 'https://images.unsplash.com/photo-1611854779393-1b2da9d400fe?auto=format&fit=crop&w=1200&q=85',
        ],

        [
            'name' => 'Arabika × Robusta',
            'origin' => 'Signature Espresso Blend',
            'process' => 'Arabika × Robusta',
            'roast' => 'Espresso',
            'notes' => ['Dark Chocolate', 'Bold', 'Caramel'],
            'description' => 'Signature espresso blend dengan rich crema, ekstraksi yang seimbang dan karakter yang kuat di setiap tarikan.',
            'price' => 'Rp 75.000',
            'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=85',
        ],

        [
            'name' => 'Robusta',
            'origin' => 'Roasted Beans',
            'process' => 'Robusta',
            'roast' => 'Dark',
            'notes' => ['Bold', 'Dark Chocolate', 'Nutty'],
            'description' => 'Karakter Robusta yang kuat dan bold, cocok untuk espresso dan racikan berbasis kopi yang intens.',
            'price' => null,
            'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1200&q=85',
        ],

    ];

@endphp


{{-- =====================================================
     HERO
===================================================== --}}
<section
    id="home"
    class="noise relative min-h-screen overflow-hidden bg-[#f7f2ea] pt-20"
>

    {{-- Background blobs --}}
    <div
        class="animate-soft-pulse absolute -right-52 top-16 h-[520px] w-[520px] rounded-full bg-[#d9b798]/30 blur-[100px]"
    ></div>

    <div
        class="absolute -left-52 bottom-0 h-[420px] w-[420px] rounded-full bg-[#8d6045]/10 blur-[110px]"
    ></div>


    <div
        class="relative z-10 mx-auto grid min-h-[calc(100vh-80px)] max-w-7xl items-center gap-12 px-6 py-16 lg:grid-cols-[.95fr_1.05fr] lg:px-8 lg:py-20"
    >

        {{-- LEFT --}}
        <div class="reveal-up relative z-10">

            {{-- Eyebrow --}}
            <div
                class="mb-7 inline-flex items-center gap-3 rounded-full border border-[#d9c8b9] bg-white/65 px-4 py-2 shadow-sm backdrop-blur"
            >

                <span
                    class="relative flex h-2 w-2"
                >
                    <span
                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#a76941] opacity-75"
                    ></span>

                    <span
                        class="relative inline-flex h-2 w-2 rounded-full bg-[#a76941]"
                    ></span>
                </span>

                <span
                    class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#775a48]"
                >
                    Espresso Bar • Roasted Beans • Parepare
                </span>

            </div>


            <h1
                class="font-display max-w-3xl text-[3.4rem] font-semibold leading-[1.01] tracking-[-0.035em] text-[#241914] sm:text-6xl lg:text-[5.4rem]"
            >

                Great coffee

                <span class="block text-[#9b603c]">
                    begins with
                </span>

                character.

            </h1>


            <p
                class="mt-7 max-w-xl text-base leading-8 text-[#75675e] sm:text-lg"
            >
                Dari espresso bar kami di Parepare, kami menyeduh
                dan me-roasting Arabika &amp; Robusta dengan pendekatan
                yang sederhana: menjaga karakter terbaik dari setiap biji.
            </p>


            {{-- CTA --}}
            <div class="mt-9 flex flex-wrap items-center gap-4">

                <a
                    href="#coffee"
                    class="group inline-flex items-center gap-3 rounded-full bg-[#2d2019] px-7 py-4 text-sm font-semibold text-white shadow-lg shadow-[#2d2019]/15 transition duration-300 hover:-translate-y-1 hover:bg-[#523728]"
                >
                    Explore Our Coffee

                    <span
                        class="transition-transform duration-300 group-hover:translate-x-1"
                    >
                        →
                    </span>
                </a>


                <a
                    href="#espresso-bar"
                    class="inline-flex items-center gap-3 rounded-full px-5 py-4 text-sm font-semibold text-[#4d3a30] transition hover:bg-white/70"
                >

                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-[#bda997] bg-white"
                    >
                        ▶
                    </span>

                    Visit Our Espresso Bar

                </a>

            </div>


            {{-- Trust --}}
            <div
                class="mt-12 flex flex-wrap items-center gap-7 border-t border-[#d9cec5] pt-7"
            >

                <div>
                    <div class="text-lg font-bold text-[#2d211b]">
                        Fresh
                    </div>
                    <p class="mt-1 text-xs text-[#8a776b]">
                        Small Batch Roast
                    </p>
                </div>

                <div class="h-9 w-px bg-[#d4c7bd]"></div>

                <div>
                    <div class="text-lg font-bold text-[#2d211b]">
                        Selected
                    </div>
                    <p class="mt-1 text-xs text-[#8a776b]">
                        Arabika &amp; Robusta
                    </p>
                </div>

                <div class="h-9 w-px bg-[#d4c7bd]"></div>

                <div>
                    <div class="text-lg font-bold text-[#2d211b]">
                        Espresso Bar
                    </div>
                    <p class="mt-1 text-xs text-[#8a776b]">
                        Parepare • 11.00–23.00 WITA
                    </p>
                </div>

            </div>

        </div>



        {{-- RIGHT VISUAL --}}
        <div class="relative mx-auto w-full max-w-[620px]">

            {{-- Badge --}}
            <div
                class="animate-float absolute -left-3 top-14 z-20 hidden rounded-2xl bg-white/95 p-4 shadow-2xl shadow-black/10 backdrop-blur sm:block lg:-left-12"
            >

                <div class="flex items-center gap-3">

                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-full bg-[#f0e4da]"
                    >
                        ☕
                    </div>

                    <div>
                        <p
                            class="text-[10px] font-bold uppercase tracking-[.2em] text-[#a27152]"
                        >
                            Roasted Fresh
                        </p>

                        <p class="mt-1 text-sm font-semibold">
                            Small Batch
                        </p>
                    </div>

                </div>

            </div>


            {{-- Main Image --}}
            <div
                class="relative ml-auto aspect-[4/5] w-[88%] overflow-hidden rounded-[2.7rem] shadow-2xl shadow-[#40281b]/20"
            >

                <img
                    src="https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=1400&q=90"
                    alt="Rann Coffee Roasters"
                    class="h-full w-full object-cover"
                >

                <div
                    class="absolute inset-0 bg-gradient-to-t from-[#1c120d]/70 via-transparent to-transparent"
                ></div>


                <div
                    class="absolute inset-x-0 bottom-0 p-7 text-white sm:p-9"
                >

                    <p
                        class="text-[10px] font-bold uppercase tracking-[.25em] text-white/65"
                    >
                        Signature Espresso Blend
                    </p>

                    <h2
                        class="font-display mt-2 text-3xl font-semibold"
                    >
                        Arabika × Robusta
                    </h2>

                    <div
                        class="mt-4 flex flex-wrap gap-2"
                    >

                        @foreach(['Bold', 'Rich Crema', 'Caramel'] as $note)

                            <span
                                class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[11px] backdrop-blur"
                            >
                                {{ $note }}
                            </span>

                        @endforeach

                    </div>

                </div>

            </div>


            {{-- Bottom floating card --}}
            <div
                class="absolute -bottom-6 left-0 z-20 w-[230px] rounded-[1.5rem] border border-white/70 bg-[#fffaf4]/95 p-5 shadow-2xl shadow-black/10 backdrop-blur"
            >

                <div class="flex items-center justify-between">

                    <span
                        class="text-[10px] font-bold uppercase tracking-[.2em] text-[#9b6544]"
                    >
                        Today's Roast
                    </span>

                    <span
                        class="h-2 w-2 rounded-full bg-green-500"
                    ></span>

                </div>

                <div class="mt-4 flex items-end justify-between">

                    <div>
                        <div class="font-semibold">
                            Medium
                        </div>

                        <div class="mt-1 text-xs text-[#86746a]">
                            Espresso / Filter
                        </div>
                    </div>

                    <span class="text-xl">
                        ↗
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
     MARQUEE
===================================================== --}}
<section
    class="marquee overflow-hidden border-y border-[#dfd1c5] bg-[#efe5db] py-5"
>

    <div class="marquee-track flex items-center">

        @for($i = 0; $i < 2; $i++)

            <div
                class="flex shrink-0 items-center gap-10 px-5 text-xs font-bold uppercase tracking-[.25em] text-[#7a6051]"
            >

                <span>Espresso Bar</span>
                <span class="text-[#b77a51]">✦</span>

                <span>Arabika</span>
                <span class="text-[#b77a51]">✦</span>

                <span>Robusta</span>
                <span class="text-[#b77a51]">✦</span>

                <span>Iced Coffee</span>
                <span class="text-[#b77a51]">✦</span>

                <span>Fresh Roasted</span>
                <span class="text-[#b77a51]">✦</span>

                <span>Parepare</span>
                <span class="text-[#b77a51]">✦</span>

            </div>

        @endfor

    </div>

</section>

{{-- =====================================================
     OUR COFFEE
===================================================== --}}
<section
    id="coffee"
    class="scroll-mt-28 bg-[#fffdf9] py-24 sm:py-32"
>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        {{-- Heading --}}
        <div
            class="flex flex-col justify-between gap-8 lg:flex-row lg:items-end"
        >

            <div class="max-w-3xl">

                <div
                    class="text-xs font-bold uppercase tracking-[0.26em] text-[#a66c46]"
                >
                    Roasted Beans — Arabika &amp; Robusta
                </div>

                <h2
                    class="font-display mt-5 text-4xl font-semibold leading-[1.1] tracking-tight text-[#291d17] sm:text-5xl lg:text-6xl"
                >
                    Coffee with a story
                    <span class="italic text-[#a56a44]">
                        worth brewing.
                    </span>
                </h2>

            </div>


            <p
                class="max-w-md text-sm leading-7 text-[#7c6b61] sm:text-base"
            >
                Roasted beans Arabika dan Robusta — dari single origin
                hingga signature blend yang kami seduh di espresso bar.
                Dari origin hingga roast profile, kami mencoba menjaga
                karakter yang membuat setiap kopi terasa berbeda.
            </p>

        </div>



        {{-- Products --}}
        <div
            class="mt-16 grid gap-7 md:grid-cols-2 xl:grid-cols-4"
        >

            @foreach($products as $index => $product)

                <article
                    class="group relative overflow-hidden rounded-[2rem] border border-[#eee4da] bg-[#f8f3ed] transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-[#543a2b]/10"
                >

                    {{-- Image --}}
                    <div
                        class="relative aspect-[4/4.6] overflow-hidden"
                    >

                        <img
                            src="{{ $product['image'] }}"
                            alt="{{ $product['name'] }}"
                            loading="lazy"
                            class="product-image h-full w-full object-cover"
                        >

                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/5 to-transparent"
                        ></div>


                        {{-- Number --}}
                        <div
                            class="absolute left-5 top-5 flex h-10 w-10 items-center justify-center rounded-full border border-white/30 bg-black/10 text-xs font-semibold text-white backdrop-blur"
                        >
                            0{{ $index + 1 }}
                        </div>


                        {{-- Roast --}}
                        <div
                            class="absolute right-5 top-5 rounded-full border border-white/30 bg-white/15 px-3 py-2 text-[10px] font-semibold uppercase tracking-[.12em] text-white backdrop-blur"
                        >
                            {{ $product['roast'] }}
                        </div>


                        {{-- Origin --}}
                        <div class="absolute bottom-6 left-6 right-6">

                            <p
                                class="text-[10px] font-bold uppercase tracking-[.22em] text-white/60"
                            >
                                {{ $product['origin'] }}
                            </p>

                            <h3
                                class="font-display mt-2 text-3xl font-semibold text-white"
                            >
                                {{ $product['name'] }}
                            </h3>

                        </div>

                    </div>


                    <div class="p-6 sm:p-7">

                        <div class="flex flex-wrap gap-2">

                            @foreach($product['notes'] as $note)

                                <span
                                    class="rounded-full bg-[#eee1d5] px-3 py-1.5 text-[10px] font-semibold text-[#755a49]"
                                >
                                    {{ $note }}
                                </span>

                            @endforeach

                        </div>


                        <p
                            class="mt-5 min-h-[72px] text-sm leading-7 text-[#75675f]"
                        >
                            {{ $product['description'] }}
                        </p>


                        <div
                            class="mt-6 flex items-center justify-between border-t border-[#dfd3c8] pt-5"
                        >

                            <div>

                                <div
                                    class="text-[10px] uppercase tracking-[.15em] text-[#9a887d]"
                                >
                                    {{ $product['price'] ? 'Starts from' : 'Harga' }}
                                </div>

                                <div
                                    class="mt-1 text-lg font-bold text-[#30231d]"
                                >
                                    {{ $product['price'] ?? 'Via WhatsApp' }}
                                </div>

                            </div>


                            <a
                                href="https://wa.me/6287856112999?text={{ urlencode('Halo Rann Coffee Roasters, saya tertarik dengan '.$product['name']) }}"
                                target="_blank"
                                class="flex h-12 w-12 items-center justify-center rounded-full bg-[#30221b] text-lg text-white transition duration-300 group-hover:rotate-[-10deg] group-hover:bg-[#a96841]"
                            >
                                ↗
                            </a>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>


{{-- =====================================================
     ESPRESSO BAR
===================================================== --}}
<section
    id="espresso-bar"
    class="scroll-mt-28 relative overflow-hidden bg-[#2b1f19] py-24 text-white sm:py-32"
>

    {{-- Decorative background --}}
    <div
        class="absolute -right-32 top-20 h-[350px] w-[350px] rounded-full bg-[#bb7449]/20 blur-[100px]"
    ></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">

        {{-- Heading --}}
        <div
            class="flex flex-col justify-between gap-8 lg:flex-row lg:items-end"
        >

            <div>

                <span
                    class="text-xs font-bold uppercase tracking-[.26em] text-[#d8a17a]"
                >
                    Espresso Bar
                </span>

                <h2
                    class="font-display mt-5 max-w-2xl text-4xl font-semibold leading-[1.1] sm:text-5xl lg:text-6xl"
                >
                    The perfect pull,
                    <span class="italic text-[#d49b70]">
                        served fresh.
                    </span>
                </h2>

            </div>

            <div class="max-w-md">

                <p class="text-sm leading-7 text-white/60 sm:text-base">
                    Seduhan espresso bar kami di Parepare — dari signature
                    espresso hingga iced coffee untuk menemani aktivitas harimu.
                </p>

                <a
                    href="#visit"
                    class="group mt-6 inline-flex items-center gap-3 rounded-full border border-white/15 bg-white/5 px-5 py-3 text-xs font-semibold text-white/85 transition hover:bg-white/10"
                >
                    <span class="h-2 w-2 rounded-full bg-green-400"></span>
                    Buka 11.00–23.00 WITA • Parepare
                    <span class="text-[#d8a17a] transition-transform group-hover:translate-x-1">→</span>
                </a>

            </div>

        </div>

        @php
            $drinks = [
                [
                    'name' => 'Signature Espresso',
                    'tagline' => '“The Perfect Pull.”',
                    'description' => 'Rich crema, ekstraksi yang seimbang, dan karakter kuat dari signature espresso blend kami.',
                    'image' => asset('images/espresso-bar/signature-espresso.jpg'),
                    'alt' => 'Signature Espresso Rann Coffee Roasters',
                    'position' => 'object-center',
                    'post' => 'https://www.instagram.com/rann.coffeeroasters/p/Dg2ulqLhZVA/',
                ],
                [
                    'name' => 'Iced Americano',
                    'tagline' => '“Berani dalam setiap tegukan.”',
                    'description' => 'Segar di setiap momen. Tetap sederhana, tetap berkarakter — untuk jeda sejenak menemani harimu.',
                    'image' => asset('images/espresso-bar/iced-americano.jpg'),
                    'alt' => 'Iced Americano Rann Coffee Roasters',
                    'position' => 'object-bottom',
                    'post' => 'https://www.instagram.com/rann.coffeeroasters/p/Dg3-srLRRax/',
                ],
                [
                    'name' => 'Iced Coffee',
                    'tagline' => '“One cup, endless moments.”',
                    'description' => 'Espresso yang diseduh segar dipadukan susu creamy: kaya, lembut, dan seimbang di setiap tegukan.',
                    'image' => asset('images/espresso-bar/iced-coffee.jpg'),
                    'alt' => 'Iced Coffee Rann Coffee Roasters',
                    'position' => 'object-bottom',
                    'post' => 'https://www.instagram.com/rann.coffeeroasters/p/Dg4Vq2jRbBf/',
                ],
            ];
        @endphp

        <div class="mt-14 grid gap-5 md:grid-cols-3">

            @foreach($drinks as $drink)

                <article
                    class="group overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 transition-all duration-500 hover:-translate-y-2 hover:bg-white/10"
                >

                    <div class="relative aspect-[4/3] overflow-hidden">

                        <img
                            src="{{ $drink['image'] }}"
                            alt="{{ $drink['alt'] }}"
                            loading="lazy"
                            class="product-image h-full w-full object-cover {{ $drink['position'] }}"
                        >

                        <div
                            class="absolute inset-0 bg-gradient-to-t from-[#1c120c]/35 to-transparent"
                        ></div>

                    </div>

                    <div class="p-7">

                        <p class="font-display text-lg italic text-[#d8a17a]">
                            {{ $drink['tagline'] }}
                        </p>

                        <h3 class="font-display mt-2 text-2xl font-semibold">
                            {{ $drink['name'] }}
                        </h3>

                        <p class="mt-3 min-h-[84px] text-sm leading-7 text-white/60">
                            {{ $drink['description'] }}
                        </p>

                        <a
                            href="{{ $drink['post'] }}"
                            target="_blank"
                            rel="noopener"
                            class="group/link mt-5 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.15em] text-white/75 transition hover:text-white"
                        >
                            Lihat di Instagram
                            <span class="text-[#d8a17a] transition-transform group-hover/link:translate-x-1">↗</span>
                        </a>

                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>

{{-- WHY RANN COFFEE --}}
<section
    id="why-rann"
    class="scroll-mt-28 relative overflow-hidden bg-[#fffdf9] py-24 sm:py-32"
>
    {{-- Decorative background --}}
    <div
        class="absolute -left-32 top-20 h-[350px] w-[350px] rounded-full bg-[#d7a57f]/10 blur-[100px]"
    ></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">

        {{-- Heading --}}
        <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr] lg:items-end">

            <div>
                <span
                    class="text-xs font-bold uppercase tracking-[.26em] text-[#a66c46]"
                >
                    Why Rann Coffee?
                </span>

                <h2
                    class="font-display mt-5 text-4xl font-semibold leading-[1.08] text-[#2b1e18] sm:text-5xl lg:text-6xl"
                >
                    More than just
                    <span class="italic text-[#a86d47]">
                        roasted beans.
                    </span>
                </h2>
            </div>

            <div class="lg:pb-2 lg:pl-16">
                <p class="max-w-xl leading-8 text-[#76685f]">
                    Kami percaya kopi yang baik dimulai dari memahami
                    bijinya, mengembangkan roast profile dengan tujuan
                    yang jelas, dan menjaga setiap proses hingga kopi
                    sampai ke cangkir Anda.
                </p>
            </div>

        </div>


        @php
            $reasons = [
                [
                    'number' => '01',
                    'icon' => '✦',
                    'title' => 'Freshly Roasted',
                    'subtitle' => 'Freshness Matters',
                    'description' => 'Kopi di-roasting dalam batch untuk membantu menjaga freshness, aroma dan karakter terbaiknya.',
                ],
                [
                    'number' => '02',
                    'icon' => '◌',
                    'title' => 'Selected Beans',
                    'subtitle' => 'Quality First',
                    'description' => 'Green bean Arabika dan Robusta dipilih dengan mempertimbangkan origin, process, kondisi dan karakter potensialnya.',
                ],
                [
                    'number' => '03',
                    'icon' => '↗',
                    'title' => 'Roast With Purpose',
                    'subtitle' => 'Develop The Character',
                    'description' => 'Roast profile dikembangkan untuk mengejar keseimbangan sweetness, acidity, body dan aroma.',
                ],
                [
                    'number' => '04',
                    'icon' => '◎',
                    'title' => 'Traceable Coffee',
                    'subtitle' => 'Know Your Coffee',
                    'description' => 'Kami ingin setiap kopi memiliki cerita yang jelas, mulai dari origin hingga batch roasting.',
                ],
            ];
        @endphp


        <div class="mt-16 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

            @foreach($reasons as $reason)

                <article
                    class="group relative overflow-hidden rounded-[2rem]
                           border border-[#eadfd5]
                           bg-[#f8f3ed]
                           p-7
                           transition-all duration-500
                           hover:-translate-y-2
                           hover:border-[#d8b99f]
                           hover:bg-white
                           hover:shadow-[0_25px_60px_rgba(78,51,34,0.10)]"
                >

                    <div class="flex items-start justify-between">

                        <span
                            class="text-[10px] font-bold tracking-[.2em] text-[#b29481]"
                        >
                            {{ $reason['number'] }}
                        </span>

                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-full
                                   bg-[#eadbcf]
                                   text-lg text-[#9b6342]
                                   transition-all duration-500
                                   group-hover:rotate-12
                                   group-hover:bg-[#a86d47]
                                   group-hover:text-white"
                        >
                            {{ $reason['icon'] }}
                        </div>

                    </div>


                    <div class="mt-14">

                        <span
                            class="text-[9px] font-bold uppercase tracking-[.2em] text-[#a87a5c]"
                        >
                            {{ $reason['subtitle'] }}
                        </span>

                        <h3
                            class="font-display mt-3 text-2xl font-semibold text-[#30221b]"
                        >
                            {{ $reason['title'] }}
                        </h3>

                        <p class="mt-4 text-sm leading-7 text-[#786960]">
                            {{ $reason['description'] }}
                        </p>

                    </div>


                    <div
                        class="mt-8 h-[2px] w-10 bg-[#bd7d55] transition-all duration-500 group-hover:w-full"
                    ></div>

                </article>

            @endforeach

        </div>

    </div>
</section>

{{-- =====================================================
     PHILOSOPHY
===================================================== --}}
<section
    id="philosophy"
    class="scroll-mt-28 overflow-hidden bg-[#2b1f19] py-24 text-white sm:py-32"
>

    <div
        class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-2 lg:px-8"
    >

        <div class="relative">

            <div
                class="relative aspect-[4/5] overflow-hidden rounded-[2.5rem]"
            >

                <img
                    src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1400&q=90"
                    alt="Coffee beans"
                    loading="lazy"
                    class="h-full w-full object-cover"
                >

                <div
                    class="absolute inset-0 bg-gradient-to-t from-[#211711]/60 to-transparent"
                ></div>

            </div>


            <div
                class="absolute -bottom-7 -right-3 rounded-[1.6rem] border border-white/10 bg-[#3b2a22] p-6 shadow-2xl sm:-right-8"
            >

                <div
                    class="font-display text-4xl font-semibold text-[#d49b70]"
                >
                    01
                </div>

                <div class="mt-2 text-sm">
                    Respect the bean.
                </div>

            </div>

        </div>


        <div class="lg:pl-10">

            <div
                class="text-xs font-bold uppercase tracking-[.25em] text-[#d8a17a]"
            >
                Our Philosophy
            </div>


            <h2
                class="font-display mt-5 max-w-xl text-4xl font-semibold leading-[1.12] sm:text-5xl lg:text-6xl"
            >
                We roast to reveal,
                <span class="italic text-[#d49b70]">
                    not to hide.
                </span>
            </h2>


            <p
                class="mt-7 max-w-xl leading-8 text-white/60"
            >
                Setiap green bean membawa karakter dari varietas,
                proses, lingkungan dan orang yang menghasilkannya.
                Tugas kami bukan menutupinya dengan roasting,
                tetapi membantu karakter tersebut muncul.
            </p>


            <div
                class="mt-10 grid gap-6 border-t border-white/10 pt-8 sm:grid-cols-2"
            >

                <div>
                    <div class="text-lg font-semibold">
                        Traceable
                    </div>

                    <p class="mt-2 text-sm leading-6 text-white/50">
                        Origin, process dan karakter kopi yang jelas.
                    </p>
                </div>

                <div>
                    <div class="text-lg font-semibold">
                        Purposeful
                    </div>

                    <p class="mt-2 text-sm leading-6 text-white/50">
                        Roast profile dikembangkan berdasarkan tujuan seduhan.
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
     ROASTERY PROCESS
===================================================== --}}
<section
    id="roastery"
    class="scroll-mt-28 bg-[#f7f2ea] py-24 sm:py-32"
>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div class="mx-auto max-w-3xl text-center">

            <div
                class="text-xs font-bold uppercase tracking-[.25em] text-[#9d6847]"
            >
                Behind The Roast
            </div>

            <h2
                class="font-display mt-5 text-4xl font-semibold leading-tight sm:text-5xl lg:text-6xl"
            >
                From green bean
                <span class="italic text-[#a66d48]">
                    to your cup.
                </span>
            </h2>

        </div>


        <div
            class="mt-16 grid gap-5 md:grid-cols-3"
        >

            @php

                $steps = [
                    [
                        'number' => '01',
                        'title' => 'Select',
                        'description' => 'Pemilihan green bean berdasarkan origin, process, kondisi dan karakter potensialnya.',
                    ],
                    [
                        'number' => '02',
                        'title' => 'Develop',
                        'description' => 'Kami mengembangkan roast profile untuk mengejar sweetness, balance dan karakter yang diinginkan.',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Roast',
                        'description' => 'Kopi di-roasting dalam batch untuk membantu menjaga freshness dan konsistensi.',
                    ],
                ];

            @endphp


            @foreach($steps as $step)

                <div
                    class="group rounded-[2rem] border border-[#ded2c6] bg-white/60 p-8 transition duration-500 hover:-translate-y-2 hover:bg-white hover:shadow-xl hover:shadow-[#624433]/10"
                >

                    <div
                        class="font-display text-5xl font-semibold text-[#d4b8a3]"
                    >
                        {{ $step['number'] }}
                    </div>

                    <h3
                        class="font-display mt-12 text-3xl font-semibold"
                    >
                        {{ $step['title'] }}
                    </h3>

                    <p
                        class="mt-4 text-sm leading-7 text-[#77675e]"
                    >
                        {{ $step['description'] }}
                    </p>


                    <div
                        class="mt-8 h-px w-12 bg-[#a96e49] transition-all duration-500 group-hover:w-full"
                    ></div>

                </div>

            @endforeach

        </div>

    </div>

</section>

{{-- =====================================================
     MEET THE ROASTER
===================================================== --}}
<section
    id="roaster"
    class="scroll-mt-28 relative overflow-hidden bg-[#f2e7dc] py-24 sm:py-32"
>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div
            class="grid items-center gap-14 lg:grid-cols-[.95fr_1.05fr] lg:gap-20"
        >

            {{-- IMAGE --}}
            <div class="relative">

                <div
                    class="relative aspect-[4/5] overflow-hidden rounded-[2.8rem]"
                >
                    <img
                        src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1200&q=85"
                        alt="Rann Coffee Roasters"
                        loading="lazy"
                        class="h-full w-full object-cover"
                    >

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#231610]/60 via-transparent to-transparent"
                    ></div>


                    <div class="absolute bottom-7 left-7 text-white">

                        <p
                            class="text-[9px] font-bold uppercase tracking-[.25em] text-white/60"
                        >
                            Behind Every Batch
                        </p>

                        <p
                            class="font-display mt-2 text-2xl font-semibold"
                        >
                            Rann Coffee Roasters
                        </p>

                    </div>
                </div>


                {{-- Floating card --}}
                <div
                    class="animate-float absolute -bottom-7 -right-3 max-w-[230px]
                           rounded-[1.5rem] border border-white/60
                           bg-[#fffaf5]/95 p-5
                           shadow-2xl shadow-black/10
                           backdrop-blur sm:right-[-25px]"
                >
                    <div class="flex items-center gap-3">

                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#30221b] text-white"
                        >
                            ☕
                        </div>

                        <div>
                            <p
                                class="text-[9px] font-bold uppercase tracking-[.18em] text-[#a1755a]"
                            >
                                Our Approach
                            </p>

                            <p class="mt-1 text-sm font-semibold">
                                Roast. Taste. Improve.
                            </p>
                        </div>

                    </div>
                </div>

            </div>


            {{-- CONTENT --}}
            <div>

                <span
                    class="text-xs font-bold uppercase tracking-[.26em] text-[#9e6746]"
                >
                    Meet The Roaster
                </span>


                <h2
                    class="font-display mt-5 max-w-2xl text-4xl font-semibold leading-[1.1] text-[#30221b] sm:text-5xl lg:text-6xl"
                >
                    Coffee is a craft
                    <span class="italic text-[#a66b46]">
                        we keep learning.
                    </span>
                </h2>


                <div class="mt-7 max-w-xl space-y-5 text-sm leading-8 text-[#75665d] sm:text-base">

                    <p>
                        Bagi kami, roasting bukan tentang membuat kopi
                        sekadar lebih gelap. Setiap green bean memiliki
                        karakter yang berbeda dan membutuhkan pendekatan
                        yang berbeda pula.
                    </p>

                    <p>
                        Setiap batch menjadi kesempatan untuk belajar,
                        mengevaluasi dan mencari keseimbangan antara
                        sweetness, acidity, body dan aroma.
                    </p>

                </div>


                <blockquote
                    class="font-display mt-9 border-l-2 border-[#b97850] pl-6 text-xl italic leading-8 text-[#473329]"
                >
                    “Our goal is simple — help every coffee
                    show the character it already has.”
                </blockquote>


                <div class="mt-9 flex items-center gap-4">

                    <div
                        class="h-px w-12 bg-[#b87a53]"
                    ></div>

                    <div>
                        <p class="text-sm font-bold text-[#35261f]">
                            Rann Coffee Roasters
                        </p>

                        <p
                            class="mt-1 text-[10px] uppercase tracking-[.18em] text-[#9c8374]"
                        >
                            Parepare • Sulawesi Selatan
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

{{-- =====================================================
     WIDE IMAGE
===================================================== --}}
<section class="px-4 sm:px-6 sm:py-32">

    <div
        class="relative mx-auto min-h-[520px] max-w-7xl overflow-hidden rounded-[2.5rem]"
    >

        <img
            src="https://images.unsplash.com/photo-1511081692775-05d0f180a065?auto=format&fit=crop&w=1800&q=90"
            alt="Coffee brewing"
            loading="lazy"
            class="absolute inset-0 h-full w-full object-cover"
        >

        <div
            class="absolute inset-0 bg-gradient-to-r from-[#1c120c]/85 via-[#1c120c]/40 to-transparent"
        ></div>


        <div
            class="relative flex min-h-[520px] max-w-xl flex-col justify-center p-8 text-white sm:p-14"
        >

            <div
                class="text-xs font-bold uppercase tracking-[.25em] text-[#e3b18c]"
            >
                Brew Better
            </div>

            <h2
                class="font-display mt-5 text-4xl font-semibold leading-[1.1] sm:text-5xl"
            >
                A better roast makes a better cup.
            </h2>

            <p
                class="mt-6 max-w-lg leading-8 text-white/65"
            >
                Espresso, iced americano, iced coffee, V60, Japanese,
                AeroPress atau French Press. Kami membantu menemukan
                roast yang sesuai dengan cara Anda menikmati kopi.
            </p>

        </div>

    </div>

</section>

{{-- =====================================================
     TESTIMONIALS
===================================================== --}}
<section
    id="testimonials"
    class="scroll-mt-28 bg-[#fffdf9] py-24 sm:py-32"
>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div
            class="flex flex-col justify-between gap-8 lg:flex-row lg:items-end"
        >

            <div>

                <span
                    class="text-xs font-bold uppercase tracking-[.26em] text-[#a66c46]"
                >
                    Customer Stories
                </span>

                <h2
                    class="font-display mt-5 max-w-2xl text-4xl font-semibold leading-[1.1] sm:text-5xl lg:text-6xl"
                >
                    What people are
                    <span class="italic text-[#a66b46]">
                        brewing.
                    </span>
                </h2>

            </div>


            <div
                class="rounded-full border border-[#e3d6cb] bg-[#f8f2ec] px-5 py-3"
            >
                <span class="text-[#bd7a4e]">
                    ★★★★★
                </span>

                <span class="ml-2 text-xs font-semibold text-[#69584f]">
                    Customer Stories
                </span>
            </div>

        </div>


        @php
            /*
             * DUMMY DATA ONLY.
             * Ganti dengan review pelanggan asli sebelum production.
             */
            $reviews = [
                [
                    'review' => 'Torajanya nyaman untuk V60. Sweetness terasa dan fruity-nya tetap clean.',
                    'name' => 'Customer Name',
                    'type' => 'Home Brewer',
                    'location' => 'Parepare',
                ],
                [
                    'review' => 'House blend-nya punya body yang bagus untuk espresso dan tetap enak ketika dibuat milk based.',
                    'name' => 'Customer Name',
                    'type' => 'Coffee Enthusiast',
                    'location' => 'Parepare',
                ],
                [
                    'review' => 'Yang saya suka adalah kita bisa berdiskusi tentang bean dan profile yang cocok untuk kebutuhan seduhan.',
                    'name' => 'Business Customer',
                    'type' => 'Coffee Shop',
                    'location' => 'Parepare',
                ],
            ];
        @endphp


        <div class="mt-14 grid gap-5 md:grid-cols-3">

            @foreach($reviews as $review)

                <article
                    class="group flex min-h-[330px] flex-col rounded-[2rem]
                           border border-[#eadfd6]
                           bg-[#f8f3ed]
                           p-7
                           transition-all duration-500
                           hover:-translate-y-2
                           hover:bg-white
                           hover:shadow-[0_25px_60px_rgba(77,50,34,0.09)]"
                >

                    <div class="flex items-center justify-between">

                        <div
                            class="text-sm tracking-[.15em] text-[#c27d50]"
                        >
                            ★★★★★
                        </div>

                        <span
                            class="font-display text-5xl leading-none text-[#dec4b0]"
                        >
                            “
                        </span>

                    </div>


                    <blockquote
                        class="font-display mt-7 text-xl leading-8 text-[#403029]"
                    >
                        {{ $review['review'] }}
                    </blockquote>


                    <div
                        class="mt-auto border-t border-[#e3d7cd] pt-6"
                    >

                        <p class="text-sm font-bold text-[#34261f]">
                            {{ $review['name'] }}
                        </p>

                        <div
                            class="mt-1 flex items-center gap-2 text-[10px] uppercase tracking-[.15em] text-[#9b877a]"
                        >
                            <span>{{ $review['type'] }}</span>

                            <span>•</span>

                            <span>{{ $review['location'] }}</span>
                        </div>

                    </div>

                </article>

            @endforeach

        </div>


        {{-- Development notice --}}
        <p class="mt-6 text-center text-xs text-[#a08e82]">
            * Konten review di atas masih dummy untuk tahap development.
        </p>

    </div>
</section>

{{-- =====================================================
     WHOLESALE
===================================================== --}}
<section
    id="wholesale"
    class="scroll-mt-28 bg-[#f7f2ea] py-24 sm:py-32"
>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div
            class="relative overflow-hidden rounded-[2.8rem] bg-[#30221b] px-8 py-14 text-white sm:px-12 lg:px-16 lg:py-20"
        >

            <div
                class="absolute -right-32 -top-44 h-[430px] w-[430px] rounded-full bg-[#bb7449]/30 blur-[100px]"
            ></div>


            <div
                class="relative grid gap-14 lg:grid-cols-[1.1fr_.9fr] lg:items-center"
            >

                <div>

                    <span
                        class="text-xs font-bold uppercase tracking-[.25em] text-[#d6a17b]"
                    >
                        Wholesale Partnership
                    </span>


                    <h2
                        class="font-display mt-5 max-w-2xl text-4xl font-semibold leading-[1.1] sm:text-5xl lg:text-6xl"
                    >
                        Coffee for your
                        <span class="italic text-[#d79668]">
                            business.
                        </span>
                    </h2>


                    <p
                        class="mt-7 max-w-xl leading-8 text-white/60"
                    >
                        Untuk coffee shop, restaurant, hotel,
                        office maupun reseller yang mencari roasted
                        coffee dengan kualitas dan profil yang konsisten.
                    </p>


                    <div class="mt-8 flex flex-wrap gap-3">

                        @foreach([
                            'Wholesale Pricing',
                            'House Blend',
                            'Single Origin',
                            'Custom Profile',
                            'Brewing Support',
                        ] as $benefit)

                            <span
                                class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs text-white/75"
                            >
                                ✓ {{ $benefit }}
                            </span>

                        @endforeach

                    </div>

                </div>


                {{-- Card --}}
                <div
                    class="rounded-[2rem] bg-[#fbf6ef] p-8 text-[#30221b] shadow-2xl sm:p-10"
                >

                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full bg-[#ead8c8] text-xl"
                    >
                        ☕
                    </div>


                    <h3
                        class="font-display mt-7 text-3xl font-semibold"
                    >
                        Let's brew a partnership.
                    </h3>


                    <p
                        class="mt-4 text-sm leading-7 text-[#796960]"
                    >
                        Ceritakan kebutuhan bisnis Anda.
                        Kami dapat membantu memilih bean,
                        roast profile dan volume yang sesuai.
                    </p>


                    <a
                        href="https://wa.me/6287856112999?text=Halo%20Rann%20Coffee%20Roasters,%20saya%20ingin%20bertanya%20tentang%20program%20wholesale."
                        target="_blank"
                        class="group mt-8 flex w-full items-center justify-between rounded-full bg-[#30221b] px-6 py-4 text-sm font-semibold text-white transition hover:bg-[#9a6241]"
                    >

                        Konsultasi Wholesale

                        <span
                            class="transition-transform group-hover:translate-x-1"
                        >
                            →
                        </span>

                    </a>


                    <p
                        class="mt-4 text-center text-[10px] uppercase tracking-[.15em] text-[#a18f84]"
                    >
                        Coffee Shop • Restaurant • Office • Reseller
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
     FAQ
===================================================== --}}
<section
    id="faq"
    class="scroll-mt-28 bg-[#f4e9df] py-24 sm:py-32"
>

    <div
        class="mx-auto grid max-w-7xl gap-14 px-6 lg:grid-cols-[.75fr_1.25fr] lg:px-8"
    >

        {{-- LEFT --}}
        <div>

            <span
                class="text-xs font-bold uppercase tracking-[.26em] text-[#a66c46]"
            >
                Frequently Asked
            </span>

            <h2
                class="font-display mt-5 text-4xl font-semibold leading-[1.1] sm:text-5xl"
            >
                Questions before
                <span class="italic text-[#a66b46]">
                    your next brew.
                </span>
            </h2>

            <p class="mt-6 max-w-md leading-8 text-[#786960]">
                Beberapa hal yang sering ditanyakan sebelum
                memilih dan memesan roasted coffee.
            </p>


            <a
                href="https://wa.me/6287856112999"
                target="_blank"
                class="group mt-8 inline-flex items-center gap-3 text-sm font-bold text-[#8f5a3b]"
            >
                Pertanyaan lainnya?

                <span
                    class="transition-transform duration-300 group-hover:translate-x-1"
                >
                    →
                </span>
            </a>

        </div>


        {{-- FAQ ITEMS --}}
        @php
            $faqs = [
                [
                    'question' => 'Kapan kopi Rann Coffee di-roasting?',
                    'answer' => 'Kami melakukan roasting dalam batch. Informasi roast date akan dicantumkan pada produk atau kemasan sehingga Anda dapat mengetahui kapan kopi tersebut di-roasting.',
                ],
                [
                    'question' => 'Berapa lama kopi sebaiknya resting setelah roasting?',
                    'answer' => 'Resting dapat berbeda tergantung bean, roast profile dan metode seduhan. Sebagai panduan awal, kopi dapat mulai dievaluasi setelah beberapa hari dan berkembang seiring proses degassing.',
                ],
                [
                    'question' => 'Apakah tersedia ukuran 200g, 500g dan 1kg?',
                    'answer' => 'Pilihan ukuran akan bergantung pada masing-masing produk. Informasi ukuran yang tersedia akan ditampilkan pada detail produk sebelum melakukan pemesanan.',
                ],
                [
                    'question' => 'Kopi mana yang cocok untuk espresso atau manual brew?',
                    'answer' => 'Setiap produk akan memiliki rekomendasi brewing. Jika masih ragu, Anda dapat berkonsultasi melalui WhatsApp dan kami akan membantu memilih kopi berdasarkan metode seduhan serta karakter yang Anda sukai.',
                ],
                [
                    'question' => 'Apakah tersedia harga wholesale untuk coffee shop?',
                    'answer' => 'Ya. Rann Coffee Roasters menyediakan program wholesale untuk coffee shop, restaurant, office, reseller dan kebutuhan bisnis lainnya.',
                ],
                [
                    'question' => 'Apakah bisa konsultasi roast profile untuk kebutuhan bisnis?',
                    'answer' => 'Untuk kebutuhan wholesale, kita dapat mendiskusikan karakter kopi, metode penyajian, volume penggunaan dan kebutuhan operasional sebelum menentukan pilihan yang sesuai.',
                ],
                [
                    'question' => 'Bisakah menikmati kopi langsung di tempat?',
                    'answer' => 'Bisa. Espresso bar kami di Parepare buka setiap hari pukul 11.00–23.00 WITA dengan menu seperti signature espresso, iced americano, dan iced coffee.',
                ],
                [
                    'question' => 'Apakah tersedia biji Robusta dan blend Arabika × Robusta?',
                    'answer' => 'Ya. Selain Arabika single origin, kami menyediakan roasted beans Robusta dan signature blend Arabika × Robusta yang digunakan di espresso bar kami.',
                ],
            ];
        @endphp


        <div class="space-y-3">

            @foreach($faqs as $index => $faq)

                <div
                    class="faq-item overflow-hidden rounded-[1.4rem]
                           border border-[#e2d3c7]
                           bg-[#fffaf5]
                           transition-all duration-300"
                >

                    <button
                        type="button"
                        class="faq-button flex w-full items-center justify-between gap-6 px-6 py-5 text-left sm:px-7"
                    >

                        <div class="flex items-center gap-5">

                            <span
                                class="hidden text-[10px] font-bold tracking-[.15em] text-[#b4937e] sm:block"
                            >
                                0{{ $index + 1 }}
                            </span>

                            <span
                                class="text-sm font-semibold text-[#3c2b23] sm:text-base"
                            >
                                {{ $faq['question'] }}
                            </span>

                        </div>


                        <span
                            class="faq-icon flex h-9 w-9 shrink-0 items-center justify-center rounded-full
                                   bg-[#eee0d4]
                                   text-xl font-light text-[#8e5c3e]
                                   transition-all duration-300"
                        >
                            +
                        </span>

                    </button>


                    <div
                        class="faq-content max-h-0 overflow-hidden transition-all duration-500"
                    >
                        <div
                            class="px-6 pb-6 text-sm leading-7 text-[#796a61] sm:px-[76px] sm:pb-7"
                        >
                            {{ $faq['answer'] }}
                        </div>
                    </div>

                </div>

            @endforeach

        </div>

    </div>
</section>

{{-- =====================================================
     VISIT OUR ROASTERY
===================================================== --}}
<section
    id="visit"
    class="scroll-mt-28 bg-[#fffdf9] py-24 sm:py-32"
>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div
            class="overflow-hidden rounded-[2.8rem]
                   border border-[#e8ddd3]
                   bg-[#f7f1ea]
                   shadow-[0_30px_80px_rgba(67,43,29,0.08)]"
        >

            <div class="grid lg:grid-cols-2">

                {{-- MAP / DUMMY IMAGE --}}
                <div
                    class="relative min-h-[450px] overflow-hidden lg:min-h-[600px]"
                >

                    <img
                        src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1400&q=85"
                        alt="Visit Rann Coffee Roasters"
                        loading="lazy"
                        class="absolute inset-0 h-full w-full object-cover"
                    >

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#20140e]/65 via-transparent to-transparent"
                    ></div>


                    <div class="absolute bottom-7 left-7 right-7">

                        <span
                            class="inline-flex items-center gap-2 rounded-full
                                   border border-white/20 bg-black/20
                                   px-4 py-2 text-xs font-medium text-white
                                   backdrop-blur"
                        >
                            <span
                                class="h-2 w-2 rounded-full bg-green-400"
                            ></span>

                            Rann Coffee Roasters
                        </span>

                    </div>

                </div>


                {{-- INFORMATION --}}
                <div
                    class="flex flex-col justify-center p-8 sm:p-12 lg:p-16"
                >

                    <span
                        class="text-xs font-bold uppercase tracking-[.26em] text-[#a66c46]"
                    >
                        Come Say Hello
                    </span>


                    <h2
                        class="font-display mt-5 text-4xl font-semibold leading-[1.08] text-[#30221b] sm:text-5xl"
                    >
                        Visit our
                        <span class="italic text-[#a66b46]">
                            roastery.
                        </span>
                    </h2>


                    <p
                        class="mt-6 max-w-lg leading-8 text-[#786960]"
                    >
                        Datang ke espresso bar kami, nikmati kopi dan
                        kenali lebih dekat bagaimana kami memilih
                        dan me-roasting kopi.
                    </p>


                    <div class="mt-10 space-y-7">

                        {{-- LOCATION --}}
                        <div class="flex gap-4">

                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#eadccf] text-[#9d6340]"
                            >
                                ⌖
                            </div>

                            <div>
                                <p
                                    class="text-[10px] font-bold uppercase tracking-[.18em] text-[#a58c7d]"
                                >
                                    Location
                                </p>

                                <p
                                    class="mt-2 text-sm font-semibold leading-6 text-[#3b2b23]"
                                >
                                    Parepare, Sulawesi Selatan<br>
                                    Indonesia
                                </p>
                            </div>

                        </div>


                        {{-- HOURS --}}
                        <div class="flex gap-4">

                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#eadccf] text-[#9d6340]"
                            >
                                ◷
                            </div>

                            <div>
                                <p
                                    class="text-[10px] font-bold uppercase tracking-[.18em] text-[#a58c7d]"
                                >
                                    Opening Hours
                                </p>

                                <p
                                    class="mt-2 text-sm font-semibold leading-6 text-[#3b2b23]"
                                >
                                    Setiap Hari<br>
                                    11.00 – 23.00 WITA
                                </p>
                            </div>

                        </div>


                        {{-- CONTACT --}}
                        <div class="flex gap-4">

                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#eadccf] text-[#9d6340]"
                            >
                                ↗
                            </div>

                            <div>
                                <p
                                    class="text-[10px] font-bold uppercase tracking-[.18em] text-[#a58c7d]"
                                >
                                    Contact
                                </p>

                                <p
                                    class="mt-2 text-sm font-semibold text-[#3b2b23]"
                                >
                                    +62 878 5611 2999
                                </p>
                            </div>

                        </div>

                    </div>


                    <div class="mt-10 flex flex-wrap gap-3">

                        <a
                            href="https://www.google.com/maps/search/?api=1&amp;query=Rann+Coffee+Roasters+Parepare"
                            target="_blank"
                            rel="noopener"
                            class="group inline-flex items-center gap-3 rounded-full
                                   bg-[#30221b]
                                   px-6 py-4
                                   text-sm font-semibold text-white
                                   transition-all duration-300
                                   hover:-translate-y-1
                                   hover:bg-[#9e6340]"
                        >
                            Open Google Maps

                            <span
                                class="transition-transform group-hover:translate-x-1"
                            >
                                ↗
                            </span>
                        </a>


                        <a
                            href="https://wa.me/6287856112999"
                            target="_blank"
                            class="rounded-full border border-[#d8c7ba]
                                   px-6 py-4
                                   text-sm font-semibold text-[#59453a]
                                   transition
                                   hover:bg-white"
                        >
                            Contact Us
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
     ORDER FORM
===================================================== --}}
{{-- =====================================================
     ORDER FORM
==================================================== --}}
<section
    id="order-form"
    class="scroll-mt-28 bg-[#f7f2ea] py-24 sm:py-32"
>

    <div
        class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-[.85fr_1.15fr] lg:px-8"
    >

        {{-- LEFT --}}
        <div>

            <span
                class="text-xs font-bold uppercase tracking-[.26em] text-[#a66c46]"
            >
                Order via WhatsApp
            </span>

            <h2
                class="font-display mt-5 text-4xl font-semibold leading-[1.1] text-[#30221b] sm:text-5xl"
            >
                Pesan kopi favoritmu,
                <span class="italic text-[#a66b46]">
                    tanpa ribet.
                </span>
            </h2>

            <p class="mt-6 max-w-md leading-8 text-[#786960]">
                Isi form singkat ini, lalu pesanmu kami teruskan ke
                WhatsApp dalam bentuk yang sudah rapi — tinggal kirim.
            </p>

            <div class="mt-9 space-y-5">

                @foreach([
                    ['01', 'Isi nama, produk, ukuran dan jumlah.'],
                    ['02', 'Klik tombol pesan — WhatsApp terbuka dengan pesan yang sudah terisi.'],
                    ['03', 'Selesaikan dan kirim pesan di WhatsApp.'],
                ] as $step)

                    <div class="flex items-center gap-4">

                        <span
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#30221b] text-[10px] font-bold text-white"
                        >
                            {{ $step[0] }}
                        </span>

                        <p class="text-sm text-[#5f4f45]">
                            {{ $step[1] }}
                        </p>

                    </div>

                @endforeach

            </div>

            <p class="mt-9 text-xs leading-6 text-[#a08e82]">
                Espresso bar buka setiap hari 11.00–23.00 WITA di Parepare.
                Untuk kebutuhan bisnis, lihat
                <a href="#wholesale" class="font-bold text-[#8f5a3b] underline-offset-4 hover:underline">program wholesale</a>.
            </p>

        </div>

        {{-- FORM --}}
        <form
            id="order-form-element"
            class="rounded-[2rem] border border-[#eadfd5] bg-white p-7 shadow-[0_25px_60px_rgba(78,51,34,0.10)] sm:p-9"
        >

            <div>
                <label for="order-name" class="text-[11px] font-bold uppercase tracking-[.15em] text-[#9a7a65]">
                    Nama
                </label>
                <input
                    id="order-name"
                    type="text"
                    required
                    placeholder="Nama kamu"
                    class="mt-2 w-full rounded-2xl border border-[#e0d2c4] bg-[#fffaf4] px-4 py-3.5 text-sm text-[#3b2b23] outline-none transition focus:border-[#b97850] focus:bg-white"
                >
            </div>

            <div class="mt-5">
                <label for="order-product" class="text-[11px] font-bold uppercase tracking-[.15em] text-[#9a7a65]">
                    Produk / Minuman
                </label>
                <select
                    id="order-product"
                    required
                    class="mt-2 w-full rounded-2xl border border-[#e0d2c4] bg-[#fffaf4] px-4 py-3.5 text-sm text-[#3b2b23] outline-none transition focus:border-[#b97850] focus:bg-white"
                >
                    <option value="" disabled selected>Pilih produk…</option>

                    <optgroup label="Roasted Beans">
                        @foreach($products as $product)
                            <option value="{{ $product['name'] }}">
                                {{ $product['name'] }} — {{ $product['price'] ?? 'harga via WhatsApp' }}
                            </option>
                        @endforeach
                    </optgroup>

                    <optgroup label="Espresso Bar">
                        @foreach($drinks as $drink)
                            <option value="{{ $drink['name'] }} (Espresso Bar)">
                                {{ $drink['name'] }}
                            </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">

                <div>
                    <label for="order-size" class="text-[11px] font-bold uppercase tracking-[.15em] text-[#9a7a65]">
                        Ukuran (untuk beans)
                    </label>
                    <select
                        id="order-size"
                        class="mt-2 w-full rounded-2xl border border-[#e0d2c4] bg-[#fffaf4] px-4 py-3.5 text-sm text-[#3b2b23] outline-none transition focus:border-[#b97850] focus:bg-white"
                    >
                        <option>200g</option>
                        <option>500g</option>
                        <option>1kg</option>
                        <option selected>Tanpa ukuran</option>
                    </select>
                </div>

                <div>
                    <label for="order-qty" class="text-[11px] font-bold uppercase tracking-[.15em] text-[#9a7a65]">
                        Jumlah
                    </label>
                    <input
                        id="order-qty"
                        type="number"
                        min="1"
                        value="1"
                        required
                        class="mt-2 w-full rounded-2xl border border-[#e0d2c4] bg-[#fffaf4] px-4 py-3.5 text-sm text-[#3b2b23] outline-none transition focus:border-[#b97850] focus:bg-white"
                    >
                </div>

            </div>

            <div class="mt-5">
                <label for="order-note" class="text-[11px] font-bold uppercase tracking-[.15em] text-[#9a7a65]">
                    Catatan (opsional)
                </label>
                <textarea
                    id="order-note"
                    rows="3"
                    placeholder="Catatan, alamat pengiriman, dsb."
                    class="mt-2 w-full resize-none rounded-2xl border border-[#e0d2c4] bg-[#fffaf4] px-4 py-3.5 text-sm text-[#3b2b23] outline-none transition focus:border-[#b97850] focus:bg-white"
                ></textarea>
            </div>

            <button
                type="submit"
                class="group mt-7 flex w-full items-center justify-between rounded-full bg-[#30221b] px-6 py-4 text-sm font-semibold text-white transition hover:bg-[#9a6241]"
            >
                Pesan via WhatsApp

                <span class="transition-transform group-hover:translate-x-1">↗</span>
            </button>

            <p class="mt-4 text-center text-[10px] uppercase tracking-[.15em] text-[#a18f84]">
                Kamu akan diarahkan ke WhatsApp Rann Coffee Roasters
            </p>

        </form>

    </div>

</section>

{{-- BRAND STATEMENT --}}
<section
    class="bg-[#fffdf9] py-24 sm:py-32"
>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div
            class="mx-auto max-w-4xl text-center"
        >

            <span class="text-5xl text-[#c59877]">
                “
            </span>


            <blockquote
                class="font-display mt-3 text-3xl font-medium leading-[1.35] text-[#30231c] sm:text-4xl"
            >
                Kopi bukan hanya soal pahit atau manis.
                Ada origin, proses, roasting dan banyak cerita
                sebelum akhirnya sampai ke cangkir.
            </blockquote>


            <div class="mt-8">

                <p class="font-semibold">
                    Rann Coffee Roasters
                </p>

                <p
                    class="mt-1 text-xs uppercase tracking-[.18em] text-[#a18d80]"
                >
                    Roast • Brew • Enjoy
                </p>

            </div>

        </div>

    </div>

</section>

{{-- =====================================================
     FINAL CTA
===================================================== --}}
<section
    id="order"
    class="scroll-mt-28 px-4 pb-24 sm:px-6"
>

    <div
        class="relative mx-auto max-w-7xl overflow-hidden rounded-[2.8rem] bg-[#b47149] px-7 py-20 text-center text-white sm:px-12"
    >

        <div
            class="absolute -left-20 -top-32 h-80 w-80 rounded-full bg-white/15 blur-[80px]"
        ></div>

        <div
            class="absolute -bottom-32 -right-20 h-80 w-80 rounded-full bg-[#4d2818]/25 blur-[80px]"
        ></div>


        <div class="relative z-10">

            <div
                class="text-xs font-bold uppercase tracking-[.28em] text-white/65"
            >
                Your Next Cup Starts Here
            </div>


            <h2
                class="font-display mx-auto mt-6 max-w-4xl text-4xl font-semibold leading-[1.08] sm:text-5xl lg:text-6xl"
            >
                Brew something
                <span class="italic">
                    memorable.
                </span>
            </h2>


            <p
                class="mx-auto mt-6 max-w-xl leading-7 text-white/70"
            >
                Pilih kopi untuk seduhan Anda atau konsultasikan
                kebutuhan roasted coffee untuk bisnis.
            </p>


            <div
                class="mt-9 flex flex-wrap justify-center gap-4"
            >

                <a
                    href="#order-form"
                    class="rounded-full bg-white px-8 py-4 text-sm font-bold text-[#3b281e] shadow-xl transition hover:-translate-y-1"
                >
                    Isi Form Order
                </a>


                <a
                    href="#coffee"
                    class="rounded-full border border-white/30 px-8 py-4 text-sm font-semibold text-white transition hover:bg-white/10"
                >
                    Explore Coffee
                </a>

            </div>

        </div>

    </div>

</section>

@endsection