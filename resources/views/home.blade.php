<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="description" content="QC Flooring delivers expert commercial and residential installations of hardwood, vinyl, laminate & tile. Dependable, high-traffic ready floors with superior craftsmanship.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="antialiased bg-gray-50 text-gray-900">

    <!-- Site wrapper -->
    <div class="min-h-screen flex flex-col">

        <!-- Header / Navigation -->
        @include('components.hero')

        @include('components.why_choose_us')

        @include('components.services')

        @include('components.more_services')

        @include('components.customer_testimonials')

        @include('components.cta_1')

        @include('components.contact_us')


        <!-- Main content -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        @includeIf('components.footer')
    </div>
    @stack('scripts')
</body>
</html>
