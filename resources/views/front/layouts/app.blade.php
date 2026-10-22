<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) - {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Boutique en ligne LOLI\'SON GLOBAL - Cosmétiques, produits pharmaceutiques, bio, compléments alimentaires, équipements médicaux et hygiène.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-white text-gray-900">
    @include('front.partials.header')

    <main class="min-h-screen">
        @if(session('success'))
            <div class="bg-green-50 border-b border-green-200">
                <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-green-700">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-b border-red-200">
                <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-red-700">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('front.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.csrfToken = '{{ csrf_token() }}';
        window.cartAddUrl = '{{ route("cart.add") }}';
        window.cartUpdateUrl = '{{ route("cart.update") }}';
        window.cartRemoveUrl = '{{ route("cart.remove") }}';
        window.cartCountUrl = '{{ route("cart.count") }}';
        window.currency = 'FCFA';
    </script>
    @stack('scripts')
</body>
</html>
