@extends('layout.main')

@push('link')
<link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@700&family=Inter:wght@400;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/landing.css') }}" rel="stylesheet">
@endpush

@section('content')
<section class="hero-wrapper">
    <div class="hero-main-layout">
        
        <div class="image-side">
            <div class="photo-frame">
                <img id="heroImage" src="{{ asset('images/me.jpeg') }}" class="hero-image" alt="Razief Profile">
            </div>
        </div>

        <div class="machine-group">
            <div class="slot-machine-body">
                <div class="slot-window">
                    <div class="slot-wrap" data-text="RAZIEF RAFTRANSYAH"></div>
                </div>
                <div class="machine-footer">
                    <div class="status-light" id="statusLight"></div>
                    <span class="status-label">PULL LEVER TO START</span>
                </div>
            </div>

            <div class="lever-unit">
                <div id="lever" class="lever">
                    <div class="lever-stick">
                        <div class="lever-ball"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script src="{{ asset('js/gambling.js') }}"></script>
@endpush
@endsection