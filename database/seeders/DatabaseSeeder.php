<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JadwalKereta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Feliskha Dwi Anindi',
                'password' => Hash::make('admin123'),
            ]
        );

        $semuaJadwal = [
            [
                'id_jadwal' => 'KA-001',
                'gambar' => 'jadwal-kereta/1.jpg',
                'nama_kereta' => 'Argo Parahyangan',
                'stasiun_awal' => 'Gambir (GMR)',
                'stasiun_tujuan' => 'Bandung (BD)',
                'harga' => 150000,
                'waktu_keberangkatan' => '2026-12-15 08:00:00',
                'waktu_kedatangan' => '2026-12-15 11:05:00',
            ],
            [
                'id_jadwal' => 'KA-002',
                'gambar' => 'jadwal-kereta/2.jpg',
                'nama_kereta' => 'Taksaka',
                'stasiun_awal' => 'Gambir (GMR)',
                'stasiun_tujuan' => 'Yogyakarta (YK)',
                'harga' => 380000,
                'waktu_keberangkatan' => '2026-12-15 09:20:00',
                'waktu_kedatangan' => '2026-12-15 15:45:00',
            ],
            // Tambahan data jadwal rute populer & stasiun favorit
            [
                'id_jadwal' => 'KRL-101',
                'gambar' => 'jadwal-kereta/5.jpg',
                'nama_kereta' => 'Commuter Line Bogor',
                'stasiun_awal' => 'Bogor (BOO)',
                'stasiun_tujuan' => 'Jakarta Kota (JAKK)',
                'harga' => 5000,
                'waktu_keberangkatan' => '2026-12-15 06:15:00',
                'waktu_kedatangan' => '2026-12-15 07:45:00',
            ],
            [
                'id_jadwal' => 'KRL-102',
                'gambar' => 'jadwal-kereta/3.jpg',
                'nama_kereta' => 'Commuter Line Cikarang',
                'stasiun_awal' => 'Bekasi (BKS)',
                'stasiun_tujuan' => 'Sudirman (SUD)',
                'harga' => 5000,
                'waktu_keberangkatan' => '2026-12-15 07:10:00',
                'waktu_kedatangan' => '2026-12-15 08:05:00',
            ],
            [
                'id_jadwal' => 'KRL-103',
                'gambar' => 'jadwal-kereta/4.jpg',
                'nama_kereta' => 'Commuter Line Rangkasbitung',
                'stasiun_awal' => 'Tanah Abang (THB)',
                'stasiun_tujuan' => 'Rangkasbitung (RK)',
                'harga' => 8000,
                'waktu_keberangkatan' => '2026-12-15 10:00:00',
                'waktu_kedatangan' => '2026-12-15 11:35:00',
            ],
            [
                'id_jadwal' => 'KRL-104',
                'gambar' => 'jadwal-kereta/6.jpg',
                'nama_kereta' => 'Commuter Line Bogor',
                'stasiun_awal' => 'Manggarai (MRI)',
                'stasiun_tujuan' => 'Bogor (BOO)',
                'harga' => 5000,
                'waktu_keberangkatan' => '2026-12-15 13:30:00',
                'waktu_kedatangan' => '2026-12-15 14:40:00',
            ],
            [
                'id_jadwal' => 'KRL-105',
                'gambar' => 'jadwal-kereta/7.jpg',
                'nama_kereta' => 'Commuter Line Cikarang',
                'stasiun_awal' => 'Sudirman (SUD)',
                'stasiun_tujuan' => 'Bekasi (BKS)',
                'harga' => 5000,
                'waktu_keberangkatan' => '2026-12-15 16:10:00',
                'waktu_kedatangan' => '2026-12-15 17:05:00',
            ],
            [
                'id_jadwal' => 'KA-003',
                'gambar' => 'jadwal-kereta/8.jpg',
                'nama_kereta' => 'Argo Wilis',
                'stasiun_awal' => 'Bandung (BD)',
                'stasiun_tujuan' => 'Yogyakarta (YK)',
                'harga' => 410000,
                'waktu_keberangkatan' => '2026-12-15 07:35:00',
                'waktu_kedatangan' => '2026-12-15 14:20:00',
            ],
            [
                'id_jadwal' => 'KRL-106',
                'gambar' => 'jadwal-kereta/9.jpg',
                'nama_kereta' => 'Commuter Line Tangerang',
                'stasiun_awal' => 'Duri (DU)',
                'stasiun_tujuan' => 'Tangerang (TNG)',
                'harga' => 5000,
                'waktu_keberangkatan' => '2026-12-15 11:15:00',
                'waktu_kedatangan' => '2026-12-15 11:50:00',
            ],
        ];

        foreach ($semuaJadwal as $jadwal) {
            $item = JadwalKereta::firstOrCreate(
                ['id_jadwal' => $jadwal['id_jadwal']],
                $jadwal
            );

            $updates = [];
            if ((int) $item->harga === 0 && isset($jadwal['harga'])) {
                $updates['harga'] = $jadwal['harga'];
            }
            if (empty($item->gambar) && isset($jadwal['gambar'])) {
                $updates['gambar'] = $jadwal['gambar'];
            }
            if (!empty($updates)) {
                $item->update($updates);
            }
        }
    }
}