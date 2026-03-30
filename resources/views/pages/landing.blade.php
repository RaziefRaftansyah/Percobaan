@extends('layout.main')

@push('link')
<link href="{{ asset('css/landing.css') }}" rel="stylesheet">
@endpush

@section('content')

<!-- HERO -->
<section class="hero-wrapper">
    <div class="hero-grid">

        <!-- LEFT -->
        <div>
            <h1 class="hero-title">Halo, Nama Saya</h1>

            <div class="slot-wrap" data-text="RAZIEF RAFTRANSYAH"></div>

            <!-- SLOT LEVER -->
            <div class="lever-container">
                <div id="lever" class="lever">
                    <div class="lever-stick"></div>
                    <div class="lever-ball"></div>
                </div>
            </div>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="hero-image-wrap">
            <img id="heroImage"
                src="/images/profile.png"
                class="hero-image">
        </div>

    </div>
</section>

<!-- ABOUT -->
<section class="about">
    <h2 class="section-title">Tentang Saya</h2>
    <p>
        Saya adalah developer yang fokus pada Laravel, React, dan pembuatan animasi UI interaktif.
        Suka membuat tampilan yang unik, sinematik, dan berbeda dari website pada umumnya.
    </p>
</section>

@push('scripts')
<script>
const lever = document.getElementById("lever");
let isRunning = false;

lever.addEventListener("click", () => {

    if(isRunning) return;
    isRunning = true;

    lever.classList.add("pull");

    setTimeout(()=>{
        lever.classList.remove("pull");
    }, 300);

    startSlotAnimation();

    setTimeout(()=>{
        isRunning = false;
    }, 4000);
});

function startSlotAnimation(){
    document.querySelectorAll('.slot-wrap').forEach(wrap=>{
        const text = wrap.dataset.text;
        wrap.innerHTML = '';

        const size = measureCharSize(wrap);

        let completed = 0;

        [...text].forEach((char,i)=>{
            const reel = buildReel(char, 1800 + i*220, size, () => {
                completed++;

                if(completed === text.length){
                    showImage();
                }
            });

            wrap.appendChild(reel);
        });
    });
}

function showImage(){
    document.getElementById("heroImage").classList.add("show");
}
</script>
@endpush

@endsection