<?php

namespace App\Http\Controllers\Lwp;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\PengajuanBpn;
use App\Services\PengajuanBpnExportService;
use App\Support\PengajuanBpnSpec;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PengajuanBpnController extends Controller
{
    private function checkPermission()
    {
        $user = Auth::guard('lwp')->user();
        if (!$user || !in_array((int) $user->LEVEL, [9, 91])) {
            abort(403, 'Akses Terbatas: Hanya Admin PBNU atau Admin APP yang dapat mengakses pendataan pengajuan BPN.');
        }

        return $user;
    }

    public function index(Request $request)
    {
        $this->checkPermission();

        $search = trim((string) $request->query('search', ''));
        $jenisTanah = trim((string) $request->query('jenis_tanah', ''));
        $provinsiId = trim((string) $request->query('provinsi_id', ''));
        $status = trim((string) $request->query('status', ''));

        $query = PengajuanBpn::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pengajuan', 'like', '%' . $search . '%')
                    ->orWhere('nama_pemohon', 'like', '%' . $search . '%')
                    ->orWhere('nama_wakif', 'like', '%' . $search . '%')
                    ->orWhere('nama_nazhir', 'like', '%' . $search . '%')
                    ->orWhere('kelurahan', 'like', '%' . $search . '%')
                    ->orWhere('kecamatan', 'like', '%' . $search . '%')
                    ->orWhere('kabupaten', 'like', '%' . $search . '%')
                    ->orWhere('provinsi', 'like', '%' . $search . '%')
                    ->orWhere('alamat', 'like', '%' . $search . '%')
                    ->orWhere('penggunaan', 'like', '%' . $search . '%');
            });
        }

        if ($jenisTanah !== '') {
            $query->where('jenis_tanah', $jenisTanah);
        }
        if ($provinsiId !== '') {
            $query->where('provinsi_id', $provinsiId);
        }
        if ($status !== '') {
            $query->where('status', $status);
        }

        $items = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'html' => view('lwp.pengajuan-bpn.partials._table', [
                    'items' => $items,
                    'routePrefix' => 'lwp.pengajuan-bpn',
                ])->render(),
            ]);
        }

        $provinces = Location::provinsi()->orderBy('nama_lokasi')->get();
        $jenisList = PengajuanBpnSpec::jenisTanah();
        $statusList = PengajuanBpnSpec::statuses();

        $stats = [
            'total_entries' => PengajuanBpn::count(),
            'total_luas' => (float) PengajuanBpn::sum('luas'),
            'berkas_lengkap' => PengajuanBpn::whereIn('status', [PengajuanBpnSpec::STATUS_BERKAS_LENGKAP, PengajuanBpnSpec::STATUS_SIAP_AJUKAN])->count(),
            'menunggu' => PengajuanBpn::where('status', PengajuanBpnSpec::STATUS_MENUNGGU)->count(),
        ];

        return view('lwp.pengajuan-bpn.index', compact(
            'items',
            'provinces',
            'jenisList',
            'statusList',
            'search',
            'jenisTanah',
            'provinsiId',
            'status',
            'stats'
        ));
    }

    public function show($id)
    {
        $this->checkPermission();

        $item = PengajuanBpn::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $this->formatDetailPayload($item, 'lwp.pengajuan-bpn'),
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $this->checkPermission();

        $item = PengajuanBpn::findOrFail($id);
        $allowed = array_keys(PengajuanBpnSpec::statuses());

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in($allowed)],
            'catatan_admin' => ['nullable', 'string', 'max:1500'],
        ]);

        $item->update([
            'status' => $validated['status'],
            'catatan_admin' => trim((string) ($validated['catatan_admin'] ?? '')) ?: null,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Status pengajuan ' . $item->kode_pengajuan . ' berhasil diperbarui.',
                'data' => [
                    'status' => $item->status,
                    'status_label' => $item->status_label,
                    'status_badge_class' => $item->status_badge_class,
                    'catatan_admin' => $item->catatan_admin,
                ],
            ]);
        }

        return back()->with('success', 'Status pengajuan ' . $item->kode_pengajuan . ' berhasil diperbarui.');
    }

    public function viewDokumen($id, string $docKey)
    {
        $this->checkPermission();

        return $this->serveDokumen($id, $docKey, false);
    }

    public function downloadDokumen($id, string $docKey)
    {
        $this->checkPermission();

        return $this->serveDokumen($id, $docKey, true);
    }

    public function export(Request $request, PengajuanBpnExportService $exportService)
    {
        $this->checkPermission();

        return $exportService->export($request);
    }

    public function destroy(Request $request, $id)
    {
        $this->checkPermission();

        $item = PengajuanBpn::findOrFail($id);
        $files = is_array($item->dokumen_files) ? $item->dokumen_files : [];
        foreach ($files as $meta) {
            if (!empty($meta['path']) && Storage::disk('public')->exists($meta['path'])) {
                Storage::disk('public')->delete($meta['path']);
            }
        }
        $folder = 'pengajuan-bpn/' . $item->kode_pengajuan;
        if (Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->deleteDirectory($folder);
        }

        $kode = $item->kode_pengajuan;
        $item->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data pengajuan ' . $kode . ' berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Data pengajuan ' . $kode . ' berhasil dihapus.');
    }

    /**
     * Format JSON payload detail pengajuan untuk modal admin.
     */
    public function formatDetailPayload(PengajuanBpn $item, string $routePrefix): array
    {
        $docs = array_map(function (array $doc) use ($item, $routePrefix) {
            return [
                'key' => $doc['key'],
                'label' => $doc['label'],
                'required' => $doc['required'],
                'uploaded' => $doc['uploaded'],
                'original_name' => $doc['file']['original_name'] ?? null,
                'is_pdf' => $doc['is_pdf'],
                'is_image' => $doc['is_image'],
                'view_url' => $doc['uploaded'] ? route($routePrefix . '.view-dokumen', [$item->id, $doc['key']]) : null,
                'download_url' => $doc['uploaded'] ? route($routePrefix . '.download-dokumen', [$item->id, $doc['key']]) : null,
            ];
        }, $item->document_checklist);

        return [
            'id' => $item->id,
            'kode_pengajuan' => $item->kode_pengajuan,
            'jenis_tanah_label' => $item->jenis_tanah_label,
            'wakaf_sebagian' => $item->wakaf_sebagian,
            'memuat_catatan_izin' => $item->memuat_catatan_izin,
            'nama_pemohon' => $item->nama_pemohon,
            'no_hp' => $item->no_hp,
            'nama_wakif' => $item->nama_wakif,
            'nama_nazhir' => $item->nama_nazhir ?: '-',
            'luas' => number_format((float) $item->luas, 2, ',', '.') . ' m²',
            'penggunaan' => $item->penggunaan,
            'letak_tanah' => $item->letak_tanah,
            'alamat' => $item->alamat,
            'catatan' => $item->catatan,
            'status' => $item->status,
            'status_label' => $item->status_label,
            'catatan_admin' => $item->catatan_admin,
            'uploaded_required' => $item->uploaded_required_docs_count,
            'total_required' => $item->required_docs_count,
            'completeness_percent' => $item->completeness_percent,
            'created_at' => $item->created_at ? $item->created_at->format('d M Y H:i') . ' WIB' : '-',
            'update_status_url' => route($routePrefix . '.update-status', $item->id),
            'documents' => $docs,
        ];
    }

    /**
     * Serve uploaded document inline or as attachment download.
     */
    public function serveDokumen($id, string $docKey, bool $download)
    {
        $item = PengajuanBpn::findOrFail($id);
        $files = is_array($item->dokumen_files) ? $item->dokumen_files : [];
        $meta = $files[$docKey] ?? null;

        if (!$meta || empty($meta['path']) || !Storage::disk('public')->exists($meta['path'])) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        $ext = pathinfo($meta['path'], PATHINFO_EXTENSION) ?: 'bin';
        $safeFilename = Str::slug($item->kode_pengajuan . '_' . $docKey, '_') . '.' . $ext;

        if ($download) {
            return Storage::disk('public')->download($meta['path'], $safeFilename);
        }

        $fullPath = Storage::disk('public')->path($meta['path']);
        $mime = $meta['mime'] ?? (mime_content_type($fullPath) ?: 'application/octet-stream');

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $safeFilename . '"',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }
}
