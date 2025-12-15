<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investigasi - UniSafe IRT</title>
    <meta name="description" content="Investigasi & Evidence Handling">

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
        body {
            font-family: 'Exo 2', sans-serif;
        }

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
            margin: 3% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 8px;
        }

        .evidence-item {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            background-color: #fff;
            margin-bottom: 12px;
            transition: all 0.2s;
        }

        .evidence-item:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .status-active {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-completed {
            background-color: #d1fae5;
            color: #065f46;
        }

        .priority-high {
            color: #dc2626;
        }

        .priority-medium {
            color: #d97706;
        }

        .priority-low {
            color: #059669;
        }

        .filter-section {
            display: none;
        }

        .evidence-tab {
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .evidence-tab.active {
            border-bottom: 2px solid #E6B400;
            color: #E6B400;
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
                class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition" >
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
                class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition" style="background-color: #E6B400;">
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
                        <input type="text" id="searchInput" placeholder="Cari investigasi..." class="pl-10 pr-4 py-2 bg-gray-100 rounded-lg border-0 focus:outline-none focus:ring-2 w-80" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" onkeyup="searchInvestigations()">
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
                    <h1 class="text-3xl font-bold text-gray-800">Investigasi</h1>
                    <p class="text-gray-600 mt-2">Kelola investigasi dan handling evidence</p>
                </div>

                <!-- Filter Section (Initially Hidden) -->
                <div id="filterSection" class="filter-section bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
                    <div class="flex flex-wrap gap-4 items-end">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="filterStatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'">
                                <option value="">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="pending">Menunggu</option>
                                <option value="completed">Selesai</option>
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
                        <div class="flex gap-2">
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

                <!-- Action Buttons -->
                <div class="flex gap-4 mb-6">
                    <button class="text-white px-6 py-2 rounded-lg font-medium transition-colors" style="background-color: #E6B400;" onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'" onclick="openModal()">
                        <i class="fa-solid fa-plus mr-2"></i>
                        Mulai Investigasi Baru
                    </button>
                    <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="toggleFilter()">
                        <i class="fa-solid fa-filter mr-2"></i>
                        Filter
                    </button>
                    <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="archiveEvidence()">
                        <i class="fa-solid fa-archive mr-2"></i>
                        Archive Evidence
                    </button>
                    <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="exportReports()">
                        <i class="fa-solid fa-download mr-2"></i>
                        Export Reports
                    </button>
                </div>

                <!-- Investigations Grid -->
                <div id="investigationsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Investigation cards will be populated here -->
                </div>

            </div>
        </main>
    </div>

    <!-- Modal for New Investigation -->
    <div id="investigationModal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Mulai Investigasi Baru</h2>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeModal()">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form id="investigationForm" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">ID Insiden</label>
                        <select id="incidentId"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                                onfocus="this.style.boxShadow='0 0 0 2px #E6B400'"
                                onblur="this.style.boxShadow='none'"
                                required>
                            <option value="">Pilih Insiden...</option>
                            {{-- option nanti diisi via JS --}}
                        </select>

                        <!-- Optional: buat info tambahan judul insiden terpilih -->
                        <p id="incidentInfo" class="mt-1 text-xs text-gray-500"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Judul Investigasi</label>
                        <input type="text" id="investigationTitle" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas</label>
                        <select id="investigationPriority" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
                            <option value="">Pilih Prioritas</option>
                            <option value="high">Tinggi</option>
                            <option value="medium">Sedang</option>
                            <option value="low">Rendah</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Investigator</label>
                        <input type="text" id="investigatorName" value="Admin IRT" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Kasus</label>
                    <textarea id="caseDescription" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Evidence Awal</label>
                    <textarea id="initialEvidence" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none" onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" placeholder="Deskripsikan evidence awal yang ditemukan"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                        <label for="investigationProgress" class="block text-sm font-medium text-gray-700">
                            Progress (%)
                        </label>
                        <input
                            type="number"
                            id="investigationProgress"
                            min="0"
                            max="100"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                            value="0"
                        >
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="closeModal()">
                        Batal
                    </button>
                    <button type="submit" class="text-white px-6 py-2 rounded-lg font-medium transition-colors" style="background-color: #E6B400;" onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'">
                        Mulai Investigasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Investigation Details -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">Detail Investigasi</h2>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeDetailModal()">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <div id="detailContent">
                <!-- Detail content will be populated here -->
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="closeDetailModal()">
                    Tutup
                </button>
                <button class="text-white px-6 py-2 rounded-lg font-medium transition-colors" style="background-color: #E6B400;" onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'">
                    <i class="fa-solid fa-download mr-2"></i>
                    Export Report
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
<script>
    // ====== AUTH & CSRF ======
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute('content');

    const authToken = localStorage.getItem('authToken');

    if (!authToken) {
        window.location.href = "{{ route('login') }}";
    }

    // ====== STATE ======
    let investigations         = [];
    let filteredInvestigations = [];
    let currentInvestigation   = null;

    // daftar incident untuk dropdown
    let incidents              = [];

    // ====== MAPPING INVESTIGATION DARI BACKEND ======
    function mapInvestigation(item) {
        // ambil status incident (kalau relasi dikirim)
        const incidentStatusRaw =
            (item.incident && (item.incident.status || item.incident.status_code)) ||
            item.incident_status ||
            item.incidentStatus ||
            '';

        return {
            // id asli di DB
            rawId: item.id,

            // kode investigasi untuk tampilan
            id: item.code
                || item.kode
                || ('INV-' + String(item.id).padStart(3, '0')),

            // fk incident di DB (numeric) → dipakai utk value <select>
            incidentRawId: item.incident_id,

            // kode incident untuk tampilan
            incidentId:
                item.incident_code ||
                item.incident_kode ||
                (item.incident
                    ? (item.incident.code ||
                       ('INC-' + String(item.incident.id).padStart(3, '0')))
                    : ('INC-' + String(item.incident_id || '').padStart(3, '0'))),

            // status incident buat filter
            incidentStatusCode: incidentStatusRaw
                ? incidentStatusRaw.toString().toLowerCase().trim()
                : '',

            title: item.title || item.judul || 'Tanpa judul',

            priority: (item.priority || item.prioritas || 'medium').toLowerCase(), // high|medium|low
            status:   (item.status   || 'active').toLowerCase(),                   // active|pending|completed

            investigator: item.investigator
                || item.penanggung_jawab
                || 'Admin IRT',

            startDate:       (item.start_date        || item.tanggal_mulai   || '').slice(0, 10) || '-',
            expectedEndDate: (item.expected_end_date || item.tanggal_selesai || '').slice(0, 10) || null,

            progress: item.progress ?? 0,

            caseDescription: item.description
                || item.deskripsi
                || '-',

            initialEvidence: item.initial_evidence
                || item.evidence_summary
                || '-',

            timeline: item.timeline  || [],
            evidence: item.evidences || item.bukti || [],
        };
    }

    // ====== LOAD INVESTIGATIONS DARI BACKEND ======
    async function loadInvestigations() {
        try {
            const res = await fetch('/irt/investigations?per_page=1000', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Authorization': 'Bearer ' + authToken,
                }
            });

            if (!res.ok) {
                console.error('Gagal load investigations', res.status);
                return;
            }

            const json = await res.json();
            const raw  = json.data || json || [];

            console.log('RAW INVESTIGATIONS:', raw);

            investigations = raw.map(mapInvestigation);

            // hanya incident yg sudah investigating
            filteredInvestigations = investigations.filter(inv =>
                inv.incidentStatusCode === 'investigating'
            );

            // fallback kalau belum ada yg investigating
            if (filteredInvestigations.length === 0) {
                filteredInvestigations = [...investigations];
            }

            renderInvestigations();
        } catch (err) {
            console.error('Error load investigations', err);
        }
    }

    // ====== LOAD INCIDENT UNTUK DROPDOWN ======
    async function loadIncidentOptions() {
        const select = document.getElementById('incidentId');
        if (!select) return;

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

            const json         = await res.json();
            const allIncidents = json.data || json || [];

            incidents = allIncidents;

            const investigatingIncidents = allIncidents.filter(inc => {
                const status = (inc.status || '').toString().toLowerCase().trim();
                return status === 'investigating';
            });

            select.innerHTML = '<option value="">Pilih Insiden...</option>';

            investigatingIncidents.forEach(inc => {
                const opt = document.createElement('option');

                const displayCode  = inc.code
                    || inc.kode_incident
                    || ('INC-' + String(inc.id).padStart(3, '0'));

                const displayTitle = inc.title
                    || inc.judul
                    || inc.kategori
                    || inc.email_diretas
                    || 'Tanpa judul';

                // ✅ value = ID numerik dari tabel incidents
                opt.value       = inc.id;
                opt.textContent = `${displayCode} — ${displayTitle}`;
                select.appendChild(opt);
            });

        } catch (err) {
            console.error('Error load incidents', err);
        }
    }

    // tampilkan info singkat insiden yang dipilih (opsional)
    const incidentSelect = document.getElementById('incidentId');
    if (incidentSelect) {
        incidentSelect.addEventListener('change', function () {
            const infoEl = document.getElementById('incidentInfo');
            if (!infoEl) return;

            const val   = this.value;
            const found = incidents.find(i => String(i.id) === String(val));

            if (!found) {
                infoEl.textContent = '';
                return;
            }

            const title = found.title || found.judul || found.kategori || '';
            const email = found.email_diretas || found.email_korban || found.email || '';

            infoEl.textContent = title + (email ? ` — ${email}` : '');
        });
    }

    // ====== MODAL UTAMA (CREATE / EDIT) ======
    function openModal(investigation = null) {
        currentInvestigation = investigation;
        const modal = document.getElementById('investigationModal');

        if (investigation) {
            const incidentField = document.getElementById('incidentId');
            if (incidentField) {
                incidentField.value = investigation.incidentRawId || '';
            }

            document.getElementById('investigationTitle').value    = investigation.title;
            document.getElementById('investigationPriority').value = investigation.priority;
            document.getElementById('investigatorName').value      = investigation.investigator;
            document.getElementById('caseDescription').value       = investigation.caseDescription;
            document.getElementById('initialEvidence').value       = investigation.initialEvidence;

            // ✅ isi progress kalau edit
            const progInput = document.getElementById('investigationProgress');
            if (progInput) {
                progInput.value = investigation.progress ?? 0;
            }
        } else {
            document.getElementById('investigationForm').reset();

            const progInput = document.getElementById('investigationProgress');
            if (progInput) progInput.value = 0;
        }

        modal.style.display = 'block';
    }

    function closeModal() {
        document.getElementById('investigationModal').style.display = 'none';
        document.getElementById('investigationForm').reset();
        currentInvestigation = null;
    }

    // ====== DETAIL MODAL ======
    function openDetailModal(investigation) {
        const modal   = document.getElementById('detailModal');
        const content = document.getElementById('detailContent');

        const timelineHtml = (investigation.timeline || []).map(item => `
            <div class="flex items-start space-x-3 mb-4">
                <div class="flex-shrink-0 w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">${item.action || item.aksi}</p>
                    <p class="text-xs text-gray-500">${item.date || item.waktu}</p>
                </div>
            </div>
        `).join('');

        const evidenceHtml = (investigation.evidence || []).map(item => `
            <div class="evidence-item">
                <div class="flex justify-between items-start">
                    <div class="flex items-start space-x-3">
                        <i class="fa-solid fa-file text-gray-400 mt-1"></i>
                        <div>
                            <h4 class="font-medium text-gray-900">${item.name || item.nama || 'Evidence'}</h4>
                            <p class="text-sm text-gray-500">
                                ID: ${item.id || '-'}
                                ${item.size ? ' | Size: ' + item.size : ''}
                                ${(item.uploadDate || item.created_at) ? ' | Upload: ' + (item.uploadDate || item.created_at) : ''}
                            </p>
                            ${item.description || item.keterangan ? `
                                <p class="text-xs text-gray-500 mt-1">
                                    ${item.description || item.keterangan}
                                </p>` : ''}
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button class="text-blue-600 hover:text-blue-800" onclick="downloadEvidence('${item.id || ''}')">
                            <i class="fa-solid fa-download"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800" onclick="deleteEvidence('${item.id || ''}')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');

        content.innerHTML = `
            <div class="space-y-6">
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Informasi Investigasi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">ID:</p>
                            <p class="font-medium">${investigation.id}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">ID Insiden:</p>
                            <p class="font-medium">${investigation.incidentId}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Prioritas:</p>
                            <p class="font-medium priority-${investigation.priority}">
                                ${getPriorityLabel(investigation.priority)}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status:</p>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold status-${investigation.status}">
                                ${getStatusLabel(investigation.status)}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Investigator:</p>
                            <p class="font-medium">${investigation.investigator}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Progress:</p>
                            <div class="flex items-center">
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: ${investigation.progress}%"></div>
                                </div>
                                <span class="text-sm font-medium ml-2">${investigation.progress}%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Deskripsi Kasus</h3>
                    <p class="text-gray-600">${investigation.caseDescription}</p>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Evidence Awal</h3>
                    <p class="text-gray-600">${investigation.initialEvidence}</p>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-800 mb-4">Timeline Investigasi</h3>
                    <div class="border-l-2 border-gray-200 pl-4">
                        ${timelineHtml || '<p class="text-sm text-gray-400 italic">Belum ada timeline.</p>'}
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-800 mb-4">Evidence Terkumpul</h3>
                    ${evidenceHtml || '<p class="text-sm text-gray-400 italic">Belum ada evidence tambahan.</p>'}
                </div>
            </div>
        `;

        modal.style.display = 'block';
    }

    function closeDetailModal() {
        document.getElementById('detailModal').style.display = 'none';
    }

    // ====== SUBMIT FORM (CREATE / UPDATE) ======
    document.getElementById('investigationForm').addEventListener('submit', async function(e) {
        e.preventDefault();

    const incidentIdVal = document.getElementById('incidentId').value;
        if (!incidentIdVal) {
            alert('Silakan pilih ID Insiden terlebih dahulu.');
            return;
        }

        // incidentIdVal = "INC-008" → ambil angka jadi 8
        let incidentIdNum = parseInt(
            incidentIdVal.toString().replace(/\D/g, ''), // buang semua non-digit
            10
        );

        if (Number.isNaN(incidentIdNum)) {
            alert('ID Insiden tidak valid.');
            return;
        }

        const progressVal = parseInt(
            document.getElementById('investigationProgress').value || '0',
            10
        );

        console.log('Kirim incident_id (raw) =', incidentIdVal);

        const payload = {
            incident_id:      incidentIdNum,   // ✅ sekarang integer
            title:            document.getElementById('investigationTitle').value,
            priority:         document.getElementById('investigationPriority').value,
            investigator:     document.getElementById('investigatorName').value,
            description:      document.getElementById('caseDescription').value,
            initial_evidence: document.getElementById('initialEvidence').value,
            progress:         isNaN(progressVal) ? 0 : progressVal,
        };

        try {
            let url    = '/irt/investigations';
            let method = 'POST';

            if (currentInvestigation && currentInvestigation.rawId) {
                url    = `/irt/investigations/${currentInvestigation.rawId}`;
                method = 'PATCH';
            }

            const res = await fetch(url, {
                method,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Authorization': 'Bearer ' + authToken,
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json().catch(() => ({}));

            if (!res.ok) {
                console.error('Error simpan investigasi:', res.status, data);

                if (res.status === 422 && data && data.errors) {
                    let msg = 'Validasi gagal:\n\n';
                    for (const [field, msgs] of Object.entries(data.errors)) {
                        msg += `- ${field}: ${msgs.join(', ')}\n`;
                    }
                    alert(msg);
                } else {
                    alert('Gagal menyimpan investigasi. Cek console untuk detail error.');
                }
                return;
            }

            const savedRaw = data.data || data;
            const mapped   = mapInvestigation(savedRaw);

            if (currentInvestigation && currentInvestigation.rawId) {
                investigations = investigations.map(i =>
                    i.rawId === mapped.rawId ? mapped : i
                );
            } else {
                investigations.unshift(mapped);
            }

            filteredInvestigations = investigations.filter(inv =>
                inv.incidentStatusCode === 'investigating'
            );
            if (filteredInvestigations.length === 0) {
                filteredInvestigations = [...investigations];
            }

            renderInvestigations();
            closeModal();
        } catch (err) {
            console.error('Exception simpan investigasi:', err);
            alert('Terjadi kesalahan saat menyimpan investigasi.');
        }
    });


    // ====== SEARCH ======
    function searchInvestigations() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();

        const baseList = investigations.filter(inv =>
            inv.incidentStatusCode === 'investigating'
        );
        let list = baseList.length ? baseList : investigations;

        if (searchTerm === '') {
            filteredInvestigations = [...list];
        } else {
            filteredInvestigations = list.filter(inv => {
                return inv.id.toLowerCase().includes(searchTerm) ||
                    inv.incidentId.toLowerCase().includes(searchTerm) ||
                    inv.title.toLowerCase().includes(searchTerm) ||
                    inv.investigator.toLowerCase().includes(searchTerm) ||
                    getPriorityLabel(inv.priority).toLowerCase().includes(searchTerm) ||
                    getStatusLabel(inv.status).toLowerCase().includes(searchTerm) ||
                    inv.caseDescription.toLowerCase().includes(searchTerm);
            });
        }

        renderInvestigations();
    }

    // ====== FILTER ======
    function toggleFilter() {
        const filterSection = document.getElementById('filterSection');
        filterSection.classList.toggle('hidden');
    }

    function applyFilters() {
        const statusFilter   = document.getElementById('filterStatus').value;
        const priorityFilter = document.getElementById('filterPriority').value;

        const baseList = investigations.filter(inv =>
            inv.incidentStatusCode === 'investigating'
        );
        let list = baseList.length ? baseList : investigations;

        filteredInvestigations = list.filter(inv => {
            const statusMatch   = !statusFilter   || inv.status   === statusFilter;
            const priorityMatch = !priorityFilter || inv.priority === priorityFilter;
            return statusMatch && priorityMatch;
        });

        renderInvestigations();
    }

    function resetFilters() {
        document.getElementById('filterStatus').value   = '';
        document.getElementById('filterPriority').value = '';

        const baseList = investigations.filter(inv =>
            inv.incidentStatusCode === 'investigating'
        );
        filteredInvestigations = baseList.length ? baseList : [...investigations];

        renderInvestigations();
    }

    // ====== RENDER KARTU INVESTIGASI ======
    function renderInvestigations() {
        const grid = document.getElementById('investigationsGrid');

        if (filteredInvestigations.length === 0) {
            grid.innerHTML = `
                <div class="col-span-full">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                        <i class="fa-solid fa-search text-4xl mb-4 text-gray-300"></i>
                        <h3 class="text-lg font-semibold text-gray-700 mb-2">Tidak Ada Investigasi</h3>
                        <p class="text-gray-500">Tidak ada investigasi yang cocok dengan kriteria pencarian atau filter.</p>
                    </div>
                </div>
            `;
            return;
        }

        const cardsHtml = filteredInvestigations.map(inv => {
            const statusClass  = getStatusClass(inv.status);
            const color        = inv.priority === 'high'
                ? 'red'
                : inv.priority === 'medium'
                ? 'yellow'
                : 'green';

            return `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-200">
                    <div class="bg-gradient-to-r from-${color}-500 to-${color}-600 p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-white font-semibold">${inv.id}</h3>
                                <p class="text-${color}-100 text-sm">${inv.title}</p>
                            </div>
                            <span class="bg-white text-${color}-600 px-2 py-1 rounded-full text-xs font-semibold ${statusClass}">
                                ${getStatusLabel(inv.status)}
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Investigator:</span>
                                <span class="text-sm font-medium">${inv.investigator}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Mulai:</span>
                                <span class="text-sm font-medium">${inv.startDate}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Progress:</span>
                                <div class="flex items-center">
                                    <div class="w-20 bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: ${inv.progress}%"></div>
                                    </div>
                                    <span class="text-sm font-medium ml-2">${inv.progress}%</span>
                                </div>
                            </div>
                            <div class="flex gap-2 mt-4">
                                <button class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                                    onclick="openDetailModal(investigations.find(i => i.id === '${inv.id}'))">
                                    <i class="fa-solid fa-eye mr-1"></i>
                                    View
                                </button>
                                <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                                    onclick="openModal(investigations.find(i => i.id === '${inv.id}'))">
                                    <i class="fa-solid fa-edit mr-1"></i>
                                    Edit
                                </button>
                                <!-- 🔗 TOMBOL WORKSPACE -->
                                <button class="flex-1 bg-amber-500 hover:bg-amber-600 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                                    onclick="goToWorkspace(${inv.incidentRawId})">
                                    <i class="fa-solid fa-desktop mr-1"></i>
                                    Workspace
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        grid.innerHTML = cardsHtml;
    }

    // ====== ACTION DUMMY ======
    function archiveEvidence() {
        if (confirm('Apakah Anda yakin ingin mengarsipkan semua evidence investigasi yang selesai?')) {
            alert('Evidence investigasi yang selesai telah diarsipkan (simulasi front-end).');
        }
    }

    function exportReports() {
        const csvContent = [
            ['ID', 'Title', 'Incident ID', 'Priority', 'Status', 'Investigator', 'Start Date', 'Progress', 'Description'],
            ...filteredInvestigations.map(inv => [
                inv.id,
                inv.title,
                inv.incidentId,
                getPriorityLabel(inv.priority),
                getStatusLabel(inv.status),
                inv.investigator,
                inv.startDate,
                inv.progress + '%',
                inv.caseDescription
            ])
        ].map(row => row.join(',')).join('\n');

        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url  = window.URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href     = url;
        a.download = `investigations_${new Date().toISOString().split('T')[0]}.csv`;
        a.click();
        window.URL.revokeObjectURL(url);
    }

    function downloadEvidence(evidenceId) {
        alert(`Downloading evidence ${evidenceId} (simulasi front-end)...`);
    }

    function deleteEvidence(evidenceId) {
        if (confirm(`Apakah Anda yakin ingin menghapus evidence ${evidenceId}?`)) {
            alert(`Evidence ${evidenceId} telah dihapus (simulasi front-end).`);
        }
    }

    // ====== WORKSPACE NAVIGATION ======
    function goToWorkspace(incidentRawId) {
        if (!incidentRawId) {
            alert('Incident ID tidak ditemukan.');
            return;
        }

        window.location.href = `/irt/workspace/${incidentRawId}`;
    }

    // ====== HELPER LABEL ======
    function getPriorityLabel(priority) {
        const labels = { high: 'Tinggi', medium: 'Sedang', low: 'Rendah' };
        return labels[priority] || priority;
    }

    function getStatusLabel(status) {
        const labels = { active: 'Aktif', pending: 'Menunggu', completed: 'Selesai' };
        return labels[status] || status;
    }

    function getStatusClass(status) {
        return `status-${status}`;
    }

    // ====== SIDEBAR TOGGLE ======
    const burgerMenu     = document.getElementById('burgerMenu');
    const sidebar        = document.getElementById('sidebar');
    const mainContent    = document.getElementById('mainContent');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');
        sidebarOverlay.classList.toggle('active');

        const icon = burgerMenu.querySelector('i');
        if (sidebar.classList.contains('collapsed')) {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        } else {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        }
    }

    burgerMenu.addEventListener('click', toggleSidebar);

    function initializeSidebar() {
        if (!sidebar.classList.contains('collapsed')) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('expanded');
            const icon = burgerMenu.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    }

    initializeSidebar();

    window.addEventListener('resize', function() {
        initializeSidebar();
    });

    sidebarOverlay.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            toggleSidebar();
        }
    });

    // close modal klik di luar
    window.onclick = function(event) {
        const detailModal        = document.getElementById('detailModal');
        const investigationModal = document.getElementById('investigationModal');

        if (event.target === detailModal) {
            closeDetailModal();
        }
        if (event.target === investigationModal) {
            closeModal();
        }
    };

    // ====== INIT PAGE ======
    document.addEventListener('DOMContentLoaded', function() {
        loadInvestigations();
        loadIncidentOptions(); // isi dropdown ID Insiden
    });
</script>

    {{-- <script src="{{ asset('assets/js/main.js') }}">></script> --}}
</body>
</html>
