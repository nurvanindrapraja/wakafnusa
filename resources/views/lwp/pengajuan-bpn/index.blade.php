@extends('layouts.lwp')

@section('title', 'Pendataan Tanah Wakaf Akan Diajukan ke BPN')
@section('page_title', 'Pengajuan Tanah Wakaf ke BPN')
@section('page_subtitle', 'Daftar hasil pendataan bidang tanah wakaf yang akan diajukan ke BPN beserta kelengkapan dokumen persyaratannya.')

@section('content')
<div class="space-y-8">
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold" role="status">
            {{ session('success') }}
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Total Bidang Terdata</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block">{{ number_format($stats['total_entries'], 0, ',', '.') }}</span>
        </div>
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Total Luas Tanah</span>
            <span class="text-2xl font-black text-nu-green-700 mt-1 block">
                {{ number_format($stats['total_luas'], 2, ',', '.') }} <span class="text-xs font-bold text-slate-400">m²</span>
            </span>
        </div>
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Berkas Lengkap / Siap BPN</span>
            <span class="text-2xl font-black text-emerald-600 mt-1 block">{{ number_format($stats['berkas_lengkap'], 0, ',', '.') }}</span>
        </div>
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Menunggu Verifikasi</span>
            <span class="text-2xl font-black text-amber-600 mt-1 block">{{ number_format($stats['menunggu'], 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Public Form Link Bar -->
    <div class="bg-nu-green-50/70 border border-nu-green-100 rounded-3xl p-5 sm:px-7 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-black text-nu-green-700 uppercase tracking-wider">Tautan Form Publik Persiapan Pengajuan ke BPN</div>
            <div class="text-xs font-semibold text-slate-600 mt-0.5 break-all">{{ route('pengajuan-bpn.form') }}</div>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('lwp.rekap-pendataan-wakaf.index') }}" class="px-4 py-2.5 bg-white border border-nu-green-200 text-nu-green-700 hover:bg-nu-green-100 rounded-xl text-xs font-black transition-all">
                Buka Laporan Rekap 3 Kategori
            </a>
            <a href="{{ route('pengajuan-bpn.form') }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-xl text-xs font-black transition-all shadow-sm">
                Buka Form Publik
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 sm:px-8 sm:py-6 border-b border-slate-100 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wide">Daftar Tanah Wakaf Akan Diajukan ke BPN</h3>
                    <p class="text-[11px] font-semibold text-slate-400">Periksa kelengkapan berkas, pratinjau dokumen unggahan, dan perbarui status verifikasi.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('lwp.pengajuan-bpn.export', array_filter(['format' => 'excel', 'search' => $search, 'jenis_tanah' => $jenisTanah, 'provinsi_id' => $provinsiId, 'status' => $status])) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-sm">
                        Download Excel
                    </a>
                    <a href="{{ route('lwp.pengajuan-bpn.export', array_filter(['format' => 'pdf', 'search' => $search, 'jenis_tanah' => $jenisTanah, 'provinsi_id' => $provinsiId, 'status' => $status])) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-black transition-all shadow-sm">
                        Download PDF
                    </a>
                </div>
            </div>

            <search class="block">
                <form method="GET" action="{{ route('lwp.pengajuan-bpn.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-3">
                        <label for="lwp-search-pbpn" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1">Cari Data</label>
                        <input type="search" id="lwp-search-pbpn" name="search" value="{{ $search }}" placeholder="Kode, pemohon, wakif, lokasi..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600">
                    </div>
                    <div class="md:col-span-3">
                        <label for="lwp-jenis-pbpn" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1">Jenis Tanah</label>
                        <select id="lwp-jenis-pbpn" name="jenis_tanah" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600">
                            <option value="">Semua Jenis Tanah</option>
                            @foreach($jenisList as $k => $spec)
                                <option value="{{ $k }}" {{ $jenisTanah === $k ? 'selected' : '' }}>{{ $spec['short_label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="lwp-prov-pbpn" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1">Provinsi</label>
                        <select id="lwp-prov-pbpn" name="provinsi_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600">
                            <option value="">Semua Provinsi</option>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov->kode_lokasi }}" {{ (string) $provinsiId === (string) $prov->kode_lokasi ? 'selected' : '' }}>{{ $prov->nama_lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="lwp-status-pbpn" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1">Status</label>
                        <select id="lwp-status-pbpn" name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600">
                            <option value="">Semua Status</option>
                            @foreach($statusList as $sKey => $sCfg)
                                <option value="{{ $sKey }}" {{ $status === $sKey ? 'selected' : '' }}>{{ $sCfg['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-2.5 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-xl text-xs font-black transition-all">Filter</button>
                        <a href="{{ route('lwp.pengajuan-bpn.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-all">Reset</a>
                    </div>
                </form>
            </search>
        </div>

        @include('lwp.pengajuan-bpn.partials._table', ['items' => $items, 'routePrefix' => 'lwp.pengajuan-bpn'])
    </div>
</div>

@include('lwp.pengajuan-bpn.partials._detail_dialog')
@endsection
