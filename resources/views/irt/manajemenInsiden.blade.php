<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Insiden - UniSafe IRT</title>
    <meta name="description" content="Manajemen Insiden Keamanan Siber">

    <!-- Preload Critical Resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

   <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/output.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <style>

        .sidebar {
            transition: transform 0.3s ease-in-out;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .main-content {
            transition: margin-left 0.3s ease-in-out;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        .burger-menu {
            display: block;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 30;
            display: none;
        }

        .sidebar-overlay.active {
            display: block;
        }

        @media (min-width: 769px) {
            .sidebar-overlay {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar:not(.collapsed) {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }


        body {
            font-family: 'Exo 2', sans-serif;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
        }

        .priority-high {
            color: #dc2626;
            background-color: #fee2e2;
        }

        .priority-medium {
            color: #d97706;
            background-color: #fef3c7;
        }

        .priority-low {
            color: #059669;
            background-color: #d1fae5;
        }

        .status-submitted {
            color: #0891b2;
            background-color: #ecfeff;
        }

        .status-investigating{
            color: #7c3aed;
            background-color: #f3e8ff;
        }

        .status-recovered{
            color: #059669;
            background-color: #d1fae5;
        }

        .status-closed {
            color: #6b7280;
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <!-- Main Layout -->
    <div class="flex">
        <!-- Sidebar Overlay -->
        <div id="sidebarOverlay" class="sidebar-overlay"></div>


        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar w-64 bg-white shadow-sm h-screen fixed z-40">
            <div class="px-6 py-6 border-b flex items-center gap-3">
                <img src="{{ asset('assets/img/logo.png') }}" alt="UniSafe Logo" class="h-10 w-auto">
            </div>

            <nav class="mt-6 px-4 space-y-1">
                <!-- Dashboard -->
                <a href="{{ route('irt.dashboard') }}"
                class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-800 font-medium transition">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Manajemen Insiden -->
                <a href="{{ route('irt.manajemenInsiden') }}"
                class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition" style="background-color: #E6B400;">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Manajemen Insiden</span>
                </a>

                <!-- Laporan Masuk -->
                <a href="{{ route('irt.incoming') }}"
                class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Laporan Masuk</span>
                </a>

                <!-- Investigasi -->
                <a href="{{ route('irt.investigasi') }}"
                class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                    <i class="fa-solid fa-folder-open"></i>
                    <span>Investigasi</span>
                </a>

                <!-- Laporan Akhir -->
                <a href="{{ route('irt.finalReport') }}"
                class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Laporan Akhir</span>
                </a>

                <!-- Log Aktivitas -->
                <a href="{{ route('irt.logAktivitas') }}"
                class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Log Aktivitas</span>
                </a>
            </nav>

            <!-- Bottom Navigation -->
            <div class="absolute bottom-0 left-0 right-0 px-4 w-full pb-6">
                <div class="border-t border-gray-200 pt-2 mt-2 space-y-1">
                    <a href="{{ route('irt.setting') }}"
                    class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition">
                        <i class="fa-solid fa-gear"></i>
                        <span>Pengaturan</span>
                    </a>

                    {{-- Logout: clear token di localStorage lalu ke login --}}
                    <a href="{{ route('login') }}"
                    onclick="event.preventDefault(); localStorage.clear(); window.location.href='{{ route('login') }}';"
                    class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar</span>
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
                        <input type="text" id="searchInput" placeholder="Cari insiden..." class="pl-10 pr-4 py-2 bg-gray-100 rounded-lg border-0 focus:outline-none focus:ring-2 w-80" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" onkeyup="searchIncidents()">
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

            <!-- Page Content -->
            <div>

                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-800">Manajemen Insiden</h1>
                    <p class="text-gray-600 mt-2">Kelola dan pantau semua insiden keamanan</p>
                </div>

                <!-- Filter Section (Initially Hidden) -->
                <div id="filterSection" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 hidden">
                    <div class="flex flex-wrap gap-4 items-center">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="filterStatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                                <option value="">Semua Status</option>
                                <option value="submitted">Diajukan</option>
                                <option value="investigating">Investigasi</option>
                                <option value="recovered">Pulih</option>
                                <option value="closed">Ditutup</option>
                            </select>
                        </div>
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas</label>
                            <select id="filterPriority" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                                <option value="">Semua Prioritas</option>
                                <option value="high">Tinggi</option>
                                <option value="medium">Sedang</option>
                                <option value="low">Rendah</option>
                            </select>
                        </div>
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                            <select id="filterCategory" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                                <option value="">Semua Kategori</option>
                                <option value="phishing">Phishing</option>
                                <option value="malware">Malware</option>
                                <option value="network">Network</option>
                                <option value="data-breach">Data Breach</option>
                                <option value="ddos">DDoS Attack</option>
                            </select>
                        </div>
                        <div class="flex gap-2 items-end">
                            <button class="text-white px-6 py-2 rounded-lg font-medium transition-colors" style="background-color: #E6B400;" onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'" onclick="applyFilters()">
                                <i class="fa-solid fa-search mr-2"></i>
                                Terapkan
                            </button>
                            <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="resetFilters()">
                                <i class="fa-solid fa-rotate mr-2"></i>
                                Reset
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Action Bar -->
                <div class="flex justify-between items-center mb-6">
                    <div class="flex gap-4">
                        <button class="text-white px-6 py-2 rounded-lg font-medium transition-colors" style="background-color: #E6B400;" onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'" onclick="openModal()">
                            <i class="fa-solid fa-plus mr-2"></i>
                            Insiden Baru
                        </button>
                        <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="toggleFilter()">
                            <i class="fa-solid fa-filter mr-2"></i>
                            Filter
                        </button>
                        <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="exportData()">
                            <i class="fa-solid fa-download mr-2"></i>
                            Export
                        </button>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-gray-600">Tampilkan:</span>
                        <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" onchange="changePageSize(this.value)">
                            <option>10</option>
                            <option>25</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                    </div>
                </div>

                <!-- Incidents Table -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioritas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelapor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="incidentTableBody" class="bg-white divide-y divide-gray-200">
                            <!-- Dummy data will be populated here -->
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="flex justify-between items-center mt-6">
                    <p id="paginationInfo" class="text-sm text-gray-600">Menampilkan 0 dari 0 total</p>
                    <div class="flex gap-2">
                        <button id="prevBtn" class="px-3 py-2 border border-gray-300 rounded-lg text-gray-500 hover:bg-gray-50 transition-colors" onclick="changePage(-1)">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button id="nextBtn" class="px-3 py-2 border border-gray-300 rounded-lg text-gray-500 hover:bg-gray-50 transition-colors" onclick="changePage(1)">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Modal for New Incident -->
    <div id="incidentModal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Buat Insiden Baru</h2>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeModal()">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form id="incidentForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Insiden</label>
                    <input type="text" id="incidentTitle" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select id="incidentCategory" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
                        <option value="">Pilih Kategori</option>
                        <option value="phishing">Phishing</option>
                        <option value="malware">Malware</option>
                        <option value="network">Network</option>
                        <option value="data-breach">Data Breach</option>
                        <option value="ddos">DDoS Attack</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas</label>
                    <select id="incidentPriority" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
                        <option value="">Pilih Prioritas</option>
                        <option value="high">Tinggi</option>
                        <option value="medium">Sedang</option>
                        <option value="low">Rendah</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea id="incidentDescription" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pelapor</label>
                    <input type="text" id="incidentReporter" value="Admin IRT" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="closeModal()">
                        Batal
                    </button>
                    <button type="submit" class="text-white px-6 py-2 rounded-lg font-medium transition-colors" style="background-color: #E6B400;" onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'">
                        Simpan Insiden
                    </button>
                </div>
            </form>
        </div>
    </div>

<script>
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute('content');

    const authToken = localStorage.getItem('authToken');

    if (!authToken) {
        window.location.href = "{{ route('login') }}";
    }

    let incidents = [];
    let filteredIncidents = [];
    let currentPage = 1;
    let itemsPerPage = 10;

    // === LOAD DATA DARI BACKEND + NORMALISASI ===
    async function loadIncidents() {
        try {
            const res = await fetch('/irt/incidents?per_page=1000', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Authorization': 'Bearer ' + authToken,
                }
            });

            if (!res.ok) {
                console.error('Gagal load incidents', res.status);
                return;
            }

            const json = await res.json();

            const raw = json.data || [];

            console.log('RAW INCIDENTS:', raw);

            // Normalisasi status/priority/category → lower-case + trim
            incidents = raw.map(item => ({
                ...item,
                status:   (item.status   || '').toString().toLowerCase().trim(),
                priority: (item.priority || '').toString().toLowerCase().trim(),
                category: (item.category || '').toString().toLowerCase().trim(),
            }));

            console.log('INCIDENTS NORMALIZED:', incidents);

            filteredIncidents = [...incidents];
            currentPage = 1;
            renderTable();
        } catch (err) {
            console.error('Error load incidents', err);
        }
    }

    // === INIT SIDEBAR TOGGLE ===
    function initSidebar() {
        const burgerMenu     = document.getElementById("burgerMenu");
        const sidebar        = document.getElementById("sidebar");
        const mainContent    = document.getElementById("mainContent");
        const sidebarOverlay = document.getElementById("sidebarOverlay");

        if (!burgerMenu || !sidebar || !mainContent || !sidebarOverlay) {
            console.warn('Elemen sidebar tidak lengkap');
            return;
        }

        function setSidebar(open) {
            sidebar.classList.toggle("collapsed", !open);

            if (!open) {
                mainContent.classList.add("expanded");
            } else {
                mainContent.classList.remove("expanded");
            }

            if (window.innerWidth <= 768) {
                sidebarOverlay.classList.toggle("active", open);
            } else {
                sidebarOverlay.classList.remove("active");
            }

            const icon = burgerMenu.querySelector("i");
            if (!icon) return;

            if (open) {
                icon.classList.remove("fa-bars");
                icon.classList.add("fa-times");
            } else {
                icon.classList.remove("fa-times");
                icon.classList.add("fa-bars");
            }
        }

        if (window.innerWidth > 768) {
            setSidebar(true);
        } else {
            setSidebar(false);
        }

        burgerMenu.addEventListener("click", function () {
            const isOpen = !sidebar.classList.contains("collapsed");
            setSidebar(!isOpen);
        });

        sidebarOverlay.addEventListener("click", function () {
            setSidebar(false);
        });

        window.addEventListener("resize", function () {
            if (window.innerWidth > 768) {
                setSidebar(true);
            } else {
                setSidebar(false);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        initSidebar();
        loadIncidents();
    });

    // === MODAL ===
    function openModal() {
        document.getElementById('incidentModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('incidentModal').style.display = 'none';
        document.getElementById('incidentForm').reset();
    }

    // === FORM SUBMIT: BUAT INSIDEN BARU ===
    document.getElementById('incidentForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const title        = document.getElementById('incidentTitle').value;
        const categoryVal  = document.getElementById('incidentCategory').value;
        const priorityVal  = document.getElementById('incidentPriority').value;
        const description  = document.getElementById('incidentDescription').value;
        const reporter     = document.getElementById('incidentReporter').value;

        const category = categoryVal.toLowerCase().trim();
        const priority = priorityVal.toLowerCase().trim();

        try {
            const res = await fetch('/irt/incidents', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Authorization': 'Bearer ' + authToken,
                },
                body: JSON.stringify({
                    nama_mahasiswa: reporter,
                    nim: 'IRT-ADMIN',
                    email_diretas: title,
                    kategori: category,
                    kronologi: description,
                    severity: priority,
                    status: 'submitted',
                })
            });

            if (!res.ok) {
                const errData = await res.json().catch(() => ({}));
                alert(errData.message || 'Gagal membuat insiden');
                return;
            }

            const data = await res.json();
            const inc  = data.incident;

            const newIncident = {
                id:       'INC-' + String(inc.id).padStart(3, '0'),
                raw_id:   inc.id,
                title:    inc.kategori + ' - ' + inc.email_diretas,
                category: (inc.kategori || '').toLowerCase().trim(),
                priority: (inc.severity || 'medium').toLowerCase().trim(),
                status:   (inc.status   || 'submitted').toLowerCase().trim(),
                reporter: inc.nama_mahasiswa,
                date:     (inc.waktu_kejadian || '').slice(0, 16),
                description: inc.kronologi,
            };

            incidents.unshift(newIncident);
            filteredIncidents = [...incidents];
            currentPage = 1;
            renderTable();
            closeModal();
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan saat menyimpan insiden');
        }
    });

    // === SEARCH ===
    function searchIncidents() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();

        if (searchTerm === '') {
            filteredIncidents = [...incidents];
        } else {
            filteredIncidents = incidents.filter(incident => {
                return (incident.title || '').toLowerCase().includes(searchTerm) ||
                       (incident.id || '').toLowerCase().includes(searchTerm) ||
                       (incident.reporter || '').toLowerCase().includes(searchTerm) ||
                       getCategoryLabel(incident.category || '').toLowerCase().includes(searchTerm) ||
                       getPriorityLabel(incident.priority || '').toLowerCase().includes(searchTerm) ||
                       getStatusLabel(incident.status || '').toLowerCase().includes(searchTerm) ||
                       (incident.description || '').toLowerCase().includes(searchTerm);
            });
        }

        currentPage = 1;
        renderTable();
    }

    // === FILTER ===
    function toggleFilter() {
        const filterSection = document.getElementById('filterSection');
        filterSection.classList.toggle('hidden');
    }

    function applyFilters() {
        const statusFilter   = document.getElementById('filterStatus').value;    // submitted / investigating / ...
        const priorityFilter = document.getElementById('filterPriority').value;  // high / medium / low / ''
        const categoryFilter = document.getElementById('filterCategory').value;  // phishing / malware / ...

        console.log('FILTER VALUES:', { statusFilter, priorityFilter, categoryFilter });

        filteredIncidents = incidents.filter(incident => {
            const status   = incident.status;   // sudah lower-case
            const priority = incident.priority;
            const category = incident.category;

            const statusMatch   = !statusFilter   || status   === statusFilter;
            const priorityMatch = !priorityFilter || priority === priorityFilter;
            const categoryMatch = !categoryFilter || category === categoryFilter;

            return statusMatch && priorityMatch && categoryMatch;
        });

        console.log('FILTERED INCIDENTS:', filteredIncidents);

        currentPage = 1;
        renderTable();
    }

    function resetFilters() {
        document.getElementById('filterStatus').value   = '';
        document.getElementById('filterPriority').value = '';
        document.getElementById('filterCategory').value = '';

        filteredIncidents = [...incidents];
        currentPage = 1;
        renderTable();
    }

    // === PAGINATION ===
    function changePageSize(size) {
        itemsPerPage = parseInt(size, 10) || 10;
        currentPage = 1;
        renderTable();
    }

    function changePage(direction) {
        const maxPage = Math.ceil(filteredIncidents.length / itemsPerPage) || 1;
        currentPage += direction;

        if (currentPage < 1) currentPage = 1;
        if (currentPage > maxPage) currentPage = maxPage;

        renderTable();
    }

    // === RENDER TABEL ===
    function renderTable() {
        const tbody      = document.getElementById('incidentTableBody');
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex   = startIndex + itemsPerPage;
        const pageData   = filteredIncidents.slice(startIndex, endIndex);

        tbody.innerHTML = '';

        if (pageData.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-inbox text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg font-medium">Tidak ada data yang cocok dengan filter</p>
                            <p class="text-sm text-gray-400 mt-2">Coba ubah filter atau tambah insiden baru</p>
                        </div>
                    </td>
                </tr>
            `;
            updatePagination();
            return;
        }

        pageData.forEach(incident => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${incident.id}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${incident.title}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${getCategoryLabel(incident.category)}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getPriorityClass(incident.priority)}">
                        ${getPriorityLabel(incident.priority)}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getStatusClass(incident.status)}">
                        ${getStatusLabel(incident.status)}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${incident.reporter}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${incident.date}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="viewIncident(${incident.raw_id})" class="text-blue-600 hover:text-blue-900 mr-3">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    <button onclick="editIncident(${incident.raw_id})" class="text-green-600 hover:text-green-900 mr-3">
                        <i class="fa-solid fa-edit"></i>
                    </button>
                    <button onclick="changeStatus(${incident.raw_id})" class="text-yellow-600 hover:text-yellow-900 mr-3">
                        <i class="fa-solid fa-sync"></i>
                    </button>
                    <button onclick="deleteIncident(${incident.raw_id})" class="text-red-600 hover:text-red-900">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });

        updatePagination();
    }

    function updatePagination() {
        const totalItems = filteredIncidents.length;
        const startItem  = totalItems === 0 ? 0 : (currentPage - 1) * itemsPerPage + 1;
        const endItem    = Math.min(startItem + itemsPerPage - 1, totalItems);

        document.getElementById('paginationInfo').textContent =
            `Menampilkan ${startItem}-${endItem} dari ${totalItems} total`;

        const maxPage = Math.ceil(totalItems / itemsPerPage) || 1;
        document.getElementById('prevBtn').disabled = currentPage === 1;
        document.getElementById('nextBtn').disabled = currentPage === maxPage || maxPage === 0;
    }

    // === AKSI (view / edit / status / delete) ===
    function findIncidentByRawId(rawId) {
        return incidents.find(i => String(i.raw_id) === String(rawId));
    }

    function viewIncident(rawId) {
        const incident = findIncidentByRawId(rawId);
        if (incident) {
            alert(
                `Detail Insiden:\n\n` +
                `ID: ${incident.id}\n` +
                `Judul: ${incident.title}\n` +
                `Kategori: ${getCategoryLabel(incident.category)}\n` +
                `Prioritas: ${getPriorityLabel(incident.priority)}\n` +
                `Status: ${getStatusLabel(incident.status)}\n` +
                `Pelapor: ${incident.reporter}\n` +
                `Waktu: ${incident.date}\n\n` +
                `Deskripsi: ${incident.description}`
            );
        }
    }

    function editIncident(rawId) {
        const incident = findIncidentByRawId(rawId);
        if (incident) {
            document.getElementById('incidentTitle').value       = incident.title;
            document.getElementById('incidentCategory').value    = incident.category;
            document.getElementById('incidentPriority').value    = incident.priority;
            document.getElementById('incidentDescription').value = incident.description;
            document.getElementById('incidentReporter').value    = incident.reporter;
            openModal();
        }
    }

    async function changeStatus(rawId) {
        const incident = findIncidentByRawId(rawId);
        if (!incident) return;

        const statusOptions = ['submitted', 'investigating', 'recovered', 'closed'];
        const currentIndex  = statusOptions.indexOf(incident.status);
        const nextStatus    = statusOptions[(currentIndex + 1) % statusOptions.length];

        try {
            const res = await fetch(`/irt/incidents/${rawId}/status`, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Authorization': 'Bearer ' + authToken,
                },
                body: JSON.stringify({ status: nextStatus })
            });

            if (!res.ok) {
                alert('Gagal mengubah status insiden');
                return;
            }

            incident.status = nextStatus;
            filteredIncidents = [...incidents];
            renderTable();
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan saat mengubah status');
        }
    }

    async function deleteIncident(rawId) {
        if (!confirm('Apakah Anda yakin ingin menghapus insiden ini?')) return;

        try {
            const res = await fetch(`/irt/incidents/${rawId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Authorization': 'Bearer ' + authToken,
                }
            });

            if (!res.ok) {
                alert('Gagal menghapus insiden');
                return;
            }

            incidents         = incidents.filter(i => String(i.raw_id) !== String(rawId));
            filteredIncidents = filteredIncidents.filter(i => String(i.raw_id) !== String(rawId));
            renderTable();
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan saat menghapus insiden');
        }
    }

    // === HELPER LABEL/KELAS ===
    function getCategoryLabel(category) {
        const labels = {
            'phishing'       : 'Phishing',
            'malware'        : 'Malware',
            'network'        : 'Network',
            'data-breach'    : 'Data Breach',
            'ddos'           : 'DDoS Attack'
        };
        return labels[category] || category || '-';
    }

    function getPriorityLabel(priority) {
        const labels = {
            'high'  : 'Tinggi',
            'medium': 'Sedang',
            'low'   : 'Rendah'
        };
        return labels[priority] || priority || '-';
    }

    function getStatusLabel(status) {
        const labels = {
            'submitted'    : 'Diajukan',
            'investigating': 'Investigasi',
            'recovered'    : 'Pulih',
            'closed'       : 'Ditutup',
        };
        return labels[status] || status || '-';
    }

    function getPriorityClass(priority) {
        return `priority-${priority}`;
    }

    function getStatusClass(status) {
        return `status-${status}`;
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('incidentModal');
        if (event.target === modal) {
            closeModal();
        }
    }
</script>


    {{-- <script src="{{ asset('assets/js/main.js') }}">></script> --}}
</body>
</html>
