<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('includes.head')
</head>
<body class="loading">
    @include('includes.header')

    <main class="py-4">
        @yield('content')
    </main>

    @include('includes.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AdminLTE JS -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    <!-- Remove loading class to enable scrolling -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.body.classList.remove('loading');
        });
    </script>

    @stack('scripts')
</body>
</html>
