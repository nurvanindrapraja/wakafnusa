@extends('layouts.lwp')

@section('title', 'Laporan Rekap Pendataan Tanah Wakaf')
@section('page_title', 'Rekap Pendataan Tanah Wakaf')
@section('page_subtitle', 'Rekapitulasi tanah sudah bersertipikat wakaf NU, sedang diajukan ke BPN, dan akan diajukan ke BPN.')

@section('content')
    @include('lwp.rekap-pendataan.partials._content', [
        'indexRoute' => 'lwp.rekap-pendataan-wakaf.index',
        'exportRoute' => 'lwp.rekap-pendataan-wakaf.export',
        'laporanBpnRoute' => 'lwp.laporan-bpn.index',
        'pengajuanBpnRoute' => 'lwp.pengajuan-bpn.index',
    ])
@endsection
