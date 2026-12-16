<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RekapPendataanWakafService;
use Illuminate\Http\Request;

class RekapPendataanWakafController extends Controller
{
    public function index(Request $request, RekapPendataanWakafService $rekapService)
    {
        $rekap = $rekapService->buildRekap($request);

        return view('dashboard.admin.rekap-pendataan.index', $rekap);
    }

    public function export(Request $request, RekapPendataanWakafService $rekapService)
    {
        return $rekapService->export($request);
    }
}
