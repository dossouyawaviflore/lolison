<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) - Administration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-[#f5f8f5] text-[#101310]">
    <div class="flex min-h-screen">
        <x-admin-sidebar />
        <div class="flex-1 flex flex-col min-w-0">
            <x-admin-navbar />
            <main class="flex-1 p-4 md:p-6">
                <x-admin-alert />
                @yield('content')
            </main>
            <x-admin-footer />
        </div>
    </div>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const confirmMessage = form.getAttribute('data-confirm');
            if (confirmMessage) {
                e.preventDefault();
                Swal.fire({
                    title: 'Confirmation',
                    text: confirmMessage,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#079b3a',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Confirmer',
                    cancelButtonText: 'Annuler',
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.removeAttribute('data-confirm');
                        form.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>
