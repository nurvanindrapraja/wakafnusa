<?php

namespace App\Http\Controllers\Lwp;

use App\Http\Controllers\Controller;
use App\Models\LwpPengurus;
use App\Models\Pcnu;
use App\Services\LwpPengurusExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengurusLwpController extends Controller
{
    /**
     * Check if current LWP user is Admin APP (9) or Admin PBNU (91).
     */
    private function checkPermission()
    {
        $user = Auth::guard('lwp')->user();
        if (!$user || !in_array((int) $user->LEVEL, [9, 91])) {
            abort(403, 'Akses Terbatas: Hanya Admin PBNU atau Admin APP yang dapat melihat daftar pengurus LWP.');
        }

        return $user;
    }

    /**
     * Display paginated listing of submitted LWP pengurus records.
     */
    public function index(Request $request)
    {
        $this->checkPermission();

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

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'html' => view('lwp.pengurus-lwp.partials._table', compact('items'))->render(),
            ]);
        }

        $pcnus = Pcnu::jawaTimur()->get();

        $stats = [
            'total_entries' => LwpPengurus::count(),
            'unique_pcnu' => LwpPengurus::whereNotNull('pcnu_id')->distinct('pcnu_id')->count('pcnu_id'),
            'total_pcnu_jatim' => $pcnus->count(),
            'this_month' => LwpPengurus::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
        ];

        return view('lwp.pengurus-lwp.index', compact('items', 'pcnus', 'search', 'pcnuId', 'stats'));
    }

    /**
     * Export LWP pengurus entries to Excel (.xlsx) or PDF (.pdf).
     */
    public function export(Request $request, LwpPengurusExportService $exportService)
    {
        $this->checkPermission();

        return $exportService->export($request);
    }

    /**
     * Preview uploaded SK PDF inline in browser.
     */
    public function viewSk($id)
    {
        $this->checkPermission();

        $item = LwpPengurus::findOrFail($id);

        if (!$item->file_sk_path || !Storage::disk('public')->exists($item->file_sk_path)) {
            abort(404, 'File SK kepengurusan tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($item->file_sk_path);
        $displayName = 'SK_' . Str::slug($item->nama_lwp_pcnu, '_') . '.pdf';

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $displayName . '"',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    /**
     * Download uploaded SK PDF as attachment.
     */
    public function downloadSk($id)
    {
        $this->checkPermission();

        $item = LwpPengurus::findOrFail($id);

        if (!$item->file_sk_path || !Storage::disk('public')->exists($item->file_sk_path)) {
            abort(404, 'File SK kepengurusan tidak ditemukan.');
        }

        $downloadName = 'SK_' . Str::slug($item->nama_lwp_pcnu, '_') . '_' . $item->id . '.pdf';

        return Storage::disk('public')->download($item->file_sk_path, $downloadName);
    }

    /**
     * Delete a submitted LWP pengurus entry and its uploaded PDF.
     */
    public function destroy(Request $request, $id)
    {
        $this->checkPermission();

        $item = LwpPengurus::findOrFail($id);

        if ($item->file_sk_path && Storage::disk('public')->exists($item->file_sk_path)) {
            Storage::disk('public')->delete($item->file_sk_path);
        }

        $label = $item->nama_lwp_pcnu;
        $item->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data pengurus ' . $label . ' berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Data pengurus ' . $label . ' berhasil dihapus.');
    }
}
