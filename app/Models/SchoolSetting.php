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
            'nama_sekolah' => 'SMP Negeri 25 Kota Jambi',
            'npsn' => '10504525',
            'kode_lokasi' => '12.10.05.08.01.0025',
            'alamat_sekolah' => 'Jl. Kapten Pattimura, Kel. Kenali Besar',
            'kelurahan' => 'Kenali Besar',
            'kecamatan' => 'Alam Barajo',
            'kota' => 'Kota Jambi',
            'provinsi' => 'Jambi',
            'kepala_sekolah_nama' => 'Drs. H. Ahmad Fauzi, M.Pd.',
            'kepala_sekolah_nip' => '19680514 199412 1 002',
            'pengurus_barang_nama' => 'Rina Marlina, S.Pd.',
            'pengurus_barang_nip' => '19840921 201001 2 014',
        ]);
    }
}