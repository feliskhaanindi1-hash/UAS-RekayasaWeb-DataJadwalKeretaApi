@extends('app')

@section('title', 'Detail Jadwal Kereta Api')

@push('styles')
<style>
    .admin-shell {
        display: flex;
        min-height: calc(100vh - 56px);
        background-color: #f4f6f9;
        margin: -1.5rem -0.75rem 0;
    }
    .admin-sidebar {
        width: 240px;
        flex-shrink: 0;
        background-color: #1e2538;
        color: #cbd5e1;
        display: flex;
        flex-direction: column;
    }
    .admin-brand {
        padding: 1.15rem 1.25rem;
        font-weight: 700;
        font-size: 1rem;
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
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.6rem 1.25rem;
        color: #cbd5e1;
        text-decoration: none;
        font-size: 0.88rem;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .admin-nav-link:hover,
    .admin-nav-link.active {
        background-color: rgba(255, 255, 255, 0.08);
        color: #ffffff;
    }
    .admin-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .admin-topbar {
        background-color: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.7rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .admin-content {
        flex: 1;
        padding: 1.5rem;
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
    @media (max-width: 767.98px) {
        .admin-shell {
            flex-direction: column;
            margin: -1rem -0.5rem 0;
        }
        .admin-sidebar {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-shell">
    {{-- Sidebar Admin --}}
    <aside class="admin-sidebar">
        <div class="admin-brand">🚆 KAI ADMIN · SI UNPAM</div>
        <div class="admin-menu-label">Menu</div>
        <nav class="nav flex-column mb-3">
            <a href="{{ route('jadwal.index') }}" class="admin-nav-link active">
                <span>📋</span>
                <span>Data Jadwal Kereta Api</span>
            </a>
            <a href="{{ route('home') }}" class="admin-nav-link">
                <span>🌐</span>
                <span>Data Jadwal Publik</span>
            </a>
            <a href="{{ route('stasiun.favorit') }}" class="admin-nav-link">
                <span>⭐</span>
                <span>Data Stasiun Favorit</span>
            </a>
            <a href="{{ route('tiket.index') }}" class="admin-nav-link">
                <span>🎟️</span>
                <span>Data Tiket</span>
            </a>
            <a href="{{ route('jalur.krl') }}" class="admin-nav-link">
                <span>🗺️</span>
                <span>Data Jalur</span>
            </a>
        </nav>
    </aside>

    {{-- Konten Utama Admin --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="fw-bold text-uppercase small" style="color: #334155; letter-spacing: 0.04em;">
                DASHBOARD · DETAIL JADWAL KERETA API
            </div>
            <div class="d-flex align-items-center gap-3 small">
                <span class="text-muted">Home / Data Jadwal Kereta Api / Detail</span>
                <span class="fw-semibold" style="color: #1e2538;">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <main class="admin-content">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">Detail Jadwal Kereta Api</h5>
                            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                        </div>
                        <div class="card-body">
                            @if($jadwal->gambar)
                                <div class="text-center mb-3">
                                    <img src="{{ asset('storage/' . $jadwal->gambar) }}" alt="{{ $jadwal->nama_kereta }}" class="img-fluid rounded" style="max-height: 240px;">
                                </div>
                            @endif
                            <table class="table table-bordered">
                                <tr>
                                    <th width="35%">ID Jadwal</th>
                                    <td>{{ $jadwal->id_jadwal }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Kereta</th>
                                    <td>{{ $jadwal->nama_kereta }}</td>
                                </tr>
                                <tr>
                                    <th>Stasiun Awal</th>
                                    <td>{{ $jadwal->stasiun_awal }}</td>
                                </tr>
                                <tr>
                                    <th>Stasiun Tujuan</th>
                                    <td>{{ $jadwal->stasiun_tujuan }}</td>
                                </tr>
                                <tr>
                                    <th>Harga</th>
                                    <td class="fw-semibold">Rp {{ number_format((int) ($jadwal->harga ?? 0), 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Waktu Keberangkatan</th>
                                    <td>{{ $jadwal->waktu_keberangkatan->format('d-m-Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Waktu Kedatangan</th>
                                    <td>{{ $jadwal->waktu_kedatangan->format('d-m-Y H:i') }}</td>
                                </tr>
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