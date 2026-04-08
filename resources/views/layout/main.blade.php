<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio')</title>
<<<<<<< HEAD

=======
    <link rel="apple-touch-icon" sizes="180x180" href="favicon_io/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon_io/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon_io/favicon-16x16.png">
    <link rel="manifest" href="favicon_io/site.webmanifest">
>>>>>>> 23deba2907c6c61ed492ed2c5f7695c52e8efdb4
    {{-- LINKS (CSS, Font, Tailwind, dll) --}}
    @stack('link')
</head>
<body>

    {{-- NAVBAR --}}
    <header>
<<<<<<< HEAD
        @yield('nav')
=======
        @yield('navbar')
>>>>>>> 23deba2907c6c61ed492ed2c5f7695c52e8efdb4
    </header>

    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
<<<<<<< HEAD
    <footer>
=======
    <footer class="main-footer">
>>>>>>> 23deba2907c6c61ed492ed2c5f7695c52e8efdb4
        @yield('footer')
    </footer>

    {{-- SCRIPTS --}}
    @stack('scripts')
</body>
</html>