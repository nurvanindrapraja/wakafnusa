<?php

namespace App\Http\Controllers\Lwp;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicSite\LaporanBpnController as PublicLaporanBpnController;
use App\Models\LaporanBpn;
use App\Models\Location;
use App\Models\Usage;
use App\Services\LaporanBpnExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
     * Check if current LWP user is allowed to submit BPN reports (MWC [2], PC [3], PWNU [31], Admin [9, 91]).
     */
    private function checkSubmitPermission()
    {
        $user = Auth::guard('lwp')->user();
        if (!$user || !in_array((int) $user->LEVEL, [2, 3, 31, 9, 91])) {
            abort(403, 'Akses Terbatas: Akun Anda tidak memiliki izin untuk mengakses form laporan berkas BPN.');
        }

        return $user;
    }

    /**
     * Show BPN pending certificate reporting form for logged-in PC (LEVEL 3) / MWC (LEVEL 2) users,
     * pre-selecting the cascading location dropdowns based on the user's PC/MWC location (still editable).
     */
    public function create()
    {
        $user = $this->checkSubmitPermission();
        $level = (int) $user->LEVEL;
        $kodeLokasi = trim((string) ($user->KODE_LOKASI ?? ''));

        // Fallback to wk_cabang.KODE_CABANG if KODE_LOKASI is empty and ID_CABANG is set
        if ($kodeLokasi === '' && !empty($user->ID_CABANG)) {
            try {
                $conn = app()->environment('testing') ? config('database.default') : 'mysql_no_prefix';
                if (Schema::connection($conn)->hasTable('wk_cabang')) {
                    $kodeCabang = DB::connection($conn)
                        ->table('wk_cabang')
                        ->where('ID_CABANG', $user->ID_CABANG)
                        ->value('KODE_CABANG');
                    if ($kodeCabang) {
                        $kodeLokasi = trim((string) $kodeCabang);
                    }
                }
            } catch (\Throwable $e) {
                // Ignore if wk_cabang is unavailable
            }
        }

        $defaultProvinsi = strlen($kodeLokasi) >= 2 ? substr($kodeLokasi, 0, 2) : '35';
        $defaultKabupaten = strlen($kodeLokasi) >= 5 ? substr($kodeLokasi, 0, 5) : '';
        $defaultKecamatan = ($level === 2 && strlen($kodeLokasi) >= 8) ? substr($kodeLokasi, 0, 8) : '';

        // Validate that preselected codes actually exist in wk_lokasi
        if ($defaultProvinsi && !Location::where('kode_lokasi', $defaultProvinsi)->exists()) {
            $defaultProvinsi = Location::where('kode_lokasi', '35')->exists() ? '35' : '';
            $defaultKabupaten = '';
            $defaultKecamatan = '';
        }
        if ($defaultKabupaten && !Location::where('kode_lokasi', $defaultKabupaten)->exists()) {
            $defaultKabupaten = '';
            $defaultKecamatan = '';
        }
        if ($defaultKecamatan && !Location::where('kode_lokasi', $defaultKecamatan)->exists()) {
            $defaultKecamatan = '';
        }

        $provinces = Location::provinsi()->orderBy('nama_lokasi')->get();
        $kabupatens = $defaultProvinsi ? Location::kabupaten($defaultProvinsi)->orderBy('nama_lokasi')->get() : collect();
        $kecamatans = $defaultKabupaten ? Location::kecamatan($defaultKabupaten)->orderBy('nama_lokasi')->get() : collect();
        $kelurahans = $defaultKecamatan ? Location::kelurahan($defaultKecamatan)->orderBy('nama_lokasi')->get() : collect();

        $usages = Usage::active()->orderBy('KODE_PENG')->get();

        // Friendly label for the auto-selected location banner
        $autoLocationParts = [];
        if ($defaultKecamatan) {
            $kecName = $kecamatans->firstWhere('kode_lokasi', $defaultKecamatan)?->nama_lokasi;
            if ($kecName) $autoLocationParts[] = 'Kec. ' . $kecName;
        }
        if ($defaultKabupaten) {
            $kabName = $kabupatens->firstWhere('kode_lokasi', $defaultKabupaten)?->nama_lokasi;
            if ($kabName) $autoLocationParts[] = $kabName;
        }
        if ($defaultProvinsi) {
            $provName = $provinces->firstWhere('kode_lokasi', $defaultProvinsi)?->nama_lokasi;
            if ($provName) $autoLocationParts[] = $provName;
        }
        $autoLocationLabel = implode(', ', $autoLocationParts);

        return view('lwp.laporan-bpn.create', compact(
            'user',
            'provinces',
            'kabupatens',
            'kecamatans',
            'kelurahans',
            'defaultProvinsi',
            'defaultKabupaten',
            'defaultKecamatan',
            'autoLocationLabel',
            'usages'
        ));
    }

    /**
     * Store a BPN report submitted from the authenticated LWP portal (PC/MWC).
     */
    public function store(Request $request)
    {
        $this->checkSubmitPermission();

        return app(PublicLaporanBpnController::class)->store($request);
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
     * Preview uploaded bukti pendaftaran file (image or PDF) inline.
     */
    public function viewBukti($id)
    {
        $this->checkPermission();

        $item = LaporanBpn::findOrFail($id);

        if (!$item->file_bukti_path || !Storage::disk('public')->exists($item->file_bukti_path)) {
            abort(404, 'File bukti pendaftaran tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($item->file_bukti_path);
        $mime = $item->file_bukti_mime ?: (mime_content_type($fullPath) ?: 'application/octet-stream');
        $ext = pathinfo($item->file_bukti_path, PATHINFO_EXTENSION) ?: 'bin';
        $displayName = 'Bukti_BPN_' . Str::slug($item->nama_pemohon, '_') . '.' . $ext;

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $displayName . '"',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    /**
     * Download uploaded bukti pendaftaran file as attachment.
     */
    public function downloadBukti($id)
    {
        $this->checkPermission();

        $item = LaporanBpn::findOrFail($id);

        if (!$item->file_bukti_path || !Storage::disk('public')->exists($item->file_bukti_path)) {
            abort(404, 'File bukti pendaftaran tidak ditemukan.');
        }

        $ext = pathinfo($item->file_bukti_path, PATHINFO_EXTENSION) ?: 'bin';
        $downloadName = 'Bukti_BPN_' . Str::slug($item->nama_pemohon, '_') . '_' . $item->id . '.' . $ext;

        return Storage::disk('public')->download($item->file_bukti_path, $downloadName);
    }

    /**
     * Delete a BPN report entry.
     */
    public function destroy(Request $request, $id)
    {
        $this->checkPermission();

        $item = LaporanBpn::findOrFail($id);
        if ($item->file_bukti_path && Storage::disk('public')->exists($item->file_bukti_path)) {
            Storage::disk('public')->delete($item->file_bukti_path);
        }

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
