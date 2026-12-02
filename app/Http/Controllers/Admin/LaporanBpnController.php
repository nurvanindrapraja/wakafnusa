<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanBpn;
use App\Models\Location;
use App\Services\LaporanBpnExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LaporanBpnController extends Controller
{
    /**
     * Display paginated listing of BPN pending certificate reports in the main Admin Dashboard.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $kabupatenId = trim((string) $request->query('kabupaten_id', ''));
        $penggunaan = trim((string) $request->query('penggunaan', ''));

        $query = LaporanBpn::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('no_berkas', 'like', '%' . $search . '%')
                    ->orWhere('nama_pemohon', 'like', '%' . $search . '%')
                    ->orWhere('kelurahan', 'like', '%' . $search . '%')
                    ->orWhere('kecamatan', 'like', '%' . $search . '%')
                    ->orWhere('kabupaten', 'like', '%' . $search . '%')
                    ->orWhere('provinsi', 'like', '%' . $search . '%')
                    ->orWhere('penggunaan', 'like', '%' . $search . '%');
            });
        }

        if ($kabupatenId !== '') {
            $query->where('kabupaten_id', $kabupatenId);
        }

        if ($penggunaan !== '') {
            $query->where('penggunaan', $penggunaan);
        }

        $items = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $kabupatens = Location::kabupaten('35')
            ->orderBy('nama_lokasi')
            ->get();

        $penggunaanList = LaporanBpn::query()
            ->select('penggunaan')
            ->distinct()
            ->orderBy('penggunaan')
            ->pluck('penggunaan');

        $stats = [
            'total_entries' => LaporanBpn::count(),
            'total_luas' => (float) LaporanBpn::sum('luas'),
            'unique_kabupaten' => LaporanBpn::distinct('kabupaten_id')->count('kabupaten_id'),
        ];

        return view('dashboard.admin.laporan-bpn.index', compact(
            'items',
            'kabupatens',
            'penggunaanList',
            'search',
            'kabupatenId',
            'penggunaan',
            'stats'
        ));
    }

    /**
     * Export filtered reports to Excel (.xlsx) or PDF (.pdf).
     */
    public function export(Request $request, LaporanBpnExportService $exportService)
    {
        return $exportService->export($request);
    }

    /**
     * Preview uploaded bukti pendaftaran file (image or PDF) inline.
     */
    public function viewBukti(LaporanBpn $laporanBpn)
    {
        if (!$laporanBpn->file_bukti_path || !Storage::disk('public')->exists($laporanBpn->file_bukti_path)) {
            abort(404, 'File bukti pendaftaran tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($laporanBpn->file_bukti_path);
        $mime = $laporanBpn->file_bukti_mime ?: (mime_content_type($fullPath) ?: 'application/octet-stream');
        $ext = pathinfo($laporanBpn->file_bukti_path, PATHINFO_EXTENSION) ?: 'bin';
        $displayName = 'Bukti_BPN_' . Str::slug($laporanBpn->nama_pemohon, '_') . '.' . $ext;

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $displayName . '"',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    /**
     * Download uploaded bukti pendaftaran file.
     */
    public function downloadBukti(LaporanBpn $laporanBpn)
    {
        if (!$laporanBpn->file_bukti_path || !Storage::disk('public')->exists($laporanBpn->file_bukti_path)) {
            abort(404, 'File bukti pendaftaran tidak ditemukan.');
        }

        $ext = pathinfo($laporanBpn->file_bukti_path, PATHINFO_EXTENSION) ?: 'bin';
        $downloadName = 'Bukti_BPN_' . Str::slug($laporanBpn->nama_pemohon, '_') . '_' . $laporanBpn->id . '.' . $ext;

        return Storage::disk('public')->download($laporanBpn->file_bukti_path, $downloadName);
    }

    /**
     * Delete a BPN report entry.
     */
    public function destroy(LaporanBpn $laporanBpn)
    {
        if ($laporanBpn->file_bukti_path && Storage::disk('public')->exists($laporanBpn->file_bukti_path)) {
            Storage::disk('public')->delete($laporanBpn->file_bukti_path);
        }

        $label = $laporanBpn->nama_pemohon;
        $laporanBpn->delete();

        return redirect()->route('admin.laporan-bpn.index')
            ->with('success', 'Laporan berkas BPN atas nama ' . $label . ' berhasil dihapus.');
    }
}
