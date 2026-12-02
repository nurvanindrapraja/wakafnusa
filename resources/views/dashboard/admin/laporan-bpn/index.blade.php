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
                            <th scope="col" class="px-6 py-4">Bukti BPN</th>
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
                                <td class="px-6 py-4">
                                    @if($item->has_bukti)
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <button type="button"
                                                    data-preview-bukti
                                                    data-bukti-url="{{ route('admin.laporan-bpn.view-bukti', $item) }}"
                                                    data-download-url="{{ route('admin.laporan-bpn.download-bukti', $item) }}"
                                                    data-bukti-type="{{ $item->is_bukti_pdf ? 'pdf' : 'image' }}"
                                                    data-bukti-title="Bukti Pendaftaran - {{ $item->nama_pemohon }}"
                                                    data-bukti-filename="{{ $item->file_bukti_original_name ?: basename((string) $item->file_bukti_path) }}"
                                                    class="px-2.5 py-1.5 rounded-lg {{ $item->is_bukti_pdf ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-blue-50 text-blue-700 hover:bg-blue-100' }} text-xs font-bold transition-colors cursor-pointer">
                                                Lihat {{ $item->is_bukti_pdf ? 'PDF' : 'Foto' }}
                                            </button>
                                            <a href="{{ route('admin.laporan-bpn.download-bukti', $item) }}" class="px-2.5 py-1.5 rounded-lg bg-surface-100 text-surface-700 hover:bg-surface-200 text-xs font-bold transition-colors">
                                                Unduh
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-xs text-surface-300">-</span>
                                    @endif
                                </td>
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
                                <td colspan="9" class="px-6 py-12 text-center text-surface-400 text-sm font-medium">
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

    <!-- Native Modal Dialog for Bukti Preview -->
    <dialog id="adminBuktiPreviewDialog" closedby="any" aria-labelledby="adminBuktiPreviewTitle" class="bukti-preview-dialog m-auto w-[95vw] max-w-5xl h-[88vh] max-h-[900px] p-0 rounded-3xl bg-white shadow-2xl border border-surface-200 overflow-hidden">
        <div class="flex flex-col w-full h-full">
            <div class="flex items-center justify-between gap-4 px-5 sm:px-7 py-4 border-b border-surface-100 bg-white shrink-0">
                <div class="min-w-0">
                    <h1 id="adminBuktiPreviewTitle" class="text-sm sm:text-base font-bold text-surface-900 truncate">Pratinjau Bukti Pendaftaran</h1>
                    <p id="adminBuktiPreviewFilename" class="text-xs text-surface-400 truncate"></p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a id="adminBuktiOpenNewTabLink" href="#" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-xl bg-surface-100 hover:bg-surface-200 text-surface-700 text-xs font-bold transition-colors">Tab Baru</a>
                    <a id="adminBuktiDownloadLink" href="#" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-nu-green-600 hover:bg-nu-green-700 text-white text-xs font-bold transition-colors">Unduh</a>
                    <form method="dialog" class="inline-flex">
                        <button type="submit" autofocus aria-label="Tutup pratinjau bukti" class="p-2 rounded-xl bg-surface-100 hover:bg-red-50 text-surface-500 hover:text-red-600 transition-colors cursor-pointer">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            <div class="relative flex-1 bg-surface-100 overflow-auto flex items-center justify-center">
                <div id="adminBuktiPreviewLoading" class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 bg-surface-50">
                    <span class="text-xs font-semibold text-surface-500">Memuat dokumen bukti...</span>
                </div>
                <iframe id="adminBuktiPreviewFrame" title="Pratinjau Dokumen PDF" class="hidden w-full h-full border-0 bg-surface-100" src="about:blank"></iframe>
                <img id="adminBuktiPreviewImage" src="" alt="Pratinjau Foto Bukti" class="hidden max-w-full max-h-full object-contain p-4">
            </div>
        </div>
    </dialog>

    <style>
        .bukti-preview-dialog:modal { overscroll-behavior: contain; }
        .bukti-preview-dialog[open] { display: flex; }
        .bukti-preview-dialog::backdrop {
            background-color: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            overflow: hidden;
            overscroll-behavior: contain;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dialog = document.getElementById('adminBuktiPreviewDialog');
            const frame = document.getElementById('adminBuktiPreviewFrame');
            const img = document.getElementById('adminBuktiPreviewImage');
            const loading = document.getElementById('adminBuktiPreviewLoading');
            const titleEl = document.getElementById('adminBuktiPreviewTitle');
            const filenameEl = document.getElementById('adminBuktiPreviewFilename');
            const openTabEl = document.getElementById('adminBuktiOpenNewTabLink');
            const downloadEl = document.getElementById('adminBuktiDownloadLink');

            document.querySelectorAll('button[data-preview-bukti]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const url = this.getAttribute('data-bukti-url');
                    const downloadUrl = this.getAttribute('data-download-url');
                    const type = this.getAttribute('data-bukti-type');
                    titleEl.textContent = this.getAttribute('data-bukti-title') || 'Pratinjau Bukti Pendaftaran';
                    filenameEl.textContent = this.getAttribute('data-bukti-filename') || '';
                    openTabEl.setAttribute('href', url);
                    downloadEl.setAttribute('href', downloadUrl || url);
                    loading.classList.remove('hidden');

                    if (type === 'pdf') {
                        img.classList.add('hidden');
                        img.src = '';
                        frame.classList.remove('hidden');
                        frame.src = url;
                    } else {
                        frame.classList.add('hidden');
                        frame.src = 'about:blank';
                        img.classList.remove('hidden');
                        img.src = url;
                    }
                    dialog.showModal();
                });
            });

            frame.addEventListener('load', () => { if (frame.src && frame.src !== 'about:blank') loading.classList.add('hidden'); });
            img.addEventListener('load', () => { if (img.src) loading.classList.add('hidden'); });
            img.addEventListener('error', () => { loading.classList.add('hidden'); });

            dialog.addEventListener('close', function () {
                dialog.returnValue = '';
                frame.src = 'about:blank';
                img.src = '';
                frame.classList.add('hidden');
                img.classList.add('hidden');
                loading.classList.remove('hidden');
            });

            if (!('closedBy' in HTMLDialogElement.prototype)) {
                const isOutside = (e, d) => {
                    const r = d.getBoundingClientRect();
                    return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
                };
                let pressedOutside = false;
                dialog.addEventListener('pointerdown', (e) => { pressedOutside = isOutside(e, dialog); });
                dialog.addEventListener('pointerup', (e) => { if (pressedOutside && isOutside(e, dialog)) dialog.close(); });
            }
        });
    </script>
</x-dashboard-layout>
