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
        'file_bukti_path',
        'file_bukti_original_name',
        'file_bukti_mime',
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

    public function getHasBuktiAttribute(): bool
    {
        return !empty($this->file_bukti_path);
    }

    public function getIsBuktiPdfAttribute(): bool
    {
        if (!$this->has_bukti) {
            return false;
        }
        if ($this->file_bukti_mime && str_contains(strtolower($this->file_bukti_mime), 'pdf')) {
            return true;
        }
        return str_ends_with(strtolower((string) $this->file_bukti_path), '.pdf');
    }

    public function getIsBuktiImageAttribute(): bool
    {
        if (!$this->has_bukti) {
            return false;
        }
        if ($this->file_bukti_mime && str_starts_with(strtolower($this->file_bukti_mime), 'image/')) {
            return true;
        }
        return (bool) preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', (string) $this->file_bukti_path);
    }
}
