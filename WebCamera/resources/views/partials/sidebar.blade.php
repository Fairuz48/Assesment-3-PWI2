<!-- MENU BUTTON -->
<button id="menuBtn" class="menu-btn" type="button">☰</button>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div>
        <div class="sidebar-header">
            <span class="sidebar-title">SnapZ</span>
        </div>

        <ul class="menu">
            <li><a href="{{ route('camera') }}">🏠 Home</a></li>
            <li><a href="{{ route('gallery') }}">🗂️ Gallery</a></li>
            <li><a href="{{ route('about') }}">📢 About</a></li>
            <li><a href="{{ route('account') }}">👤 Account</a></li>
        </ul>
    </div>

    <div class="profile">
        <img id="sidebarAvatar" src="https://i.pravatar.cc/40">
        <div>
            <div id="sidebarName">Guest</div>
            <small id="sidebarEmail">guest@email.com</small>
        </div>
    </div>
</div>
