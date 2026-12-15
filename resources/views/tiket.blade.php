@extends('app')

@section('title', 'Tiket Kereta Saya')

@push('styles')
<style>
    .card-biru {
        background-color: #ffffff;
        border: 1px solid #bae6fd !important;
    }
    .detail-box-biru {
        background-color: #f0f9ff;
        border: 1px solid #bae6fd;
        color: #0f2942;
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
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0f2942;">🎟️ Tiket Kereta Saya</h4>
        <p class="small text-muted mb-0">Daftar tiket KRL / KA yang lu tambahkan dari jadwal.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">← Jadwal Publik</a>
        <button type="button" id="btnKosongkanTiket" class="btn btn-outline-danger btn-sm">Kosongkan Tiket</button>
    </div>
</div>

<div id="tiketKosong" class="card card-biru shadow-sm d-none">
    <div class="card-body text-center py-5">
        <h6 class="fw-bold mb-2" style="color: #0f2942;">Belum ada tiket tersimpan</h6>
        <p class="small text-muted mb-3">Klik salah satu kartu jadwal lalu tekan <strong>Tambah Tiket</strong>.</p>
        <a href="{{ route('home') }}" class="btn btn-biru-tua btn-sm fw-semibold">Ke Jadwal Publik</a>
    </div>
</div>

<div id="tiketListWrap" class="row g-3"></div>

<div id="ringkasanTiket" class="card card-biru shadow-sm mt-4 d-none">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="small text-muted">Total Tiket:</span>
            <strong id="totalJumlahTiket" class="ms-1" style="color: #0f2942;">0 Tiket</strong>
        </div>
        <div class="fs-6 fw-bold" style="color: #0f2942;">
            Total Harga: <span id="totalBayarTiket" style="color: #0284c7;">Rp 0</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const TIKET_KEY = 'simpel_tiket_kereta';
        const formatRp = (angka) => 'Rp ' + Number(angka || 0).toLocaleString('id-ID');

        const ambilTiket = () => {
            try { return JSON.parse(localStorage.getItem(TIKET_KEY) || '[]'); }
            catch { return []; }
        };

        const simpanTiket = (data) => {
            localStorage.setItem(TIKET_KEY, JSON.stringify(data));
        };

        const renderHalamanTiket = () => {
            const items = ambilTiket();
            const kosongEl = document.getElementById('tiketKosong');
            const listEl = document.getElementById('tiketListWrap');
            const ringkasanEl = document.getElementById('ringkasanTiket');

            if (!items.length) {
                kosongEl.classList.remove('d-none');
                listEl.innerHTML = '';
                ringkasanEl.classList.add('d-none');
                return;
            }

            kosongEl.classList.add('d-none');
            ringkasanEl.classList.remove('d-none');

            let totalQty = 0;
            let totalHarga = 0;

            listEl.innerHTML = items.map((item, index) => {
                const qty = Number(item.qty || 1);
                const harga = Number(item.harga || 0);
                const subtotal = qty * harga;
                totalQty += qty;
                totalHarga += subtotal;

                return `
                    <div class="col-md-6">
                        <div class="card card-biru shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge" style="background-color: #0f2942;">${item.id_jadwal}</span>
                                    <small style="color: #0284c7;">${item.tanggal || ''}</small>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #0f2942;">${item.nama_kereta}</h5>
                                <div class="rounded p-2 small detail-box-biru mb-3">
                                    <div><strong>Rute:</strong> ${item.stasiun_awal || '-'} → ${item.stasiun_tujuan || '-'}</div>
                                    <div><strong>Jam:</strong> ${item.berangkat || '-'} - ${item.tiba || '-'}</div>
                                    <div><strong>Harga Satuan:</strong> ${formatRp(harga)}</div>
                                    <div><strong>Jumlah:</strong> ${qty} tiket</div>
                                    <div><strong>Subtotal:</strong> ${formatRp(subtotal)}</div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-secondary" onclick="ubahQty(${index}, -1)">-</button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="ubahQty(${index}, 1)">+</button>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusTiket(${index})">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            document.getElementById('totalJumlahTiket').textContent = `${totalQty} Tiket`;
            document.getElementById('totalBayarTiket').textContent = formatRp(totalHarga);
        };

        window.ubahQty = (index, delta) => {
            const items = ambilTiket();
            if (!items[index]) return;
            const nextQty = Number(items[index].qty || 1) + delta;
            if (nextQty <= 0) {
                items.splice(index, 1);
            } else {
                items[index].qty = nextQty;
            }
            simpanTiket(items);
            renderHalamanTiket();
        };

        window.hapusTiket = (index) => {
            const items = ambilTiket();
            items.splice(index, 1);
            simpanTiket(items);
            renderHalamanTiket();
        };

        document.getElementById('btnKosongkanTiket')?.addEventListener('click', () => {
            simpanTiket([]);
            renderHalamanTiket();
        });

        renderHalamanTiket();
    });
</script>
@endpush