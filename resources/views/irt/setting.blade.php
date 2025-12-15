<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - UniSafe IRT</title>
    <meta name="description" content="Pengaturan Sistem Manajemen Insiden">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/output.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        .sidebar { transition: transform 0.3s ease-in-out; }
        .sidebar.collapsed { transform: translateX(-100%); }
        .main-content { transition: margin-left 0.3s ease-in-out; }
        .main-content.expanded { margin-left: 0; }
        .burger-menu { display: block; }

        .sidebar-overlay {
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 30; display: none;
        }
        .sidebar-overlay.active { display: block; }

        @media (min-width: 769px) { .sidebar-overlay { display: none !important; } }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar:not(.collapsed) { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        body { font-family: 'Exo 2', sans-serif; }
    </style>
</head>

<body class="bg-gray-50 font-sans">
<div class="flex">
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar w-64 bg-white shadow-sm h-screen fixed z-40">
        <div class="px-6 py-6 border-b flex items-center gap-3">
            <img src="{{ asset('assets/img/logo.png') }}" alt="UniSafe Logo" class="h-10 w-auto">
        </div>

        <nav class="mt-6 px-4 space-y-1">
            <a href="{{ route('irt.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-chart-pie"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('irt.manajemenInsiden') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-list-check"></i><span>Manajemen Insiden</span>
            </a>
            <a href="{{ route('irt.incoming') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-file-lines"></i><span>Laporan Masuk</span>
            </a>
            <a href="{{ route('irt.investigasi') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-folder-open"></i><span>Investigasi</span>
            </a>
            <a href="{{ route('irt.finalReport') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-file-invoice"></i><span>Laporan Akhir</span>
            </a>
            <a href="{{ route('irt.logAktivitas') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-shield-halved"></i><span>Log Aktivitas</span>
            </a>
        </nav>

        <div class="absolute bottom-0 left-0 right-0 px-4 w-full pb-6">
            <div class="border-t border-gray-200 pt-2 mt-2 space-y-1">
                <a href="{{ route('irt.setting') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-800 font-medium rounded-lg transition" style="background-color: #E6B400;">
                    <i class="fa-solid fa-gear"></i><span>Pengaturan</span>
                </a>

                <!-- Logout (panggil backend dulu biar ke-log) -->
                <a href="{{ route('login') }}" id="btnLogout"
                   class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fa-solid fa-right-from-bracket"></i><span>Keluar</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main id="mainContent" class="main-content ml-64 w-full min-h-screen px-8 py-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div class="flex items-center space-x-4">
                <button id="burgerMenu" class="burger-menu text-gray-600 hover:text-gray-800 transition">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Cari pengaturan..."
                           class="pl-10 pr-4 py-2 bg-gray-100 rounded-lg border-0 focus:outline-none focus:ring-2 w-80"
                           onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                </div>
            </div>

            <div class="flex items-center space-x-6">

                <div class="flex items-center space-x-3">
                    <img src="https://i.pravatar.cc/150?img=47" alt="Profile" class="w-10 h-10 rounded-full">
                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold user-name" id="headerUserName">Admin IRT</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div>
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Pengaturan</h1>
                <p class="text-gray-600 mt-2">Kelola preferensi dan konfigurasi sistem</p>
            </div>

            <!-- Toast -->
            <div id="toast" class="hidden mb-6 p-3 rounded-lg text-sm"></div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Profile Settings -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fa-solid fa-user text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Profil</h2>
                            <p class="text-sm text-gray-500">Informasi akun Anda</p>
                        </div>
                    </div>

                    <form id="profileForm" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input id="profileName" type="text" value=""
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                   onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input id="profileEmail" type="email" value=""
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                   onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                            <input id="profileKontak" type="tel" placeholder="+62 812-3456-7890"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                   onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                        </div>
                        <button id="btnSaveProfile" type="submit"
                                class="w-full text-white py-2 rounded-lg font-medium transition-colors"
                                style="background-color: #E6B400;"
                                onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'">
                            Simpan Profil
                        </button>
                    </form>
                </div>

                <!-- Notification Settings (tetap UI saja / belum disimpan BE) -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fa-solid fa-bell text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Notifikasi</h2>
                            <p class="text-sm text-gray-500">Pengaturan alert</p>
                        </div>
                    </div>

                    <form id="notifForm" class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Email Notifikasi</label>
                                <p class="text-xs text-gray-500">Terima alert via email</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all" style="background-color: #E6B400;"></div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Push Notifikasi</label>
                                <p class="text-xs text-gray-500">Terima alert browser</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all" style="background-color: #E6B400;"></div>
                            </label>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Level Alert</label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                    onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                                <option>Semua Level</option>
                                <option>Kritis Saja</option>
                                <option>Normal ke Atas</option>
                            </select>
                        </div>

                        <button type="submit"
                                class="w-full text-white py-2 rounded-lg font-medium transition-colors"
                                style="background-color: #E6B400;"
                                onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'">
                            Simpan Notifikasi
                        </button>
                    </form>
                </div>

                <!-- Security Settings -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-red-100 p-3 rounded-lg">
                            <i class="fa-solid fa-shield-alt text-red-600 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">Keamanan</h2>
                            <p class="text-sm text-gray-500">Pengaturan keamanan</p>
                        </div>
                    </div>

                    <form id="securityForm" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                            <input id="currentPassword" type="password" placeholder="Masukkan password lama"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                   onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                            <input id="newPassword" type="password" placeholder="Masukkan password baru"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                   onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                            <input id="newPasswordConfirm" type="password" placeholder="Ulangi password baru"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                   onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                        </div>

                        <button id="btnSaveSecurity" type="submit"
                                class="w-full text-white py-2 rounded-lg font-medium transition-colors"
                                style="background-color: #E6B400;"
                                onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'">
                            Perbarui Keamanan
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </main>
</div>

<script>
    // ===== AUTH CHECK =====
    const authToken = localStorage.getItem('authToken');
    const userRole  = localStorage.getItem('userRole');

    if (!authToken || userRole !== 'irt') {
        window.location.href = "{{ route('login') }}";
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function showToast(message, type = 'success') {
        const t = document.getElementById('toast');
        if (!t) return;
        t.classList.remove('hidden');
        t.textContent = message;

        // styling sederhana
        t.className = 'mb-6 p-3 rounded-lg text-sm ' + (type === 'error'
            ? 'bg-red-100 text-red-700'
            : 'bg-green-100 text-green-700');

        setTimeout(() => t.classList.add('hidden'), 2500);
    }

    async function apiFetch(url, options = {}) {
        const headers = options.headers || {};
        headers['Accept'] = 'application/json';
        headers['Authorization'] = 'Bearer ' + authToken;

        // kalau body json
        if (options.json === true) {
            headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(options.body || {});
            delete options.json;
        }

        // CSRF untuk method stateful (PUT/POST/DELETE) pada route web
        if (options.method && options.method !== 'GET') {
            headers['X-CSRF-TOKEN'] = csrfToken;
        }

        return fetch(url, { ...options, headers });
    }

    // ===== LOAD CURRENT USER (/me) =====
    async function loadMe() {
        const res = await apiFetch(`/me`, { method: 'GET' });
        if (!res.ok) {
            // token invalid -> paksa login
            localStorage.clear();
            window.location.href = "{{ route('login') }}";
            return;
        }

        const json = await res.json();
        const u = json.user || {};

        document.getElementById('profileName').value = u.name ?? '';
        document.getElementById('profileEmail').value = u.email ?? '';
        document.getElementById('profileKontak').value = u.kontak ?? '';

        document.getElementById('headerUserName').textContent = u.name ?? 'Admin IRT';

        // sync ke localStorage biar sidebar/header konsisten
        localStorage.setItem('userName', u.name ?? '');
        localStorage.setItem('userEmail', u.email ?? '');
        localStorage.setItem('userNim', u.nim ?? '');
    }

    // ===== UPDATE PROFILE (PUT /profile) =====
    document.getElementById('profileForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const name   = document.getElementById('profileName').value.trim();
        const email  = document.getElementById('profileEmail').value.trim();
        const kontak = document.getElementById('profileKontak').value.trim();

        const res = await apiFetch(`/profile`, {
            method: 'PUT',
            json: true,
            body: { name, email, kontak }
        });

        if (!res.ok) {
            let msg = 'Gagal menyimpan profil';
            try {
                const err = await res.json();
                msg = err.message || msg;
            } catch(_) {}
            showToast(msg, 'error');
            return;
        }

        const data = await res.json();
        showToast(data.message || 'Profil berhasil diperbarui', 'success');
        await loadMe();
    });

    // ===== UPDATE PASSWORD (masih via PUT /profile sesuai AuthController kamu) =====
    document.getElementById('securityForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const current_password = document.getElementById('currentPassword').value;
        const new_password = document.getElementById('newPassword').value;
        const new_password_confirmation = document.getElementById('newPasswordConfirm').value;

        // wajib juga kirim name/email karena validator AuthController kamu "required"
        const name = document.getElementById('profileName').value.trim();
        const email = document.getElementById('profileEmail').value.trim();
        const kontak = document.getElementById('profileKontak').value.trim();

        const res = await apiFetch(`/profile`, {
            method: 'PUT',
            json: true,
            body: {
                name,
                email,
                kontak,
                current_password,
                new_password,
                new_password_confirmation
            }
        });

        if (!res.ok) {
            let msg = 'Gagal memperbarui password';
            try {
                const err = await res.json();
                msg = err.message || msg;
            } catch(_) {}
            showToast(msg, 'error');
            return;
        }

        const data = await res.json();
        showToast(data.message || 'Keamanan diperbarui', 'success');

        // bersihkan input password
        document.getElementById('currentPassword').value = '';
        document.getElementById('newPassword').value = '';
        document.getElementById('newPasswordConfirm').value = '';
    });

    // ===== LOGOUT (POST /logout agar ke-log di activity_logs) =====
    document.getElementById('btnLogout')?.addEventListener('click', async (e) => {
        e.preventDefault();

        // panggil backend logout dulu
        await apiFetch(`/logout`, { method: 'POST' }).catch(() => {});

        // lalu clear local storage
        localStorage.clear();
        window.location.href = "{{ route('login') }}";
    });

    // ===== Sidebar toggle =====
    const burgerMenu = document.getElementById("burgerMenu");
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("mainContent");
    const sidebarOverlay = document.getElementById("sidebarOverlay");

    function toggleSidebar() {
        sidebar.classList.toggle("collapsed");
        mainContent.classList.toggle("expanded");
        sidebarOverlay.classList.toggle("active");

        const icon = burgerMenu.querySelector("i");
        if (sidebar.classList.contains("collapsed")) {
            icon.classList.remove("fa-times");
            icon.classList.add("fa-bars");
        } else {
            icon.classList.remove("fa-bars");
            icon.classList.add("fa-times");
        }
    }

    burgerMenu?.addEventListener("click", toggleSidebar);
    sidebarOverlay?.addEventListener("click", function() {
        if (window.innerWidth <= 768) toggleSidebar();
    });

    function initializeSidebar() {
        if (!sidebar.classList.contains("collapsed")) {
            sidebar.classList.add("collapsed");
            mainContent.classList.add("expanded");
            const icon = burgerMenu.querySelector("i");
            icon.classList.remove("fa-times");
            icon.classList.add("fa-bars");
        }
    }

    // ===== INIT =====
    document.addEventListener('DOMContentLoaded', async () => {
        initializeSidebar();
        await loadMe();
    });

    window.addEventListener("resize", function() {
        initializeSidebar();
    });
</script>

<script src="/src/main.js"></script>
</body>
</html>
