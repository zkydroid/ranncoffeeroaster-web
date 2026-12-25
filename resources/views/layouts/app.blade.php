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