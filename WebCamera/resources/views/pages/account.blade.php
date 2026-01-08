@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@section('content')

<h2 class="page-title">Account</h2>

<div class="account-container">
    <div class="account-card">
        {{-- Menggunakan Avatar Otomatis berdasarkan Nama User --}}
        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=00ffff&color=000" alt="Profile">

        {{-- Mengambil Nama dan Email langsung dari Database (Server Side) --}}
        <h3 id="userName">{{ Auth::user()->name }}</h3>
        <p class="email" id="userEmail">{{ Auth::user()->email }}</p>

        <div class="account-actions">
            {{-- Logout harus menggunakan Form POST agar aman dari serangan CSRF --}}
            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                @csrf
                <button type="submit" class="account-btn logout">Logout</button>
            </form>
        </div>

        {{-- Fitur Delete Account (Danger Zone) --}}
        <div class="danger-zone" style="margin-top: 20px; border-top: 1px solid #333; padding-top: 15px;">
            <button class="btn-danger-cyber" onclick="terminateAccount()" 
                style="background: transparent; border: 1px solid #ff4d4d; color: #ff4d4d; width: 100%; padding: 10px; border-radius: 12px; cursor: pointer; font-size: 11px;">
                Delete Account
            </button>
        </div>
    </div>
</div>

<button class="back-float-btn" onclick="window.location.href='{{ route('camera') }}'">
    BACK
</button>

@push('scripts')
<script>
async function terminateAccount() {
    console.log("Tombol diklik, memulai terminasi...");
    
    if (!confirm('CRITICAL_WARNING: Delete all data?')) return;
    const verify = prompt('Type "TERMINATE" to confirm:');
    if (verify !== 'TERMINATE') return;

    try {
        const response = await fetch("{{ route('account.delete') }}", {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });

        const result = await response.json();
        if (result.success) {
            window.location.href = "{{ route('login') }}";
        }
    } catch (error) {
        alert('System error.');
    }
}
</script>

@endpush
@endsection