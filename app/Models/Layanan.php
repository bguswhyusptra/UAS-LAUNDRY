<?php
// app/Models/Layanan.php
// SOAL 02: Model dengan SoftDeletes

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // SOAL 01: soft delete

class Layanan extends Model
{
    use SoftDeletes;

    protected $table = 'layanans';

    protected $fillable = [
        'nama_layanan',
        'kategori',
        'harga_per_kg',
        'harga_satuan',
        'satuan',
        'estimasi_hari',
        'keterangan',
        'tersedia',
    ];

    protected $casts = [
        'harga_per_kg'  => 'float',
        'harga_satuan'  => 'float',
        'tersedia'      => 'boolean',
        'deleted_at'    => 'datetime',
    ];

    // Helper: ambil harga efektif
    public function getHargaEfektifAttribute(): float
    {
        return $this->harga_per_kg ?? $this->harga_satuan ?? 0;
    }

    // Scope: hanya layanan tersedia
    public function scopeTersedia($query)
    {
        return $query->where('tersedia', true);
    }

    // Label kategori
    public function getLabelKategoriAttribute(): string
    {
        return match($this->kategori) {
            'cuci'         => 'Cuci',
            'cuci_setrika' => 'Cuci + Setrika',
            'setrika'      => 'Setrika',
            'dry_clean'    => 'Dry Clean',
            default        => ucfirst($this->kategori),
        };
    }
}
