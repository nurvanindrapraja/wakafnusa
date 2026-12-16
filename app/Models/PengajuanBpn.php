<?php

namespace App\Models;

use App\Support\PengajuanBpnSpec;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanBpn extends Model
{
    use HasFactory;

    protected $table = 'lwp_pengajuan_bpn';

    protected $fillable = [
        'kode_pengajuan',
        'jenis_tanah',
        'wakaf_sebagian',
        'memuat_catatan_izin',
        'nama_pemohon',
        'no_hp',
        'nama_wakif',
        'nama_nazhir',
        'luas',
        'penggunaan',
        'provinsi_id',
        'provinsi',
        'kabupaten_id',
        'kabupaten',
        'kecamatan_id',
        'kecamatan',
        'kelurahan_id',
        'kelurahan',
        'alamat',
        'dokumen_files',
        'catatan',
        'status',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'wakaf_sebagian' => 'boolean',
            'memuat_catatan_izin' => 'boolean',
            'luas' => 'decimal:2',
            'dokumen_files' => 'array',
        ];
    }

    public function getJenisTanahLabelAttribute(): string
    {
        $all = PengajuanBpnSpec::jenisTanah();
        return $all[$this->jenis_tanah]['label'] ?? $this->jenis_tanah;
    }

    public function getJenisTanahShortLabelAttribute(): string
    {
        $all = PengajuanBpnSpec::jenisTanah();
        return $all[$this->jenis_tanah]['short_label'] ?? $this->jenis_tanah;
    }

    public function getStatusLabelAttribute(): string
    {
        $statuses = PengajuanBpnSpec::statuses();
        return $statuses[$this->status]['label'] ?? $this->status;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        $statuses = PengajuanBpnSpec::statuses();
        return $statuses[$this->status]['badge_class'] ?? 'bg-slate-100 text-slate-700 border-slate-200';
    }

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
     * Daftar dokumen yang dipersyaratkan untuk jenis tanah ini beserta status upload-nya.
     */
    public function getDocumentChecklistAttribute(): array
    {
        $specs = PengajuanBpnSpec::documentsForJenis(
            (string) $this->jenis_tanah,
            (bool) $this->memuat_catatan_izin
        );
        $files = is_array($this->dokumen_files) ? $this->dokumen_files : [];

        return array_map(function (array $spec) use ($files) {
            $fileMeta = $files[$spec['key']] ?? null;
            $hasFile = is_array($fileMeta) && !empty($fileMeta['path']);
            $mime = $hasFile ? strtolower((string) ($fileMeta['mime'] ?? '')) : '';
            $path = $hasFile ? strtolower((string) ($fileMeta['path'] ?? '')) : '';

            return array_merge($spec, [
                'uploaded' => $hasFile,
                'file' => $fileMeta,
                'is_pdf' => $hasFile && (str_contains($mime, 'pdf') || str_ends_with($path, '.pdf')),
                'is_image' => $hasFile && (str_starts_with($mime, 'image/') || (bool) preg_match('/\.(jpg|jpeg|png|webp|gif)$/', $path)),
            ]);
        }, $specs);
    }

    public function getRequiredDocsCountAttribute(): int
    {
        return count(array_filter($this->document_checklist, fn (array $d) => $d['required']));
    }

    public function getUploadedRequiredDocsCountAttribute(): int
    {
        return count(array_filter($this->document_checklist, fn (array $d) => $d['required'] && $d['uploaded']));
    }

    public function getUploadedTotalDocsCountAttribute(): int
    {
        return count(array_filter($this->document_checklist, fn (array $d) => $d['uploaded']));
    }

    public function getCompletenessPercentAttribute(): int
    {
        $req = $this->required_docs_count;
        if ($req <= 0) {
            return 100;
        }
        return (int) round(($this->uploaded_required_docs_count / $req) * 100);
    }
}
