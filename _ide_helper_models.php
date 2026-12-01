<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $kib_type
 * @property string $kategori_aset
 * @property string $kode_barang
 * @property string $nomor_register
 * @property string $nama_barang
 * @property string $kode_rekening_belanja
 * @property int $tahun_perolehan
 * @property int $masa_aus
 * @property string $asal_usul
 * @property int $jumlah
 * @property string $satuan
 * @property int $harga_satuan
 * @property int $total_harga
 * @property string $nomor_spl
 * @property \Illuminate\Support\Carbon $tanggal_spl
 * @property string $kondisi
 * @property string|null $lokasi
 * @property array<array-key, mixed>|null $details
 * @property string|null $keterangan
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory filterStrictKib(string $kibTab)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory globalSearch(?string $q)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereAsalUsul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereHargaSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereKategoriAset($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereKibType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereKodeBarang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereKodeRekeningBelanja($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereKondisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereLokasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereMasaAus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereNamaBarang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereNomorRegister($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereNomorSpl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereTahunPerolehan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereTanggalSpl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereTotalHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereUpdatedAt($value)
 */
	class Inventory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $inventory_id
 * @property int $inventory_unit_id
 * @property string $nama_peminjam
 * @property string|null $jabatan_peminjam
 * @property string|null $keperluan
 * @property \Illuminate\Support\Carbon $tanggal_pinjam
 * @property \Illuminate\Support\Carbon|null $tanggal_kembali
 * @property string $kondisi_sebelum
 * @property string|null $kondisi_sesudah
 * @property string $status
 * @property string|null $catatan
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Inventory $inventory
 * @property-read \App\Models\InventoryUnit $unit
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereInventoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereInventoryUnitId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereJabatanPeminjam($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereKeperluan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereKondisiSebelum($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereKondisiSesudah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereNamaPeminjam($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereTanggalKembali($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereTanggalPinjam($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryLoan whereUpdatedAt($value)
 */
	class InventoryLoan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $inventory_id
 * @property int $unit_number
 * @property string $kode_unit
 * @property string $kondisi
 * @property string $status_pinjam
 * @property string|null $catatan_unit
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\InventoryLoan|null $activeLoan
 * @property-read \App\Models\Inventory $inventory
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InventoryLoan> $loans
 * @property-read int|null $loans_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit whereCatatanUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit whereInventoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit whereKodeUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit whereKondisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit whereStatusPinjam($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit whereUnitNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InventoryUnit whereUpdatedAt($value)
 */
	class InventoryUnit extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama_sekolah
 * @property string $npsn
 * @property string $kode_lokasi
 * @property string $alamat_sekolah
 * @property string $kelurahan
 * @property string $kecamatan
 * @property string $kota
 * @property string $provinsi
 * @property string $kepala_sekolah_nama
 * @property string $kepala_sekolah_nip
 * @property string $pengurus_barang_nama
 * @property string $pengurus_barang_nip
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereAlamatSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereKecamatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereKelurahan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereKepalaSekolahNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereKepalaSekolahNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereKodeLokasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereKota($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereNamaSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereNpsn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting wherePengurusBarangNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting wherePengurusBarangNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereProvinsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolSetting whereUpdatedAt($value)
 */
	class SchoolSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $nip
 * @property string|null $jabatan
 * @property bool $is_active
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereJabatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

