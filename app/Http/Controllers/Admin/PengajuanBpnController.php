<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Lwp\PengajuanBpnController as LwpPengajuanBpnController;
use App\Models\Location;
use App\Models\PengajuanBpn;
use App\Services\PengajuanBpnExportService;
use App\Support\PengajuanBpnSpec;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengajuanBpnController extends Controller
{
    public function index(Request $request)
    {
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
        $provinces = Location::provinsi()->orderBy('nama_lokasi')->get();
        $jenisList = PengajuanBpnSpec::jenisTanah();
        $statusList = PengajuanBpnSpec::statuses();

        $stats = [
            'total_entries' => PengajuanBpn::count(),
            'total_luas' => (float) PengajuanBpn::sum('luas'),
            'berkas_lengkap' => PengajuanBpn::whereIn('status', [PengajuanBpnSpec::STATUS_BERKAS_LENGKAP, PengajuanBpnSpec::STATUS_SIAP_AJUKAN])->count(),
            'menunggu' => PengajuanBpn::where('status', PengajuanBpnSpec::STATUS_MENUNGGU)->count(),
        ];

        return view('dashboard.admin.pengajuan-bpn.index', compact(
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

    public function show(PengajuanBpn $pengajuanBpn)
    {
        return response()->json([
            'success' => true,
            'data' => app(LwpPengajuanBpnController::class)->formatDetailPayload($pengajuanBpn, 'admin.pengajuan-bpn'),
        ]);
    }

    public function updateStatus(Request $request, PengajuanBpn $pengajuanBpn)
    {
        $allowed = array_keys(PengajuanBpnSpec::statuses());

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in($allowed)],
            'catatan_admin' => ['nullable', 'string', 'max:1500'],
        ]);

        $pengajuanBpn->update([
            'status' => $validated['status'],
            'catatan_admin' => trim((string) ($validated['catatan_admin'] ?? '')) ?: null,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Status pengajuan ' . $pengajuanBpn->kode_pengajuan . ' berhasil diperbarui.',
                'data' => [
                    'status' => $pengajuanBpn->status,
                    'status_label' => $pengajuanBpn->status_label,
                    'status_badge_class' => $pengajuanBpn->status_badge_class,
                    'catatan_admin' => $pengajuanBpn->catatan_admin,
                ],
            ]);
        }

        return back()->with('success', 'Status pengajuan ' . $pengajuanBpn->kode_pengajuan . ' berhasil diperbarui.');
    }

    public function viewDokumen(PengajuanBpn $pengajuanBpn, string $docKey)
    {
        return app(LwpPengajuanBpnController::class)->serveDokumen($pengajuanBpn->id, $docKey, false);
    }

    public function downloadDokumen(PengajuanBpn $pengajuanBpn, string $docKey)
    {
        return app(LwpPengajuanBpnController::class)->serveDokumen($pengajuanBpn->id, $docKey, true);
    }

    public function export(Request $request, PengajuanBpnExportService $exportService)
    {
        return $exportService->export($request);
    }

    public function destroy(PengajuanBpn $pengajuanBpn)
    {
        $files = is_array($pengajuanBpn->dokumen_files) ? $pengajuanBpn->dokumen_files : [];
        foreach ($files as $meta) {
            if (!empty($meta['path']) && Storage::disk('public')->exists($meta['path'])) {
                Storage::disk('public')->delete($meta['path']);
            }
        }
        $folder = 'pengajuan-bpn/' . $pengajuanBpn->kode_pengajuan;
        if (Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->deleteDirectory($folder);
        }

        $kode = $pengajuanBpn->kode_pengajuan;
        $pengajuanBpn->delete();

        return back()->with('success', 'Data pengajuan ' . $kode . ' berhasil dihapus.');
    }
}
