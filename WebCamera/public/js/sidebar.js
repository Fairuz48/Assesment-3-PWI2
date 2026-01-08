document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('menuBtn');
    const sidebar = document.getElementById('sidebar');

    // ===== TOGGLE SIDEBAR =====
    if (menuBtn && sidebar) {
        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    }

    // ===== LOAD USER FROM LOCALSTORAGE =====
    const user = JSON.parse(localStorage.getItem('snapzUser'));
    const isLogin = localStorage.getItem('snapzLogin');

    const nameEl = document.getElementById('sidebarName');
    const emailEl = document.getElementById('sidebarEmail');
    const avatarEl = document.getElementById('sidebarAvatar');

    if (user && isLogin === 'true') {
        if (nameEl) nameEl.innerText = user.name;
        if (emailEl) emailEl.innerText = user.email;

        if (avatarEl) {
            avatarEl.src = `https://i.pravatar.cc/40?u=${user.email}`;
        }
    } else {
        // fallback jika belum login
        if (nameEl) nameEl.innerText = 'Guest';
        if (emailEl) emailEl.innerText = 'guest@email.com';
    }

    // ===== LOGOUT (OPTIONAL) =====
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            localStorage.removeItem('snapzLogin');
            alert('Logout berhasil');
            window.location.href = '/login';
        });
    }
});
