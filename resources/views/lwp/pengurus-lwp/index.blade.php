@extends('layouts.lwp')

@section('title', 'Daftar Pengurus LWP PCNU')
@section('page_title', 'Daftar Pengurus LWP PCNU')
@section('page_subtitle', 'Hasil entrian formulir pendataan pengurus LWP PCNU se-Jawa Timur beserta dokumen SK Kepengurusan.')

@section('content')
<div class="space-y-8">
    <!-- Top Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Total Entrian -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-nu-green-50 text-nu-green-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Total Entrian Masuk</span>
                <span class="text-2xl font-black text-slate-900 leading-tight">{{ number_format($stats['total_entries'], 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- PCNU Sudah Mengisi -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">PCNU Terdata (Jatim)</span>
                <span class="text-2xl font-black text-slate-900 leading-tight">
                    {{ number_format($stats['unique_pcnu'], 0, ',', '.') }}
                    <span class="text-xs font-bold text-slate-400">/ {{ $stats['total_pcnu_jatim'] }} PCNU</span>
                </span>
            </div>
        </div>

        <!-- Entrian Bulan Ini -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Entrian Bulan Ini</span>
                <span class="text-2xl font-black text-slate-900 leading-tight">{{ number_format($stats['this_month'], 0, ',', '.') }}</span>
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
                <div class="text-xs font-black text-nu-green-700 uppercase tracking-wider">Tautan Form Pendataan Publik</div>
                <div class="text-xs font-semibold text-slate-600 mt-0.5 break-all">{{ route('lwp-pengurus.form') }}</div>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" id="copyPublicFormLink" data-url="{{ route('lwp-pengurus.form') }}" class="px-4 py-2.5 bg-white border border-nu-green-200 text-nu-green-700 hover:bg-nu-green-100 rounded-xl text-xs font-black transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span>Salin Tautan</span>
            </button>
            <a href="{{ route('lwp-pengurus.form') }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-xl text-xs font-black transition-all flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Buka Form
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden relative">
        <!-- Horizontal Loading Progress Bar -->
        <div id="pengurusProgressBar" class="absolute top-0 left-0 right-0 h-1 bg-nu-green-500 transition-all duration-300 transform scale-x-0 origin-left z-20"></div>

        <!-- Toolbar Search & Filter -->
        <search class="block p-4 sm:px-8 sm:py-6 border-b border-slate-50">
            <form id="pengurusFilterForm" method="GET" action="{{ route('lwp.pengurus-lwp.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-5">
                    <label for="searchPengurus" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1.5">Cari Data Pengurus</label>
                    <div class="relative">
                        <input type="search"
                               id="searchPengurus"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nama PCNU, ketua, sekretaris, atau no. HP..."
                               class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200/80 rounded-2xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-nu-green-500 focus:bg-white transition-all placeholder:text-slate-400">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="md:col-span-4">
                    <label for="filterPcnu" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1.5">Filter LWP PCNU</label>
                    <select id="filterPcnu"
                            name="pcnu_id"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200/80 rounded-2xl text-xs font-bold text-slate-700 focus:outline-none focus:border-nu-green-500 focus:bg-white transition-all">
                        <option value="">Semua LWP PCNU se-Jawa Timur</option>
                        @foreach($pcnus as $pcnu)
                            <option value="{{ $pcnu->ID_PCNU }}" {{ (string) $pcnuId === (string) $pcnu->ID_PCNU ? 'selected' : '' }}>
                                LWP {{ $pcnu->NAMA_PCNU }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3 flex items-center gap-2">
                    <button type="submit" class="flex-1 px-4 py-3 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-2xl text-xs font-black transition-all shadow-sm">
                        Terapkan
                    </button>
                    <button type="button" id="btnResetFilter" class="px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl text-xs font-bold transition-all">
                        Reset
                    </button>
                </div>
            </form>
        </search>

        <!-- Data Table Container -->
        <div id="pengurusTableContainer" class="transition-opacity duration-200">
            @include('lwp.pengurus-lwp.partials._table', ['items' => $items])
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('pengurusFilterForm');
    const searchInput = document.getElementById('searchPengurus');
    const pcnuSelect = document.getElementById('filterPcnu');
    const btnReset = document.getElementById('btnResetFilter');
    const container = document.getElementById('pengurusTableContainer');
    const progressBar = document.getElementById('pengurusProgressBar');
    const copyBtn = document.getElementById('copyPublicFormLink');

    let currentUrl = window.location.href;
    let searchTimer = null;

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

    function loadPengurusData(url) {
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
            Swal.fire({
                icon: 'error',
                title: 'Gagal Memuat Data',
                text: 'Terjadi kesalahan saat mengambil daftar pengurus LWP.'
            });
        });
    }

    function buildFilterUrl(page) {
        const params = new URLSearchParams();
        const q = searchInput.value.trim();
        const pcnu = pcnuSelect.value;
        if (q) params.set('search', q);
        if (pcnu) params.set('pcnu_id', pcnu);
        if (page && page > 1) params.set('page', page);
        const qs = params.toString();
        return `{{ route('lwp.pengurus-lwp.index') }}${qs ? '?' + qs : ''}`;
    }

    function bindDynamicHandlers() {
        // Pagination links inside container
        container.querySelectorAll('a[data-ajax-page]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                loadPengurusData(this.href);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        // Delete buttons inside container
        container.querySelectorAll('button[data-delete-id]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-delete-id');
                const nama = this.getAttribute('data-delete-name');
                const url = this.getAttribute('data-delete-url');

                Swal.fire({
                    title: 'Hapus Data Pengurus?',
                    html: `Data <strong>${nama}</strong> beserta file SK PDF-nya akan dihapus permanen.`,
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
                                text: data.message || 'Data berhasil dihapus.',
                                timer: 1800,
                                showConfirmButton: false
                            });
                            loadPengurusData(currentUrl);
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
        loadPengurusData(buildFilterUrl(1));
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            loadPengurusData(buildFilterUrl(1));
        }, 400);
    });

    pcnuSelect.addEventListener('change', function () {
        loadPengurusData(buildFilterUrl(1));
    });

    btnReset.addEventListener('click', function () {
        searchInput.value = '';
        pcnuSelect.value = '';
        loadPengurusData(`{{ route('lwp.pengurus-lwp.index') }}`);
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
