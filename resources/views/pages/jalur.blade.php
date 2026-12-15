@extends('app')

@section('title', 'Jelajahi Jalur Kereta')

@push('styles')
<style>
    .hero-biru {
        background: linear-gradient(135deg, #0f2942 0%, #0284c7 100%) !important;
        color: #ffffff;
    }
    .card-biru {
        background-color: #ffffff;
        border: 1px solid #bae6fd !important;
    }
    .jalur-chip {
        display: inline-block;
        padding: 0.45rem 0.95rem;
        border-radius: 999px;
        background-color: #f0f9ff;
        color: #0f2942;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        border: 1px solid #bae6fd;
        transition: all 0.15s ease;
    }
    .jalur-chip:hover, .jalur-chip.active {
        background-color: #0f2942;
        color: #ffffff;
        border-color: #0f2942;
    }
    .badge-biru-tua {
        background-color: #0f2942 !important;
        color: #ffffff !important;
    }
    .badge-biru-muda {
        background-color: #e0f2fe !important;
        color: #0f2942 !important;
        border: 1px solid #bae6fd;
    }
    .detail-box-biru {
        background-color: #f0f9ff;
        border: 1px solid #bae6fd;
        color: #0f2942;
    }
</style>
@endpush

@section('content')
<div class="p-4 p-md-5 mb-4 rounded-3 shadow-sm hero-biru">
    <span class="badge mb-2" style="background-color: #e0f2fe; color: #0f2942;">Halaman Jalur Kereta</span>
    <h1 class="display-6 fw-bold mb-1">🗺️ Jelajahi Jalur Kereta</h1>
    <p class="mb-0">Lihat daftar jalur layanan kereta beserta stasiun utama dan jadwal perjalanan terkait.</p>
</div>

<div class="card card-biru shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0" style="color: #0f2942;">Pilih Jalur Kereta</h5>
            @if($selectedJalur)
                <a href="{{ route('jalur.krl') }}" class="btn btn-sm" style="background-color: #e0f2fe; color: #0f2942; border: 1px solid #bae6fd;">Tampilkan Semua</a>
            @endif
        </div>

        <div class="d-flex flex-wrap gap-2 mb-3">
            @foreach($jalurMap as $namaJalur => $stasiunJalur)
                <a href="{{ route('jalur.krl', ['jalur' => $namaJalur]) }}" class="jalur-chip {{ $selectedJalur == $namaJalur ? 'active' : '' }}">
                    {{ $namaJalur }}
                </a>
            @endforeach
        </div>

        <div class="row g-2 small">
            @foreach($jalurMap as $namaJalur => $stasiunJalur)
                <div class="col-md-6 col-lg-4">
                    <div class="rounded p-2 detail-box-biru h-100">
                        <div class="fw-bold mb-1">{{ $namaJalur }}</div>
                        <div class="text-muted">Stasiun: {{ implode(', ', $stasiunJalur) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0" style="color: #0f2942;">
        Jadwal Kereta {{ $selectedJalur ? '— ' . $selectedJalur : '(Semua Jalur)' }}
    </h5>
    <span class="badge badge-biru-muda">{{ $jadwals->count() }} Jadwal</span>
</div>

<div class="row g-4">
    @forelse($jadwals as $item)
        <div class="col-md-6 col-lg-4">
            <div class="card card-biru h-100 shadow-sm">
                @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_kereta }}" style="height: 180px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center" style="height: 180px; background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%); color: #0f2942;">
                        <span class="fs-5 fw-bold">🚆 {{ $item->nama_kereta }}</span>
                    </div>
                @endif
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge badge-biru-tua">{{ $item->id_jadwal }}</span>
                        <small style="color: #0284c7;">{{ $item->waktu_keberangkatan->format('d M Y') }}</small>
                    </div>
                    <h5 class="card-title fw-bold mb-3" style="color: #0f2942;">{{ $item->nama_kereta }}</h5>

                    <div class="rounded p-2 small detail-box-biru">
                        <div class="d-flex justify-content-between mb-1">
                            <span style="color: #0284c7;">Stasiun Awal:</span>
                            <strong>{{ $item->stasiun_awal }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span style="color: #0284c7;">Stasiun Tujuan:</span>
                            <strong>{{ $item->stasiun_tujuan }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span style="color: #0284c7;">Harga:</span>
                            <strong>Rp {{ number_format((int) ($item->harga ?? 0), 0, ',', '.') }}</strong>
                        </div>
                        <hr class="my-1" style="border-color: #bae6fd;">
                        <div class="d-flex justify-content-between mt-1">
                            <span>Berangkat: <strong style="color: #0284c7;">{{ $item->waktu_keberangkatan->format('H:i') }} WIB</strong></span>
                            <span>Tiba: <strong>{{ $item->waktu_kedatangan->format('H:i') }} WIB</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert text-center detail-box-biru">Belum ada jadwal kereta untuk jalur ini.</div>
        </div>
    @endforelse
</div>
@endsection