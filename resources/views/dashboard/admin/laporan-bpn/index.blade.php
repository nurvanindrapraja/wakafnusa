<x-dashboard-layout>
    @section('title', 'Laporan Berkas Masuk BPN')
    @section('page-title', 'Laporan Berkas Masuk BPN')

    @section('sidebar-nav')
        @include('dashboard.admin.partials.nav')
    @endsection

    <div class="space-y-6">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold" role="status">
                {{ session('success') }}
            </div>
        @endif

        <!-- Stats & Quick Link -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-5 shadow-card border border-surface-100">
                <div class="text-xs font-bold uppercase tracking-wider text-surface-400">Total Berkas Dilaporkan</div>
                <div class="text-2xl font-black text-surface-900 mt-1">{{ number_format($stats['total_entries'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-card border border-surface-100">
                <div class="text-xs font-bold uppercase tracking-wider text-surface-400">Total Luas Tanah</div>
                <div class="text-2xl font-black text-nu-green-700 mt-1">
                    {{ number_format($stats['total_luas'], 2, ',', '.') }}
                    <span class="text-xs font-semibold text-surface-400">m²</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-card border border-surface-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-xs font-bold uppercase tracking-wider text-surface-400">Form Pelaporan Publik</div>
                    <div class="text-xs text-surface-500 truncate mt-1">{{ route('laporan-bpn.form') }}</div>
                </div>
                <a href="{{ route('laporan-bpn.form') }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-nu-green-600 text-white text-xs font-bold rounded-xl hover:bg-nu-green-700 transition-all shrink-0">
                    Buka Form
                </a>
            </div>
        </div>

        <!-- Filter, Search & Export -->
        <div class="bg-white rounded-3xl shadow-card border border-surface-100 overflow-hidden">
            <div class="p-5 border-b border-surface-100 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-surface-900">Daftar Laporan Berkas Masuk BPN</h3>
                        <p class="text-xs text-surface-400">Unduh data sesuai filter aktif dalam format Excel (.xlsx) atau PDF.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('admin.laporan-bpn.export', array_filter(['format' => 'excel', 'search' => $search, 'kabupaten_id' => $kabupatenId, 'penggunaan' => $penggunaan])) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Download Excel
                        </a>
                        <a href="{{ route('admin.laporan-bpn.export', array_filter(['format' => 'pdf', 'search' => $search, 'kabupaten_id' => $kabupatenId, 'penggunaan' => $penggunaan])) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Download PDF
                        </a>
                    </div>
                </div>

                <search class="block">
                    <form method="GET" action="{{ route('admin.laporan-bpn.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-4">
                            <label for="admin-search-bpn" class="block text-[10px] font-bold uppercase tracking-wider text-surface-400 mb-1">Pencarian</label>
                            <input type="search" id="admin-search-bpn" name="search" value="{{ $search }}" placeholder="No. berkas, pemohon, lokasi..." class="w-full px-4 py-2.5 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600">
                        </div>
                        <div class="md:col-span-3">
                            <label for="admin-filter-kab-bpn" class="block text-[10px] font-bold uppercase tracking-wider text-surface-400 mb-1">Kab / Kota</label>
                            <select id="admin-filter-kab-bpn" name="kabupaten_id" class="w-full px-4 py-2.5 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600">
                                <option value="">Semua Kab / Kota</option>
                                @foreach($kabupatens as $kab)
                                    <option value="{{ $kab->kode_lokasi }}" {{ (string) $kabupatenId === (string) $kab->kode_lokasi ? 'selected' : '' }}>
                                        {{ $kab->nama_lokasi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label for="admin-filter-peng-bpn" class="block text-[10px] font-bold uppercase tracking-wider text-surface-400 mb-1">Penggunaan</label>
                            <select id="admin-filter-peng-bpn" name="penggunaan" class="w-full px-4 py-2.5 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600">
                                <option value="">Semua</option>
                                @foreach($penggunaanList as $pg)
                                    <option value="{{ $pg }}" {{ (string) $penggunaan === (string) $pg ? 'selected' : '' }}>
                                        {{ $pg }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-3 flex gap-2">
                            <button type="submit" class="flex-1 px-4 py-2.5 bg-nu-green-600 text-white text-xs font-bold rounded-xl hover:bg-nu-green-700 transition-all">Filter</button>
                            <a href="{{ route('admin.laporan-bpn.index') }}" class="px-4 py-2.5 bg-surface-100 text-surface-600 text-xs font-bold rounded-xl hover:bg-surface-200 transition-all">Reset</a>
                        </div>
                    </form>
                </search>
            </div>

            <!-- Table -->
            <div tabindex="0" role="region" aria-labelledby="admin-bpn-caption" class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <caption id="admin-bpn-caption" class="sr-only">Daftar laporan berkas masuk BPN yang belum terproses sertipikat wakafnya</caption>
                    <thead class="bg-surface-50 text-surface-400 text-[10px] uppercase font-bold tracking-widest border-b border-surface-100">
                        <tr>
                            <th scope="col" class="px-6 py-4">No</th>
                            <th scope="col" class="px-6 py-4">No. Berkas / Tgl Kantah</th>
                            <th scope="col" class="px-6 py-4">Nama Pemohon</th>
                            <th scope="col" class="px-6 py-4">Letak Tanah</th>
                            <th scope="col" class="px-6 py-4 text-right">Luas (m²)</th>
                            <th scope="col" class="px-6 py-4">Penggunaan</th>
                            <th scope="col" class="px-6 py-4">Waktu Lapor</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-100">
                        @forelse($items as $item)
                            <tr class="hover:bg-surface-50 transition-colors">
                                <td class="px-6 py-4 text-xs font-bold text-surface-400">
                                    {{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}
                                </td>
                                <th scope="row" class="px-6 py-4 font-normal">
                                    <div class="text-sm font-bold text-nu-green-700">{{ $item->no_berkas ?: 'Belum Ada No. Berkas' }}</div>
                                    @if($item->tgl_terima_kantah)
                                        <div class="text-xs text-surface-500 mt-0.5">Tgl Kantah: {{ $item->tgl_terima_kantah->format('d M Y') }}</div>
                                    @endif
                                </th>
                                <td class="px-6 py-4 text-sm font-semibold text-surface-900">{{ $item->nama_pemohon }}</td>
                                <td class="px-6 py-4">
                                    <div class="text-xs font-semibold text-surface-800">Ds./Kel. {{ $item->kelurahan }}, Kec. {{ $item->kecamatan }}</div>
                                    <div class="text-[11px] text-surface-400 mt-0.5">{{ $item->kabupaten }}, {{ $item->provinsi }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-surface-900 text-right">
                                    {{ number_format((float) $item->luas, 2, ',', '.') }} m²
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-nu-green-700 uppercase">{{ $item->penggunaan }}</td>
                                <td class="px-6 py-4 text-xs text-surface-500">
                                    {{ $item->created_at?->format('d M Y H:i') }} WIB
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.laporan-bpn.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus laporan berkas atas nama {{ addslashes($item->nama_pemohon) }} ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg text-surface-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Hapus Data">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-surface-400 text-sm font-medium">
                                    Belum ada data laporan berkas masuk BPN.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($items->hasPages())
                <div class="px-6 py-4 border-t border-surface-100">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
