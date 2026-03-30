<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio')</title>

    {{-- LINKS (CSS, Font, Tailwind, dll) --}}
    @stack('link')
</head>
<body>

    {{-- NAVBAR --}}
    <header>
        @yield('nav')
    </header>

    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer>
        @yield('footer')
    </footer>

    {{-- SCRIPTS --}}
    @stack('scripts')
</body>
</html>