<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    protected $fillable = [
        'kib_type',
        'kategori_aset',
        'kode_barang',
        'nomor_register',
        'nama_barang',
        'kode_rekening_belanja',
        'tahun_perolehan',
        'masa_aus',
        'asal_usul',
        'jumlah',
        'satuan',
        'harga_satuan',
        'total_harga',
        'nomor_spl',
        'tanggal_spl',
        'kondisi',
        'lokasi',
        'details',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tahun_perolehan' => 'integer',
            'masa_aus' => 'integer',
            'jumlah' => 'integer',
            'harga_satuan' => 'integer',
            'total_harga' => 'integer',
            'tanggal_spl' => 'date',
            'details' => 'array',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function units(): HasMany
    {
        return $this->hasMany(InventoryUnit::class)->orderBy('unit_number');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(InventoryLoan::class)->latest('tanggal_pinjam');
    }

    /**
     * Tentukan kategori Sarana vs Prasarana secara default dari golongan KIB.
     */
    public static function defaultKategoriFromKib(string $kibType): string
    {
        return in_array(strtoupper($kibType), ['A', 'C', 'D', 'F'], true)
            ? 'Prasarana'
            : 'Sarana';
    }

    /**
     * Sinkronisasi jumlah unit dengan kode unik otomatis per unit.
     */
    public function syncUnits(): void
    {
        $targetCount = max(1, (int) $this->jumlah);
        $existingUnits = $this->units()->get()->keyBy('unit_number');

        for ($i = 1; $i <= $targetCount; $i++) {
            $kodeUnik = sprintf(
                '%s-%s-U%03d',
                $this->kode_barang,
                str_pad($this->nomor_register, 4, '0', STR_PAD_LEFT),
                $i
            );

            if ($existingUnits->has($i)) {
                $unit = $existingUnits->get($i);
                if ($unit->kode_unit !== $kodeUnik) {
                    $unit->update(['kode_unit' => $kodeUnik]);
                }
            } else {
                InventoryUnit::create([
                    'inventory_id' => $this->id,
                    'unit_number' => $i,
                    'kode_unit' => $kodeUnik,
                    'kondisi' => $this->kondisi ?? 'B',
                    'status_pinjam' => 'Tersedia',
                ]);
            }
        }

        // Hapus unit berlebih hanya jika berstatus Tersedia (tidak sedang dipinjam)
        $this->units()
            ->where('unit_number', '>', $targetCount)
            ->where('status_pinjam', 'Tersedia')
            ->delete();
    }

    /**
     * Perbarui kondisi agregat induk berdasarkan kondisi unit-unit di dalamnya.
     */
    public function refreshAggregateKondisi(): void
    {
        $units = $this->units()->get();
        if ($units->isEmpty()) {
            return;
        }

        $total = $units->count();
        $baik = $units->where('kondisi', 'B')->count();
        $rb = $units->where('kondisi', 'RB')->count();

        $kondisiInduk = 'B';
        if ($rb === $total) {
            $kondisiInduk = 'RB';
        } elseif ($baik < $total) {
            $kondisiInduk = 'KB';
        }

        $this->update([
            'jumlah' => $total,
            'total_harga' => $total * (int) $this->harga_satuan,
            'kondisi' => $kondisiInduk,
        ]);
    }

    /**
     * Informasi Masa Aus / Umur Ekonomis Aset.
     */
    public function tahunHabisAus(): int
    {
        return (int) $this->tahun_perolehan + max(1, (int) ($this->masa_aus ?? 5));
    }

    public function statusMasaAus(): array
    {
        $tahunHabis = $this->tahunHabisAus();
        $tahunSekarang = (int) date('Y');
        $sisa = $tahunHabis - $tahunSekarang;

        if ($sisa < 0) {
            return [
                'expired' => true,
                'label' => 'Lewat Masa Aus (' . abs($sisa) . ' thn lalu)',
                'tahun_habis' => $tahunHabis,
                'badge_class' => 'text-danger',
            ];
        }

        if ($sisa === 0) {
            return [
                'expired' => false,
                'label' => 'Habis Tahun Ini (' . $tahunHabis . ')',
                'tahun_habis' => $tahunHabis,
                'badge_class' => 'text-warning',
            ];
        }

        return [
            'expired' => false,
            'label' => 'Sisa ' . $sisa . ' thn (s.d. ' . $tahunHabis . ')',
            'tahun_habis' => $tahunHabis,
            'badge_class' => 'text-success',
        ];
    }

    public static function kibMeta(): array
    {
        return [
            'A' => [
                'code' => 'A',
                'short' => 'KIB A',
                'kategori' => 'Prasarana',
                'title' => 'Tanah',
                'official' => 'KARTU INVENTARIS BARANG (KIB) A — TANAH',
                'desc' => 'Prasarana aset tanah pekarangan sekolah, lapangan olahraga, dan lahan hak pakai.',
                'satuan' => 'Bidang',
                'masa_aus' => 50,
                'kode_prefix' => '1.3.1.01.01.01',
                'rekening' => '5.2.01.01.01.0001',
            ],
            'B' => [
                'code' => 'B',
                'short' => 'KIB B',
                'kategori' => 'Sarana',
                'title' => 'Peralatan & Mesin',
                'official' => 'KARTU INVENTARIS BARANG (KIB) B — PERALATAN DAN MESIN',
                'desc' => 'Sarana perangkat TIK, elektronik, mebelair kelas, alat laboratorium, dan kendaraan dinas.',
                'satuan' => 'Unit',
                'masa_aus' => 5,
                'kode_prefix' => '1.3.2.10.01.02',
                'rekening' => '5.2.02.05.02.0001',
            ],
            'C' => [
                'code' => 'C',
                'short' => 'KIB C',
                'kategori' => 'Prasarana',
                'title' => 'Gedung & Bangunan',
                'official' => 'KARTU INVENTARIS BARANG (KIB) C — GEDUNG DAN BANGUNAN',
                'desc' => 'Prasarana gedung ruang kelas, laboratorium, perpustakaan, kantor TU, dan musholla.',
                'satuan' => 'Unit',
                'masa_aus' => 20,
                'kode_prefix' => '1.3.3.01.01.10',
                'rekening' => '5.2.03.01.01.0010',
            ],
            'D' => [
                'code' => 'D',
                'short' => 'KIB D',
                'kategori' => 'Prasarana',
                'title' => 'Jalan, Irigasi & Jaringan',
                'official' => 'KARTU INVENTARIS BARANG (KIB) D — JALAN, IRIGASI DAN JARINGAN',
                'desc' => 'Prasarana jalan paving lingkungan, drainase, instalasi air bersih, dan jaringan internet kampus.',
                'satuan' => 'Paket',
                'masa_aus' => 10,
                'kode_prefix' => '1.3.4.01.01.05',
                'rekening' => '5.2.04.01.01.0005',
            ],
            'E' => [
                'code' => 'E',
                'short' => 'KIB E',
                'kategori' => 'Sarana',
                'title' => 'Aset Tetap Lainnya',
                'official' => 'KARTU INVENTARIS BARANG (KIB) E — ASET TETAP LAINNYA',
                'desc' => 'Sarana koleksi buku perpustakaan, alat kesenian daerah, properti budaya, dan alat olahraga.',
                'satuan' => 'Eksemplar',
                'masa_aus' => 5,
                'kode_prefix' => '1.3.5.01.01.01',
                'rekening' => '5.2.05.01.01.0001',
            ],
            'F' => [
                'code' => 'F',
                'short' => 'KIB F',
                'kategori' => 'Prasarana',
                'title' => 'Konstruksi Dalam Pengerjaan',
                'official' => 'KARTU INVENTARIS BARANG (KIB) F — KONSTRUKSI DALAM PENGERJAAN',
                'desc' => 'Prasarana pembangunan atau rehabilitasi fisik sekolah yang masih dalam tahap pengerjaan.',
                'satuan' => 'Paket',
                'masa_aus' => 20,
                'kode_prefix' => '1.3.6.01.01.01',
                'rekening' => '5.2.03.01.01.0025',
            ],
        ];
    }

    public static function dynamicFields(): array
    {
        return [
            'A' => [
                ['key' => 'luasM2', 'label' => 'Luas Tanah (m²)', 'type' => 'number', 'required' => true, 'col' => 6, 'placeholder' => '12500'],
                ['key' => 'hakTanah', 'label' => 'Status Hak Tanah', 'type' => 'select', 'required' => true, 'col' => 6, 'options' => ['Hak Pakai', 'Hak Milik', 'Hak Pengelolaan', 'Tanah Kas Daerah']],
                ['key' => 'letakAlamat', 'label' => 'Letak / Alamat Lengkap', 'type' => 'text', 'required' => true, 'col' => 12, 'placeholder' => 'Jl. Kopral Sardi RT. 25, Kel. Paal Lima, Kec. Kota Baru'],
                ['key' => 'nomorSertifikat', 'label' => 'Nomor Sertifikat', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'HP.05.01.12.0025'],
                ['key' => 'tanggalSertifikat', 'label' => 'Tanggal Sertifikat', 'type' => 'date', 'required' => false, 'col' => 6, 'placeholder' => ''],
                ['key' => 'penggunaan', 'label' => 'Penggunaan / Peruntukan', 'type' => 'text', 'required' => true, 'col' => 12, 'placeholder' => 'Kompleks Gedung Sekolah & Lapangan'],
            ],
            'B' => [
                ['key' => 'merkType', 'label' => 'Merk / Type', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Acer TravelMate P214'],
                ['key' => 'ukuranCc', 'label' => 'Ukuran / Spesifikasi / CC', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => 'Core i5, RAM 8GB, SSD 512GB'],
                ['key' => 'bahan', 'label' => 'Bahan', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Polikarbonat & Aluminium'],
                ['key' => 'ruangPenempatan', 'label' => 'Ruang Penempatan (Lokasi)', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Laboratorium Komputer 1'],
                ['key' => 'nomorPabrik', 'label' => 'Nomor Pabrik / Serial Number', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => 'SN-2024-001'],
                ['key' => 'nomorRangka', 'label' => 'Nomor Rangka (Jika Kendaraan)', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => '-'],
                ['key' => 'nomorMesin', 'label' => 'Nomor Mesin (Jika Kendaraan)', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => '-'],
                ['key' => 'nomorPolisi', 'label' => 'Nomor Polisi (Jika Kendaraan)', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => '-'],
                ['key' => 'nomorBpkb', 'label' => 'Nomor BPKB (Jika Kendaraan)', 'type' => 'text', 'required' => false, 'col' => 12, 'placeholder' => '-'],
            ],
            'C' => [
                ['key' => 'bertingkat', 'label' => 'Konstruksi Bertingkat', 'type' => 'select', 'required' => true, 'col' => 6, 'options' => ['Bertingkat', 'Tidak']],
                ['key' => 'beton', 'label' => 'Konstruksi Beton', 'type' => 'select', 'required' => true, 'col' => 6, 'options' => ['Beton', 'Tidak']],
                ['key' => 'luasLantaiM2', 'label' => 'Luas Lantai (m²)', 'type' => 'number', 'required' => true, 'col' => 6, 'placeholder' => '480'],
                ['key' => 'luasTanahM2', 'label' => 'Luas Tanah Tapak (m²)', 'type' => 'number', 'required' => false, 'col' => 6, 'placeholder' => '520'],
                ['key' => 'letakLokasi', 'label' => 'Letak / Lokasi Gedung', 'type' => 'text', 'required' => true, 'col' => 12, 'placeholder' => 'Blok A Kompleks SMP Negeri 25 Kota Jambi'],
                ['key' => 'nomorDokumen', 'label' => 'Nomor Dokumen Gedung (IMB/PBG)', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => '640/088/PBG/2023'],
                ['key' => 'tanggalDokumen', 'label' => 'Tanggal Dokumen Gedung', 'type' => 'date', 'required' => false, 'col' => 6, 'placeholder' => ''],
                ['key' => 'statusTanah', 'label' => 'Status Tanah', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Tanah Milik Pemerintah Kota Jambi'],
                ['key' => 'nomorKodeTanah', 'label' => 'Nomor Kode Tanah', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => '1.3.1.01.01.01.0001'],
            ],
            'D' => [
                ['key' => 'konstruksi', 'label' => 'Jenis Konstruksi', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Paving Block K-300 / Fiber Optic'],
                ['key' => 'panjangM', 'label' => 'Panjang (m)', 'type' => 'number', 'required' => true, 'col' => 6, 'placeholder' => '120'],
                ['key' => 'lebarM', 'label' => 'Lebar (m)', 'type' => 'number', 'required' => false, 'col' => 6, 'placeholder' => '6'],
                ['key' => 'luasM2', 'label' => 'Luas (m²)', 'type' => 'number', 'required' => false, 'col' => 6, 'placeholder' => '720'],
                ['key' => 'letakLokasi', 'label' => 'Letak / Lokasi Jaringan', 'type' => 'text', 'required' => true, 'col' => 12, 'placeholder' => 'Halaman Utama SMP Negeri 25 Kota Jambi'],
                ['key' => 'nomorDokumen', 'label' => 'Nomor Dokumen', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => '620/041/BAST/2024'],
                ['key' => 'tanggalDokumen', 'label' => 'Tanggal Dokumen', 'type' => 'date', 'required' => false, 'col' => 6, 'placeholder' => ''],
                ['key' => 'statusTanah', 'label' => 'Status Tanah', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Tanah Milik Pemerintah Kota Jambi'],
                ['key' => 'nomorKodeTanah', 'label' => 'Nomor Kode Tanah', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => '1.3.1.01.01.01.0001'],
            ],
            'E' => [
                ['key' => 'subKategoriE', 'label' => 'Sub-Golongan KIB E', 'type' => 'select', 'required' => true, 'col' => 6, 'options' => ['Buku / Perpustakaan', 'Kesenian / Kebudayaan', 'Alat Olahraga / Lainnya']],
                ['key' => 'judulPencipta', 'label' => 'Judul Buku / Nama Kesenian', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Buku Matematika Kelas VIII'],
                ['key' => 'spesifikasi', 'label' => 'Spesifikasi / Penerbit / ISBN', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Kemendikbudristek'],
                ['key' => 'pencipta', 'label' => 'Pengarang / Pencipta / Pembuat', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => 'Tim Pusat Perbukuan'],
                ['key' => 'lokasiSimpan', 'label' => 'Lokasi Penyimpanan', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Ruang Perpustakaan / Sanggar Seni'],
                ['key' => 'asalDaerah', 'label' => 'Asal Daerah (Kesenian/Budaya)', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => 'Jambi / Indonesia'],
                ['key' => 'bahan', 'label' => 'Bahan / Material', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => 'Kertas HVS 70gr / Kayu'],
                ['key' => 'ukuran', 'label' => 'Ukuran / Dimensi / Halaman', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => '17,6 x 25 cm'],
            ],
            'F' => [
                ['key' => 'bangunanTipe', 'label' => 'Klasifikasi Bangunan', 'type' => 'select', 'required' => true, 'col' => 4, 'options' => ['Permanen', 'Semi Permanen', 'Darurat']],
                ['key' => 'bertingkat', 'label' => 'Konstruksi Bertingkat', 'type' => 'select', 'required' => true, 'col' => 4, 'options' => ['Bertingkat', 'Tidak']],
                ['key' => 'beton', 'label' => 'Konstruksi Beton', 'type' => 'select', 'required' => true, 'col' => 4, 'options' => ['Beton', 'Tidak']],
                ['key' => 'luasM2', 'label' => 'Luas Rencana (m²)', 'type' => 'number', 'required' => true, 'col' => 6, 'placeholder' => '144'],
                ['key' => 'persentaseProgres', 'label' => 'Progres Konstruksi (%)', 'type' => 'number', 'required' => true, 'col' => 6, 'placeholder' => '65'],
                ['key' => 'letakLokasi', 'label' => 'Letak / Lokasi Pekerjaan', 'type' => 'text', 'required' => true, 'col' => 12, 'placeholder' => 'Sayap Timur SMP Negeri 25 Kota Jambi'],
                ['key' => 'tanggalMulai', 'label' => 'Tanggal Mulai Pekerjaan', 'type' => 'date', 'required' => true, 'col' => 6, 'placeholder' => ''],
                ['key' => 'nomorDokumen', 'label' => 'Nomor Kontrak / SPK', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => '027/SPK-KDP/DISDIK/2026'],
                ['key' => 'statusTanah', 'label' => 'Status Tanah', 'type' => 'text', 'required' => true, 'col' => 6, 'placeholder' => 'Tanah Milik Pemerintah Kota Jambi'],
                ['key' => 'nomorKodeTanah', 'label' => 'Nomor Kode Tanah', 'type' => 'text', 'required' => false, 'col' => 6, 'placeholder' => '1.3.1.01.01.01.0001'],
            ],
        ];
    }

    public static function extractLokasi(string $kibType, array $details): string
    {
        return match ($kibType) {
            'A' => (string) ($details['letakAlamat'] ?? '-'),
            'B' => (string) ($details['ruangPenempatan'] ?? '-'),
            'C', 'D', 'F' => (string) ($details['letakLokasi'] ?? '-'),
            'E' => (string) ($details['lokasiSimpan'] ?? ($details['asalDaerah'] ?? '-')),
            default => '-',
        };
    }

    public function scopeFilterStrictKib(Builder $query, string $kibTab): Builder
    {
        if ($kibTab !== 'ALL' && in_array($kibTab, ['A', 'B', 'C', 'D', 'E', 'F'], true)) {
            $query->where('kib_type', $kibTab);
        }
        return $query;
    }

    public function scopeGlobalSearch(Builder $query, ?string $q): Builder
    {
        $term = trim((string) $q);
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($term): void {
            $like = '%' . $term . '%';
            $sub->where('nama_barang', 'like', $like)
                ->orWhere('kode_barang', 'like', $like)
                ->orWhere('kategori_aset', 'like', $like)
                ->orWhere('lokasi', 'like', $like)
                ->orWhere('nomor_register', 'like', $like)
                ->orWhere('kode_rekening_belanja', 'like', $like)
                ->orWhere('nomor_spl', 'like', $like)
                ->orWhere('details', 'like', $like)
                ->orWhereHas('units', fn (Builder $u) => $u->where('kode_unit', 'like', $like));
        });
    }

    public function kondisiLabel(): string
    {
        return match ($this->kondisi) {
            'B' => 'Baik',
            'KB' => 'Kurang Baik',
            'RB' => 'Rusak Berat',
        };
    }

    public function spesifikasiRingkas(): string
    {
        $d = $this->details ?? [];
        return match ($this->kib_type) {
            'A' => number_format((float) ($d['luasM2'] ?? 0), 0, ',', '.') . ' m² · ' . ($d['hakTanah'] ?? '-') . ' · Sert: ' . ($d['nomorSertifikat'] ?? '-'),
            'B' => ($d['merkType'] ?? '-') . ' · ' . ($d['bahan'] ?? '-') . ' · SN: ' . ($d['nomorPabrik'] ?? '-'),
            'C' => number_format((float) ($d['luasLantaiM2'] ?? 0), 0, ',', '.') . ' m² · ' . ($d['bertingkat'] ?? '-') . ' · ' . ($d['beton'] ?? '-'),
            'D' => ($d['konstruksi'] ?? '-') . ' · P: ' . ($d['panjangM'] ?? 0) . 'm · L: ' . ($d['lebarM'] ?? 0) . 'm',
            'E' => ($d['subKategoriE'] ?? '-') . ' · ' . ($d['judulPencipta'] ?? '-'),
            'F' => 'Progres ' . ($d['persentaseProgres'] ?? 0) . '% · ' . ($d['bangunanTipe'] ?? '-') . ' · ' . ($d['nomorDokumen'] ?? '-'),
            default => '-',
        };
    }
}