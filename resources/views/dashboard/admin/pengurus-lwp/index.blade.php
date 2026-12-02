<x-dashboard-layout>
    @section('title', 'Daftar Pengurus LWP PCNU')
    @section('page-title', 'Daftar Pengurus LWP PCNU')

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
                <div class="text-xs font-bold uppercase tracking-wider text-surface-400">Total Entrian Masuk</div>
                <div class="text-2xl font-black text-surface-900 mt-1">{{ number_format($stats['total_entries'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-card border border-surface-100">
                <div class="text-xs font-bold uppercase tracking-wider text-surface-400">PCNU Terdata (Jawa Timur)</div>
                <div class="text-2xl font-black text-nu-green-700 mt-1">
                    {{ number_format($stats['unique_pcnu'], 0, ',', '.') }}
                    <span class="text-xs font-semibold text-surface-400">/ {{ $stats['total_pcnu_jatim'] }} PCNU</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-card border border-surface-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-xs font-bold uppercase tracking-wider text-surface-400">Form Pendataan Publik</div>
                    <div class="text-xs text-surface-500 truncate mt-1">{{ route('lwp-pengurus.form') }}</div>
                </div>
                <a href="{{ route('lwp-pengurus.form') }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-nu-green-600 text-white text-xs font-bold rounded-xl hover:bg-nu-green-700 transition-all shrink-0">
                    Buka Form
                </a>
            </div>
        </div>

        <!-- Filter, Search & Export -->
        <div class="bg-white rounded-3xl shadow-card border border-surface-100 overflow-hidden">
            <div class="p-5 border-b border-surface-100 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-surface-900">Data Entrian Pengurus LWP</h3>
                        <p class="text-xs text-surface-400">Unduh data sesuai filter aktif dalam format Excel (.xlsx) atau PDF.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('admin.pengurus-lwp.export', array_filter(['format' => 'excel', 'search' => $search, 'pcnu_id' => $pcnuId])) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Download Excel
                        </a>
                        <a href="{{ route('admin.pengurus-lwp.export', array_filter(['format' => 'pdf', 'search' => $search, 'pcnu_id' => $pcnuId])) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Download PDF
                        </a>
                    </div>
                </div>

                <search class="block">
                    <form method="GET" action="{{ route('admin.pengurus-lwp.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-5">
                            <label for="admin-search-pengurus" class="block text-[10px] font-bold uppercase tracking-wider text-surface-400 mb-1">Pencarian</label>
                            <input type="search" id="admin-search-pengurus" name="search" value="{{ $search }}" placeholder="Cari LWP PCNU, nama ketua/sekretaris, no. HP..." class="w-full px-4 py-2.5 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600">
                        </div>
                        <div class="md:col-span-4">
                            <label for="admin-filter-pcnu" class="block text-[10px] font-bold uppercase tracking-wider text-surface-400 mb-1">Filter LWP PCNU</label>
                            <select id="admin-filter-pcnu" name="pcnu_id" class="w-full px-4 py-2.5 rounded-xl border border-surface-200 text-sm focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600">
                                <option value="">Semua LWP PCNU se-Jawa Timur</option>
                                @foreach($pcnus as $pcnu)
                                    <option value="{{ $pcnu->ID_PCNU }}" {{ (string) $pcnuId === (string) $pcnu->ID_PCNU ? 'selected' : '' }}>
                                        LWP {{ $pcnu->NAMA_PCNU }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-3 flex gap-2">
                            <button type="submit" class="flex-1 px-4 py-2.5 bg-nu-green-600 text-white text-xs font-bold rounded-xl hover:bg-nu-green-700 transition-all">Filter</button>
                            <a href="{{ route('admin.pengurus-lwp.index') }}" class="px-4 py-2.5 bg-surface-100 text-surface-600 text-xs font-bold rounded-xl hover:bg-surface-200 transition-all">Reset</a>
                        </div>
                    </form>
                </search>
            </div>

            <!-- Table -->
            <div tabindex="0" role="region" aria-labelledby="admin-pengurus-caption" class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <caption id="admin-pengurus-caption" class="sr-only">Daftar hasil entrian form pengurus LWP PCNU se-Jawa Timur</caption>
                    <thead class="bg-surface-50 text-surface-400 text-[10px] uppercase font-bold tracking-widest border-b border-surface-100">
                        <tr>
                            <th scope="col" class="px-6 py-4">No</th>
                            <th scope="col" class="px-6 py-4">LWP PCNU</th>
                            <th scope="col" class="px-6 py-4">Ketua &amp; No. HP</th>
                            <th scope="col" class="px-6 py-4">Sekretaris &amp; No. HP</th>
                            <th scope="col" class="px-6 py-4">SK Kepengurusan</th>
                            <th scope="col" class="px-6 py-4">Tanggal Entri</th>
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
                                    <div class="text-sm font-bold text-nu-green-700">{{ $item->nama_lwp_pcnu }}</div>
                                    @if($item->kode_pcnu)
                                        <div class="text-[10px] font-mono text-surface-400 mt-0.5">Kode: {{ $item->kode_pcnu }}</div>
                                    @endif
                                </th>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-surface-900">{{ $item->nama_ketua }}</div>
                                    <div class="text-xs text-surface-500 mt-0.5">{{ $item->hp_ketua }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-surface-900">{{ $item->nama_sekretaris }}</div>
                                    <div class="text-xs text-surface-500 mt-0.5">{{ $item->hp_sekretaris }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button type="button"
                                           data-preview-pdf
                                           data-pdf-url="{{ route('admin.pengurus-lwp.view-sk', $item) }}"
                                           data-download-url="{{ route('admin.pengurus-lwp.download-sk', $item) }}"
                                           data-pdf-title="SK Kepengurusan - {{ $item->nama_lwp_pcnu }}"
                                           data-pdf-filename="{{ $item->file_sk_original_name ?: ('SK_' . $item->nama_lwp_pcnu . '.pdf') }}"
                                           class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-xs font-bold transition-colors cursor-pointer">
                                            Lihat PDF
                                        </button>
                                        <a href="{{ route('admin.pengurus-lwp.download-sk', $item) }}" class="px-3 py-1.5 rounded-lg bg-surface-100 text-surface-700 hover:bg-surface-200 text-xs font-bold transition-colors">
                                            Unduh
                                        </a>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-surface-500">
                                    {{ $item->created_at?->format('d M Y H:i') }} WIB
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.pengurus-lwp.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data pengurus {{ addslashes($item->nama_lwp_pcnu) }} ini?')" class="inline">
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
                                <td colspan="7" class="px-6 py-12 text-center text-surface-400 text-sm font-medium">
                                    Belum ada data hasil entrian form pengurus LWP.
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

    <!-- Native Modal Dialog for PDF Preview -->
    <dialog id="adminPdfPreviewDialog" closedby="any" aria-labelledby="adminPdfPreviewTitle" class="pdf-preview-dialog m-auto w-[95vw] max-w-5xl h-[88vh] max-h-[900px] p-0 rounded-3xl bg-white shadow-2xl border border-surface-200 overflow-hidden">
        <div class="flex flex-col w-full h-full">
            <div class="flex items-center justify-between gap-4 px-5 sm:px-7 py-4 border-b border-surface-100 bg-white shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0 font-black text-xs">
                        PDF
                    </div>
                    <div class="min-w-0">
                        <h1 id="adminPdfPreviewTitle" class="text-sm sm:text-base font-bold text-surface-900 truncate">Pratinjau Dokumen SK</h1>
                        <p id="adminPdfPreviewFilename" class="text-xs text-surface-400 truncate"></p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a id="adminPdfOpenNewTabLink" href="#" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-100 hover:bg-surface-200 text-surface-700 text-xs font-bold transition-colors">
                        Tab Baru
                    </a>
                    <a id="adminPdfDownloadLink" href="#" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-nu-green-600 hover:bg-nu-green-700 text-white text-xs font-bold transition-colors">
                        Unduh
                    </a>
                    <form method="dialog" class="inline-flex">
                        <button type="submit" autofocus aria-label="Tutup pratinjau PDF" class="p-2 rounded-xl bg-surface-100 hover:bg-red-50 text-surface-500 hover:text-red-600 transition-colors cursor-pointer">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            <div class="relative flex-1 bg-surface-100 overflow-hidden">
                <div id="adminPdfPreviewLoading" class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 bg-surface-50">
                    <svg class="w-8 h-8 animate-spin text-nu-green-600" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-xs font-semibold text-surface-500">Memuat dokumen PDF...</span>
                </div>
                <iframe id="adminPdfPreviewFrame" title="Pratinjau Dokumen SK Kepengurusan LWP PCNU" class="w-full h-full border-0 bg-surface-100" src="about:blank"></iframe>
            </div>
        </div>
    </dialog>

    <style>
        .pdf-preview-dialog:modal {
            overscroll-behavior: contain;
        }
        .pdf-preview-dialog[open] {
            display: flex;
        }
        .pdf-preview-dialog::backdrop {
            background-color: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            overflow: hidden;
            overscroll-behavior: contain;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dialog = document.getElementById('adminPdfPreviewDialog');
            const frame = document.getElementById('adminPdfPreviewFrame');
            const loading = document.getElementById('adminPdfPreviewLoading');
            const titleEl = document.getElementById('adminPdfPreviewTitle');
            const filenameEl = document.getElementById('adminPdfPreviewFilename');
            const openTabEl = document.getElementById('adminPdfOpenNewTabLink');
            const downloadEl = document.getElementById('adminPdfDownloadLink');

            document.querySelectorAll('button[data-preview-pdf]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const pdfUrl = this.getAttribute('data-pdf-url');
                    const downloadUrl = this.getAttribute('data-download-url');
                    titleEl.textContent = this.getAttribute('data-pdf-title') || 'Pratinjau Dokumen SK';
                    filenameEl.textContent = this.getAttribute('data-pdf-filename') || '';
                    openTabEl.setAttribute('href', pdfUrl);
                    downloadEl.setAttribute('href', downloadUrl || pdfUrl);
                    loading.classList.remove('hidden');
                    frame.src = pdfUrl;
                    dialog.showModal();
                });
            });

            frame.addEventListener('load', function () {
                if (frame.src && frame.src !== 'about:blank') {
                    loading.classList.add('hidden');
                }
            });

            dialog.addEventListener('close', function () {
                dialog.returnValue = '';
                frame.src = 'about:blank';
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
