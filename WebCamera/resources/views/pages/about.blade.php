@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')

<h2 class="page-title">About</h2>

<div class="about-grid">

    <div class="member-card">
        <img src="https://i.pravatar.cc/150?img=1" alt="Member 1">
        <h3>Raghed Davli Putra</h3>
        <p>NIM: 707082300094</p>
    </div>

    <div class="member-card">
        <img src="https://i.pravatar.cc/150?img=2" alt="Member 2">
        <h3>Fairuz Tsany Rabbani</h3>
        <p>NIM: 707082300143</p>
    </div>

    <div class="member-card">
        <img src="https://i.pravatar.cc/150?img=3" alt="Member 3">
        <h3>M.Fauzan Fredi</h3>
        <p>NIM: 707082300138</p>
    </div>

    <div class="member-card">
        <img src="https://i.pravatar.cc/150?img=4" alt="Member 4">
        <h3>Pretty Twenvril Daniella Sapulette</h3>
        <p>NIM: 707082300161</p>
    </div>

</div>

<!-- BACK TO CAMERA -->
<button class="back-float-btn" onclick="window.location.href='{{ route('camera') }}'">
    BACK
</button>

@endsection
