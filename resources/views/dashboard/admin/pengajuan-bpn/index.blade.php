<x-dashboard-layout>
    @section('title', 'Pengajuan Tanah Wakaf ke BPN')
    @section('page-title', 'Pengajuan Tanah Wakaf ke BPN')

    @section('sidebar-nav')
        @include('dashboard.admin.partials.nav')
    @endsection

    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 shadow-card border border-surface-100">
                <div class="text-xs font-bold uppercase tracking-wider text-surface-400">Total Bidang Terdata</div>
                <div class="text-2xl font-black text-surface-900 mt-1">{{ number_format($stats['total_entries'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-card border border-surface-100">
                <div class="text-xs font-bold uppercase tracking-wider text-surface-400">Total Luas Tanah</div>
                <div class="text-2xl font-black text-nu-green-700 mt-1">
                    {{ number_format($stats['total_luas'], 2, ',', '.') }} <span class="text-xs font-semibold text-surface-400">m²</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-card border border-surface-100">
                <div class="text-xs font-bold uppercase tracking-wider text-surface-400">Berkas Lengkap / Siap BPN</div>
                <div class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($stats['berkas_lengkap'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-card border border-surface-100">
                <div class="text-xs font-bold uppercase tracking-wider text-surface-400">Menunggu Verifikasi</div>
                <div class="text-2xl font-black text-amber-600 mt-1">{{ number_format($stats['menunggu'], 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-3xl shadow-card border border-surface-100 overflow-hidden">
            <div class="p-5 border-b border-surface-100 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-surface-900">Daftar Pendataan Tanah Wakaf yang Akan Diajukan ke BPN</h3>
                        <p class="text-xs text-surface-400">Cek kelengkapan dokumen persyaratan dan perbarui status verifikasi.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('admin.pengajuan-bpn.export', array_filter(['format' => 'excel', 'search' => $search, 'jenis_tanah' => $jenisTanah, 'provinsi_id' => $provinsiId, 'status' => $status])) }}"
                           class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all">
                            Download Excel
                        </a>
                        <a href="{{ route('admin.pengajuan-bpn.export', array_filter(['format' => 'pdf', 'search' => $search, 'jenis_tanah' => $jenisTanah, 'provinsi_id' => $provinsiId, 'status' => $status])) }}"
                           class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition-all">
                            Download PDF
                        </a>
                    </div>
                </div>

                <search class="block">
                    <form method="GET" action="{{ route('admin.pengajuan-bpn.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-3">
                            <label for="adm-search-pbpn" class="block text-[10px] font-bold uppercase tracking-wider text-surface-400 mb-1">Pencarian</label>
                            <input type="search" id="adm-search-pbpn" name="search" value="{{ $search }}" placeholder="Kode, pemohon, wakif, lokasi..." class="w-full px-3.5 py-2.5 rounded-xl border border-surface-200 text-xs focus:ring-2 focus:ring-nu-green-600">
                        </div>
                        <div class="md:col-span-3">
                            <label for="adm-jenis-pbpn" class="block text-[10px] font-bold uppercase tracking-wider text-surface-400 mb-1">Jenis Tanah</label>
                            <select id="adm-jenis-pbpn" name="jenis_tanah" class="w-full px-3.5 py-2.5 rounded-xl border border-surface-200 text-xs focus:ring-2 focus:ring-nu-green-600">
                                <option value="">Semua Jenis Tanah</option>
                                @foreach($jenisList as $k => $spec)
                                    <option value="{{ $k }}" {{ $jenisTanah === $k ? 'selected' : '' }}>{{ $spec['short_label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label for="adm-prov-pbpn" class="block text-[10px] font-bold uppercase tracking-wider text-surface-400 mb-1">Provinsi</label>
                            <select id="adm-prov-pbpn" name="provinsi_id" class="w-full px-3.5 py-2.5 rounded-xl border border-surface-200 text-xs focus:ring-2 focus:ring-nu-green-600">
                                <option value="">Semua Provinsi</option>
                                @foreach($provinces as $prov)
                                    <option value="{{ $prov->kode_lokasi }}" {{ (string) $provinsiId === (string) $prov->kode_lokasi ? 'selected' : '' }}>{{ $prov->nama_lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label for="adm-status-pbpn" class="block text-[10px] font-bold uppercase tracking-wider text-surface-400 mb-1">Status</label>
                            <select id="adm-status-pbpn" name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-surface-200 text-xs focus:ring-2 focus:ring-nu-green-600">
                                <option value="">Semua Status</option>
                                @foreach($statusList as $sKey => $sCfg)
                                    <option value="{{ $sKey }}" {{ $status === $sKey ? 'selected' : '' }}>{{ $sCfg['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2 flex gap-2">
                            <button type="submit" class="flex-1 px-4 py-2.5 bg-nu-green-600 text-white text-xs font-bold rounded-xl hover:bg-nu-green-700 transition-all">Filter</button>
                            <a href="{{ route('admin.pengajuan-bpn.index') }}" class="px-3.5 py-2.5 bg-surface-100 text-surface-600 text-xs font-bold rounded-xl hover:bg-surface-200 transition-all">Reset</a>
                        </div>
                    </form>
                </search>
            </div>

            @include('lwp.pengajuan-bpn.partials._table', ['items' => $items, 'routePrefix' => 'admin.pengajuan-bpn'])
        </div>
    </div>

    @include('lwp.pengajuan-bpn.partials._detail_dialog')
</x-dashboard-layout>
