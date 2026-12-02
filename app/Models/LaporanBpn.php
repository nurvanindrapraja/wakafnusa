<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanBpn extends Model
{
    use HasFactory;

    protected $table = 'lwp_laporan_bpn';

    protected $fillable = [
        'no_berkas',
        'tgl_terima_kantah',
        'nama_pemohon',
        'provinsi_id',
        'provinsi',
        'kabupaten_id',
        'kabupaten',
        'kecamatan_id',
        'kecamatan',
        'kelurahan_id',
        'kelurahan',
        'luas',
        'penggunaan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_terima_kantah' => 'date',
            'luas' => 'decimal:2',
        ];
    }

    /**
     * Human-readable land location string (Ds/Kel, Kec, Kab/Kota, Prov).
     */
    public function getLetakTanahAttribute(): string
    {
        return trim(implode(', ', array_filter([
            $this->kelurahan ? 'Ds./Kel. ' . $this->kelurahan : null,
            $this->kecamatan ? 'Kec. ' . $this->kecamatan : null,
            $this->kabupaten,
            $this->provinsi,
        ])));
    }

    /**
     * Display label for No. Berkas or Tanggal Terima Kantah.
     */
    public function getNoBerkasLabelAttribute(): string
    {
        if (!empty($this->no_berkas)) {
            return $this->no_berkas;
        }

        if ($this->tgl_terima_kantah) {
            return 'Belum ada (Tgl Terima Kantah: ' . $this->tgl_terima_kantah->format('d/m/Y') . ')';
        }

        return '-';
    }
}
