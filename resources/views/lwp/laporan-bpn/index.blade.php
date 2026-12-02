@extends('layouts.lwp')

@section('title', 'Laporan Berkas Masuk BPN')
@section('page_title', 'Laporan Berkas Masuk BPN')
@section('page_subtitle', 'Daftar laporan berkas tanah wakaf yang sudah masuk BPN Jawa Timur namun belum terproses sertipikatnya.')

@section('content')
<div class="space-y-8">
    <!-- Top Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-nu-green-50 text-nu-green-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Total Berkas Dilaporkan</span>
                <span class="text-2xl font-black text-slate-900 leading-tight">{{ number_format($stats['total_entries'], 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Total Luas Tanah</span>
                <span class="text-2xl font-black text-slate-900 leading-tight">
                    {{ number_format($stats['total_luas'], 2, ',', '.') }}
                    <span class="text-xs font-bold text-slate-400">m²</span>
                </span>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Kabupaten / Kota Terlapor</span>
                <span class="text-2xl font-black text-slate-900 leading-tight">{{ number_format($stats['unique_kabupaten'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Public Form Share Bar -->
    <div class="bg-nu-green-50/70 border border-nu-green-100 rounded-3xl p-5 sm:px-7 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-3.5">
            <div class="w-10 h-10 rounded-2xl bg-nu-green-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                </svg>
            </div>
            <div>
                <div class="text-xs font-black text-nu-green-700 uppercase tracking-wider">Tautan Form Pelaporan Publik</div>
                <div class="text-xs font-semibold text-slate-600 mt-0.5 break-all">{{ route('laporan-bpn.form') }}</div>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" id="copyBpnFormLink" data-url="{{ route('laporan-bpn.form') }}" class="px-4 py-2.5 bg-white border border-nu-green-200 text-nu-green-700 hover:bg-nu-green-100 rounded-xl text-xs font-black transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span>Salin Tautan</span>
            </button>
            <a href="{{ route('laporan-bpn.form') }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-xl text-xs font-black transition-all flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Buka Form
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden relative">
        <div id="bpnProgressBar" class="absolute top-0 left-0 right-0 h-1 bg-nu-green-500 transition-all duration-300 transform scale-x-0 origin-left z-20"></div>

        <!-- Toolbar Search, Filter & Export -->
        <div class="p-4 sm:px-8 sm:py-6 border-b border-slate-50 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wide">Daftar Laporan Berkas BPN</h3>
                    <p class="text-[11px] font-semibold text-slate-400">Unduh seluruh data atau sesuai filter aktif dalam format Excel (.xlsx) maupun PDF.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a id="btnExportBpnExcel"
                       href="{{ route('lwp.laporan-bpn.export', array_filter(['format' => 'excel', 'search' => $search, 'kabupaten_id' => $kabupatenId, 'penggunaan' => $penggunaan])) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Download Excel
                    </a>
                    <a id="btnExportBpnPdf"
                       href="{{ route('lwp.laporan-bpn.export', array_filter(['format' => 'pdf', 'search' => $search, 'kabupaten_id' => $kabupatenId, 'penggunaan' => $penggunaan])) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-black transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Download PDF
                    </a>
                </div>
            </div>

            <search class="block pt-1">
                <form id="bpnFilterForm" method="GET" action="{{ route('lwp.laporan-bpn.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-4">
                        <label for="searchBpn" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1.5">Cari Data</label>
                        <div class="relative">
                            <input type="search"
                                   id="searchBpn"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="No. berkas, pemohon, desa/kec/kab..."
                                   class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200/80 rounded-2xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-nu-green-500 focus:bg-white transition-all placeholder:text-slate-400">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <label for="filterKabupatenBpn" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1.5">Kab / Kota (Jatim)</label>
                        <select id="filterKabupatenBpn"
                                name="kabupaten_id"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200/80 rounded-2xl text-xs font-bold text-slate-700 focus:outline-none focus:border-nu-green-500 focus:bg-white transition-all">
                            <option value="">Semua Kab / Kota</option>
                            @foreach($kabupatens as $kab)
                                <option value="{{ $kab->kode_lokasi }}" {{ (string) $kabupatenId === (string) $kab->kode_lokasi ? 'selected' : '' }}>
                                    {{ $kab->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="filterPenggunaanBpn" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1.5">Penggunaan</label>
                        <select id="filterPenggunaanBpn"
                                name="penggunaan"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200/80 rounded-2xl text-xs font-bold text-slate-700 focus:outline-none focus:border-nu-green-500 focus:bg-white transition-all">
                            <option value="">Semua</option>
                            @foreach($penggunaanList as $pg)
                                <option value="{{ $pg }}" {{ (string) $penggunaan === (string) $pg ? 'selected' : '' }}>
                                    {{ $pg }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3 flex items-center gap-2">
                        <button type="submit" class="flex-1 px-4 py-3 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-2xl text-xs font-black transition-all shadow-sm">
                            Terapkan
                        </button>
                        <button type="button" id="btnResetBpnFilter" class="px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl text-xs font-bold transition-all">
                            Reset
                        </button>
                    </div>
                </form>
            </search>
        </div>

        <!-- Data Table Container -->
        <div id="bpnTableContainer" class="transition-opacity duration-200">
            @include('lwp.laporan-bpn.partials._table', ['items' => $items])
        </div>
    </div>
</div>

<!-- Native Modal Dialog for Bukti Preview (Image or PDF) -->
<dialog id="buktiPreviewDialog" closedby="any" aria-labelledby="buktiPreviewTitle" class="bukti-preview-dialog m-auto w-[95vw] max-w-5xl h-[88vh] max-h-[900px] p-0 rounded-3xl bg-white shadow-2xl border border-slate-200/80 overflow-hidden">
    <div class="flex flex-col w-full h-full">
        <div class="flex items-center justify-between gap-4 px-5 sm:px-7 py-4 border-b border-slate-100 bg-white shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div id="buktiDialogBadge" class="w-10 h-10 rounded-2xl bg-nu-green-50 text-nu-green-700 flex items-center justify-center shrink-0 font-black text-xs">
                    FILE
                </div>
                <div class="min-w-0">
                    <h1 id="buktiPreviewTitle" class="text-sm sm:text-base font-black text-slate-900 truncate">Pratinjau Bukti Pendaftaran</h1>
                    <p id="buktiPreviewFilename" class="text-[11px] font-semibold text-slate-400 truncate"></p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="buktiOpenNewTabLink" href="#" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                    Tab Baru
                </a>
                <a id="buktiDownloadLink" href="#" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-nu-green-600 hover:bg-nu-green-700 text-white text-xs font-black transition-colors shadow-sm">
                    Unduh
                </a>
                <form method="dialog" class="inline-flex">
                    <button type="submit" autofocus aria-label="Tutup pratinjau bukti" class="p-2 rounded-xl bg-slate-100 hover:bg-red-50 text-slate-500 hover:text-red-600 transition-colors cursor-pointer">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <div class="relative flex-1 bg-slate-100 overflow-auto flex items-center justify-center">
            <div id="buktiPreviewLoading" class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 bg-slate-50">
                <svg class="w-8 h-8 animate-spin text-nu-green-600" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-xs font-bold text-slate-500">Memuat dokumen bukti...</span>
            </div>
            <iframe id="buktiPreviewFrame" title="Pratinjau Dokumen PDF Bukti Pendaftaran BPN" class="hidden w-full h-full border-0 bg-slate-100" src="about:blank"></iframe>
            <img id="buktiPreviewImage" src="" alt="Pratinjau Foto Bukti Pendaftaran BPN" class="hidden max-w-full max-h-full object-contain p-4">
        </div>
    </div>
</dialog>

<style>
    .bukti-preview-dialog:modal {
        overscroll-behavior: contain;
    }
    .bukti-preview-dialog[open] {
        display: flex;
    }
    .bukti-preview-dialog::backdrop {
        background-color: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(4px);
        overflow: hidden;
        overscroll-behavior: contain;
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('bpnFilterForm');
    const searchInput = document.getElementById('searchBpn');
    const kabSelect = document.getElementById('filterKabupatenBpn');
    const pengSelect = document.getElementById('filterPenggunaanBpn');
    const btnReset = document.getElementById('btnResetBpnFilter');
    const container = document.getElementById('bpnTableContainer');
    const progressBar = document.getElementById('bpnProgressBar');
    const copyBtn = document.getElementById('copyBpnFormLink');
    const btnExportExcel = document.getElementById('btnExportBpnExcel');
    const btnExportPdf = document.getElementById('btnExportBpnPdf');

    // Bukti Preview Modal (Image or PDF)
    const buktiDialog = document.getElementById('buktiPreviewDialog');
    const buktiFrame = document.getElementById('buktiPreviewFrame');
    const buktiImage = document.getElementById('buktiPreviewImage');
    const buktiLoading = document.getElementById('buktiPreviewLoading');
    const buktiTitle = document.getElementById('buktiPreviewTitle');
    const buktiFilename = document.getElementById('buktiPreviewFilename');
    const buktiBadge = document.getElementById('buktiDialogBadge');
    const buktiOpenTab = document.getElementById('buktiOpenNewTabLink');
    const buktiDownload = document.getElementById('buktiDownloadLink');

    function openBuktiPreview(url, downloadUrl, type, title, filename) {
        if (!buktiDialog) return;
        buktiTitle.textContent = title || 'Pratinjau Bukti Pendaftaran';
        buktiFilename.textContent = filename || '';
        buktiOpenTab.setAttribute('href', url);
        buktiDownload.setAttribute('href', downloadUrl || url);
        buktiLoading.classList.remove('hidden');

        if (type === 'pdf') {
            buktiBadge.textContent = 'PDF';
            buktiBadge.className = 'w-10 h-10 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0 font-black text-xs';
            buktiImage.classList.add('hidden');
            buktiImage.src = '';
            buktiFrame.classList.remove('hidden');
            buktiFrame.src = url;
        } else {
            buktiBadge.textContent = 'IMG';
            buktiBadge.className = 'w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 font-black text-xs';
            buktiFrame.classList.add('hidden');
            buktiFrame.src = 'about:blank';
            buktiImage.classList.remove('hidden');
            buktiImage.src = url;
        }

        buktiDialog.showModal();
    }

    if (buktiFrame) {
        buktiFrame.addEventListener('load', function () {
            if (buktiFrame.src && buktiFrame.src !== 'about:blank') {
                buktiLoading.classList.add('hidden');
            }
        });
    }
    if (buktiImage) {
        buktiImage.addEventListener('load', function () {
            if (buktiImage.src) buktiLoading.classList.add('hidden');
        });
        buktiImage.addEventListener('error', function () {
            buktiLoading.classList.add('hidden');
        });
    }
    if (buktiDialog) {
        buktiDialog.addEventListener('close', function () {
            buktiDialog.returnValue = '';
            buktiFrame.src = 'about:blank';
            buktiImage.src = '';
            buktiFrame.classList.add('hidden');
            buktiImage.classList.add('hidden');
            buktiLoading.classList.remove('hidden');
        });

        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const isOutside = (e, d) => {
                const r = d.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            let pressedOutside = false;
            buktiDialog.addEventListener('pointerdown', (e) => { pressedOutside = isOutside(e, buktiDialog); });
            buktiDialog.addEventListener('pointerup', (e) => { if (pressedOutside && isOutside(e, buktiDialog)) buktiDialog.close(); });
        }
    }

    let currentUrl = window.location.href;
    let searchTimer = null;

    function syncExportLinks() {
        const base = `{{ route('lwp.laporan-bpn.export') }}`;
        const q = searchInput.value.trim();
        const kab = kabSelect.value;
        const peng = pengSelect.value;

        ['excel', 'pdf'].forEach(function (fmt) {
            const params = new URLSearchParams({ format: fmt });
            if (q) params.set('search', q);
            if (kab) params.set('kabupaten_id', kab);
            if (peng) params.set('penggunaan', peng);
            const target = fmt === 'excel' ? btnExportExcel : btnExportPdf;
            if (target) target.setAttribute('href', `${base}?${params.toString()}`);
        });
    }

    function startProgress() {
        progressBar.classList.remove('transition-none');
        progressBar.style.transform = 'scaleX(0.35)';
        container.style.opacity = '0.5';
    }

    function finishProgress() {
        progressBar.style.transform = 'scaleX(1)';
        container.style.opacity = '1';
        setTimeout(() => {
            progressBar.classList.add('transition-none');
            progressBar.style.transform = 'scaleX(0)';
        }, 250);
    }

    function loadBpnData(url) {
        currentUrl = url;
        startProgress();

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.html !== undefined) {
                container.innerHTML = data.html;
                bindDynamicHandlers();
            }
            finishProgress();
        })
        .catch(() => {
            finishProgress();
            Swal.fire({ icon: 'error', title: 'Gagal Memuat Data', text: 'Terjadi kesalahan saat mengambil daftar laporan BPN.' });
        });
    }

    function buildFilterUrl(page) {
        const params = new URLSearchParams();
        if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
        if (kabSelect.value) params.set('kabupaten_id', kabSelect.value);
        if (pengSelect.value) params.set('penggunaan', pengSelect.value);
        if (page && page > 1) params.set('page', page);
        const qs = params.toString();
        return `{{ route('lwp.laporan-bpn.index') }}${qs ? '?' + qs : ''}`;
    }

    function bindDynamicHandlers() {
        container.querySelectorAll('button[data-preview-bukti]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openBuktiPreview(
                    this.getAttribute('data-bukti-url'),
                    this.getAttribute('data-download-url'),
                    this.getAttribute('data-bukti-type'),
                    this.getAttribute('data-bukti-title'),
                    this.getAttribute('data-bukti-filename')
                );
            });
        });

        container.querySelectorAll('a[data-ajax-page]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                loadBpnData(this.href);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        container.querySelectorAll('button[data-delete-id]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const nama = this.getAttribute('data-delete-name');
                const url = this.getAttribute('data-delete-url');

                Swal.fire({
                    title: 'Hapus Laporan Berkas?',
                    html: `Data laporan atas nama <strong>${nama}</strong> akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    startProgress();
                    fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data && data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message || 'Laporan berhasil dihapus.',
                                timer: 1800,
                                showConfirmButton: false
                            });
                            loadBpnData(currentUrl);
                        } else {
                            finishProgress();
                            Swal.fire({ icon: 'error', title: 'Gagal', text: (data && data.message) || 'Gagal menghapus data.' });
                        }
                    })
                    .catch(() => {
                        finishProgress();
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan koneksi server.' });
                    });
                });
            });
        });
    }

    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        syncExportLinks();
        loadBpnData(buildFilterUrl(1));
    });

    searchInput.addEventListener('input', function () {
        syncExportLinks();
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadBpnData(buildFilterUrl(1)), 400);
    });

    kabSelect.addEventListener('change', function () {
        syncExportLinks();
        loadBpnData(buildFilterUrl(1));
    });

    pengSelect.addEventListener('change', function () {
        syncExportLinks();
        loadBpnData(buildFilterUrl(1));
    });

    btnReset.addEventListener('click', function () {
        searchInput.value = '';
        kabSelect.value = '';
        pengSelect.value = '';
        syncExportLinks();
        loadBpnData(`{{ route('lwp.laporan-bpn.index') }}`);
    });

    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(() => {
                    const span = copyBtn.querySelector('span');
                    const prev = span.textContent;
                    span.textContent = 'Tersalin!';
                    setTimeout(() => { span.textContent = prev; }, 1800);
                });
            }
        });
    }

    bindDynamicHandlers();
});
</script>
@endsection
