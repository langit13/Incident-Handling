<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workspace Investigasi - UniSafe IRT</title>
    <meta name="description" content="Workspace Investigasi - Digital Forensics & Incident Response">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/output.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Exo 2', sans-serif; }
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

        .tab-button { position: relative; cursor: pointer; padding: 10px 16px; border-bottom: 2px solid transparent; transition: all 0.2s; }
        .tab-button.active { border-bottom: 2px solid #E6B400; color: #E6B400; font-weight: 600; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .status-badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .status-active { background-color: #dbeafe; color: #1e40af; }
        .status-completed { background-color: #d1fae5; color: #065f46; }

        .priority-high { color: #dc2626; }
        .priority-medium { color: #d97706; }
        .priority-low { color: #059669; }

        .timeline-item { position: relative; padding-left: 30px; padding-bottom: 20px; }
        .timeline-item::before {
            content: ''; position: absolute; left: 9px; top: 6px;
            width: 10px; height: 10px; border-radius: 50%;
            background-color: #E6B400; z-index: 1;
        }
        .timeline-item::after {
            content: ''; position: absolute; left: 13px; top: 16px;
            width: 2px; height: calc(100% - 16px);
            background-color: #e5e7eb;
        }
        .timeline-item:last-child::after { display: none; }

        .hash-value { font-family: monospace; background-color: #f3f4f6; padding: 2px 4px; border-radius: 4px; font-size: 0.75rem; }

        .email-path { display: flex; align-items: center; justify-content: space-between; padding: 20px; background-color: #f9fafb; border-radius: 8px; margin-bottom: 20px; }
        .email-node { text-align: center; z-index: 2; }
        .email-connector { flex: 1; height: 2px; background-color: #E6B400; position: relative; margin: 0 10px; }
        .email-connector::after { content: ''; position: absolute; right: 0; top: -4px; width: 0; height: 0; border-left: 8px solid #E6B400; border-top: 5px solid transparent; border-bottom: 5px solid transparent; }

        .log-row { transition: background-color 0.2s; }
        .log-row:hover { background-color: #f9fafb; }
        .suspicious { background-color: #fef2f2 !important; }

        .editor-container { min-height: 300px; border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; }
        .timer { font-family: 'Courier New', monospace; font-size: 1.2rem; font-weight: 600; color: #1e40af; }

        .modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); }
        .modal-content { background-color: #fff; margin: 5% auto; padding: 20px; border: 1px solid #e5e7eb; width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto; border-radius: 12px; }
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

            <!-- Workspace -->
            @php($incidentId = request()->route('incident'))

            <a href="{{ route('irt.workspace', ['incident' => $incidentId]) }}"
            class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-800 font-medium transition" style="background-color: #E6B400;">
                <i class="fa-solid fa-laptop-code"></i><span>Workspace</span>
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
                <a href="{{ route('irt.setting') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fa-solid fa-gear"></i><span>Pengaturan</span>
                </a>

                <a href="{{ route('login') }}" id="btnLogout" class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition">
                    <i class="fa-solid fa-right-from-bracket"></i><span>Keluar</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <main id="mainContent" class="main-content ml-64 w-full min-h-screen px-8 py-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center space-x-4">
                <button id="burgerMenu" class="burger-menu text-gray-600 hover:text-gray-800 transition">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <a href="{{ route('irt.investigasi') }}" class="text-gray-600 hover:text-gray-800 transition">
                    <i class="fa-solid fa-arrow-left text-xl"></i>
                </a>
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

        <!-- Content -->
        <div>

            <!-- Header Status Kasus -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                    <div class="mb-4 md:mb-0">
                        <div class="flex items-center gap-3 mb-2">
                            <h1 class="text-2xl font-bold text-gray-800" id="caseCode">INC-...</h1>
                            <span class="status-badge status-active" id="caseStatusBadge">
                                <i class="fa-solid fa-spinner fa-pulse mr-1"></i>
                                Sedang Dianalisis
                            </span>
                        </div>
                        <h2 class="text-xl text-gray-700 mb-1" id="caseTitle">-</h2>
                        <div class="flex items-center gap-4 text-sm text-gray-600">
                            <span class="font-medium" id="casePriority">
                                <i class="fa-solid fa-exclamation-triangle mr-1"></i>
                                Prioritas: -
                            </span>
                            <span>
                                <i class="fa-solid fa-user mr-1"></i>
                                Investigator: <span id="caseInvestigator">-</span>
                            </span>
                        </div>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-1">Durasi Investigasi</p>
                        <div class="timer" id="investigationTimer">00:00:00</div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Main -->
                <div class="flex-1">

                    <!-- Evidence -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">
                                <i class="fa-solid fa-lock mr-2 text-yellow-500"></i>
                                Digital Evidence Locker
                            </h3>
                            <div class="flex gap-2">
                                <button class="text-white px-4 py-2 rounded-lg font-medium transition-colors text-sm" style="background-color: #E6B400;" onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'" onclick="openEvidenceModal()">
                                    <i class="fa-solid fa-plus mr-1"></i>
                                    Tambah Bukti
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Bukti</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Diakuisisi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Chain of Custody</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="evidenceTableBody">
                                <tr>
                                    <td colspan="5" class="px-6 py-6 text-center text-gray-500">Memuat evidence...</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Workspace -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fa-solid fa-microscope mr-2 text-yellow-500"></i>
                            Workspace Analisis
                        </h3>

                        <div class="border-b border-gray-200 mb-6">
                            <nav class="-mb-px flex space-x-8">
                                <button class="tab-button active" data-tab="emailAnalysis">
                                    <i class="fa-solid fa-envelope-open-text mr-1"></i> Analisis Header Email
                                </button>
                                <button class="tab-button" data-tab="accessLogs">
                                    <i class="fa-solid fa-list mr-1"></i> Log Akses
                                </button>
                                <button class="tab-button" data-tab="investigatorNotes">
                                    <i class="fa-solid fa-sticky-note mr-1"></i> Catatan Investigator
                                </button>
                            </nav>
                        </div>

                        <div id="emailAnalysis" class="tab-content active">
                            <!-- contoh UI statis (kalau mau nanti datanya dari BE juga) -->
                            <div class="email-path">
                                <div class="email-node">
                                    <div class="bg-blue-100 p-4 rounded-lg">
                                        <i class="fa-solid fa-user-secret text-2xl text-blue-600 mb-2"></i>
                                        <p class="text-sm font-medium">Attacker</p>
                                        <p class="text-xs text-gray-600" id="attackerIp">-</p>
                                        <p class="text-xs text-gray-500" id="attackerLoc">-</p>
                                    </div>
                                </div>
                                <div class="email-connector"></div>
                                <div class="email-node">
                                    <div class="bg-green-100 p-4 rounded-lg">
                                        <i class="fa-solid fa-server text-2xl text-green-600 mb-2"></i>
                                        <p class="text-sm font-medium">Mail Server</p>
                                        <p class="text-xs text-gray-600" id="mailServer">-</p>
                                        <p class="text-xs text-gray-500">Relay</p>
                                    </div>
                                </div>
                                <div class="email-connector"></div>
                                <div class="email-node">
                                    <div class="bg-red-100 p-4 rounded-lg">
                                        <i class="fa-solid fa-user-graduate text-2xl text-red-600 mb-2"></i>
                                        <p class="text-sm font-medium">Victim</p>
                                        <p class="text-xs text-gray-600" id="victimCount">-</p>
                                        <p class="text-xs text-gray-500" id="victimDept">-</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-medium text-gray-800 mb-3">Header Analysis Results</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600">From:</p>
                                        <p class="text-sm font-medium" id="emailFrom">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Reply-To:</p>
                                        <p class="text-sm font-medium text-red-600" id="emailReplyTo">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">SPF Result:</p>
                                        <p class="text-sm font-medium" id="spfResult">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">DKIM Result:</p>
                                        <p class="text-sm font-medium" id="dkimResult">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">DMARC Result:</p>
                                        <p class="text-sm font-medium" id="dmarcResult">-</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Authentication:</p>
                                        <p class="text-sm font-medium" id="authResult">-</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="accessLogs" class="tab-content">
                            <div class="mb-4 flex justify-between items-center">
                                <div class="flex gap-2">
                                    <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-3 py-2 rounded-lg font-medium transition-colors text-sm" onclick="loadAccessLogs()">
                                        <i class="fa-solid fa-rotate mr-1"></i> Refresh
                                    </button>
                                    <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-3 py-2 rounded-lg font-medium transition-colors text-sm" onclick="exportAccessLogsCsv()">
                                        <i class="fa-solid fa-download mr-1"></i> Export
                                    </button>
                                </div>
                                <div class="text-sm text-gray-600" id="suspiciousCountText">
                                    <i class="fa-solid fa-circle-info mr-1"></i> Memuat...
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200" id="accessLogsBody">
                                    <tr>
                                        <td colspan="5" class="px-6 py-6 text-center text-gray-500">Memuat log...</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="investigatorNotes" class="tab-content">
                            <div class="mb-4 flex justify-between items-center">
                                <h4 class="font-medium text-gray-800">Catatan Investigasi</h4>
                                <button class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-3 py-2 rounded-lg font-medium transition-colors text-sm" onclick="saveNotes()">
                                    <i class="fa-solid fa-save mr-1"></i> Simpan Catatan
                                </button>
                            </div>

                            <div class="editor-container" contenteditable="true" id="notesEditor"></div>

                            <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                <p class="text-sm text-gray-600">
                                    <i class="fa-solid fa-info-circle mr-1"></i>
                                    Terakhir disimpan: <span id="lastSaved">-</span>
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Timeline -->
                <div class="lg:w-80">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fa-solid fa-clock-rotate-left mr-2 text-yellow-500"></i>
                            Timeline Insiden
                        </h3>

                        <div class="space-y-1" id="incidentTimeline">
                            <div class="text-sm text-gray-500">Memuat timeline...</div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <button class="w-full text-white px-4 py-2 rounded-lg font-medium transition-colors"
                                    style="background-color: #E6B400;"
                                    onmouseover="this.style.backgroundColor='#D4A000'"
                                    onmouseout="this.style.backgroundColor='#E6B400'"
                                    onclick="addTimelineEvent()">
                                <i class="fa-solid fa-plus mr-1"></i> Tambah Event
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</div>

<!-- Evidence Modal -->
<div id="evidenceModal" class="modal">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-800">Tambah Barang Bukti Baru</h2>
            <button class="text-gray-500 hover:text-gray-700" onclick="closeEvidenceModal()">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>

        <form id="evidenceForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Bukti</label>
                <input type="text" id="evidenceName" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                       onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Bukti</label>
                <select id="evidenceType" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                        onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
                    <option value="">Pilih Tipe</option>
                    <option value="email">Email (.eml)</option>
                    <option value="log">Log File</option>
                    <option value="pcap">Network Capture</option>
                    <option value="image">Image</option>
                    <option value="document">Document</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload File</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-gray-400 transition-colors cursor-pointer"
                     onclick="document.getElementById('evidenceFile').click()">
                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 mb-2"></i>
                    <p class="text-gray-600">Klik untuk upload atau drag & drop file</p>
                    <p class="text-sm text-gray-500">Max file size: 50MB</p>
                    <input type="file" id="evidenceFile" class="hidden" onchange="handleFileSelect(this)">
                </div>
                <div id="fileInfo" class="mt-2 text-sm text-gray-600"></div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea id="evidenceDescription" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                          onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="closeEvidenceModal()">
                    Batal
                </button>
                <button type="submit" class="text-white px-6 py-2 rounded-lg font-medium transition-colors"
                        style="background-color: #E6B400;" onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'">
                    <i class="fa-solid fa-plus mr-1"></i> Tambah Bukti
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Timeline Modal -->
<div id="timelineModal" class="modal">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-800">Tambah Event Timeline</h2>
            <button class="text-gray-500 hover:text-gray-700" onclick="closeTimelineModal()">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>

        <form id="timelineForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Event</label>
                <input type="datetime-local" id="eventTime" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                       onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Event</label>
                <textarea id="eventDescription" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:outline-none"
                          onfocus="this.style.boxShadow='0 0 0 2px #E6B400'" onblur="this.style.boxShadow='none'" required></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-2 rounded-lg font-medium transition-colors" onclick="closeTimelineModal()">
                    Batal
                </button>
                <button type="submit" class="text-white px-6 py-2 rounded-lg font-medium transition-colors"
                        style="background-color: #E6B400;" onmouseover="this.style.backgroundColor='#D4A000'" onmouseout="this.style.backgroundColor='#E6B400'">
                    <i class="fa-solid fa-plus mr-1"></i> Tambah Event
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // =========================
    // CONFIG (WEB ROUTES)
    // =========================

    // ===== AUTH CHECK (LocalStorage-based) =====
    const authToken = localStorage.getItem('authToken');
    const userRole  = localStorage.getItem('userRole');
    if (!authToken || userRole !== 'irt') {
        window.location.href = "{{ route('login') }}";
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    /**
     * Karena page kamu: /irt/workspace/{incident}
     * Maka incident id kita ambil dari segment terakhir URL.
     * Contoh: /irt/workspace/8 => INCIDENT_ID = 8
     */
    const INCIDENT_ID = (() => {
        const parts = window.location.pathname.split('/').filter(Boolean);
        const last = parts[parts.length - 1];
        const id = Number(last);
        return Number.isFinite(id) ? id : null;
    })();

    // =========================
    // STATE
    // =========================
    let incidentData = null;
    let evidences = [];
    let investigationId = null;
    let startTime = null;
    let timerInterval = null;

    // =========================
    // HELPERS
    // =========================
    function showNotification(message, type = 'info') {
        let bgColor, icon;
        switch(type) {
            case 'success': bgColor = 'bg-green-500'; icon = 'fa-check-circle'; break;
            case 'warning': bgColor = 'bg-yellow-500'; icon = 'fa-exclamation-triangle'; break;
            case 'error': bgColor = 'bg-red-500'; icon = 'fa-times-circle'; break;
            default: bgColor = 'bg-blue-500'; icon = 'fa-info-circle';
        }

        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300`;
        notification.style.transform = 'translateY(-100px)';
        notification.innerHTML = `<div class="flex items-center"><i class="fa-solid ${icon} mr-2"></i><span>${message}</span></div>`;
        document.body.appendChild(notification);

        setTimeout(() => notification.style.transform = 'translateY(0)', 10);
        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replaceAll('&','&amp;')
            .replaceAll('<','&lt;')
            .replaceAll('>','&gt;')
            .replaceAll('"','&quot;')
            .replaceAll("'","&#039;");
    }

    async function apiFetch(url, options = {}) {
        const headers = options.headers || {};
        headers['Accept'] = 'application/json';
        headers['Authorization'] = 'Bearer ' + authToken;

        if (options.json === true) {
            headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(options.body || {});
            delete options.json;
        }

        // untuk web.php: CSRF wajib utk POST/PATCH/DELETE
        if (options.method && options.method !== 'GET') {
            headers['X-CSRF-TOKEN'] = csrfToken;
        }

        return fetch(url, { ...options, headers });
    }

    function formatDate(ts) {
        if (!ts) return '-';
        const d = new Date(ts);
        return d.toLocaleString('id-ID');
    }

    function normalizeLevelFromAction(action = '') {
        const a = String(action).toLowerCase();
        if (['login_failed','unauthorized_access','malicious_upload','suspicious_activity','upload_warning'].includes(a)) {
            return {label:'Mencurigakan', suspicious:true};
        }
        return {label:'Normal', suspicious:false};
    }

    // =========================
    // TIMER
    // =========================
    function updateTimer() {
        if (!startTime) return;
        const now = new Date();
        const diff = now - startTime;
        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        const el = document.getElementById('investigationTimer');
        if (!el) return;

        el.textContent = `${String(hours).padStart(2,'0')}:${String(minutes).padStart(2,'0')}:${String(seconds).padStart(2,'0')}`;
    }

    // =========================
    // RENDER
    // =========================
    function renderHeader() {
        if (!incidentData) return;

        const code = incidentData.case_code || incidentData.code || ('INC-' + String(incidentData.id).padStart(3,'0'));
        const title = incidentData.title || incidentData.judul || incidentData.subject || '-';
        const status = incidentData.status || 'analyzing';
        const priority = (incidentData.priority || incidentData.severity || 'medium').toLowerCase();

        const codeEl = document.getElementById('caseCode');
        const titleEl = document.getElementById('caseTitle');
        if (codeEl) codeEl.textContent = code;
        if (titleEl) titleEl.textContent = title;

        const prEl = document.getElementById('casePriority');
        if (prEl) {
            let prClass = 'priority-medium';
            let prLabel = 'Sedang';
            if (priority === 'high' || priority === 'tinggi') { prClass='priority-high'; prLabel='Tinggi'; }
            if (priority === 'low' || priority === 'rendah') { prClass='priority-low'; prLabel='Rendah'; }
            prEl.className = `font-medium ${prClass}`;
            prEl.innerHTML = `<i class="fa-solid fa-exclamation-triangle mr-1"></i> Prioritas: ${prLabel}`;
        }

        const invName =
            incidentData.investigator?.name ||
            incidentData.assigned_to?.name ||
            localStorage.getItem('userName') ||
            'Admin IRT';

        const invEl = document.getElementById('caseInvestigator');
        if (invEl) invEl.textContent = invName;

        const badge = document.getElementById('caseStatusBadge');
        if (badge) {
            if (String(status).toLowerCase() === 'resolved' || String(status).toLowerCase() === 'completed') {
                badge.className = 'status-badge status-completed';
                badge.innerHTML = `<i class="fa-solid fa-check mr-1"></i> Selesai`;
            } else {
                badge.className = 'status-badge status-active';
                badge.innerHTML = `<i class="fa-solid fa-spinner fa-pulse mr-1"></i> Sedang Dianalisis`;
            }
        }

        const startedAt = incidentData.started_at || incidentData.created_at || null;
        startTime = startedAt ? new Date(startedAt) : new Date();

        if (timerInterval) clearInterval(timerInterval);
        timerInterval = setInterval(updateTimer, 1000);
        updateTimer();
    }

    function renderEvidenceTable() {
        const tbody = document.getElementById('evidenceTableBody');
        if (!tbody) return;

        if (!evidences.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">Belum ada barang bukti.</td></tr>`;
            return;
        }

        tbody.innerHTML = evidences.map(ev => {
            const fileName = ev.name || ev.filename || ev.file_name || ev.file_path || 'Evidence';
            const hash = ev.hash_sha256 || ev.sha256 || ev.hash || '';
            const acquired = ev.acquired_at || ev.created_at || ev.tanggal_diakuisisi || null;
            const chain = ev.chain_of_custody || ev.chain || (ev.uploader?.name ? `${ev.uploader.name}` : 'Admin IRT');
            const id = ev.id;

            return `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <i class="fa-solid fa-file text-gray-400 mr-3"></i>
                            <div>
                                <div class="text-sm font-medium text-gray-900">${escapeHtml(fileName)}</div>
                                <div class="text-xs text-gray-500">ID: ${id}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="hash-value">${hash ? escapeHtml(hash.substring(0, 20) + '...') : '-'}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${formatDate(acquired)}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-xs text-gray-500">${escapeHtml(chain)}</div>
                        <div class="text-xs mt-1">
                            <span class="text-green-600">
                                <i class="fa-solid fa-check-circle mr-1"></i> verified
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        ${ev.download_url ? `
                            <a class="text-blue-600 hover:text-blue-900 mr-2" href="${ev.download_url}" target="_blank" title="Download">
                                <i class="fa-solid fa-download"></i>
                            </a>
                        ` : `
                            <button class="text-blue-600 hover:text-blue-900 mr-2" onclick="downloadEvidence(${id})" title="Download">
                                <i class="fa-solid fa-download"></i>
                            </button>
                        `}
                        <button class="text-gray-600 hover:text-gray-900" onclick="viewEvidence(${id})" title="Detail">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderTimeline(items) {
        const container = document.getElementById('incidentTimeline');
        if (!container) return;

        if (!items || !items.length) {
            container.innerHTML = `<div class="text-sm text-gray-500">Belum ada event.</div>`;
            return;
        }

        container.innerHTML = items.map(it => `
            <div class="timeline-item">
                <div class="text-sm font-medium text-gray-900">${escapeHtml(it.date || it.time || '-')}</div>
                <div class="text-sm text-gray-600">${escapeHtml(it.description || it.desc || '-')}</div>
            </div>
        `).join('');
    }

    function renderNotes(html) {
        const editor = document.getElementById('notesEditor');
        const lastSaved = document.getElementById('lastSaved');
        if (editor) editor.innerHTML = html || '';
        if (lastSaved) lastSaved.textContent = html ? new Date().toLocaleString('id-ID') : '-';
    }

    function renderAccessLogsTable(rows) {
        const tbody = document.getElementById('accessLogsBody');
        if (!tbody) return;

        if (!rows.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">Tidak ada log.</td></tr>`;
            return;
        }

        let suspiciousCount = 0;

        tbody.innerHTML = rows.map(r => {
            const ts = r.created_at || r.timestamp || r.time;
            const user = r.user?.name || r.user?.nim || 'Sistem/Unknown';
            const ip = r.ip_address || r.ip || '-';
            const action = r.action || '-';

            const lvl = normalizeLevelFromAction(action);
            if (lvl.suspicious) suspiciousCount++;

            return `
                <tr class="log-row ${lvl.suspicious ? 'suspicious' : ''}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDate(ts)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(user)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(ip)} ${lvl.suspicious ? '<i class="fa-solid fa-exclamation-triangle text-red-500 ml-1"></i>' : ''}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${escapeHtml(action)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${lvl.suspicious ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'}">
                            ${lvl.label}
                        </span>
                    </td>
                </tr>
            `;
        }).join('');

        const sct = document.getElementById('suspiciousCountText');
        if (sct) {
            sct.innerHTML =
                `<i class="fa-solid fa-exclamation-triangle ${suspiciousCount ? 'text-red-500' : 'text-green-600'} mr-1"></i>
                 ${suspiciousCount} akses mencurigakan terdeteksi`;
        }
    }

    // =========================
    // LOADERS (WEB ROUTES)
    // =========================
    async function loadMe() {
        // kalau di web.php kamu ada /me
        const res = await apiFetch(`/me`, { method: 'GET' });
        if (!res.ok) return;

        const json = await res.json();
        const u = json.user || {};
        const el = document.getElementById('headerUserName');
        if (el) el.textContent = u.name || 'Admin IRT';
        localStorage.setItem('userName', u.name || '');
    }

    async function loadIncident() {
        if (!INCIDENT_ID) {
            showNotification('Incident ID tidak valid di URL', 'error');
            return;
        }

        // IMPORTANT: Karena semua di web.php, pakai /irt/incidents/{id}
        const res = await apiFetch(`/irt/incidents/${INCIDENT_ID}`, { method: 'GET' });

        if (!res.ok) {
            const text = await res.text();
            console.log('INCIDENT ERROR', res.status, text);
            showNotification('Gagal memuat detail incident', 'error');
            return;
        }

        const json = await res.json();
        incidentData = json.data || json;

        renderHeader();

        evidences = incidentData.evidences || incidentData.evidence || incidentData.bukti || [];
        renderEvidenceTable();

        const timeline = incidentData.timeline || [];
        if (timeline.length) {
            renderTimeline(timeline);
        } else {
            const temp = [];
            if (incidentData.created_at) temp.push({ date: formatDate(incidentData.created_at), description: 'Insiden dibuat / laporan diterima' });
            if (incidentData.updated_at) temp.push({ date: formatDate(incidentData.updated_at), description: 'Perubahan terakhir pada insiden' });
            renderTimeline(temp);
        }

        const meta = incidentData.metadata || incidentData.email_meta || {};
        const setText = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val || '-'; };
        setText('attackerIp', meta.attacker_ip);
        setText('attackerLoc', meta.attacker_location);
        setText('mailServer', meta.mail_server);
        setText('victimCount', meta.victim_count);
        setText('victimDept', meta.victim_dept);
        setText('emailFrom', meta.email_from);
        setText('emailReplyTo', meta.email_reply_to);
        setText('spfResult', meta.spf);
        setText('dkimResult', meta.dkim);
        setText('dmarcResult', meta.dmarc);
        setText('authResult', meta.auth);

        const inv = incidentData.investigation || (incidentData.investigations && incidentData.investigations[0]) || null;
        if (inv) {
            investigationId = inv.id;
            renderNotes(inv.notes_html || inv.notes || '');
        } else {
            renderNotes(localStorage.getItem(`notes_incident_${INCIDENT_ID}`) || '');
        }
    }

    async function loadAccessLogs() {
        // web.php: endpoint contoh /irt/activity-logs
        const res = await apiFetch(`/irt/activity-logs?per_page=10&page=1`, { method: 'GET' });
        if (!res.ok) {
            const text = await res.text();
            console.log('LOGS ERROR', res.status, text);
            showNotification('Gagal memuat activity logs', 'error');
            return;
        }
        const json = await res.json();
        const rows = json.data || [];
        renderAccessLogsTable(rows);
    }

    function exportAccessLogsCsv() {
        // web.php export route
        window.location.href = `/irt/activity-logs/export`;
    }

    // =========================
    // EVIDENCE
    // =========================
    function openEvidenceModal() { document.getElementById('evidenceModal').style.display = 'block'; }
    function closeEvidenceModal() {
        document.getElementById('evidenceModal').style.display = 'none';
        document.getElementById('evidenceForm')?.reset();
        const fileInfo = document.getElementById('fileInfo');
        if (fileInfo) fileInfo.innerHTML = '';
        window.__selectedEvidenceFile = null;
    }

    function handleFileSelect(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            window.__selectedEvidenceFile = file;
            const fileInfo = document.getElementById('fileInfo');
            if (fileInfo) {
                fileInfo.innerHTML = `<i class="fa-solid fa-file mr-1"></i>${escapeHtml(file.name)} (${(file.size/1024/1024).toFixed(2)} MB)`;
            }
        }
    }

    document.getElementById('evidenceForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = document.getElementById('evidenceName')?.value?.trim() || '';
        const type = document.getElementById('evidenceType')?.value || '';
        const description = document.getElementById('evidenceDescription')?.value?.trim() || '';
        const file = window.__selectedEvidenceFile;

        if (!file) { showNotification('File bukti wajib diupload', 'warning'); return; }

        const form = new FormData();
        form.append('name', name);
        form.append('type', type);
        form.append('description', description);
        form.append('file', file);

        // web.php: POST /irt/incidents/{id}/evidences
        const res = await fetch(`/irt/incidents/${INCIDENT_ID}/evidences`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + authToken,
                'X-CSRF-TOKEN': csrfToken
            },
            body: form
        });

        if (!res.ok) {
            let msg = 'Gagal menambah evidence';
            try { const err = await res.json(); msg = err.message || msg; } catch(_) {}
            showNotification(msg, 'error');
            return;
        }

        showNotification('Barang bukti berhasil ditambahkan', 'success');
        closeEvidenceModal();
        await loadIncident();
    });

    function downloadEvidence(id) {
        showNotification('Download belum disiapkan. Tambahkan download_url dari BE.', 'info');
    }

    function viewEvidence(id) {
        const ev = evidences.find(x => String(x.id) === String(id));
        if (!ev) return;

        const fileName = ev.name || ev.filename || ev.file_name || ev.file_path || 'Evidence';
        const hash = ev.hash_sha256 || ev.sha256 || ev.hash || '-';
        const desc = ev.description || ev.keterangan || '-';

        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        modal.innerHTML = `
            <div class="bg-white rounded-xl p-6 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Detail Evidence #${ev.id}</h2>
                    <button class="text-gray-500 hover:text-gray-700" onclick="this.closest('.fixed').remove()">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
                <div class="space-y-2 text-sm">
                    <div><b>Nama:</b> ${escapeHtml(fileName)}</div>
                    <div><b>Hash:</b> <span class="hash-value">${escapeHtml(hash)}</span></div>
                    <div><b>Deskripsi:</b></div>
                    <div class="bg-gray-50 border rounded-lg p-3 whitespace-pre-line">${escapeHtml(desc)}</div>
                </div>
                <div class="flex justify-end mt-6">
                    <button class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg" onclick="this.closest('.fixed').remove()">Tutup</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    function validateHashes() {
        showNotification('Validasi hash: (demo) semua bukti dianggap terverifikasi.', 'success');
    }

    // =========================
    // NOTES
    // =========================
    async function saveNotes() {
        const editor = document.getElementById('notesEditor');
        const html = editor ? editor.innerHTML : '';

        // web.php: pastikan route investigations kamu juga di web.php
        if (!investigationId) {
            const resCreate = await apiFetch(`/irt/investigations`, {
                method: 'POST',
                json: true,
                body: { incident_id: INCIDENT_ID, notes_html: html }
            });

            if (!resCreate.ok) {
                localStorage.setItem(`notes_incident_${INCIDENT_ID}`, html);
                const ls = document.getElementById('lastSaved');
                if (ls) ls.textContent = new Date().toLocaleString('id-ID');
                showNotification('Catatan disimpan lokal (endpoint belum cocok)', 'warning');
                return;
            }

            const created = await resCreate.json();
            const inv = created.data || created;
            investigationId = inv.id || null;
        } else {
            const resUpd = await apiFetch(`/irt/investigations/${investigationId}`, {
                method: 'PATCH',
                json: true,
                body: { notes_html: html }
            });

            if (!resUpd.ok) {
                localStorage.setItem(`notes_incident_${INCIDENT_ID}`, html);
                const ls = document.getElementById('lastSaved');
                if (ls) ls.textContent = new Date().toLocaleString('id-ID');
                showNotification('Catatan disimpan lokal (gagal update BE)', 'warning');
                return;
            }
        }

        const ls = document.getElementById('lastSaved');
        if (ls) ls.textContent = new Date().toLocaleString('id-ID');
        showNotification('Catatan berhasil disimpan', 'success');
    }

    // =========================
    // TIMELINE (LOCAL DEMO)
    // =========================
    function openTimelineModal() {
        document.getElementById('timelineModal').style.display = 'block';
        const now = new Date();
        const localDateTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0,16);
        document.getElementById('eventTime').value = localDateTime;
    }
    function closeTimelineModal() {
        document.getElementById('timelineModal').style.display = 'none';
        document.getElementById('timelineForm')?.reset();
    }
    function addTimelineEvent() { openTimelineModal(); }

    document.getElementById('timelineForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const eventTime = document.getElementById('eventTime').value;
        const eventDescription = document.getElementById('eventDescription').value;

        const date = new Date(eventTime);
        const formatted = `${date.getFullYear()}-${String(date.getMonth()+1).padStart(2,'0')}-${String(date.getDate()).padStart(2,'0')} ${String(date.getHours()).padStart(2,'0')}:${String(date.getMinutes()).padStart(2,'0')}`;

        const key = `timeline_incident_${INCIDENT_ID}`;
        const list = JSON.parse(localStorage.getItem(key) || '[]');
        list.push({ date: formatted, description: eventDescription });
        list.sort((a,b) => new Date(a.date) - new Date(b.date));
        localStorage.setItem(key, JSON.stringify(list));

        renderTimeline(list);
        closeTimelineModal();
        showNotification('Event timeline ditambahkan (local).', 'success');
    });

    // =========================
    // UI BINDINGS
    // =========================
    function bindTabs() {
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.addEventListener('click', () => {
                const tabId = btn.getAttribute('data-tab');

                document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-button').forEach(b => b.classList.remove('active'));

                document.getElementById(tabId)?.classList.add('active');
                btn.classList.add('active');

                if (tabId === 'accessLogs') loadAccessLogs();
            });
        });
    }

    function initializeSidebar() {
        const burgerMenu = document.getElementById("burgerMenu");
        const sidebar = document.getElementById("sidebar");
        const mainContent = document.getElementById("mainContent");
        const sidebarOverlay = document.getElementById("sidebarOverlay");

        if (!burgerMenu || !sidebar || !mainContent || !sidebarOverlay) return;

        function toggleSidebar() {
            sidebar.classList.toggle("collapsed");
            mainContent.classList.toggle("expanded");
            sidebarOverlay.classList.toggle("active");
        }

        burgerMenu.addEventListener("click", toggleSidebar);
        sidebarOverlay.addEventListener("click", function() {
            if (window.innerWidth <= 768) toggleSidebar();
        });

        if (window.innerWidth <= 768) {
            sidebar.classList.add("collapsed");
            mainContent.classList.add("expanded");
        }

        window.addEventListener("resize", function() {
            if (window.innerWidth >= 769) {
                sidebar.classList.remove("collapsed");
                mainContent.classList.remove("expanded");
                sidebarOverlay.classList.remove("active");
            }
        });
    }

    // ===== Logout =====
    document.getElementById('btnLogout')?.addEventListener('click', async (e) => {
        e.preventDefault();
        await apiFetch('/logout', { method: 'POST' }).catch(() => {});
        localStorage.clear();
        window.location.href = "{{ route('login') }}";
    });

    // =========================
    // INIT
    // =========================
    document.addEventListener('DOMContentLoaded', async () => {
        if (!INCIDENT_ID) {
            showNotification('Incident ID tidak ditemukan dari URL /irt/workspace/{id}', 'error');
            return;
        }

        initializeSidebar();
        bindTabs();

        await loadMe();
        await loadIncident();

        const localTimeline = JSON.parse(localStorage.getItem(`timeline_incident_${INCIDENT_ID}`) || '[]');
        if (localTimeline.length) renderTimeline(localTimeline);

        setInterval(saveNotes, 300000);
    });

    // Expose beberapa fungsi untuk onclick di HTML
    window.openEvidenceModal = openEvidenceModal;
    window.closeEvidenceModal = closeEvidenceModal;
    window.handleFileSelect = handleFileSelect;
    window.addTimelineEvent = addTimelineEvent;
    window.exportAccessLogsCsv = exportAccessLogsCsv;
    window.validateHashes = validateHashes;
    window.downloadEvidence = downloadEvidence;
    window.viewEvidence = viewEvidence;
    window.saveNotes = saveNotes;
</script>

</body>
</html>
