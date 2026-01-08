@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-header">
            <h1>🔑 Forgot Password</h1>
            <p class="auth-subtitle">Reset password akun SnapZ</p>
        </div>

        <div class="auth-form">
            <input type="email" id="email" placeholder="Email" class="auth-input">
            <input type="password" id="newPassword" placeholder="New Password" class="auth-input">
            <input type="password" id="confirmPassword" placeholder="Confirm Password" class="auth-input">

            <button class="auth-btn" onclick="resetPassword()">Reset Password</button>
        </div>

        <div class="auth-footer">
            Back to <a href="{{ route('login') }}">Login</a>
        </div>

    </div>
</div>

<script>
function resetPassword() {
    const email = document.getElementById('email').value.trim();
    const newPass = document.getElementById('newPassword').value;
    const confirm = document.getElementById('confirmPassword').value;

    if (!email || !newPass || !confirm) {
        alert('Semua field wajib diisi');
        return;
    }

    if (newPass !== confirm) {
        alert('Password tidak sama');
        return;
    }

    const user = JSON.parse(localStorage.getItem('snapzUser'));

    if (!user || user.email !== email) {
        alert('Email tidak ditemukan');
        return;
    }

    user.password = newPass;
    localStorage.setItem('snapzUser', JSON.stringify(user));

    alert('Password berhasil direset');
    window.location.href = "{{ route('login') }}";
}
</script>

@endsection
