@extends('app')

@section('title', 'Stasiun Favorit')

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
    .pill-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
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
    .pill-chip:hover, .pill-chip.active {
        background-color: #0f2942;
        color: #ffffff;
        border-color: #0f2942;
    }
    .pill-chip .btn-hapus-fav {
        background: transparent;
        border: none;
        color: inherit;
        font-weight: 700;
        padding: 0;
        line-height: 1;
        cursor: pointer;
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
    <span class="badge mb-2" style="background-color: #e0f2fe; color: #0f2942;">Halaman Stasiun Favorit</span>
    <h1 class="display-6 fw-bold mb-1">⭐ Stasiun Favorit</h1>
    <p class="mb-0">Pilih stasiun favorit untuk melihat jadwal keberangkatan dan kedatangan kereta yang melintas.</p>
</div>

<div class="card card-biru shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0" style="color: #0f2942;">Daftar Stasiun Favorit</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('stasiun.favorit') }}" class="btn btn-sm" style="background-color: #e0f2fe; color: #0f2942; border: 1px solid #bae6fd;">Tampilkan Semua</a>
                <button type="button" id="btnBersihkanFavorit" class="btn btn-sm btn-outline-danger d-none">Kosongkan Favorit</button>
            </div>
        </div>

        <div id="favoritPageChips" class="d-flex flex-wrap gap-2"></div>
        <div id="favoritPageKosong" class="small text-muted">
            Belum ada stasiun favorit yang ditambahkan. Buka jadwal kereta lalu klik <strong>Tambah ke Stasiun Favorit</strong>.
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0" style="color: #0f2942;">
        Jadwal Kereta {{ $selected ? '— ' . $selected : '(Semua Stasiun)' }}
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
            <div class="alert text-center detail-box-biru">Belum ada jadwal kereta untuk stasiun ini.</div>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const FAV_KEY = 'simpel_stasiun_favorit_v2';
        const selectedStasiun = @json($selected ?? '');
        const wrap = document.getElementById('favoritPageChips');
        const kosongEl = document.getElementById('favoritPageKosong');
        const btnBersihkan = document.getElementById('btnBersihkanFavorit');

        const normalisasi = (teks) => String(teks || '')
            .replace(/^★\s*/, '')
            .replace(/\s*\([^)]*\)\s*/g, '')
            .trim();

        const bacaFav = () => {
            try {
                return JSON.parse(localStorage.getItem(FAV_KEY) || '[]')
                    .map(normalisasi)
                    .filter(Boolean);
            } catch {
                return [];
            }
        };

        const simpanFav = (list) => {
            localStorage.setItem(FAV_KEY, JSON.stringify(list));
        };

        const renderFav = () => {
            if (!wrap) return;
            const favs = bacaFav();
            wrap.innerHTML = '';

            if (!favs.length) {
                kosongEl?.classList.remove('d-none');
                btnBersihkan?.classList.add('d-none');
                return;
            }

            kosongEl?.classList.add('d-none');
            btnBersihkan?.classList.remove('d-none');

            favs.forEach((nama) => {
                const chip = document.createElement('div');
                chip.className = 'pill-chip' + (selectedStasiun && selectedStasiun.toLowerCase() === nama.toLowerCase() ? ' active' : '');

                const link = document.createElement('a');
                link.href = `{{ route('stasiun.favorit') }}?stasiun=${encodeURIComponent(nama)}`;
                link.style.color = 'inherit';
                link.style.textDecoration = 'none';
                link.textContent = `★ ${nama}`;

                const btnHapus = document.createElement('button');
                btnHapus.type = 'button';
                btnHapus.className = 'btn-hapus-fav';
                btnHapus.title = `Hapus ${nama} dari favorit`;
                btnHapus.textContent = '×';
                btnHapus.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const sisa = bacaFav().filter((item) => item.toLowerCase() !== nama.toLowerCase());
                    simpanFav(sisa);
                    renderFav();
                    if (selectedStasiun && selectedStasiun.toLowerCase() === nama.toLowerCase()) {
                        window.location.href = "{{ route('stasiun.favorit') }}";
                    }
                });

                chip.appendChild(link);
                chip.appendChild(btnHapus);
                wrap.appendChild(chip);
            });
        };

        btnBersihkan?.addEventListener('click', function () {
            simpanFav([]);
            renderFav();
            if (selectedStasiun) {
                window.location.href = "{{ route('stasiun.favorit') }}";
            }
        });

        renderFav();
    });
</script>
@endpush