<?php

namespace App\Http\Controllers;

use App\Models\JadwalKereta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JadwalKeretaController extends Controller
{
    // Halaman depan publik (bisa diakses tanpa login)
    public function publicIndex(Request $request)
    {
        $query = JadwalKereta::query();

        if ($request->filled('dari')) {
            $query->where('stasiun_awal', 'like', '%' . $request->dari . '%');
        }

        if ($request->filled('ke')) {
            $query->where('stasiun_tujuan', 'like', '%' . $request->ke . '%');
        }

        if ($request->filled('stasiun')) {
            $st = $request->stasiun;
            $query->where(function ($q) use ($st) {
                $q->where('stasiun_awal', 'like', "%{$st}%")
                  ->orWhere('stasiun_tujuan', 'like', "%{$st}%");
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_jadwal', 'like', "%{$search}%")
                  ->orWhere('nama_kereta', 'like', "%{$search}%")
                  ->orWhere('stasiun_awal', 'like', "%{$search}%")
                  ->orWhere('stasiun_tujuan', 'like', "%{$search}%");
            });
        }

        $jadwals = $query->orderBy('waktu_keberangkatan', 'asc')->get();

        $stasiunList = JadwalKereta::select('stasiun_awal as nama')
            ->union(JadwalKereta::select('stasiun_tujuan as nama'))
            ->orderBy('nama')
            ->pluck('nama')
            ->unique()
            ->values();

        return view('index', compact('jadwals', 'stasiunList'));
    }

    // Daftar data di halaman admin (DataTables)
    public function index()
    {
        $jadwals = JadwalKereta::orderBy('waktu_keberangkatan', 'asc')->get();
        return view('jadwal.index', compact('jadwals'));
    }

    // Form tambah data
    public function create()
    {
        return view('jadwal.create');
    }

    // Simpan data baru + validasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_jadwal' => ['required', 'string', 'max:50', 'unique:jadwal_keretas,id_jadwal'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_kereta' => ['required', 'string', 'max:150'],
            'stasiun_awal' => ['required', 'string', 'max:150'],
            'stasiun_tujuan' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'waktu_keberangkatan' => ['required', 'date'],
            'waktu_kedatangan' => ['required', 'date', 'after_or_equal:waktu_keberangkatan'],
        ], [
            'id_jadwal.required' => 'ID Jadwal wajib diisi.',
            'id_jadwal.unique' => 'ID Jadwal sudah digunakan.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_kereta.required' => 'Nama Kereta wajib diisi.',
            'stasiun_awal.required' => 'Stasiun Awal wajib diisi.',
            'stasiun_tujuan.required' => 'Stasiun Tujuan wajib diisi.',
            'harga.required' => 'Harga tiket wajib diisi.',
            'harga.integer' => 'Harga tiket harus berupa angka.',
            'harga.min' => 'Harga tiket tidak boleh kurang dari 0.',
            'waktu_keberangkatan.required' => 'Waktu Keberangkatan wajib diisi.',
            'waktu_kedatangan.required' => 'Waktu Kedatangan wajib diisi.',
            'waktu_kedatangan.after_or_equal' => 'Waktu Kedatangan tidak boleh lebih awal dari Waktu Keberangkatan.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('jadwal-kereta', 'public');
        }

        JadwalKereta::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Data jadwal kereta berhasil ditambahkan.');
    }

    // Detail satu data
    public function show(JadwalKereta $jadwal)
    {
        return view('jadwal.show', compact('jadwal'));
    }

    // Form edit data
    public function edit(JadwalKereta $jadwal)
    {
        return view('jadwal.edit', compact('jadwal'));
    }

    // Update data + validasi
    public function update(Request $request, JadwalKereta $jadwal)
    {
        $validated = $request->validate([
            'id_jadwal' => ['required', 'string', 'max:50', 'unique:jadwal_keretas,id_jadwal,' . $jadwal->id],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_kereta' => ['required', 'string', 'max:150'],
            'stasiun_awal' => ['required', 'string', 'max:150'],
            'stasiun_tujuan' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'waktu_keberangkatan' => ['required', 'date'],
            'waktu_kedatangan' => ['required', 'date', 'after_or_equal:waktu_keberangkatan'],
        ], [
            'id_jadwal.required' => 'ID Jadwal wajib diisi.',
            'id_jadwal.unique' => 'ID Jadwal sudah digunakan.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_kereta.required' => 'Nama Kereta wajib diisi.',
            'stasiun_awal.required' => 'Stasiun Awal wajib diisi.',
            'stasiun_tujuan.required' => 'Stasiun Tujuan wajib diisi.',
            'harga.required' => 'Harga tiket wajib diisi.',
            'harga.integer' => 'Harga tiket harus berupa angka.',
            'harga.min' => 'Harga tiket tidak boleh kurang dari 0.',
            'waktu_keberangkatan.required' => 'Waktu Keberangkatan wajib diisi.',
            'waktu_kedatangan.required' => 'Waktu Kedatangan wajib diisi.',
            'waktu_kedatangan.after_or_equal' => 'Waktu Kedatangan tidak boleh lebih awal dari Waktu Keberangkatan.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($jadwal->gambar && Storage::disk('public')->exists($jadwal->gambar)) {
                Storage::disk('public')->delete($jadwal->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('jadwal-kereta', 'public');
        }

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Data jadwal kereta berhasil diperbarui.');
    }

    // Hapus data
    public function destroy(JadwalKereta $jadwal)
    {
        if ($jadwal->gambar && Storage::disk('public')->exists($jadwal->gambar)) {
            Storage::disk('public')->delete($jadwal->gambar);
        }

        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Data jadwal kereta berhasil dihapus.');
    }

    // Export laporan ke PDF
    public function exportPdf()
    {
        $jadwals = JadwalKereta::orderBy('waktu_keberangkatan', 'asc')->get();
        $pdf = Pdf::loadView('jadwal.pdf', compact('jadwals'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-jadwal-kereta-251011700445.pdf');
    }

    // Halaman khusus Stasiun Favorit
    public function stasiunFavorit(Request $request)
    {
        $favoritList = ['Gambir', 'Bandung', 'Yogyakarta', 'Manggarai', 'Sudirman', 'Tanah Abang', 'Bogor', 'Bekasi'];
        $selected = $request->get('stasiun');

        $query = JadwalKereta::query();
        if ($selected) {
            $query->where(function ($q) use ($selected) {
                $q->where('stasiun_awal', 'like', "%{$selected}%")
                  ->orWhere('stasiun_tujuan', 'like', "%{$selected}%");
            });
        }

        $jadwals = $query->orderBy('waktu_keberangkatan', 'asc')->get();

        return view('pages.stasiun-favorit', compact('favoritList', 'selected', 'jadwals'));
    }

    // Halaman khusus Rute Populer
    public function rutePopuler(Request $request)
    {
        $ruteList = [
            ['label' => 'Jadwal Gambir ke Bandung', 'dari' => 'Gambir', 'ke' => 'Bandung'],
            ['label' => 'Jadwal Gambir ke Yogyakarta', 'dari' => 'Gambir', 'ke' => 'Yogyakarta'],
            ['label' => 'Jadwal KRL Bogor ke Jakarta Kota', 'dari' => 'Bogor', 'ke' => 'Jakarta Kota'],
            ['label' => 'Jadwal KRL Bekasi ke Sudirman', 'dari' => 'Bekasi', 'ke' => 'Sudirman'],
        ];

        $dari = $request->get('dari');
        $ke = $request->get('ke');

        $query = JadwalKereta::query();
        if ($dari && $ke) {
            $query->where('stasiun_awal', 'like', "%{$dari}%")
                  ->where('stasiun_tujuan', 'like', "%{$ke}%");
        } elseif ($dari) {
            $query->where('stasiun_awal', 'like', "%{$dari}%");
        } elseif ($ke) {
            $query->where('stasiun_tujuan', 'like', "%{$ke}%");
        }

        $jadwals = $query->orderBy('waktu_keberangkatan', 'asc')->get();

        return view('pages.rute-populer', compact('ruteList', 'dari', 'ke', 'jadwals'));
    }

    // Halaman khusus Jalur Kereta
    public function jalurKereta(Request $request)
    {
        $jalurMap = [
            'Bogor Line' => ['Bogor', 'Jakarta Kota'],
            'Cikarang Line' => ['Bekasi', 'Sudirman'],
            'Loop Line' => ['Manggarai'],
            'Tangerang Line' => ['Tangerang', 'Duri'],
            'Rangkasbitung Line' => ['Tanah Abang', 'Rangkasbitung'],
            'KA Antar Kota' => ['Gambir', 'Bandung', 'Yogyakarta'],
        ];

        $selectedJalur = $request->get('jalur');
        $query = JadwalKereta::query();

        if ($selectedJalur && isset($jalurMap[$selectedJalur])) {
            $keywords = $jalurMap[$selectedJalur];
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $kw) {
                    $q->orWhere('stasiun_awal', 'like', "%{$kw}%")
                      ->orWhere('stasiun_tujuan', 'like', "%{$kw}%");
                }
            });
        }

        $jadwals = $query->orderBy('waktu_keberangkatan', 'asc')->get();

        return view('pages.jalur', compact('jalurMap', 'selectedJalur', 'jadwals'));
    }
}