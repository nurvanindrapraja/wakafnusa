<?php

namespace App\Http\Controllers\Lwp;

use App\Http\Controllers\Controller;
use App\Models\LaporanBpn;
use App\Models\Location;
use App\Services\LaporanBpnExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanBpnController extends Controller
{
    /**
     * Check if current LWP user is Admin APP (9) or Admin PBNU (91).
     */
    private function checkPermission()
    {
        $user = Auth::guard('lwp')->user();
        if (!$user || !in_array((int) $user->LEVEL, [9, 91])) {
            abort(403, 'Akses Terbatas: Hanya Admin PBNU atau Admin APP yang dapat mengakses laporan berkas BPN.');
        }

        return $user;
    }

    /**
     * Display paginated listing of BPN pending certificate reports.
     */
    public function index(Request $request)
    {
        $this->checkPermission();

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

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'html' => view('lwp.laporan-bpn.partials._table', compact('items'))->render(),
            ]);
        }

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

        return view('lwp.laporan-bpn.index', compact(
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
        $this->checkPermission();

        return $exportService->export($request);
    }

    /**
     * Delete a BPN report entry.
     */
    public function destroy(Request $request, $id)
    {
        $this->checkPermission();

        $item = LaporanBpn::findOrFail($id);
        $label = $item->nama_pemohon;
        $item->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan berkas BPN atas nama ' . $label . ' berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Laporan berkas BPN atas nama ' . $label . ' berhasil dihapus.');
    }
}
