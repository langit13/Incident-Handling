<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Akhir - UniSafe IRT</title>
    <meta name="description" content="Laporan Akhir & Final Reports">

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
    </style>
</head>
<body class="bg-gray-50 font-sans">

<div class="flex">
    <!-- Sidebar Overlay -->
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar w-64 bg-white shadow-sm h-screen fixed z-40">
        <div class="px-6 py-6 border-b flex items-center gap-3">
            <img src="{{ asset('assets/img/logo.png') }}" alt="UniSafe Logo" class="h-10 w-auto">
        </div>

        <nav class="mt-6 px-4 space-y-1">
            <a href="{{ route('irt.dashboard') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-800 font-medium transition">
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
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition" style="background-color: #E6B400;">
                <i class="fa-solid fa-file-invoice"></i>
                <span>Laporan Akhir</span>
            </a>

            <a href="{{ route('irt.logAktivitas') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 transition">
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
                    <input id="searchInput" type="text" placeholder="Cari laporan akhir..." class="pl-10 pr-4 py-2 bg-gray-100 rounded-lg border-0 focus:outline-none focus:ring-2 w-80"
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

        <!-- Page Content -->
        <div>
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Laporan Akhir</h1>
                <p class="text-gray-600 mt-2">Kelola dan generate laporan akhir insiden</p>
            </div>

            <!-- Action Bar -->
            <div class="flex justify-between items-center mb-6">
                <div class="flex gap-4">
                    <button id="btnCreateReport"
                            class="text-white px-6 py-2 rounded-lg font-medium transition-colors"
                            style="background-color: #E6B400;"
                            onmouseover="this.style.backgroundColor='#D4A000'"
                            onmouseout="this.style.backgroundColor='#E6B400'">
                        <i class="fa-solid fa-plus mr-2"></i>
                        Buat Laporan Baru
                    </button>
                    <button id="btnFilter"
                            class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-filter mr-2"></i>
                        Filter
                    </button>
                    <button id="btnExportAll"
                            class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors">
                        <i class="fa-solid fa-download mr-2"></i>
                        Export All
                    </button>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600">Urutkan:</span>
                    <select id="sortSelect"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                            onfocus="this.style.boxShadow='0 0 0 2px #E6B400'"
                            onblur="this.style.boxShadow='none'">
                        <option value="Terbaru">Terbaru</option>
                        <option value="Terlama">Terlama</option>
                        <option value="A-Z">A-Z</option>
                        <option value="Z-A">Z-A</option>
                    </select>
                </div>
            </div>

            <!-- Reports Grid -->
            <div id="reportsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- akan diisi via JS -->
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="col-span-full hidden">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                    <i class="fa-solid fa-file-contract text-4xl mb-4 text-gray-300"></i>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Laporan Akhir</h3>
                    <p class="text-gray-500">Laporan akhir akan tersedia setelah investigasi selesai. Generate laporan untuk dokumentasi lengkap.</p>
                    <button class="mt-6 text-white px-6 py-3 rounded-lg font-medium transition-colors"
                            style="background-color: #E6B400;"
                            onmouseover="this.style.backgroundColor='#D4A000'"
                            onmouseout="this.style.backgroundColor='#E6B400'"
                            onclick="showCreateReportModal()">
                        <i class="fa-solid fa-plus mr-2"></i>
                        Buat Laporan Akhir
                    </button>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    // ====== SIDEBAR ======
    const burgerMenu     = document.getElementById("burgerMenu");
    const sidebar        = document.getElementById("sidebar");
    const mainContent    = document.getElementById("mainContent");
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

    function initializeSidebar() {
        if (!sidebar.classList.contains("collapsed")) {
            sidebar.classList.add("collapsed");
            mainContent.classList.add("expanded");
            const icon = burgerMenu.querySelector("i");
            icon.classList.remove("fa-times");
            icon.classList.add("fa-bars");
        }
    }

    burgerMenu.addEventListener("click", toggleSidebar);
    sidebarOverlay.addEventListener("click", function () {
        if (window.innerWidth <= 768) toggleSidebar();
    });
    window.addEventListener("resize", initializeSidebar);
    initializeSidebar();

    // ====== FINAL REPORT LOGIC ======
    let finalReports = []; // array objek yg sudah di-map

    function mapFinalReport(item) {
        return {
            id:            item.report_number || `RPT-${String(item.id).padStart(3,'0')}`,
            title:         item.title,
            date:          item.report_date,
            type:          item.incident_type,
            summary:       item.summary,
            analysis:      item.analisis_temuan,
            recovery:      item.tindakan_pemulihan,
            recommendations: item.rekomendasi,
            investigator:  item.investigator || 'Admin IRT',
            status:        item.status || 'Complete',
            createdAt:     item.created_at,
        };
    }

    function renderReports(list = finalReports) {
        const grid      = document.getElementById('reportsGrid');
        const empty     = document.getElementById('emptyState');

        if (!list || list.length === 0) {
            grid.innerHTML = '';
            grid.classList.add('hidden');
            empty.classList.remove('hidden');
            return;
        }

        grid.classList.remove('hidden');
        empty.classList.add('hidden');
        grid.innerHTML = '';

        list.forEach(report => {
            const card = document.createElement('div');
            card.className = 'bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-200';

            const statusColor = report.status === 'Complete'
                ? 'from-green-500 to-green-600'
                : (report.status === 'Draft' ? 'from-gray-500 to-gray-600' : 'from-yellow-500 to-yellow-600');

            const statusBgColor = report.status === 'Complete'
                ? 'bg-green-100 text-green-600'
                : (report.status === 'Draft' ? 'bg-gray-100 text-gray-600' : 'bg-yellow-100 text-yellow-600');

            card.innerHTML = `
                <div class="bg-gradient-to-r ${statusColor} p-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-white font-semibold">${report.id}</h3>
                            <p class="text-white/80 text-sm">${report.type}</p>
                        </div>
                        <span class="${statusBgColor} px-2 py-1 rounded-full text-xs font-semibold">${report.status}</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Tanggal:</span>
                            <span class="text-sm font-medium">${report.date || '-'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Insiden:</span>
                            <span class="text-sm font-medium">${report.type || '-'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Investigator:</span>
                            <span class="text-sm font-medium">${report.investigator || '-'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Status:</span>
                            <span class="text-sm font-medium text-green-600">${report.status}</span>
                        </div>
                    </div>
                    <div class="flex gap-2 mt-4">
                        <button class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                                onclick="viewReport('${report.id}')">
                            <i class="fa-solid fa-eye mr-1"></i>
                            View
                        </button>
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                                onclick="downloadReport('${report.id}')">
                            <i class="fa-solid fa-download mr-1"></i>
                            Download
                        </button>
                    </div>
                </div>
            `;
            grid.appendChild(card);
        });
    }

    async function loadReportsFromApi() {
        const authToken = localStorage.getItem('authToken');
        const res = await fetch('/irt/final-reports?per_page=1000', {
            headers: {
                'Accept': 'application/json',
                'Authorization': authToken ? 'Bearer ' + authToken : ''
            }
        });

        if (!res.ok) {
            console.error('Gagal load final reports', res.status);
            return;
        }

        const json = await res.json();
        const raw  = json.data || [];
        finalReports = raw.map(mapFinalReport);
        sortReports('Terbaru');
        renderReports();
    }

    async function fetchActiveInvestigations() {
        const token = localStorage.getItem('authToken');

        const res = await fetch('/irt/investigations?status=active', {
            headers: {
                'Accept': 'application/json',
                'Authorization': token ? 'Bearer ' + token : ''
            }
        });

        if (!res.ok) {
            console.error('Gagal load investigations', res);
            throw new Error('Gagal mengambil data investigasi aktif');
        }

        const json = await res.json();
        return json.data || [];
    }

    // helper kecil biar aman kalau ada karakter aneh
    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }


    async function showCreateReportModal() {
        let investigations = [];

        try {
            investigations = await fetchActiveInvestigations();
        } catch (e) {
            alert('Gagal mengambil investigasi aktif. Coba refresh halaman.');
            console.error(e);
            return;
        }

        const hasData = investigations.length > 0;

        const optionsHtml = hasData
            ? investigations.map(inv => {
                const inc   = inv.incident || {};
                const code  = inc.incident_code || ('INC-' + inc.id);
                const title = inv.title || 'Tanpa judul insiden';

                return `
                    <option
                        value="${inv.id}"
                        data-incident-id="${inc.id}"
                        data-incident-title="${escapeHtml(title)}"
                    >
                        ${escapeHtml(code)} — ${escapeHtml(title)}
                    </option>
                `;
            }).join('')
            : `<option value="">Tidak ada investigasi aktif</option>`;

        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        modal.innerHTML = `
            <div class="bg-white rounded-xl p-8 max-w-2xl w-full max-h-screen overflow-y-auto">
                <h2 class="text-2xl font-bold mb-6">Buat Laporan Akhir</h2>

                <form id="createReportForm" class="space-y-4">
                    <!-- PILIH INVESTIGASI AKTIF -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Investigasi Aktif
                        </label>
                        <select id="investigationSelect"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                                ${hasData ? '' : 'disabled'}>
                            ${optionsHtml}
                        </select>
                        <p class="text-xs text-gray-500 mt-1">
                            Incident ID untuk laporan akhir akan mengikuti investigasi yang dipilih.
                        </p>
                    </div>

                    <!-- Hidden incident_id agar dikirim ke backend -->
                    <input type="hidden" id="incidentIdField" name="incident_id" />

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Laporan</label>
                        <input type="text" id="reportNumber" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                            placeholder="Contoh: RPT-2025-001">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Judul Laporan</label>
                        <input type="text" id="reportTitle" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                            placeholder="Judul investigasi">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kejadian</label>
                        <input type="date" id="incidentDate" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Insiden</label>
                        <select id="incidentType" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none">
                            <option value="">Pilih jenis insiden</option>
                            <option value="Phishing Attack">Phishing Attack</option>
                            <option value="Peretasan Akun Email">Peretasan Akun Email</option>
                            <option value="Malware">Malware</option>
                            <option value="DDoS">DDoS</option>
                            <option value="Insiden Siber Lainnya">Insiden Siber Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ringkasan Kejadian</label>
                        <textarea id="summary" required rows="4"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                            placeholder="Jelaskan ringkasan kejadian"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Analisis & Temuan</label>
                        <textarea id="analysis" required rows="4"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                            placeholder="Hasil analisis dan temuan investigasi"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tindakan Pemulihan</label>
                        <textarea id="recovery" required rows="4"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                            placeholder="Tindakan yang telah dilakukan untuk pemulihan"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rekomendasi</label>
                        <textarea id="recommendations" required rows="4"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                            placeholder="Rekomendasi untuk mencegah insiden serupa"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Investigator</label>
                        <input type="text" id="investigator" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                            placeholder="Nama investigator">
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors"
                            ${hasData ? '' : 'disabled'}>
                            <i class="fa-solid fa-save mr-2"></i>
                            Simpan Laporan
                        </button>
                        <button type="button"
                            onclick="this.closest('.fixed').remove()"
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        `;

        document.body.appendChild(modal);

        const investigationSelect = modal.querySelector('#investigationSelect');
        const incidentIdField     = modal.querySelector('#incidentIdField');
        const reportTitleInput    = modal.querySelector('#reportTitle');

        // kalau ada data, set default value pertama
        if (hasData && investigationSelect.value) {
            const opt = investigationSelect.selectedOptions[0];
            incidentIdField.value  = opt.dataset.incidentId || '';
            reportTitleInput.value = opt.dataset.incidentTitle || '';
        }

        // ketika pilihan investigasi diganti -> update incident_id & judul
        investigationSelect?.addEventListener('change', function () {
            const opt = this.selectedOptions[0];
            if (!opt) return;
            incidentIdField.value  = opt.dataset.incidentId || '';
            // judul otomatis mengikuti judul incident
            reportTitleInput.value = opt.dataset.incidentTitle || '';
        });

        // submit form -> kirim ke backend (pakai fetch yang sudah kamu punya sebelumnya)
        modal.querySelector('#createReportForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            if (!incidentIdField.value) {
                alert('Pilih investigasi aktif terlebih dahulu.');
                return;
            }

            const payload = {
                incident_id:     incidentIdField.value,
                report_number:   document.getElementById('reportNumber').value,
                title:           reportTitleInput.value,
                report_date:     document.getElementById('incidentDate').value,
                incident_type:   document.getElementById('incidentType').value,
                summary:         document.getElementById('summary').value,
                analysis:        document.getElementById('analysis').value,
                recovery:        document.getElementById('recovery').value,
                recommendations: document.getElementById('recommendations').value,
                investigator:    document.getElementById('investigator').value,
                // kalau kamu punya field teknik_investigasi di form, jangan lupa tambahkan di sini
                teknik_investigasi: '', // atau ambil dari textarea kalau ada
            };

            const token = localStorage.getItem('authToken');

            try {
                const res = await fetch('/irt/final-reports', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Authorization': token ? 'Bearer ' + token : ''
                    },
                    body: JSON.stringify(payload)
                });

                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    console.error('Error simpan final report', res.status, err);
                    alert('Gagal menyimpan laporan akhir.');
                    return;
                }

                modal.remove();
                // di sini panggil lagi loadReports() kalau kamu sudah buat fungsi itu
                loadReports && loadReports();
                showNotification('Laporan akhir berhasil dibuat!', 'success');
            } catch (error) {
                console.error(error);
                alert('Terjadi kesalahan jaringan.');
            }
        });
    }


    function viewReport(reportId) {
        const report = finalReports.find(r => r.id === reportId);
        if (!report) return;

        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';

        modal.innerHTML = `
            <div class="bg-white rounded-xl p-8 max-w-4xl w-full max-h-screen overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Laporan Akhir - ${report.id}</h2>
                    <button onclick="this.closest('.fixed').remove()" class="text-gray-500 hover:text-gray-700">
                        <i class="fa-solid fa-times text-xl"></i>
                    </button>
                </div>

                <div class="space-y-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-lg mb-2">Informasi Umum</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div><strong>Nomor Laporan:</strong> ${report.id}</div>
                            <div><strong>Tanggal:</strong> ${report.date || '-'}</div>
                            <div><strong>Jenis Insiden:</strong> ${report.type || '-'}</div>
                            <div><strong>Investigator:</strong> ${report.investigator || '-'}</div>
                            <div><strong>Status:</strong> <span class="text-green-600 font-semibold">${report.status}</span></div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-2">Judul: ${report.title}</h3>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-2">Ringkasan Kejadian</h3>
                        <p class="text-gray-700 whitespace-pre-line">${report.summary || '-'}</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-2">Analisis & Temuan</h3>
                        <p class="text-gray-700 whitespace-pre-line">${report.analysis || '-'}</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-2">Tindakan Pemulihan</h3>
                        <p class="text-gray-700 whitespace-pre-line">${report.recovery || '-'}</p>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-2">Rekomendasi</h3>
                        <p class="text-gray-700 whitespace-pre-line">${report.recommendations || '-'}</p>
                    </div>

                    <div class="flex gap-4 pt-4 border-t">
                        <button onclick="downloadReport('${report.id}')"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                            <i class="fa-solid fa-download mr-2"></i>
                            Download TXT
                        </button>
                        <button onclick="this.closest('.fixed').remove()"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
    }

    function downloadReport(reportId) {
        const report = finalReports.find(r => r.id === reportId);
        if (!report) return;

        const content = `
LAPORAN AKHIR INSIDEN SIBER
================================

Nomor Laporan: ${report.id}
Tanggal: ${report.date || '-'}
Judul: ${report.title || '-'}
Jenis Insiden: ${report.type || '-'}
Investigator: ${report.investigator || '-'}
Status: ${report.status}

RINGKASAN KEJADIAN:
${report.summary || '-'}

ANALISIS & TEMUAN:
${report.analysis || '-'}

TINDAKAN PEMULIHAN:
${report.recovery || '-'}

REKOMENDASI:
${report.recommendations || '-'}

Dibuat pada: ${report.createdAt ? new Date(report.createdAt).toLocaleString('id-ID') : new Date().toLocaleString('id-ID')}
        `;

        const blob = new Blob([content], {type: 'text/plain;charset=utf-8;'});
        const link = document.createElement('a');
        const url  = URL.createObjectURL(blob);
        link.href = url;
        link.download = `laporan_${report.id}.txt`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function sortReports(sortBy) {
        switch (sortBy) {
            case 'Terbaru':
                finalReports.sort((a, b) => new Date(b.createdAt || b.date) - new Date(a.createdAt || a.date));
                break;
            case 'Terlama':
                finalReports.sort((a, b) => new Date(a.createdAt || a.date) - new Date(b.createdAt || b.date));
                break;
            case 'A-Z':
                finalReports.sort((a, b) => a.id.localeCompare(b.id));
                break;
            case 'Z-A':
                finalReports.sort((a, b) => b.id.localeCompare(a.id));
                break;
        }
    }

    function searchReports(query) {
        if (!query) {
            renderReports();
            return;
        }
        const q = query.toLowerCase();
        const filtered = finalReports.filter(r =>
            (r.id || '').toLowerCase().includes(q) ||
            (r.title || '').toLowerCase().includes(q) ||
            (r.type || '').toLowerCase().includes(q) ||
            (r.investigator || '').toLowerCase().includes(q)
        );
        renderReports(filtered);
    }

    function applyFilters(status, type, startDate, endDate) {
        let filtered = [...finalReports];

        if (status) {
            filtered = filtered.filter(r => r.status === status);
        }
        if (type) {
            filtered = filtered.filter(r => r.type === type);
        }
        if (startDate) {
            filtered = filtered.filter(r => (r.date || '') >= startDate);
        }
        if (endDate) {
            filtered = filtered.filter(r => (r.date || '') <= endDate);
        }

        renderReports(filtered);
        showNotification(`Filter diterapkan. ${filtered.length} laporan ditemukan.`, 'success');
    }

    function showFilterModal() {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        modal.innerHTML = `
            <div class="bg-white rounded-xl p-8 max-w-md w-full">
                <h2 class="text-2xl font-bold mb-6">Filter Laporan</h2>
                <form id="filterForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="filterStatus"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="Complete">Complete</option>
                            <option value="Draft">Draft</option>
                            <option value="In Review">In Review</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Insiden</label>
                        <select id="filterType"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none">
                            <option value="">Semua Jenis</option>
                            <option value="Phishing Attack">Phishing Attack</option>
                            <option value="Peretasan Akun Email">Peretasan Akun Email</option>
                            <option value="Malware">Malware</option>
                            <option value="DDoS">DDoS</option>
                            <option value="Insiden Siber Lainnya">Insiden Siber Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                        <input type="date" id="filterStartDate"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                        <input type="date" id="filterEndDate"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none">
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="submit"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                            Terapkan Filter
                        </button>
                        <button type="button"
                                onclick="this.closest('.fixed').remove()"
                                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg font-medium transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        `;
        document.body.appendChild(modal);

        document.getElementById('filterForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const status    = document.getElementById('filterStatus').value;
            const type      = document.getElementById('filterType').value;
            const startDate = document.getElementById('filterStartDate').value;
            const endDate   = document.getElementById('filterEndDate').value;
            applyFilters(status, type, startDate, endDate);
            modal.remove();
        });
    }

    function exportAllReports() {
        if (!finalReports.length) {
            showNotification('Tidak ada laporan untuk diekspor', 'warning');
            return;
        }
        let csv = "ID,Judul,Tanggal,Jenis Insiden,Investigator,Status\n";
        finalReports.forEach(r => {
            csv += `${r.id},"${r.title || ''}",${r.date || ''},"${r.type || ''}","${r.investigator || ''}",${r.status}\n`;
        });
        const blob = new Blob([csv], {type: 'text/csv;charset=utf-8;'});
        const link = document.createElement('a');
        const url  = URL.createObjectURL(blob);
        link.href = url;
        link.download = `laporan_akhir_${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        showNotification('Laporan berhasil diekspor!', 'success');
    }

    function showNotification(message, type) {
        const notif = document.createElement('div');
        notif.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white font-medium z-50 transition-all duration-300 ${
            type === 'success' ? 'bg-green-500' :
                type === 'warning' ? 'bg-yellow-500' :
                    type === 'error' ? 'bg-red-500' : 'bg-blue-500'
        }`;
        notif.innerHTML = `
            <div class="flex items-center">
                <i class="fa-solid ${
                    type === 'success' ? 'fa-check-circle' :
                        type === 'warning' ? 'fa-exclamation-triangle' :
                            type === 'error' ? 'fa-times-circle' : 'fa-info-circle'
                } mr-2"></i>
                ${message}
            </div>
        `;
        document.body.appendChild(notif);
        setTimeout(() => {
            notif.style.opacity = '0';
            setTimeout(() => notif.remove(), 300);
        }, 3000);
    }

    // ====== INIT ======
    document.addEventListener('DOMContentLoaded', () => {
        loadReportsFromApi().catch(console.error);

        document.getElementById('btnCreateReport').addEventListener('click', showCreateReportModal);
        document.getElementById('btnFilter').addEventListener('click', showFilterModal);
        document.getElementById('btnExportAll').addEventListener('click', exportAllReports);
        document.getElementById('sortSelect').addEventListener('change', (e) => {
            sortReports(e.target.value);
            renderReports();
        });
        document.getElementById('searchInput').addEventListener('input', (e) => {
            searchReports(e.target.value);
        });
    });
</script>

<script src="/src/main.js"></script>
</body>
</html>
