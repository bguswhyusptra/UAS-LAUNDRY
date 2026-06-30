<?php
// app/Models/Pelanggan.php
// SOAL 02: Model dengan SoftDeletes

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pelanggan extends Model
{
    use SoftDeletes;

    protected $table = 'pelanggans';

    protected $fillable = [
        'nama',
        'nomor_hp',
        'email',
        'alamat',
        'jenis_kelamin',
        'tanggal_bergabung',
    ];

    protected $casts = [
        'tanggal_bergabung' => 'date',
        'deleted_at'        => 'datetime',
    ];

    // Accessor: inisial nama untuk avatar
    public function getInisialAttribute(): string
    {
        $words = explode(' ', $this->nama);
        $inisial = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $inisial .= strtoupper($w[0] ?? '');
        }
        return $inisial;
    }

    // Scope: cari berdasarkan nama atau HP
    public function scopeCari($query, string $keyword)
    {
        return $query->where('nama', 'like', "%{$keyword}%")
                     ->orWhere('nomor_hp', 'like', "%{$keyword}%");
    }
}
