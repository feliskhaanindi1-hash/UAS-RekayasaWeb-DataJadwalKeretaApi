@extends('app')

@section('title', 'Jadwal Keberangkatan Kereta Api')

@push('styles')
<style>
    .hero-biru {
        background: linear-gradient(135deg, #0f2942 0%, #0284c7 100%) !important;
        color: #ffffff;
    }
    .badge-hero-muda {
        background-color: #e0f2fe !important;
        color: #0f2942 !important;
        border: 1px solid #bae6fd;
    }
    .btn-cari-muda {
        background-color: #e0f2fe !important;
        color: #0f2942 !important;
        border: 1px solid #bae6fd !important;
    }
    .btn-cari-muda:hover {
        background-color: #bae6fd !important;
        color: #0f2942 !important;
    }
    .btn-biru-tua {
        background-color: #0f2942 !important;
        border-color: #0f2942 !important;
        color: #ffffff !important;
    }
    .btn-biru-tua:hover {
        background-color: #0284c7 !important;
        border-color: #0284c7 !important;
        color: #ffffff !important;
    }
    .btn-outline-biru-tua {
        background-color: #f0f9ff !important;
        border-color: #0284c7 !important;
        color: #0f2942 !important;
    }
    .btn-outline-biru-tua:hover {
        background-color: #0f2942 !important;
        border-color: #0f2942 !important;
        color: #ffffff !important;
    }
    .pill-chip {
        display: inline-block;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        background: #f0f9ff;
        color: #0f2942;
        font-size: 0.82rem;
        font-weight: 500;
        text-decoration: none;
        border: 1px solid #bae6fd;
        transition: all 0.15s ease;
    }
    .pill-chip:hover, .pill-chip.active {
        background: #0f2942;
        color: #ffffff;
        border-color: #0f2942;
    }
    .schedule-card {
        background-color: #ffffff;
        border: 1px solid #bae6fd !important;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .schedule-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(15, 41, 66, 0.1) !important;
    }
    .placeholder-biru {
        height: 190px;
        background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
        color: #0f2942;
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
    .card-biru {
        background-color: #ffffff;
        border: 1px solid #bae6fd !important;
    }
    .detail-box-biru {
        background-color: #f0f9ff;
        border: 1px solid #bae6fd;
        color: #0f2942;
    }
    .route-link {
        color: #0f2942;
    }
    .route-link:hover {
        background-color: #e0f2fe !important;
        color: #0f2942 !important;
    }
</style>
@endpush

@section('content')
{{-- Banner Utama + Search Umum (Yang Sudah Ada) --}}
<div class="p-4 p-md-5 mb-4 text-white rounded-3 shadow-sm hero-biru">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge badge-hero-muda mb-2">Waktu dalam WIB · Jadwal Estimasi</span>
            <h1 class="display-6 fw-bold">Informasi Jadwal Kereta Api</h1>
            <p class="lead mb-0">Cek rute stasiun awal, stasiun tujuan, serta waktu keberangkatan dan kedatangan kereta secara real-time.</p>
        </div>
        <div class="col-lg-4 mt-3 mt-lg-0">
            <form action="{{ route('home') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" style="border-color: #bae6fd;" placeholder="Cari kereta / stasiun..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-cari-muda fw-semibold">Cari</button>
                @if(request('search') || request('dari') || request('ke') || request('stasiun'))
                    <a href="{{ route('home') }}" class="btn btn-cari-muda fw-semibold">Reset</a>
                @endif
            </form>
        </div>
    </div>
</div>

{{-- Tambahan Box Pencarian Rute Dari - Ke & Stasiun Favorit ala KRLNow --}}
<div class="card card-biru shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h5 class="fw-bold mb-0" style="color: #0f2942;">🚆 Mau ke mana hari ini?</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('tiket.index') }}" class="btn btn-outline-biru-tua btn-sm fw-semibold">🎟️ Tiket Saya</a>
                @auth
                    <a href="{{ route('jadwal.create') }}" class="btn btn-outline-biru-tua btn-sm fw-semibold">+ Tambah Jadwal (Admin)</a>
                @endauth
            </div>
        </div>

        <form action="{{ route('home') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="dari" class="form-label small fw-semibold mb-1" style="color: #0f2942;">Dari (Stasiun Awal)</label>
                <input type="text" list="daftarStasiun" name="dari" id="dari" class="form-control" style="border-color: #bae6fd;" placeholder="Contoh: Gambir (GMR)" value="{{ request('dari') }}">
            </div>

            <div class="col-md-1 text-center">
                <button type="button" id="swapBtn" class="btn w-100 fw-bold" style="background-color: #e0f2fe; border: 1px solid #bae6fd; color: #0f2942;" title="Tukar Stasiun">⇄</button>
            </div>

            <div class="col-md-4">
                <label for="ke" class="form-label small fw-semibold mb-1" style="color: #0f2942;">Ke (Stasiun Tujuan)</label>
                <input type="text" list="daftarStasiun" name="ke" id="ke" class="form-control" style="border-color: #bae6fd;" placeholder="Contoh: Bandung (BD)" value="{{ request('ke') }}">
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-biru-tua fw-semibold w-100">Cari Jadwal</button>
                @if(request('dari') || request('ke') || request('stasiun') || request('search'))
                    <a href="{{ route('home') }}" class="btn btn-outline-biru-tua">Reset</a>
                @endif
            </div>
        </form>

        <datalist id="daftarStasiun">
            @foreach($stasiunList ?? [] as $stasiun)
                <option value="{{ $stasiun }}">
            @endforeach
        </datalist>

        <div id="stasiun-favorit" class="mt-3 pt-3" style="border-top: 1px solid #bae6fd;">
            <div class="small fw-bold mb-2" style="color: #0f2942;">⭐ Stasiun Favorit</div>
            <div id="favoritChipsContainer" class="d-flex flex-wrap gap-2"></div>
            <div id="favoritKosongText" class="small text-muted">Belum ada stasiun favorit. Klik jadwal kereta lalu pilih <strong>Tambah ke Stasiun Favorit</strong>.</div>
        </div>
    </div>
</div>

{{-- Konten Utama: Daftar Card Jadwal (Kiri) + Sidebar Info Rute Populer & Jalur (Kanan) --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0" style="color: #0f2942;">
                Daftar Jadwal Kereta Api
                @if(request('dari') || request('ke') || request('stasiun') || request('search'))
                    <span class="small fw-semibold" style="color: #0284c7;">(Hasil Filter)</span>
                @endif
            </h5>
            <span class="badge badge-biru-muda">{{ $jadwals->count() }} Jadwal</span>
        </div>

        <div class="row g-4">
            @forelse($jadwals as $item)
                @php
                    $imgUrl = $item->gambar
                        ? (\Illuminate\Support\Str::startsWith($item->gambar, ['jadwal-kereta/', '/jadwal-kereta/'])
                            ? asset(ltrim($item->gambar, '/'))
                            : asset('jadwal-kereta/' . ltrim($item->gambar, '/')))
                        : '';
                @endphp
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm schedule-card"
                         role="button"
                         data-bs-toggle="modal"
                         data-bs-target="#detailJadwalModal"
                         data-id-jadwal="{{ $item->id_jadwal }}"
                         data-nama-kereta="{{ $item->nama_kereta }}"
                         data-tanggal="{{ $item->waktu_keberangkatan->format('d M Y') }}"
                         data-stasiun-awal="{{ $item->stasiun_awal }}"
                         data-stasiun-tujuan="{{ $item->stasiun_tujuan }}"
                         data-harga="{{ (int) ($item->harga ?? 0) }}"
                         data-harga-format="Rp {{ number_format((int) ($item->harga ?? 0), 0, ',', '.') }}"
                         data-berangkat="{{ $item->waktu_keberangkatan->format('H:i') }} WIB"
                         data-tiba="{{ $item->waktu_kedatangan->format('H:i') }} WIB"
                         data-gambar="{{ $imgUrl }}">
                        @if($imgUrl)
                            <img src="{{ $imgUrl }}" class="card-img-top" alt="{{ $item->nama_kereta }}" style="height: 190px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center placeholder-biru">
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
                                    <strong style="color: #0f2942;">{{ $item->stasiun_awal }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span style="color: #0284c7;">Stasiun Tujuan:</span>
                                    <strong style="color: #0f2942;">{{ $item->stasiun_tujuan }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span style="color: #0284c7;">Harga:</span>
                                    <strong style="color: #0f2942;">Rp {{ number_format((int) ($item->harga ?? 0), 0, ',', '.') }}</strong>
                                </div>
                                <hr class="my-1" style="border-color: #bae6fd;">
                                <div class="d-flex justify-content-between mt-1">
                                    <span>Berangkat: <strong style="color: #0284c7;">{{ $item->waktu_keberangkatan->format('H:i') }} WIB</strong></span>
                                    <span>Tiba: <strong style="color: #0f2942;">{{ $item->waktu_kedatangan->format('H:i') }} WIB</strong></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert text-center detail-box-biru">Belum ada data jadwal kereta api yang tersedia untuk pencarian ini.</div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Sidebar ala KRLNow: Tips Cepat, Rute Populer, Jelajahi Jalur --}}
    <div class="col-lg-4">
        <div class="card card-biru shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-2" style="color: #0f2942;">💡 Tips Cepat</h6>
                <ul class="small ps-3 mb-0" style="color: #0f2942;">
                    <li class="mb-1">Klik kartu jadwal kereta untuk melihat detail, favorit, atau tambah tiket.</li>
                    <li class="mb-1">Pilih stasiun asal &amp; tujuan untuk melihat jadwal keberangkatan.</li>
                    <li>Semua waktu ditampilkan dalam zona waktu <strong>WIB</strong>.</li>
                </ul>
            </div>
        </div>

        <div id="rute-populer" class="card card-biru shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-2" style="color: #0f2942;">🔥 Rute Populer</h6>
                <div class="list-group list-group-flush small">
                    <a href="{{ route('home', ['dari' => 'Gambir', 'ke' => 'Bandung']) }}" class="list-group-item list-group-item-action route-link px-2 rounded d-flex justify-content-between align-items-center" style="border-color: #e0f2fe;">
                        <span>Jadwal Gambir ke Bandung</span>
                        <span class="fw-bold" style="color: #0284c7;">&rarr;</span>
                    </a>
                    <a href="{{ route('home', ['dari' => 'Gambir', 'ke' => 'Yogyakarta']) }}" class="list-group-item list-group-item-action route-link px-2 rounded d-flex justify-content-between align-items-center" style="border-color: #e0f2fe;">
                        <span>Jadwal Gambir ke Yogyakarta</span>
                        <span class="fw-bold" style="color: #0284c7;">&rarr;</span>
                    </a>
                    <a href="{{ route('home', ['dari' => 'Bogor', 'ke' => 'Jakarta Kota']) }}" class="list-group-item list-group-item-action route-link px-2 rounded d-flex justify-content-between align-items-center" style="border-color: #e0f2fe;">
                        <span>Jadwal KRL Bogor ke Jakarta Kota</span>
                        <span class="fw-bold" style="color: #0284c7;">&rarr;</span>
                    </a>
                    <a href="{{ route('home', ['dari' => 'Bekasi', 'ke' => 'Sudirman']) }}" class="list-group-item list-group-item-action route-link px-2 rounded d-flex justify-content-between align-items-center" style="border-color: #e0f2fe;">
                        <span>Jadwal KRL Bekasi ke Sudirman</span>
                        <span class="fw-bold" style="color: #0284c7;">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        <div id="jalur-krl" class="card card-biru shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-2" style="color: #0f2942;">🗺️ Jelajahi Jalur Kereta</h6>
                <div class="d-flex flex-wrap gap-1">
                    <span class="badge badge-biru-tua">Bogor Line</span>
                    <span class="badge badge-biru-muda">Cikarang Line</span>
                    <span class="badge badge-biru-tua">Loop Line</span>
                    <span class="badge badge-biru-muda">Tangerang Line</span>
                    <span class="badge badge-biru-tua">Rangkasbitung Line</span>
                    <span class="badge badge-biru-muda">KA Antar Kota</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Detail Jadwal Simpel --}}
<div class="modal fade" id="detailJadwalModal" tabindex="-1" aria-labelledby="detailJadwalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: 1px solid #bae6fd;">
            <div class="modal-header" style="background-color: #0f2942; color: #ffffff;">
                <div>
                    <span class="badge badge-hero-muda me-1" id="modalIdJadwal">-</span>
                    <small id="modalTanggal">-</small>
                    <h5 class="modal-title fw-bold mt-1" id="detailJadwalModalLabel">-</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div id="modalGambarWrap" class="mb-3 d-none">
                    <img id="modalGambar" src="" alt="" class="w-100 rounded" style="height: 170px; object-fit: cover;">
                </div>

                <div class="rounded p-3 detail-box-biru small">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="color: #0284c7;">Stasiun Awal:</span>
                        <strong id="modalStasiunAwal">-</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span style="color: #0284c7;">Stasiun Tujuan:</span>
                        <strong id="modalStasiunTujuan">-</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color: #0284c7;">Harga:</span>
                        <strong id="modalHargaFormat">Rp 0</strong>
                    </div>
                    <hr class="my-1" style="border-color: #bae6fd;">
                    <div class="d-flex justify-content-between mt-1">
                        <span>Berangkat: <strong id="modalBerangkat" style="color: #0284c7;">-</strong></span>
                        <span>Tiba: <strong id="modalTiba">-</strong></span>
                    </div>
                </div>

                <div id="modalInfoSimpel" class="alert alert-info py-2 px-3 small mt-3 mb-0 d-none"></div>
            </div>
            <div class="modal-footer justify-content-between flex-wrap gap-2">
                <button type="button" id="btnTambahFavorit" class="btn btn-outline-biru-tua btn-sm fw-semibold">
                    ⭐ Tambah ke Stasiun Favorit
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" id="btnTambahTiket" class="btn btn-biru-tua btn-sm fw-semibold">
                        🎟️ Tambah Tiket
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('swapBtn')?.addEventListener('click', function () {
            const dari = document.getElementById('dari');
            const ke = document.getElementById('ke');
            const temp = dari.value;
            dari.value = ke.value;
            ke.value = temp;
        });

        const FAV_KEY = 'simpel_stasiun_favorit_v2';
        const TIKET_KEY = 'simpel_tiket_kereta';
        const stasiunAktifParam = @json(request('stasiun'));
        let aktifJadwal = null;

        const readStorage = (key) => {
            try { return JSON.parse(localStorage.getItem(key) || '[]'); }
            catch { return []; }
        };

        const writeStorage = (key, data) => {
            localStorage.setItem(key, JSON.stringify(data));
        };

        const normalisasiNamaStasiun = (teks) => {
            return String(teks || '')
                .replace(/^★\s*/, '')
                .replace(/\s*\([^)]*\)\s*/g, '')
                .trim();
        };

        const renderFavoritChips = () => {
            const wrap = document.getElementById('favoritChipsContainer');
            const kosongText = document.getElementById('favoritKosongText');
            if (!wrap) return;

            const favs = readStorage(FAV_KEY).map(normalisasiNamaStasiun).filter(Boolean);
            wrap.innerHTML = '';

            if (!favs.length) {
                if (kosongText) kosongText.classList.remove('d-none');
                return;
            }

            if (kosongText) kosongText.classList.add('d-none');

            favs.forEach((bersih) => {
                const link = document.createElement('a');
                link.href = `{{ route('home') }}?stasiun=${encodeURIComponent(bersih)}`;
                link.className = 'pill-chip';
                if (stasiunAktifParam && stasiunAktifParam.toLowerCase() === bersih.toLowerCase()) {
                    link.classList.add('active');
                }
                link.textContent = `★ ${bersih}`;
                wrap.appendChild(link);
            });
        };

        const modalEl = document.getElementById('detailJadwalModal');
        const infoBox = document.getElementById('modalInfoSimpel');
        const btnFav = document.getElementById('btnTambahFavorit');

        const isFavorit = (namaStasiun) => {
            const bersih = normalisasiNamaStasiun(namaStasiun);
            if (!bersih) return false;
            return readStorage(FAV_KEY).some(
                (s) => normalisasiNamaStasiun(s).toLowerCase() === bersih.toLowerCase()
            );
        };

        const updateTombolFavorit = () => {
            if (!aktifJadwal || !btnFav) return;
            const stasiun = normalisasiNamaStasiun(aktifJadwal.stasiun_awal);
            if (isFavorit(stasiun)) {
                btnFav.textContent = `✕ Batalkan Favorit (${stasiun})`;
            } else {
                btnFav.textContent = `⭐ Tambah ke Stasiun Favorit (${stasiun})`;
            }
        };

        modalEl?.addEventListener('show.bs.modal', function (event) {
            const card = event.relatedTarget;
            if (!card) return;

            infoBox.classList.add('d-none');
            infoBox.textContent = '';

            aktifJadwal = {
                id_jadwal: card.getAttribute('data-id-jadwal'),
                nama_kereta: card.getAttribute('data-nama-kereta'),
                tanggal: card.getAttribute('data-tanggal'),
                stasiun_awal: card.getAttribute('data-stasiun-awal'),
                stasiun_tujuan: card.getAttribute('data-stasiun-tujuan'),
                harga: Number(card.getAttribute('data-harga') || 0),
                harga_format: card.getAttribute('data-harga-format'),
                berangkat: card.getAttribute('data-berangkat'),
                tiba: card.getAttribute('data-tiba'),
                gambar: card.getAttribute('data-gambar'),
            };

            document.getElementById('modalIdJadwal').textContent = aktifJadwal.id_jadwal;
            document.getElementById('modalTanggal').textContent = aktifJadwal.tanggal;
            document.getElementById('detailJadwalModalLabel').textContent = aktifJadwal.nama_kereta;
            document.getElementById('modalStasiunAwal').textContent = aktifJadwal.stasiun_awal;
            document.getElementById('modalStasiunTujuan').textContent = aktifJadwal.stasiun_tujuan;
            document.getElementById('modalHargaFormat').textContent = aktifJadwal.harga_format;
            document.getElementById('modalBerangkat').textContent = aktifJadwal.berangkat;
            document.getElementById('modalTiba').textContent = aktifJadwal.tiba;

            const imgWrap = document.getElementById('modalGambarWrap');
            const imgEl = document.getElementById('modalGambar');
            if (aktifJadwal.gambar) {
                imgEl.src = aktifJadwal.gambar;
                imgEl.alt = aktifJadwal.nama_kereta;
                imgWrap.classList.remove('d-none');
            } else {
                imgWrap.classList.add('d-none');
                imgEl.src = '';
            }

            updateTombolFavorit();
        });

        btnFav?.addEventListener('click', function () {
            if (!aktifJadwal) return;
            const stasiun = normalisasiNamaStasiun(aktifJadwal.stasiun_awal);
            if (!stasiun) return;

            let favs = readStorage(FAV_KEY).map(normalisasiNamaStasiun).filter(Boolean);
            const idx = favs.findIndex((s) => s.toLowerCase() === stasiun.toLowerCase());

            if (idx >= 0) {
                favs.splice(idx, 1);
                writeStorage(FAV_KEY, favs);
                infoBox.textContent = `✕ "${stasiun}" dibatalkan dari Stasiun Favorit.`;
            } else {
                favs.push(stasiun);
                writeStorage(FAV_KEY, favs);
                infoBox.textContent = `⭐ "${stasiun}" ditambahkan ke Stasiun Favorit.`;
            }

            renderFavoritChips();
            updateTombolFavorit();
            infoBox.classList.remove('d-none');
        });

        document.getElementById('btnTambahTiket')?.addEventListener('click', function () {
            if (!aktifJadwal) return;
            const list = readStorage(TIKET_KEY);
            const idx = list.findIndex((t) => t.id_jadwal === aktifJadwal.id_jadwal);
            if (idx >= 0) {
                list[idx].qty = Number(list[idx].qty || 1) + 1;
            } else {
                list.push({
                    id_jadwal: aktifJadwal.id_jadwal,
                    nama_kereta: aktifJadwal.nama_kereta,
                    tanggal: aktifJadwal.tanggal,
                    stasiun_awal: aktifJadwal.stasiun_awal,
                    stasiun_tujuan: aktifJadwal.stasiun_tujuan,
                    berangkat: aktifJadwal.berangkat,
                    tiba: aktifJadwal.tiba,
                    harga: aktifJadwal.harga,
                    qty: 1,
                });
            }
            writeStorage(TIKET_KEY, list);
            window.location.href = "{{ route('tiket.index') }}";
        });

        renderFavoritChips();
    });
</script>
@endpush