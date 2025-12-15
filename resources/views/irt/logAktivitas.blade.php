<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas Sistem - UniSafe IRT</title>
    <meta name="description" content="Audit Trail Sistem Manajemen Insiden">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/output.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Exo 2', sans-serif; }

        .sidebar { transition: transform 0.3s ease-in-out; }
        .sidebar.collapsed { transform: translateX(-100%); }

        .main-content { transition: margin-left 0.3s ease-in-out; }
        .main-content.expanded { margin-left: 0; }

        .burger-menu { display: block; }

        .sidebar-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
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

        .log-level-critical { background-color: #FEE2E2; color: #DC2626; border-color: #FCA5A5; }
        .log-level-warning  { background-color: #FEF3C7; color: #D97706; border-color: #FCD34D; }
        .log-level-info     { background-color: #DBEAFE; color: #2563EB; border-color: #93C5FD; }
        .log-level-success  { background-color: #D1FAE5; color: #059669; border-color: #6EE7B7; }

        .btn-disabled { opacity: .5; pointer-events: none; }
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
            <a href="{{ route('irt.dashboard') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('irt.manajemenInsiden') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-list-check"></i>
                <span>Manajemen Insiden</span>
            </a>

            <a href="{{ route('irt.incoming') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-file-lines"></i>
                <span>Laporan Masuk</span>
            </a>

            <a href="{{ route('irt.investigasi') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-folder-open"></i>
                <span>Investigasi</span>
            </a>

            <a href="{{ route('irt.finalReport') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-file-invoice"></i>
                <span>Laporan Akhir</span>
            </a>

            <a href="{{ route('irt.logAktivitas') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-800 font-medium transition"
               style="background-color: #E6B400;">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Log Aktivitas</span>
            </a>
        </nav>

        <div class="absolute bottom-0 left-0 right-0 px-4 w-full pb-6">
            <div class="border-t border-gray-200 pt-2 mt-2 space-y-1">
                <a href="{{ route('irt.setting') }}"
                   class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fa-solid fa-gear"></i>
                    <span>Pengaturan</span>
                </a>

                <a href="{{ route('login') }}"
                   onclick="event.preventDefault(); localStorage.clear(); window.location.href='{{ route('login') }}';"
                   class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <main id="mainContent" class="main-content ml-64 w-full min-h-screen px-8 py-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div class="flex items-center space-x-4">
                <button id="burgerMenu" class="burger-menu text-gray-600 hover:text-gray-800 transition">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>

                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input id="searchInput" type="text" placeholder="Cari aktivitas..."
                           class="pl-10 pr-4 py-2 bg-gray-100 rounded-lg border-0 focus:outline-none focus:ring-2 w-80"
                           onfocus="this.style.boxShadow='0 0 0 2px #E6B400'"
                           onblur="this.style.boxShadow='none'">
                </div>
            </div>

            <div class="flex items-center space-x-6">

                <div class="flex items-center space-x-3">
                    <img src="https://i.pravatar.cc/150?img=47" alt="Profile" class="w-10 h-10 rounded-full">
                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold user-name">Admin IRT</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Log Aktivitas Sistem</h1>
                <p class="text-gray-600 mt-2">Audit trail untuk monitoring aktivitas sensitif sistem</p>
            </div>

            <!-- Filter -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                        <input id="filterStartDate" type="date"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                               onfocus="this.style.boxShadow='0 0 0 2px #E6B400'"
                               onblur="this.style.boxShadow='none'">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                        <input id="filterEndDate" type="date"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                               onfocus="this.style.boxShadow='0 0 0 2px #E6B400'"
                               onblur="this.style.boxShadow='none'">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Level</label>
                        <select id="filterLevel"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                                onfocus="this.style.boxShadow='0 0 0 2px #E6B400'"
                                onblur="this.style.boxShadow='none'">
                            <option>Semua</option>
                            <option>Critical</option>
                            <option>Warning</option>
                            <option>Info</option>
                            <option>Success</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
                        <select id="filterUser"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                                onfocus="this.style.boxShadow='0 0 0 2px #E6B400'"
                                onblur="this.style.boxShadow='none'">
                            <option>Semua User</option>
                            <option value="irt">Admin IRT</option>
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="sistem">Sistem</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-4 mt-4">
                    <button id="btnApplyFilter"
                            class="text-white px-6 py-2 rounded-lg font-medium transition-colors"
                            style="background-color: #E6B400;"
                            onmouseover="this.style.backgroundColor='#D4A000'"
                            onmouseout="this.style.backgroundColor='#E6B400'">
                        <i class="fa-solid fa-filter mr-2"></i>
                        Terapkan Filter
                    </button>

                    <button id="btnExportLog"
                            class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-download mr-2"></i>
                        Export Log
                    </button>

                    <button id="btnPurgeOld"
                            class="bg-white border border-red-300 hover:bg-red-50 text-red-700 px-6 py-2 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-broom mr-2"></i>
                        Hapus Log Lama
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitas</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Detail</th>
                        </tr>
                        </thead>

                        <tbody id="logTableBody" class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">Loading...</td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="bg-gray-50 px-6 py-3 flex items-center justify-between border-t border-gray-200">
                    <div class="flex items-center gap-3">
                        <button id="btnPrevPage"
                                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Previous
                        </button>
                        <button id="btnNextPage"
                                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Next
                        </button>
                    </div>

                    <div>
                        <p id="paginationText" class="text-sm text-gray-700">
                            Showing <span class="font-medium">0</span> to <span class="font-medium">0</span> of <span class="font-medium">0</span> results
                        </p>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Aktivitas</p>
                            <p id="statTotal" class="text-2xl font-bold text-gray-900">0</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-chart-line text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Critical Events</p>
                            <p id="statCritical" class="text-2xl font-bold text-red-600">0</p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Warning Events</p>
                            <p id="statWarning" class="text-2xl font-bold text-yellow-600">0</p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-exclamation text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Success Rate</p>
                            <p id="statSuccessRate" class="text-2xl font-bold text-green-600">0%</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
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

    // ===== SIDEBAR =====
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
    burgerMenu.addEventListener("click", toggleSidebar);

    sidebarOverlay.addEventListener("click", function() {
        if (window.innerWidth <= 768) toggleSidebar();
    });

    function initializeSidebar() {
        if (window.innerWidth <= 768) {
            if (!sidebar.classList.contains("collapsed")) toggleSidebar();
        } else {
            // desktop default open
            if (sidebar.classList.contains("collapsed")) toggleSidebar();
        }
    }
    initializeSidebar();
    window.addEventListener("resize", initializeSidebar);

    // ===== STATE =====
    let currentPage = 1;
    let lastPage = 1;
    let perPage = 10;

    // ===== HELPERS =====
    function levelClass(level) {
        const lv = String(level || '').toLowerCase();
        if (lv === 'critical') return 'log-level-critical';
        if (lv === 'warning')  return 'log-level-warning';
        if (lv === 'success')  return 'log-level-success';
        return 'log-level-info';
    }

    function formatDate(ts) {
        if (!ts) return '-';
        const d = new Date(ts);
        return d.toLocaleString('id-ID');
    }

    function getFilters() {
        return {
            start_date: document.getElementById('filterStartDate').value || '',
            end_date:   document.getElementById('filterEndDate').value || '',
            level:      document.getElementById('filterLevel').value || '',
            user:       document.getElementById('filterUser').value || '',
            q:          document.getElementById('searchInput').value || '',
        };
    }

    function buildQuery(params) {
        const u = new URLSearchParams();
        Object.entries(params).forEach(([k,v]) => {
            const s = String(v ?? '').trim();
            if (!s) return;
            if (s === 'Semua' || s === 'Semua User') return;
            u.append(k, s);
        });
        return u.toString();
    }

    function setPaginationButtons() {
        const prev = document.getElementById('btnPrevPage');
        const next = document.getElementById('btnNextPage');

        if (currentPage <= 1) prev.classList.add('btn-disabled');
        else prev.classList.remove('btn-disabled');

        if (currentPage >= lastPage) next.classList.add('btn-disabled');
        else next.classList.remove('btn-disabled');
    }

    // ===== API CALLS =====
    async function loadLogs(page = 1) {
        const tbody = document.getElementById('logTableBody');
        tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Loading...</td></tr>`;

        const filters = getFilters();
        const query = buildQuery({ ...filters, per_page: perPage, page });

        const res = await fetch(`/irt/activity-logs?${query}`, {
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + authToken,
            }
        });

        if (!res.ok) {
            tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-red-600">Gagal load logs (${res.status}). Cek console.</td></tr>`;
            console.error('Gagal load logs', res.status, await res.text());
            return;
        }

        const json = await res.json();
        const rows = json.data || [];
        const p = json.pagination || {};

        currentPage = p.current_page || 1;
        lastPage = p.last_page || 1;
        perPage = p.per_page || perPage;

        renderLogTable(rows);
        renderPagination(p);
        setPaginationButtons();
    }

    function renderLogTable(rows) {
        const tbody = document.getElementById('logTableBody');

        if (!rows.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada log ditemukan.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = '';
        rows.forEach(r => {
            const userName = r.user ? r.user.name : 'Sistem/Unknown';
            const level = r.level || 'Info';

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-gray-50 transition-colors';
            tr.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${formatDate(r.created_at)}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${levelClass(level)}">
                        ${level}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(userName)}</td>
                <td class="px-6 py-4 text-sm text-gray-900">${escapeHtml(r.action || '-')}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(r.ip_address || '-')}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <button class="text-blue-600 hover:text-blue-900 font-medium" onclick="viewLogDetail(${r.id})">View</button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    function renderPagination(p) {
        const total = p.total || 0;
        const pp = p.per_page || 10;
        const cp = p.current_page || 1;

        const start = total ? ((cp - 1) * pp) + 1 : 0;
        const end = Math.min(cp * pp, total);

        document.getElementById('paginationText').innerHTML =
            `Showing <span class="font-medium">${start}</span> to <span class="font-medium">${end}</span> of <span class="font-medium">${total}</span> results`;
    }

    async function loadLogStats() {
        const filters = getFilters();
        const query = buildQuery(filters);

        const res = await fetch(`/irt/activity-logs/stats?${query}`, {
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + authToken
            }
        });

        if (!res.ok) {
            console.error('Gagal load stats log', res.status, await res.text());
            return;
        }

        const data = await res.json();

        document.getElementById('statTotal').textContent = data.total ?? 0;
        document.getElementById('statCritical').textContent = data.critical ?? 0;
        document.getElementById('statWarning').textContent = data.warning ?? 0;
        document.getElementById('statSuccessRate').textContent = (data.successRate ?? 0) + '%';
    }

    async function viewLogDetail(id) {
        const res = await fetch(`/irt/activity-logs/${id}`, {
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + authToken
            }
        });

        if (!res.ok) {
            alert('Gagal mengambil detail log');
            console.error(await res.text());
            return;
        }

        const json = await res.json();
        const r = json.data;
        const userName = r.user ? r.user.name : 'Sistem/Unknown';

        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        modal.innerHTML = `
            <div class="bg-white rounded-xl p-6 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Detail Log #${r.id}</h2>
                    <button class="text-gray-500 hover:text-gray-700" onclick="this.closest('.fixed').remove()">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>

                <div class="space-y-2 text-sm">
                    <div><b>Timestamp:</b> ${formatDate(r.created_at)}</div>
                    <div><b>User:</b> ${escapeHtml(userName)}</div>
                    <div><b>Action:</b> ${escapeHtml(r.action || '-')}</div>
                    <div><b>IP:</b> ${escapeHtml(r.ip_address || '-')}</div>
                    <div class="pt-2"><b>Description:</b></div>
                    <div class="bg-gray-50 border rounded-lg p-3 whitespace-pre-line">${escapeHtml(r.description || '-')}</div>
                </div>

                <div class="flex justify-end mt-6">
                    <button class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg" onclick="this.closest('.fixed').remove()">
                        Tutup
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    async function exportLog() {
        const filters = getFilters();
        const query = buildQuery(filters);

        const res = await fetch(`/irt/activity-logs/export?${query}`, {
            headers: {
                'Authorization': 'Bearer ' + authToken,
                'Accept': 'text/csv'
            }
        });

        if (!res.ok) {
            alert('Gagal export CSV');
            console.error(await res.text());
            return;
        }

        const blob = await res.blob();
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `activity_logs_${new Date().toISOString().split('T')[0]}.csv`;
        a.click();
        URL.revokeObjectURL(url);
    }

    async function purgeOldLogs() {
        const days = prompt('Hapus log lebih lama dari berapa hari? (contoh: 30)', '30');
        if (!days) return;

        const res = await fetch(`/irt/activity-logs/purge?days=${encodeURIComponent(days)}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + authToken,
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!res.ok) {
            alert('Gagal menghapus log lama');
            console.error(await res.text());
            return;
        }

        const json = await res.json();
        alert(json.message || 'Berhasil');

        await loadLogs(1);
        await loadLogStats();
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    // ===== INIT =====
    document.addEventListener('DOMContentLoaded', async () => {
        // default date range 7 hari
        const today = new Date().toISOString().split('T')[0];
        const lastWeek = new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];

        document.getElementById('filterStartDate').value = lastWeek;
        document.getElementById('filterEndDate').value = today;

        // tombol
        document.getElementById('btnApplyFilter').addEventListener('click', async () => {
            await loadLogs(1);
            await loadLogStats();
        });

        document.getElementById('btnExportLog').addEventListener('click', exportLog);
        document.getElementById('btnPurgeOld').addEventListener('click', purgeOldLogs);

        document.getElementById('btnPrevPage').addEventListener('click', async () => {
            if (currentPage > 1) {
                await loadLogs(currentPage - 1);
            }
        });

        document.getElementById('btnNextPage').addEventListener('click', async () => {
            if (currentPage < lastPage) {
                await loadLogs(currentPage + 1);
            }
        });

        // search debounce
        document.getElementById('searchInput').addEventListener('input', () => {
            clearTimeout(window.__logSearchTimer);
            window.__logSearchTimer = setTimeout(async () => {
                await loadLogs(1);
                await loadLogStats();
            }, 300);
        });

        // load awal
        await loadLogs(1);
        await loadLogStats();
    });
</script>

<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
