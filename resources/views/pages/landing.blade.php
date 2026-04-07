@extends('layout.main')

@push('link')
<link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@700&family=Inter:wght@400;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/landing.css') }}" rel="stylesheet">
@endpush

@section('navbar')
    <x-nav-bar>
        {{-- Menu Utama --}}
        <li><a href="#home" class="nav-item active">Home</a></li>
        <li><a href="#projects" class="nav-item">Projects</a></li>
        <li><a href="#about" class="nav-item">About</a></li>
        <li><a href="#contact" class="nav-item">Contact</a></li>

        <x-slot:rightSide>
            @guest
                {{-- Ditampilkan HANYA jika user BELUM login --}}
                <a href="{{ route('login') }}" class="nav-btn">Login</a>
                <a href="{{ route('register') }}" class="nav-btn">Register</a>
            @endguest

            @auth
                {{-- Ditampilkan HANYA jika user SUDAH login --}}
                <a href="{{ url('/dashboard') }}" class="nav-btn">Dashboard</a>
                
                {{-- Logout harus menggunakan Form POST agar aman (Standar Laravel Breeze) --}}
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-btn" style="cursor: pointer;">
                        Logout
                    </button>
                </form>
            @endauth
        </x-slot:rightSide>
    </x-nav-bar>
@endsection

@section('content')
<section class="hero-wrapper" id="home">
    <div class="hero-container" id="heroContainer">
        
        <div class="image-layer" id="imageLayer">
            <div class="glass-layer"></div>
            <div class="image-cut">
                <img id="heroImage" src="{{ asset('images/me.jpeg') }}" alt="Razief">
            </div>
        </div>

        <div class="text-layer" id="textLayer">
            <h1 class="name-top">RAZIEF</h1>
            <h1 class="name-bottom">RAFTRANSYAH</h1>
            <p class="sub-title">SOFTWARE ENGINEER</p>
        </div>

    </div>
</section>


@endsection

@section('footer')

    <x-footer></x-footer>
    <p id="contact"></p>
@endsection

@push('scripts')
<script src="{{ asset('js/landing.js') }}"></script>
@endpush