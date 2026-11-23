<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $dev = User::updateOrCreate(
            ['email' => 'maxwelbramasta914@gmail.com'],
            [
                'name' => 'Muhammad Maxwel Bramasta',
                'password' => Hash::make('123456'),
                'role' => 'developer',
                'nip' => '-',
                'jabatan' => 'Pengembang & Super Admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'kepsek@gmail.com'],
            [
                'name' => 'Elvira, S.Pd.',
                'password' => Hash::make('123456'),
                'role' => 'kepala_sekolah',
                'nip' => '19750912 200604 2 011',
                'jabatan' => 'Kepala SMP Negeri 25 Kota Jambi',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@gmail.com'],
            [
                'name' => 'Rina Marlina, S.Pd.',
                'password' => Hash::make('123456'),
                'role' => 'tu',
                'nip' => '19840921 201001 2 014',
                'jabatan' => 'Tenaga Tata Usaha / Pengurus Barang',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru@gmail.com'],
            [
                'name' => 'Sefti Reza, A.Md.',
                'password' => Hash::make('123456'),
                'role' => 'guru',
                'nip' => '19830907 200903 2 007',
                'jabatan' => 'Guru Penanggung Jawab Aset & Sarpras',
                'is_active' => true,
            ]
        );

        SchoolSetting::current();

        if (Inventory::query()->count() > 0) {
            return;
        }

        $seeds = [
            [
                'kib_type' => 'A',
                'kode_barang' => '1.3.1.01.01.01.001',
                'nomor_register' => '0001',
                'nama_barang' => 'Tanah Kompleks Gedung Utama SMPN 25 Kota Jambi',
                'kode_rekening_belanja' => '5.2.01.01.01.0001',
                'tahun_perolehan' => 2012,
                'asal_usul' => 'APBD Kota Jambi',
                'jumlah' => 1,
                'satuan' => 'Bidang',
                'harga_satuan' => 4250000000,
                'nomor_spl' => '027/012/SPL-ASET/2012',
                'tanggal_spl' => '2012-05-14',
                'kondisi' => 'B',
                'details' => [
                    'luasM2' => 12500,
                    'hakTanah' => 'Hak Pakai',
                    'letakAlamat' => 'Jl. Kapten Pattimura, Kel. Kenali Besar, Kec. Alam Barajo',
                    'nomorSertifikat' => 'HP.05.01.12.0025',
                    'tanggalSertifikat' => '2012-11-20',
                    'penggunaan' => 'Kompleks Gedung Belajar, Kantor & Halaman Upacara',
                ],
                'keterangan' => 'Sertifikat asli tersimpan di brankas BPKAD Kota Jambi.',
            ],
            [
                'kib_type' => 'A',
                'kode_barang' => '1.3.1.01.01.04.002',
                'nomor_register' => '0002',
                'nama_barang' => 'Tanah Lapangan Olahraga & Area Parkir Timur',
                'kode_rekening_belanja' => '5.2.01.01.04.0002',
                'tahun_perolehan' => 2018,
                'asal_usul' => 'APBD Kota Jambi',
                'jumlah' => 1,
                'satuan' => 'Bidang',
                'harga_satuan' => 1120000000,
                'nomor_spl' => '027/084/SPL-DISDIK/2018',
                'tanggal_spl' => '2018-09-10',
                'kondisi' => 'B',
                'details' => [
                    'luasM2' => 3200,
                    'hakTanah' => 'Hak Pakai',
                    'letakAlamat' => 'Jl. Kapten Pattimura (Sisi Timur), Alam Barajo',
                    'nomorSertifikat' => 'HP.05.01.18.0119',
                    'tanggalSertifikat' => '2019-02-04',
                    'penggunaan' => 'Lapangan Basket, Voli & Area Parkir Sekolah',
                ],
                'keterangan' => 'Sudah dipagar keliling permanen.',
            ],
            [
                'kib_type' => 'B',
                'kode_barang' => '1.3.2.10.01.02.001',
                'nomor_register' => '0001',
                'nama_barang' => 'Laptop Siswa Acer TravelMate P214 (Lab TIK)',
                'kode_rekening_belanja' => '5.2.02.10.01.0002',
                'tahun_perolehan' => 2024,
                'asal_usul' => 'DAK Fisik Pendidikan',
                'jumlah' => 30,
                'satuan' => 'Unit',
                'harga_satuan' => 8750000,
                'nomor_spl' => '027/214/SPL-DAK/2024',
                'tanggal_spl' => '2024-08-19',
                'kondisi' => 'B',
                'details' => [
                    'merkType' => 'Acer TravelMate P214-54',
                    'ukuranCc' => 'Core i5-1235U, RAM 8GB, SSD 512GB',
                    'bahan' => 'Polikarbonat & Aluminium',
                    'ruangPenempatan' => 'Laboratorium Komputer 1',
                    'nomorPabrik' => 'NX.VTM.SN.2024.01-30',
                    'nomorRangka' => '-',
                    'nomorMesin' => '-',
                    'nomorPolisi' => '-',
                    'nomorBpkb' => '-',
                ],
                'keterangan' => 'Digunakan untuk ANBK dan praktik Informatika.',
            ],
            [
                'kib_type' => 'B',
                'kode_barang' => '1.3.2.05.02.06.004',
                'nomor_register' => '0002',
                'nama_barang' => 'Proyektor LCD Epson EB-E500 XGA',
                'kode_rekening_belanja' => '5.2.02.05.02.0006',
                'tahun_perolehan' => 2023,
                'asal_usul' => 'BOS Pusat',
                'jumlah' => 12,
                'satuan' => 'Unit',
                'harga_satuan' => 6450000,
                'nomor_spl' => '027/093/SPL-BOS/2023',
                'tanggal_spl' => '2023-07-11',
                'kondisi' => 'B',
                'details' => [
                    'merkType' => 'Epson EB-E500',
                    'ukuranCc' => '3300 Lumens, XGA',
                    'bahan' => 'Plastik ABS & Kaca Optik',
                    'ruangPenempatan' => 'Ruang Kelas Blok A & B',
                    'nomorPabrik' => 'EPS-EB500-23-012',
                    'nomorRangka' => '-',
                    'nomorMesin' => '-',
                    'nomorPolisi' => '-',
                    'nomorBpkb' => '-',
                ],
                'keterangan' => 'Terpasang bracket plafon permanen.',
            ],
            [
                'kib_type' => 'C',
                'kode_barang' => '1.3.3.01.01.10.001',
                'nomor_register' => '0001',
                'nama_barang' => 'Gedung Ruang Kelas Baru (RKB) Blok A',
                'kode_rekening_belanja' => '5.2.03.01.01.0010',
                'tahun_perolehan' => 2021,
                'asal_usul' => 'DAK Fisik Pendidikan',
                'jumlah' => 1,
                'satuan' => 'Unit',
                'harga_satuan' => 1480000000,
                'nomor_spl' => '027/301/SPL-PUPR/2021',
                'tanggal_spl' => '2021-11-28',
                'kondisi' => 'B',
                'details' => [
                    'bertingkat' => 'Bertingkat',
                    'beton' => 'Beton',
                    'luasLantaiM2' => 648,
                    'luasTanahM2' => 360,
                    'letakLokasi' => 'Blok A Utara Kompleks SMPN 25 Kota Jambi',
                    'nomorDokumen' => '640/104/IMB/2021',
                    'tanggalDokumen' => '2021-04-12',
                    'statusTanah' => 'Tanah Milik Pemerintah Kota Jambi',
                    'nomorKodeTanah' => '1.3.1.01.01.01.001',
                ],
                'keterangan' => 'Terdiri dari 6 ruang kelas (2 lantai).',
            ],
            [
                'kib_type' => 'D',
                'kode_barang' => '1.3.4.01.01.05.001',
                'nomor_register' => '0001',
                'nama_barang' => 'Jalan Paving Block Halaman Upacara & Selasar',
                'kode_rekening_belanja' => '5.2.04.01.01.0005',
                'tahun_perolehan' => 2022,
                'asal_usul' => 'APBD Kota Jambi',
                'jumlah' => 1,
                'satuan' => 'Paket',
                'harga_satuan' => 245000000,
                'nomor_spl' => '027/190/SPL-DISDIK/2022',
                'tanggal_spl' => '2022-09-23',
                'kondisi' => 'B',
                'details' => [
                    'konstruksi' => 'Paving Block Mutu K-300',
                    'panjangM' => 140,
                    'lebarM' => 8,
                    'luasM2' => 1120,
                    'letakLokasi' => 'Lapangan Tengah SMPN 25 Kota Jambi',
                    'nomorDokumen' => '620/088/BAST/2022',
                    'tanggalDokumen' => '2022-09-23',
                    'statusTanah' => 'Tanah Milik Pemerintah Kota Jambi',
                    'nomorKodeTanah' => '1.3.1.01.01.01.001',
                ],
                'keterangan' => 'Termasuk kanstin pengunci tepi.',
            ],
            [
                'kib_type' => 'E',
                'kode_barang' => '1.3.5.01.01.01.001',
                'nomor_register' => '0001',
                'nama_barang' => 'Koleksi Buku Teks Kurikulum Merdeka Kelas VII–IX',
                'kode_rekening_belanja' => '5.2.05.01.01.0001',
                'tahun_perolehan' => 2024,
                'asal_usul' => 'BOS Pusat',
                'jumlah' => 450,
                'satuan' => 'Eksemplar',
                'harga_satuan' => 58000,
                'nomor_spl' => '027/118/SPL-BOS/2024',
                'tanggal_spl' => '2024-06-18',
                'kondisi' => 'B',
                'details' => [
                    'subKategoriE' => 'Buku / Perpustakaan',
                    'judulPencipta' => 'Paket Buku Utama Matematika, IPA & Bahasa Indonesia',
                    'spesifikasi' => 'Pusat Perbukuan Kemendikbudristek',
                    'pencipta' => 'Tim Penulis Nasional',
                    'lokasiSimpan' => 'Ruang Perpustakaan SMPN 25 Kota Jambi',
                    'asalDaerah' => 'Indonesia',
                    'bahan' => 'Kertas HVS 70gr & Softcover AC210',
                    'ukuran' => '17,6 x 25 cm',
                ],
                'keterangan' => 'Sudah diberi stempel inventaris perpustakaan.',
            ],
            [
                'kib_type' => 'F',
                'kode_barang' => '1.3.6.01.01.01.001',
                'nomor_register' => '0001',
                'nama_barang' => 'Pembangunan Ruang Lab IPA Terpadu (Tahap Finishing)',
                'kode_rekening_belanja' => '5.2.03.01.01.0025',
                'tahun_perolehan' => 2026,
                'asal_usul' => 'DAK Fisik Pendidikan',
                'jumlah' => 1,
                'satuan' => 'Paket',
                'harga_satuan' => 465000000,
                'nomor_spl' => '027/019/SPL-KDP/2026',
                'tanggal_spl' => '2026-03-02',
                'kondisi' => 'B',
                'details' => [
                    'bangunanTipe' => 'Permanen',
                    'bertingkat' => 'Tidak',
                    'beton' => 'Beton',
                    'luasM2' => 144,
                    'persentaseProgres' => 75,
                    'letakLokasi' => 'Sayap Timur Kompleks SMPN 25 Kota Jambi',
                    'tanggalMulai' => '2026-03-05',
                    'nomorDokumen' => '027/SPK-LABIPA/DISDIK/2026',
                    'statusTanah' => 'Tanah Milik Pemerintah Kota Jambi',
                    'nomorKodeTanah' => '1.3.1.01.01.01.001',
                ],
                'keterangan' => 'Target serah terima PHO bulan Desember 2026.',
            ],
        ];

        foreach ($seeds as $item) {
            Inventory::create([
                ...$item,
                'total_harga' => $item['jumlah'] * $item['harga_satuan'],
                'lokasi' => Inventory::extractLokasi($item['kib_type'], $item['details']),
                'created_by' => $dev->id,
            ]);
        }
    }
}