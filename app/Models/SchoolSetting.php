<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'kode_lokasi',
        'alamat_sekolah',
        'kelurahan',
        'kecamatan',
        'kota',
        'provinsi',
        'kepala_sekolah_nama',
        'kepala_sekolah_nip',
        'pengurus_barang_nama',
        'pengurus_barang_nip',
    ];

    public static function current(): self
    {
        return self::query()->first() ?? self::create([
            'nama_sekolah' => 'SMP Negeri 025 Jambi',
            'npsn' => '10505784',
            'kode_lokasi' => '12.10.05.08.01.0025',
            'alamat_sekolah' => 'Jl. Kopral Sardi RT. 25, Kel. Paal Lima, Kec. Kota Baru, Kota Jambi 36128',
            'kelurahan' => 'Paal Lima',
            'kecamatan' => 'Kota Baru',
            'kota' => 'Kota Jambi',
            'provinsi' => 'Jambi',
            'kepala_sekolah_nama' => 'Elvira, S.Pd.',
            'kepala_sekolah_nip' => '19750912 200604 2 011',
            'pengurus_barang_nama' => 'Sefti Reza, A.Md.',
            'pengurus_barang_nip' => '19830907 200903 2 007',
        ]);
    }
}