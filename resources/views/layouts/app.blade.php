<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="@yield(
            'meta_description',
            'Rann Coffee Roasters — espresso bar dan roasted beans Arabika & Robusta di Parepare, Sulawesi Selatan. Buka setiap hari 11.00–23.00 WITA.'
        )"
    >

    <meta
        name="theme-color"
        content="#f7f2ea"
    >

    <link
        rel="icon"
        type="image/svg+xml"
        href="{{ asset('favicon.svg') }}"
    >

    <link
        rel="canonical"
        href="{{ url()->current() }}"
    >

    {{-- Open Graph / Twitter Card --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Rann Coffee Roasters">
    <meta property="og:title" content="Rann Coffee Roasters — Espresso Bar & Roasted Beans Parepare">
    <meta property="og:description" content="Espresso bar dan roasted beans Arabika & Robusta di Parepare, Sulawesi Selatan. Buka setiap hari 11.00–23.00 WITA.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/espresso-bar/signature-espresso.jpg') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Rann Coffee Roasters — Espresso Bar & Roasted Beans Parepare">
    <meta name="twitter:description" content="Espresso bar dan roasted beans Arabika & Robusta di Parepare, Sulawesi Selatan. Buka setiap hari 11.00–23.00 WITA.">
    <meta name="twitter:image" content="{{ asset('images/espresso-bar/signature-espresso.jpg') }}">

    {{-- Structured data untuk pencarian lokal --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CafeOrCoffeeShop",
        "name": "Rann Coffee Roasters",
        "description": "Espresso bar dan roasted beans Arabika & Robusta di Parepare, Sulawesi Selatan.",
        "url": "{{ url()->current() }}",
        "telephone": "+62 878-5611-2999",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Parepare",
            "addressRegion": "Sulawesi Selatan",
            "addressCountry": "ID"
        },
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            "opens": "11:00",
            "closes": "23:00"
        },
        "sameAs": ["https://www.instagram.com/rann.coffeeroasters"]
    }
    </script>


    <title>
        @yield('title', 'Rann Coffee Roasters')
    </title>


    {{-- Google Fonts --}}
    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap"
        rel="stylesheet"
    >


    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')

</head>


<body
    class="overflow-x-hidden bg-[#f7f2ea] text-[#211914] antialiased"
>

    @include('components.navbar')


    <main>
        @yield('content')
    </main>


    @include('components.footer')


    @stack('scripts')

</body>

</html>