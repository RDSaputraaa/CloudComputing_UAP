<?php

namespace Database\Seeders;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'pemilik@kos.test'],
            [
                'name' => 'Budi Santoso (Pemilik Kos)',
                'password' => Hash::make('password'),
            ]
        );

        $listings = [
            [
                'nama_kos' => 'Kos Melati Dekat Unila',
                'tipe' => 'Putri',
                'harga_per_bulan' => 850000,
                'lokasi' => 'Gedong Meneng, Rajabasa',
                'kota' => 'Bandar Lampung',
                'alamat_lengkap' => 'Jl. Prof. Dr. Sumantri Brojonegoro No. 18, Gedong Meneng, Kec. Rajabasa, Bandar Lampung',
                'fasilitas' => 'WiFi, Kamar Mandi Dalam, Kasur, Lemari, Meja Belajar, Parkir Motor, Dapur Bersama',
                'jumlah_kamar_tersedia' => 4,
                'kontak_wa' => '6281234567890',
                'deskripsi' => 'Kos putri bersih dan aman, hanya 5 menit jalan kaki ke gerbang utama Universitas Lampung. Lingkungan tenang dan bebas banjir.',
                'foto' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'nama_kos' => 'Kos Griya Rajabasa Putra',
                'tipe' => 'Putra',
                'harga_per_bulan' => 650000,
                'lokasi' => 'Rajabasa, Bandar Lampung',
                'kota' => 'Bandar Lampung',
                'alamat_lengkap' => 'Jl. Zaenal Abidin Pagar Alam Gg. Swadaya No. 7, Rajabasa, Bandar Lampung',
                'fasilitas' => 'WiFi, Kipas Angin, Kasur, Lemari, Parkir Motor Luas, CCTV 24 Jam',
                'jumlah_kamar_tersedia' => 6,
                'kontak_wa' => '6281298765432',
                'deskripsi' => 'Kos putra ekonomis dekat jalur angkot dan minimarket. Cocok untuk mahasiswa yang mencari tempat nyaman dengan harga terjangkau.',
                'foto' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'nama_kos' => 'Kos Eksklusif Kedaton Residence',
                'tipe' => 'Campur',
                'harga_per_bulan' => 1650000,
                'lokasi' => 'Kedaton, Bandar Lampung',
                'kota' => 'Bandar Lampung',
                'alamat_lengkap' => 'Jl. Teuku Umar No. 45, Kedaton, Bandar Lampung',
                'fasilitas' => 'AC, WiFi High Speed, Kamar Mandi Dalam, Water Heater, TV, Parkir Mobil & Motor, Laundry',
                'jumlah_kamar_tersedia' => 2,
                'kontak_wa' => '6281311223344',
                'deskripsi' => 'Hunian kos eksklusif di pusat kota Kedaton, akses mudah ke Mall Boemi Kedaton, rumah sakit, dan kampus.',
                'foto' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'nama_kos' => 'Kos Harmoni Sukarame',
                'tipe' => 'Putri',
                'harga_per_bulan' => 750000,
                'lokasi' => 'Sukarame, Bandar Lampung',
                'kota' => 'Bandar Lampung',
                'alamat_lengkap' => 'Jl. Ryacudu Gg. Melati No. 12, Sukarame, Bandar Lampung',
                'fasilitas' => 'WiFi, Kamar Mandi Dalam, Kasur, Meja Belajar, Jemuran Luas, Dapur Bersama',
                'jumlah_kamar_tersedia' => 3,
                'kontak_wa' => '6285266778899',
                'deskripsi' => 'Kos putri nyaman dekat UIN Raden Intan dan ITERA. Akses mudah ke tempat makan dan fotokopi.',
                'foto' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'nama_kos' => 'Kos Way Halim Permai',
                'tipe' => 'Campur',
                'harga_per_bulan' => 1200000,
                'lokasi' => 'Way Halim, Bandar Lampung',
                'kota' => 'Bandar Lampung',
                'alamat_lengkap' => 'Jl. Kimaja No. 29, Way Halim, Bandar Lampung',
                'fasilitas' => 'AC, WiFi, Kamar Mandi Dalam, Kasur Springbed, Lemari, Parkir Motor',
                'jumlah_kamar_tersedia' => 5,
                'kontak_wa' => '6281544332211',
                'deskripsi' => 'Kos modern di kawasan strategis Way Halim, dekat pusat kuliner dan perkantoran.',
                'foto' => 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'nama_kos' => 'Kos Sederhana Kemiling',
                'tipe' => 'Putra',
                'harga_per_bulan' => 550000,
                'lokasi' => 'Kemiling, Bandar Lampung',
                'kota' => 'Bandar Lampung',
                'alamat_lengkap' => 'Jl. Imam Bonjol Gg. Flamboyan No. 3, Kemiling, Bandar Lampung',
                'fasilitas' => 'WiFi, Kasur, Lemari, Kamar Mandi Luar, Parkir Motor',
                'jumlah_kamar_tersedia' => 7,
                'kontak_wa' => '6287899887766',
                'deskripsi' => 'Kos putra paling hemat di area Kemiling dengan suasana sejuk dan asri.',
                'foto' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        foreach ($listings as $item) {
            $slug = Str::slug($item['nama_kos']);
            Kos::firstOrCreate(
                ['slug' => $slug],
                array_merge($item, [
                    'user_id' => $owner->id,
                    'slug' => $slug,
                ])
            );
        }
    }
}
