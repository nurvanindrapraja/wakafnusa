<?php

namespace App\Http\Controllers\Lwp;

use App\Http\Controllers\Controller;
use App\Services\RekapPendataanWakafService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekapPendataanWakafController extends Controller
{
    private function checkPermission()
    {
        $user = Auth::guard('lwp')->user();
        if (!$user || !in_array((int) $user->LEVEL, [9, 91])) {
            abort(403, 'Akses Terbatas: Hanya Admin PBNU atau Admin APP yang dapat mengakses laporan rekap pendataan wakaf.');
        }

        return $user;
    }

    public function index(Request $request, RekapPendataanWakafService $rekapService)
    {
        $this->checkPermission();

        $rekap = $rekapService->buildRekap($request);

        return view('lwp.rekap-pendataan.index', $rekap);
    }

    public function export(Request $request, RekapPendataanWakafService $rekapService)
    {
        $this->checkPermission();

        return $rekapService->export($request);
    }
}
