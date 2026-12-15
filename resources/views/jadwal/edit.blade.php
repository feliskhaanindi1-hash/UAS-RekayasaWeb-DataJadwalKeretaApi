@extends('app')

@section('title', 'Edit Jadwal Kereta Api')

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
                DASHBOARD · EDIT DATA JADWAL KERETA API
            </div>
            <div class="d-flex align-items-center gap-3 small">
                <span class="text-muted">Home / Data Jadwal Kereta Api / Edit</span>
                <span class="fw-semibold" style="color: #1e2538;">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <main class="admin-content">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-bold">Edit Data Jadwal Kereta Api</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">ID Jadwal</label>
                                    <input type="text" name="id_jadwal" class="form-control @error('id_jadwal') is-invalid @enderror" value="{{ old('id_jadwal', $jadwal->id_jadwal) }}">
                                    @error('id_jadwal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Gambar Kereta (Opsional jika tidak diganti)</label>
                                    @if($jadwal->gambar)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $jadwal->gambar) }}" alt="Preview" style="height: 80px; border-radius: 6px;">
                                        </div>
                                    @endif
                                    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                                    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Kereta</label>
                                    <input type="text" name="nama_kereta" class="form-control @error('nama_kereta') is-invalid @enderror" value="{{ old('nama_kereta', $jadwal->nama_kereta) }}">
                                    @error('nama_kereta') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Stasiun Awal</label>
                                        <input type="text" name="stasiun_awal" class="form-control @error('stasiun_awal') is-invalid @enderror" value="{{ old('stasiun_awal', $jadwal->stasiun_awal) }}">
                                        @error('stasiun_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Stasiun Tujuan</label>
                                        <input type="text" name="stasiun_tujuan" class="form-control @error('stasiun_tujuan') is-invalid @enderror" value="{{ old('stasiun_tujuan', $jadwal->stasiun_tujuan) }}">
                                        @error('stasiun_tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Harga Tiket (Rp)</label>
                                    <input type="number" name="harga" min="0" step="1" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $jadwal->harga ?? 0) }}" placeholder="Contoh: 5000 atau 150000">
                                    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Waktu Keberangkatan</label>
                                        <input type="datetime-local" name="waktu_keberangkatan" class="form-control @error('waktu_keberangkatan') is-invalid @enderror" value="{{ old('waktu_keberangkatan', $jadwal->waktu_keberangkatan->format('Y-m-d\TH:i')) }}">
                                        @error('waktu_keberangkatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Waktu Kedatangan</label>
                                        <input type="datetime-local" name="waktu_kedatangan" class="form-control @error('waktu_kedatangan') is-invalid @enderror" value="{{ old('waktu_kedatangan', $jadwal->waktu_kedatangan->format('Y-m-d\TH:i')) }}">
                                        @error('waktu_kedatangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-success">Update Data</button>
                                </div>
                            </form>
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