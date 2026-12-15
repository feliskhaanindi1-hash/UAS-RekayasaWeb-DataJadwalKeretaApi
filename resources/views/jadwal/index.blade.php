@extends('app')

@section('title', 'Data Jadwal Kereta Api')
@section('admin_mode', '1')

@push('styles')
<style>
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        min-height: 100vh !important;
        background-color: #f4f6f9 !important;
        overflow-x: hidden;
    }
    .admin-shell {
        display: flex;
        width: 100%;
        min-height: 100vh;
        margin: 0;
        padding: 0;
        background-color: #f4f6f9;
    }
    .admin-sidebar {
        width: 245px;
        min-width: 245px;
        flex-shrink: 0;
        background-color: #1e2538;
        color: #cbd5e1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .admin-brand {
        padding: 1.15rem 1.25rem;
        font-weight: 700;
        font-size: 0.98rem;
        color: #ffffff;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        letter-spacing: 0.4px;
    }
    .admin-menu-label {
        padding: 1rem 1.25rem 0.4rem;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #64748b;
    }
    .admin-nav-link {
        width: 100%;
        text-align: left;
        background: transparent;
        border: none;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.68rem 1.25rem;
        color: #cbd5e1;
        text-decoration: none;
        font-size: 0.88rem;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .admin-nav-link:hover,
    .admin-nav-link.active {
        background-color: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        font-weight: 600;
    }
    .admin-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        width: 100%;
    }
    .admin-topbar {
        background-color: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .admin-content {
        flex: 1;
        padding: 1.5rem;
        width: 100%;
    }
    .admin-footer {
        background-color: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 0.85rem 1.5rem;
        font-size: 0.8rem;
        color: #64748b;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .print-header-box {
        display: none;
    }
    @media (max-width: 767.98px) {
        .admin-shell {
            flex-direction: column;
        }
        .admin-sidebar {
            width: 100%;
            min-width: 100%;
        }
    }
    @media print {
        html, body {
            background-color: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            height: auto !important;
            overflow: visible !important;
        }
        .admin-sidebar,
        .admin-topbar,
        .admin-footer,
        .no-print,
        .dataTables_length,
        .dataTables_filter,
        .dataTables_info,
        .dataTables_paginate {
            display: none !important;
        }
        .admin-shell,
        .admin-main,
        .admin-content {
            display: block !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            background: #ffffff !important;
        }
        .admin-panel.d-none {
            display: none !important;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }
        .table-dark th {
            background-color: #1e293b !important;
            color: #ffffff !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .print-header-box {
            display: block !important;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1.5px solid #0f2942;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-shell">
    {{-- Sidebar Admin --}}
    <aside class="admin-sidebar">
        <div>
            <div class="admin-brand">🚆 KAI ADMIN · SI UNPAM</div>
            <div class="admin-menu-label">Kelola Data</div>
            <nav class="nav flex-column mb-3">
                <button type="button" class="admin-nav-link active" data-admin-tab="jadwal">
                    <span>📋</span>
                    <span>Data Jadwal Kereta Api</span>
                </button>
                <button type="button" class="admin-nav-link" data-admin-tab="favorit">
                    <span>⭐</span>
                    <span>Data Stasiun Favorit</span>
                </button>
                <button type="button" class="admin-nav-link" data-admin-tab="tiket">
                    <span>🎟️</span>
                    <span>Data Tiket</span>
                </button>
                <button type="button" class="admin-nav-link" data-admin-tab="jalur">
                    <span>🗺️</span>
                    <span>Data Jalur</span>
                </button>
                <button type="button" class="admin-nav-link" data-admin-tab="admin">
                    <span>👤</span>
                    <span>Data Admin</span>
                </button>
            </nav>

            <div class="admin-menu-label">Halaman Publik</div>
            <nav class="nav flex-column mb-3">
                <a href="{{ route('home') }}" class="admin-nav-link">
                    <span>🌐</span>
                    <span>Jadwal Publik</span>
                </a>
                <a href="{{ route('stasiun.favorit') }}" class="admin-nav-link">
                    <span>⭐</span>
                    <span>Stasiun Favorit</span>
                </a>
                <a href="{{ route('tiket.index') }}" class="admin-nav-link">
                    <span>🎟️</span>
                    <span>Tiket</span>
                </a>
                <a href="{{ route('jalur.krl') }}" class="admin-nav-link">
                    <span>🗺️</span>
                    <span>Jalur</span>
                </a>
            </nav>
        </div>

        <div class="p-3 border-top" style="border-color: rgba(255, 255, 255, 0.08) !important;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama Admin Full Screen --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <div id="adminTopTitle" class="fw-bold text-uppercase small" style="color: #334155; letter-spacing: 0.04em;">
                DASHBOARD · DATA JADWAL KERETA API
            </div>
            <div class="d-flex align-items-center gap-3 small">
                <span id="adminBreadcrumb" class="text-muted d-none d-md-inline">Home / Data Jadwal Kereta Api</span>
                <span class="fw-semibold" style="color: #1e2538;">{{ auth()->user()->name ?? 'Feliskha Dwi Anindi' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm py-1 px-2">Logout</button>
                </form>
            </div>
        </header>

        <main class="admin-content">
            {{-- 1. DATA JADWAL KERETA API (CRUD ASLI) --}}
            <div id="panel-jadwal" class="admin-panel">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="mb-0 fw-bold">Data Jadwal Kereta Api</h5>
                        <div class="d-flex gap-2 no-print">
                            <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">+ Add Data</a>
                            <a href="{{ route('jadwal.exportPdf') }}" class="btn btn-secondary btn-sm">Export PDF</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabelJadwal" class="table table-bordered table-striped align-middle w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>ID Jadwal</th>
                                        <th>Gambar</th>
                                        <th>Nama Kereta</th>
                                        <th>Stasiun Awal</th>
                                        <th>Stasiun Tujuan</th>
                                        <th>Harga</th>
                                        <th>Waktu Keberangkatan</th>
                                        <th>Waktu Kedatangan</th>
                                        <th width="160" class="no-print">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jadwals as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><span class="badge bg-dark">{{ $item->id_jadwal }}</span></td>
                                        <td>
                                            @if($item->gambar)
                                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="Gambar" class="table-img">
                                            @else
                                                <span class="text-muted small">Tidak ada</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">{{ $item->nama_kereta }}</td>
                                        <td>{{ $item->stasiun_awal }}</td>
                                        <td>{{ $item->stasiun_tujuan }}</td>
                                        <td class="fw-semibold">Rp {{ number_format((int) ($item->harga ?? 0), 0, ',', '.') }}</td>
                                        <td>{{ $item->waktu_keberangkatan->format('d-m-Y H:i') }}</td>
                                        <td>{{ $item->waktu_kedatangan->format('d-m-Y H:i') }}</td>
                                        <td class="no-print">
                                            <a href="{{ route('jadwal.show', $item->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                            <a href="{{ route('jadwal.edit', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
                                            <form action="{{ route('jadwal.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. DATA STASIUN FAVORIT (KELOLA / EDIT / TAMBAH / HAPUS + EXPORT PDF) --}}
            <div id="panel-favorit" class="admin-panel d-none">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="mb-0 fw-bold">Data Stasiun Favorit</h5>
                        <div class="d-flex gap-2 no-print">
                            <button type="button" class="btn btn-secondary btn-sm btn-export-pdf-tab" data-export-title="Laporan Data Stasiun Favorit">Export PDF</button>
                            <button type="button" id="btnResetFavAdmin" class="btn btn-outline-danger btn-sm">Kosongkan Semua</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="print-header-box" data-print-title="Laporan Data Stasiun Favorit"></div>

                        <form id="formFavAdmin" class="row g-2 mb-4 no-print">
                            <div class="col-md-8">
                                <input type="text" id="inputNamaStasiunFav" class="form-control" placeholder="Nama stasiun (contoh: Manggarai atau Sudirman)">
                            </div>
                            <div class="col-md-4 d-grid">
                                <button type="submit" id="btnSubmitFavAdmin" class="btn btn-primary">+ Tambah Stasiun Favorit</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Nama Stasiun Favorit</th>
                                        <th width="160" class="no-print">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyFavAdmin"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. DATA TIKET (KELOLA / EDIT / TAMBAH / HAPUS + EXPORT PDF) --}}
            <div id="panel-tiket" class="admin-panel d-none">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="mb-0 fw-bold">Data Tiket</h5>
                        <div class="d-flex gap-2 no-print">
                            <button type="button" class="btn btn-secondary btn-sm btn-export-pdf-tab" data-export-title="Laporan Data Tiket">Export PDF</button>
                            <button type="button" id="btnResetTiketAdmin" class="btn btn-outline-danger btn-sm">Kosongkan Tiket</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="print-header-box" data-print-title="Laporan Data Tiket"></div>

                        <form id="formTiketAdmin" class="row g-2 mb-4 no-print">
                            <div class="col-md-2">
                                <input type="text" id="tiketIdJadwal" class="form-control" placeholder="ID (KA-001)" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" id="tiketNamaKereta" class="form-control" placeholder="Nama Kereta" required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" id="tiketHarga" class="form-control" min="0" placeholder="Harga" required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" id="tiketQty" class="form-control" min="1" value="1" placeholder="Qty" required>
                            </div>
                            <div class="col-md-3 d-grid">
                                <button type="submit" id="btnSubmitTiketAdmin" class="btn btn-primary">+ Simpan Data Tiket</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>ID Jadwal</th>
                                        <th>Nama Kereta</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th width="160" class="no-print">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyTiketAdmin"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. DATA JALUR (KELOLA / EDIT / TAMBAH / HAPUS + EXPORT PDF) --}}
            <div id="panel-jalur" class="admin-panel d-none">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="mb-0 fw-bold">Data Jalur</h5>
                        <div class="d-flex gap-2 no-print">
                            <button type="button" class="btn btn-secondary btn-sm btn-export-pdf-tab" data-export-title="Laporan Data Jalur">Export PDF</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="print-header-box" data-print-title="Laporan Data Jalur"></div>

                        <form id="formJalurAdmin" class="row g-2 mb-4 no-print">
                            <div class="col-md-3">
                                <input type="text" id="jalurKode" class="form-control" placeholder="Kode Jalur (Contoh: LINTAS-BOO)" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" id="jalurNama" class="form-control" placeholder="Nama Jalur (Contoh: Bogor Line)" required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" id="jalurLintasan" class="form-control" placeholder="Lintasan (Contoh: Manggarai - Depok - Bogor)" required>
                            </div>
                            <div class="col-md-2 d-grid">
                                <button type="submit" id="btnSubmitJalurAdmin" class="btn btn-primary">+ Simpan Jalur</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Kode Jalur</th>
                                        <th>Nama Jalur</th>
                                        <th>Lintasan</th>
                                        <th width="160" class="no-print">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyJalurAdmin"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. DATA ADMIN (KELOLA / EDIT / TAMBAH / HAPUS + EXPORT PDF) --}}
            <div id="panel-admin" class="admin-panel d-none">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="mb-0 fw-bold">Data Admin</h5>
                        <div class="d-flex gap-2 no-print">
                            <button type="button" class="btn btn-secondary btn-sm btn-export-pdf-tab" data-export-title="Laporan Data Admin">Export PDF</button>
                            <button type="button" id="btnBatalEditAdmin" class="btn btn-secondary btn-sm d-none">Batal Edit</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="print-header-box" data-print-title="Laporan Data Admin"></div>

                        <form id="formAdminData" class="row g-2 mb-4 no-print">
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Admin / Nama</label>
                                <input type="text" id="adminNama" class="form-control" value="admin" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Password</label>
                                <input type="password" id="adminPassword" class="form-control" value="admin123" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Alamat</label>
                                <input type="text" id="adminAlamat" class="form-control" placeholder="Alamat lengkap" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold mb-1">Nomor</label>
                                <input type="text" id="adminNomor" class="form-control" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Email</label>
                                <input type="email" id="adminEmail" class="form-control" placeholder="admin@email.com" required>
                            </div>
                            <div class="col-12 mt-3 d-flex justify-content-end">
                                <button type="submit" id="btnSubmitAdminData" class="btn btn-primary">+ Tambah Data Admin</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Admin / Nama</th>
                                        <th>Password</th>
                                        <th>Alamat</th>
                                        <th>Nomor</th>
                                        <th>Email</th>
                                        <th width="160" class="no-print">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyAdminData"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="admin-footer">
            <span>2026 © Prodi Sistem Informasi</span>
            <span>Universitas Pamulang</span>
        </footer>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        if ($.fn.DataTable && $('#tabelJadwal').length) {
            $('#tabelJadwal').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'
                }
            });
        }

        const FAV_KEY = 'simpel_stasiun_favorit_v2';
        const TIKET_KEY = 'simpel_tiket_kereta';
        const JALUR_KEY = 'simpel_data_jalur_admin';
        const ADMIN_KEY = 'simpel_data_admin';

        const tabMeta = {
            jadwal: { title: 'DASHBOARD · DATA JADWAL KERETA API', crumb: 'Home / Data Jadwal Kereta Api' },
            favorit: { title: 'DASHBOARD · DATA STASIUN FAVORIT', crumb: 'Home / Data Stasiun Favorit' },
            tiket: { title: 'DASHBOARD · DATA TIKET', crumb: 'Home / Data Tiket' },
            jalur: { title: 'DASHBOARD · DATA JALUR', crumb: 'Home / Data Jalur' },
            admin: { title: 'DASHBOARD · DATA ADMIN', crumb: 'Home / Data Admin' }
        };

        $('.admin-nav-link[data-admin-tab]').on('click', function () {
            const tab = $(this).data('admin-tab');
            $('.admin-nav-link[data-admin-tab]').removeClass('active');
            $(this).addClass('active');
            $('.admin-panel').addClass('d-none');
            $('#panel-' + tab).removeClass('d-none');
            if (tabMeta[tab]) {
                $('#adminTopTitle').text(tabMeta[tab].title);
                $('#adminBreadcrumb').text(tabMeta[tab].crumb);
            }
        });

        // --- EXPORT PDF UNTUK SEMUA TAB DATA ---
        $('.btn-export-pdf-tab').on('click', function () {
            const title = $(this).data('export-title') || 'Laporan Data Admin';
            const nowStr = new Date().toLocaleString('id-ID');
            $('.print-header-box').html(`
                <h5 class="fw-bold mb-1">${title}</h5>
                <div class="small text-muted">Sistem Jadwal Kereta Api · SI UNPAM | Dicetak: ${nowStr}</div>
            `);
            window.print();
        });

        // --- KELOLA DATA STASIUN FAVORIT ---
        let editFavIndex = null;
        const getFavs = () => {
            try { return JSON.parse(localStorage.getItem(FAV_KEY) || '[]'); } catch { return []; }
        };
        const setFavs = (arr) => localStorage.setItem(FAV_KEY, JSON.stringify(arr));

        const renderFavAdmin = () => {
            const list = getFavs();
            const tbody = $('#tbodyFavAdmin').empty();
            if (!list.length) {
                tbody.append('<tr><td colspan="3" class="text-center text-muted">Belum ada data stasiun favorit.</td></tr>');
                return;
            }
            list.forEach((nama, idx) => {
                tbody.append(`
                    <tr>
                        <td>${idx + 1}</td>
                        <td class="fw-semibold">${nama}</td>
                        <td class="no-print">
                            <button type="button" class="btn btn-success btn-sm" onclick="editFavAdmin(${idx})">Edit</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusFavAdmin(${idx})">Delete</button>
                        </td>
                    </tr>
                `);
            });
        };

        $('#formFavAdmin').on('submit', function (e) {
            e.preventDefault();
            const val = $('#inputNamaStasiunFav').val().trim();
            if (!val) return;
            const list = getFavs();
            if (editFavIndex !== null && list[editFavIndex] !== undefined) {
                list[editFavIndex] = val;
                editFavIndex = null;
                $('#btnSubmitFavAdmin').text('+ Tambah Stasiun Favorit');
            } else if (!list.some(x => x.toLowerCase() === val.toLowerCase())) {
                list.push(val);
            }
            setFavs(list);
            $('#inputNamaStasiunFav').val('');
            renderFavAdmin();
        });

        window.editFavAdmin = (idx) => {
            const list = getFavs();
            if (list[idx] === undefined) return;
            editFavIndex = idx;
            $('#inputNamaStasiunFav').val(list[idx]).focus();
            $('#btnSubmitFavAdmin').text('Update Stasiun');
        };

        window.hapusFavAdmin = (idx) => {
            const list = getFavs();
            list.splice(idx, 1);
            setFavs(list);
            renderFavAdmin();
        };

        $('#btnResetFavAdmin').on('click', function () {
            setFavs([]);
            renderFavAdmin();
        });

        // --- KELOLA DATA TIKET ---
        let editTiketIndex = null;
        const rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        const getTikets = () => {
            try { return JSON.parse(localStorage.getItem(TIKET_KEY) || '[]'); } catch { return []; }
        };
        const setTikets = (arr) => localStorage.setItem(TIKET_KEY, JSON.stringify(arr));

        const renderTiketAdmin = () => {
            const list = getTikets();
            const tbody = $('#tbodyTiketAdmin').empty();
            if (!list.length) {
                tbody.append('<tr><td colspan="7" class="text-center text-muted">Belum ada data tiket.</td></tr>');
                return;
            }
            list.forEach((t, idx) => {
                const qty = Number(t.qty || 1);
                const harga = Number(t.harga || 0);
                tbody.append(`
                    <tr>
                        <td>${idx + 1}</td>
                        <td><span class="badge bg-dark">${t.id_jadwal || '-'}</span></td>
                        <td class="fw-semibold">${t.nama_kereta || '-'}</td>
                        <td>${rp(harga)}</td>
                        <td>${qty}</td>
                        <td class="fw-semibold">${rp(qty * harga)}</td>
                        <td class="no-print">
                            <button type="button" class="btn btn-success btn-sm" onclick="editTiketAdmin(${idx})">Edit</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusTiketAdmin(${idx})">Delete</button>
                        </td>
                    </tr>
                `);
            });
        };

        $('#formTiketAdmin').on('submit', function (e) {
            e.preventDefault();
            const item = {
                id_jadwal: $('#tiketIdJadwal').val().trim(),
                nama_kereta: $('#tiketNamaKereta').val().trim(),
                harga: Number($('#tiketHarga').val() || 0),
                qty: Math.max(1, Number($('#tiketQty').val() || 1))
            };
            const list = getTikets();
            if (editTiketIndex !== null && list[editTiketIndex] !== undefined) {
                list[editTiketIndex] = Object.assign({}, list[editTiketIndex], item);
                editTiketIndex = null;
                $('#btnSubmitTiketAdmin').text('+ Simpan Data Tiket');
            } else {
                list.push(item);
            }
            setTikets(list);
            this.reset();
            $('#tiketQty').val(1);
            renderTiketAdmin();
        });

        window.editTiketAdmin = (idx) => {
            const t = getTikets()[idx];
            if (!t) return;
            editTiketIndex = idx;
            $('#tiketIdJadwal').val(t.id_jadwal || '');
            $('#tiketNamaKereta').val(t.nama_kereta || '');
            $('#tiketHarga').val(t.harga || 0);
            $('#tiketQty').val(t.qty || 1);
            $('#btnSubmitTiketAdmin').text('Update Tiket');
        };

        window.hapusTiketAdmin = (idx) => {
            const list = getTikets();
            list.splice(idx, 1);
            setTikets(list);
            renderTiketAdmin();
        };

        $('#btnResetTiketAdmin').on('click', function () {
            setTikets([]);
            renderTiketAdmin();
        });

        // --- KELOLA DATA JALUR ---
        let editJalurIndex = null;
        const defaultJalurs = [
            { kode: 'JALUR-01', nama: 'Bogor Line', lintasan: 'Bogor, Jakarta Kota' },
            { kode: 'JALUR-02', nama: 'Cikarang Line', lintasan: 'Bekasi, Sudirman' },
            { kode: 'JALUR-03', nama: 'Loop Line', lintasan: 'Manggarai' },
            { kode: 'JALUR-04', nama: 'Tangerang Line', lintasan: 'Tangerang, Duri' },
            { kode: 'JALUR-05', nama: 'Rangkasbitung Line', lintasan: 'Tanah Abang, Rangkasbitung' },
            { kode: 'JALUR-06', nama: 'KA Antar Kota', lintasan: 'Gambir, Bandung, Yogyakarta' }
        ];
        const getJalurs = () => {
            try {
                const raw = localStorage.getItem(JALUR_KEY);
                if (raw === null) {
                    localStorage.setItem(JALUR_KEY, JSON.stringify(defaultJalurs));
                    return defaultJalurs.slice();
                }
                return JSON.parse(raw || '[]');
            } catch {
                return defaultJalurs.slice();
            }
        };
        const setJalurs = (arr) => localStorage.setItem(JALUR_KEY, JSON.stringify(arr));

        const renderJalurAdmin = () => {
            const list = getJalurs();
            const tbody = $('#tbodyJalurAdmin').empty();
            if (!list.length) {
                tbody.append('<tr><td colspan="5" class="text-center text-muted">Belum ada data jalur. Tambahkan data jalur di atas.</td></tr>');
                return;
            }
            list.forEach((j, idx) => {
                tbody.append(`
                    <tr>
                        <td>${idx + 1}</td>
                        <td><span class="badge bg-dark">${j.kode}</span></td>
                        <td class="fw-semibold">${j.nama}</td>
                        <td>${j.lintasan}</td>
                        <td class="no-print">
                            <button type="button" class="btn btn-success btn-sm" onclick="editJalurAdmin(${idx})">Edit</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusJalurAdmin(${idx})">Delete</button>
                        </td>
                    </tr>
                `);
            });
        };

        $('#formJalurAdmin').on('submit', function (e) {
            e.preventDefault();
            const item = {
                kode: $('#jalurKode').val().trim(),
                nama: $('#jalurNama').val().trim(),
                lintasan: $('#jalurLintasan').val().trim()
            };
            const list = getJalurs();
            if (editJalurIndex !== null && list[editJalurIndex] !== undefined) {
                list[editJalurIndex] = item;
                editJalurIndex = null;
                $('#btnSubmitJalurAdmin').text('+ Simpan Jalur');
            } else {
                list.push(item);
            }
            setJalurs(list);
            this.reset();
            renderJalurAdmin();
        });

        window.editJalurAdmin = (idx) => {
            const j = getJalurs()[idx];
            if (!j) return;
            editJalurIndex = idx;
            $('#jalurKode').val(j.kode);
            $('#jalurNama').val(j.nama);
            $('#jalurLintasan').val(j.lintasan);
            $('#btnSubmitJalurAdmin').text('Update Jalur');
        };

        window.hapusJalurAdmin = (idx) => {
            const list = getJalurs();
            list.splice(idx, 1);
            setJalurs(list);
            renderJalurAdmin();
        };

        // --- KELOLA DATA ADMIN ---
        let editAdminIndex = null;
        const defaultAdmins = [
            {
                nama: 'admin',
                password: 'admin123',
                alamat: 'Jl. Surya Kencana No. 1, Pamulang, Tangerang Selatan',
                nomor: '081234567890',
                email: 'admin@kai-unpam.local'
            }
        ];
        const getAdmins = () => {
            try {
                const raw = localStorage.getItem(ADMIN_KEY);
                if (raw === null) {
                    localStorage.setItem(ADMIN_KEY, JSON.stringify(defaultAdmins));
                    return defaultAdmins.slice();
                }
                return JSON.parse(raw || '[]');
            } catch {
                return defaultAdmins.slice();
            }
        };
        const setAdmins = (arr) => localStorage.setItem(ADMIN_KEY, JSON.stringify(arr));

        const resetFormAdmin = () => {
            editAdminIndex = null;
            $('#formAdminData')[0].reset();
            $('#adminNama').val('admin');
            $('#adminPassword').val('admin123');
            $('#btnSubmitAdminData').text('+ Tambah Data Admin');
            $('#btnBatalEditAdmin').addClass('d-none');
        };

        const renderAdminData = () => {
            const list = getAdmins();
            const tbody = $('#tbodyAdminData').empty();
            if (!list.length) {
                tbody.append('<tr><td colspan="7" class="text-center text-muted">Belum ada data admin. Tambahkan data admin di atas.</td></tr>');
                return;
            }
            list.forEach((a, idx) => {
                tbody.append(`
                    <tr>
                        <td>${idx + 1}</td>
                        <td class="fw-semibold">${a.nama}</td>
                        <td><span class="badge bg-secondary">${a.password}</span></td>
                        <td>${a.alamat}</td>
                        <td>${a.nomor}</td>
                        <td>${a.email}</td>
                        <td class="no-print">
                            <button type="button" class="btn btn-success btn-sm" onclick="editAdminData(${idx})">Edit</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusAdminData(${idx})">Delete</button>
                        </td>
                    </tr>
                `);
            });
        };

        $('#formAdminData').on('submit', function (e) {
            e.preventDefault();
            const item = {
                nama: $('#adminNama').val().trim(),
                password: $('#adminPassword').val(),
                alamat: $('#adminAlamat').val().trim(),
                nomor: $('#adminNomor').val().trim(),
                email: $('#adminEmail').val().trim()
            };
            const list = getAdmins();
            if (editAdminIndex !== null && list[editAdminIndex] !== undefined) {
                list[editAdminIndex] = item;
            } else {
                list.push(item);
            }
            setAdmins(list);
            resetFormAdmin();
            renderAdminData();
        });

        window.editAdminData = (idx) => {
            const a = getAdmins()[idx];
            if (!a) return;
            editAdminIndex = idx;
            $('#adminNama').val(a.nama || '');
            $('#adminPassword').val(a.password || '');
            $('#adminAlamat').val(a.alamat || '');
            $('#adminNomor').val(a.nomor || '');
            $('#adminEmail').val(a.email || '');
            $('#btnSubmitAdminData').text('Update Data Admin');
            $('#btnBatalEditAdmin').removeClass('d-none');
            $('#adminNama').focus();
        };

        window.hapusAdminData = (idx) => {
            const list = getAdmins();
            list.splice(idx, 1);
            setAdmins(list);
            if (editAdminIndex === idx) resetFormAdmin();
            renderAdminData();
        };

        $('#btnBatalEditAdmin').on('click', resetFormAdmin);

        renderFavAdmin();
        renderTiketAdmin();
        renderJalurAdmin();
        renderAdminData();
    });
</script>
@endpush