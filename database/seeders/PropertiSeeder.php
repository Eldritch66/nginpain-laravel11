<?php

namespace Database\Seeders;

use App\Models\FotoProperti;
use App\Models\Properti;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertiSeeder extends Seeder
{
    private function createProperti(
        User $pemilik,
        string $kode,
        string $nama,
        string $tipe,
        string $alamat,
        int $hargaPerBulan,
        array $unitData,
        string $fotoUrl,
    ): void {
        $properti = Properti::create([
            'pemilik_id' => $pemilik->id,
            'kode_properti' => $kode,
            'nama_properti' => $nama,
            'tipe' => $tipe,
            'alamat' => $alamat,
            'kota' => 'Bogor, Jawa Barat',
            'harga_per_bulan' => $hargaPerBulan,
            'harga_per_dua_bulan' => $hargaPerBulan * 2,
        ]);

        Unit::create(array_merge(
            ['properti_id' => $properti->id],
            $unitData,
        ));

        FotoProperti::create([
            'properti_id' => $properti->id,
            'url' => $fotoUrl,
        ]);
    }

    public function run(): void
    {
        $pemilik = User::where('email', 'kobul@gmail.com')->first();

        $this->createProperti(
            $pemilik,
            'KSN003', 'Kontrakan Kobul 001', 'kost',
            'Jl. H. Ahmad Yunus No.13, Sukaresmi, Tanah Sareal',
            400000,
            ['luas_bangunan' => 40, 'jumlah_kamar_tidur' => 2, 'jumlah_kamar_mandi' => 1, 'kapasitas_penghuni' => 1, 'lantai' => 1],
            '/storage/foto_properti/NRkbjhsm9ZebEHHK2epaJssUIaAjjNC0YuxAwYEO.jpg',
        );

        $this->createProperti(
            $pemilik,
            'KNK002', 'Kontrakan Kobul 002', 'kontrakan',
            'Jl. H. Ahmad Yunus No.13, Sukaresmi, Tanah Sareal',
            400000,
            ['luas_bangunan' => 50, 'jumlah_kamar_tidur' => 2, 'jumlah_kamar_mandi' => 2, 'kapasitas_penghuni' => 2, 'lantai' => 1],
            '/storage/foto_properti/TXRL4g4bCITyCWDsZHHUoQcrDoMO7hYPkAwxeuMt.jpg',
        );

        $this->createProperti(
            $pemilik,
            'KSN004', 'Kontrakan Kobul 003', 'kost',
            'Jl. Pancasan Baru No.92, Pasir Jaya, Kec. Bogor Barat',
            300000,
            ['luas_bangunan' => 40, 'jumlah_kamar_tidur' => 1, 'jumlah_kamar_mandi' => 1, 'kapasitas_penghuni' => 1, 'lantai' => 1],
            '/storage/foto_properti/AK4yaoXodYsrL0pFpQGKtVtTLZYWMwGN2vVtWOO4.jpg',
        );

        $this->createProperti(
            $pemilik,
            'KSN005', 'Kontrakan Kobul 004', 'kost',
            'Jl. Veteran No.21, Sukaresmi, Tanah Sareal',
            350000,
            ['luas_bangunan' => 36, 'jumlah_kamar_tidur' => 1, 'jumlah_kamar_mandi' => 1, 'kapasitas_penghuni' => 1, 'lantai' => 1],
            '/storage/foto_properti/6YkAcGYamehdE0kHVn7woBuZFVOh3FUpoHTt1bdd.jpg',
        );

        $this->createProperti(
            $pemilik,
            'KNK003', 'Kontrakan Kobul 005', 'kontrakan',
            'Jl. Padjajaran No.55, Pasir Jaya, Kec. Bogor Barat',
            450000,
            ['luas_bangunan' => 60, 'jumlah_kamar_tidur' => 2, 'jumlah_kamar_mandi' => 1, 'kapasitas_penghuni' => 3, 'lantai' => 1],
            '/storage/foto_properti/fyWKC3XrftePEWHCrmwuXvH3RA0gyJvHhuDT6odw.jpg',
        );

        $this->createProperti(
            $pemilik,
            'KSN006', 'Kontrakan Kobul 006', 'kost',
            'Jl. Merdeka No.88, Tanah Sareal',
            375000,
            ['luas_bangunan' => 30, 'jumlah_kamar_tidur' => 1, 'jumlah_kamar_mandi' => 1, 'kapasitas_penghuni' => 1, 'lantai' => 2],
            '/storage/foto_properti/gKfMJ9S2GBnBfxsRVh1u7GoaVPpKUF8HeDcHfnku.jpg',
        );

        $this->createProperti(
            $pemilik,
            'KSN007', 'Kontrakan Kobul 007', 'kost',
            'Jl. Siliwangi No.32, Pasir Jaya, Kec. Bogor Barat',
            425000,
            ['luas_bangunan' => 30, 'jumlah_kamar_tidur' => 1, 'jumlah_kamar_mandi' => 1, 'kapasitas_penghuni' => 1, 'lantai' => 1],
            '/storage/foto_properti/Xo4hvEVaDgB72QRvGDmqEYsUMvCp1XanAcuz8EEr.jpg',
        );

        $this->createProperti(
            $pemilik,
            'KNK004', 'Kontrakan Kobul 008', 'kontrakan',
            'Jl. Ahmad Yani No.17, Sukaresmi, Tanah Sareal',
            500000,
            ['luas_bangunan' => 70, 'jumlah_kamar_tidur' => 3, 'jumlah_kamar_mandi' => 2, 'kapasitas_penghuni' => 4, 'lantai' => 1],
            '/storage/foto_properti/OJToVv46dMAJBwIEWoG2A75q22Nigu0jBaknx9ZR.jpg',
        );

        $this->createProperti(
            $pemilik,
            'KSN008', 'Kontrakan Kobul 009', 'kost',
            'Jl. Kapten Muslihat No.44, Pasir Jaya, Kec. Bogor Barat',
            300000,
            ['luas_bangunan' => 24, 'jumlah_kamar_tidur' => 1, 'jumlah_kamar_mandi' => 1, 'kapasitas_penghuni' => 1, 'lantai' => 2],
            '/storage/foto_properti/YcQg5pXtVW7RGCg8K3SeBpgJASBOUFBCqyWnpSeR.jpg',
        );
    }
}
