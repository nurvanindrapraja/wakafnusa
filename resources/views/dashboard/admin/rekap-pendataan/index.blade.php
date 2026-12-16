<x-dashboard-layout>
    @section('title', 'Rekap Pendataan Tanah Wakaf')
    @section('page-title', 'Rekap Pendataan Tanah Wakaf')

    @section('sidebar-nav')
        @include('dashboard.admin.partials.nav')
    @endsection

    @include('lwp.rekap-pendataan.partials._content', [
        'indexRoute' => 'admin.rekap-pendataan-wakaf.index',
        'exportRoute' => 'admin.rekap-pendataan-wakaf.export',
        'laporanBpnRoute' => 'admin.laporan-bpn.index',
        'pengajuanBpnRoute' => 'admin.pengajuan-bpn.index',
    ])
</x-dashboard-layout>
