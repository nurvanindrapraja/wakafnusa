<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LwpPengurus;
use App\Models\Pcnu;
use App\Services\LwpPengurusExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LwpPengurusController extends Controller
{
    /**
     * Display paginated listing of LWP pengurus entries in the main Admin Dashboard.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $pcnuId = $request->query('pcnu_id');

        $query = LwpPengurus::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pcnu', 'like', '%' . $search . '%')
                    ->orWhere('kode_pcnu', 'like', '%' . $search . '%')
                    ->orWhere('nama_ketua', 'like', '%' . $search . '%')
                    ->orWhere('nama_sekretaris', 'like', '%' . $search . '%')
                    ->orWhere('hp_ketua', 'like', '%' . $search . '%')
                    ->orWhere('hp_sekretaris', 'like', '%' . $search . '%');
            });
        }

        if (!empty($pcnuId)) {
            $query->where('pcnu_id', $pcnuId);
        }

        $items = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $pcnus = Pcnu::jawaTimur()->get();

        $stats = [
            'total_entries' => LwpPengurus::count(),
            'unique_pcnu' => LwpPengurus::whereNotNull('pcnu_id')->distinct('pcnu_id')->count('pcnu_id'),
            'total_pcnu_jatim' => $pcnus->count(),
        ];

        return view('dashboard.admin.pengurus-lwp.index', compact('items', 'pcnus', 'search', 'pcnuId', 'stats'));
    }

    /**
     * Export LWP pengurus entries to Excel (.xlsx) or PDF (.pdf).
     */
    public function export(Request $request, LwpPengurusExportService $exportService)
    {
        return $exportService->export($request);
    }

    /**
     * Preview SK PDF inline.
     */
    public function viewSk(LwpPengurus $pengurusLwp)
    {
        if (!$pengurusLwp->file_sk_path || !Storage::disk('public')->exists($pengurusLwp->file_sk_path)) {
            abort(404, 'File SK kepengurusan tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($pengurusLwp->file_sk_path);
        $displayName = 'SK_' . Str::slug($pengurusLwp->nama_lwp_pcnu, '_') . '.pdf';

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $displayName . '"',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    /**
     * Download SK PDF.
     */
    public function downloadSk(LwpPengurus $pengurusLwp)
    {
        if (!$pengurusLwp->file_sk_path || !Storage::disk('public')->exists($pengurusLwp->file_sk_path)) {
            abort(404, 'File SK kepengurusan tidak ditemukan.');
        }

        $downloadName = 'SK_' . Str::slug($pengurusLwp->nama_lwp_pcnu, '_') . '_' . $pengurusLwp->id . '.pdf';

        return Storage::disk('public')->download($pengurusLwp->file_sk_path, $downloadName);
    }

    /**
     * Delete an LWP pengurus entry and its SK PDF.
     */
    public function destroy(LwpPengurus $pengurusLwp)
    {
        if ($pengurusLwp->file_sk_path && Storage::disk('public')->exists($pengurusLwp->file_sk_path)) {
            Storage::disk('public')->delete($pengurusLwp->file_sk_path);
        }

        $label = $pengurusLwp->nama_lwp_pcnu;
        $pengurusLwp->delete();

        return redirect()->route('admin.pengurus-lwp.index')
            ->with('success', 'Data pengurus ' . $label . ' berhasil dihapus.');
    }
}
