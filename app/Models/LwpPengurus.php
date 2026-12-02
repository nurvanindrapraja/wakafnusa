<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LwpPengurus extends Model
{
    use HasFactory;

    protected $table = 'lwp_pengurus';

    protected $fillable = [
        'pcnu_id',
        'kode_pcnu',
        'nama_pcnu',
        'nama_ketua',
        'nama_sekretaris',
        'hp_ketua',
        'hp_sekretaris',
        'file_sk_path',
        'file_sk_original_name',
    ];

    /**
     * Display label prefixed with "LWP " if not already prefixed.
     */
    public function getNamaLwpPcnuAttribute(): string
    {
        $nama = trim((string) $this->nama_pcnu);
        if (stripos($nama, 'LWP ') === 0) {
            return $nama;
        }
        return 'LWP ' . $nama;
    }
}
