<link rel="stylesheet" href="{{ asset('css/component/nav-bar.css') }}">
<nav class="navbar">
    <div class="nav-container">
        <a href="/" class="nav-logo">R<span>.</span></a>

        <ul class="nav-links">
            {{ $slot }}
        </ul>

        @if(isset($rightSide))
            <div class="nav-extra">
                {{ $rightSide }}
            </div>
        @endif
    </div>
</nav>

<script>
window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
    // Gunakan gaya yang konsisten dengan CSS utama
    if (window.scrollY > 50) {
        nav.style.background = 'rgba(10, 10, 10, 0.95)';
        nav.style.height = '70px'; 
    } else {
        nav.style.background = 'rgba(13, 13, 13, 0.8)';
        nav.style.height = '80px';
    }
});
</script>