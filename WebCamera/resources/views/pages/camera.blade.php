@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/camera.css') }}">
@endpush

@section('content')

<div class="camera-page">

    <div class="camera-wrapper">

        <!-- SHUTTER SOUND -->
        <audio id="shutterSound" src="{{ asset('sounds/Camera_Shutter.mp3') }}"></audio>

        <!-- CAMERA PREVIEW -->
        <div class="camera-box">
            <video id="video" autoplay playsinline></video>
            <canvas id="canvas" style="display:none;"></canvas>


            <!-- FRAME OVERLAY -->
            <img id="frameOverlay" class="frame-overlay" style="display:none;">
        </div>

        <!-- CONTROLS -->
        <div class="camera-controls">
            <div class="logo-text">SnapZ</div>

            <!-- COLLAGE BUTTON (GANTI SWITCH) -->
            <button class="icon-btn" id="collageBtn" title="Collage Mode">🧩</button>

            <!-- CAPTURE -->
            <button class="icon-btn capture" id="captureBtn">📸</button>

            <!-- GALLERY -->
            <button class="icon-btn" id="galleryBtn" title="Gallery">📁</button>
        </div>

        <!-- FRAME LIST -->
        <div class="frames-section">
            <h3 class="frames-title">Frames</h3>

            <div class="frames-grid">

                <div class="frame-card">
                    <img src="{{ asset('frames/frame1.png') }}">
                    <button class="frame-use">Use</button>
                </div>

                <div class="frame-card">
                    <img src="{{ asset('frames/frame2.png') }}">
                    <button class="frame-use">Use</button>
                </div>

                <div class="frame-card">
                    <img src="{{ asset('frames/frame3.png') }}">
                    <button class="frame-use">Use</button>
                </div>

                <div class="frame-card">
                    <img src="{{ asset('frames/frame4.png') }}">
                    <button class="frame-use">Use</button>
                </div>

            </div>
        </div>

    </div>

</div>

@push('scripts')
<script src="{{ asset('js/camera.js') }}"></script>
@endpush

@endsection
