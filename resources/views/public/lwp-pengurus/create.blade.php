<x-public-layout>
    @section('title', 'Pendataan Pengurus LWP PCNU Jawa Timur')

    <div class="pb-12 pt-32 bg-surface-50 min-h-screen" style="padding-top: 7.5rem;">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Back Link -->
            <div class="mb-6">
                <a href="{{ route('pendataan-wakaf.menu') }}" class="inline-flex items-center gap-2 text-xs font-bold text-surface-500 hover:text-nu-green-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Menu Pendataan Wakaf
                </a>
            </div>

            <!-- Header Section -->
            <div class="text-center mb-10">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-nu-green-50 border border-nu-green-100 text-nu-green-700 text-[11px] font-black uppercase tracking-widest mb-4">
                    <span class="w-2 h-2 rounded-full bg-nu-green-600" aria-hidden="true"></span>
                    PW LWP NU Jawa Timur
                </div>
                <h1 id="form-heading" class="text-3xl md:text-4xl font-black text-surface-900 tracking-tight">
                    Pendataan Pengurus LWP
                </h1>
                <p class="text-surface-500 mt-3 font-medium text-sm md:text-base max-w-xl mx-auto">
                    Formulir pendataan pengurus <strong class="text-nu-green-700 font-bold">LWP PCNU se-Jawa Timur</strong> beserta dokumen SK Kepengurusan resmi (format PDF).
                </p>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-[2rem] shadow-card overflow-hidden border border-surface-100 relative">
                <!-- Top Card Upload Progress Bar -->
                <div id="topProgressTrack" class="absolute top-0 left-0 right-0 h-1.5 bg-surface-100 overflow-hidden hidden" aria-hidden="true">
                    <div id="topProgressBar" class="h-full bg-nu-green-600 transition-all duration-200 ease-out" style="width: 0%"></div>
                </div>

                <!-- Flash Success (Non-JS Fallback) -->
                @if(session('success'))
                    <div class="m-6 md:m-8 mb-0 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-start gap-3" role="status">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Dynamic Status / Error Banner -->
                <div id="formAlertBanner" class="hidden mx-6 md:mx-10 mt-8 p-4 rounded-2xl border text-sm font-semibold flex items-start gap-3" role="status" aria-live="polite"></div>

                <!-- Success Confirmation View (Hidden until AJAX success) -->
                <div id="successPanel" class="hidden p-8 md:p-12 text-center" tabindex="-1">
                    <div class="w-20 h-20 rounded-full bg-emerald-50 border-4 border-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-black text-surface-900">Data Berhasil Disimpan!</h2>
                    <p id="successMessageText" class="text-surface-500 text-sm mt-2 max-w-md mx-auto">
                        Terima kasih, data pengurus LWP PCNU telah tercatat pada sistem kami.
                    </p>

                    <div class="mt-8 bg-surface-50 rounded-2xl p-6 border border-surface-100 text-left space-y-3 text-sm">
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">LWP PCNU</span>
                            <span id="sum-pcnu" class="font-black text-nu-green-700"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Ketua</span>
                            <span id="sum-ketua" class="font-bold text-surface-900"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Sekretaris</span>
                            <span id="sum-sekretaris" class="font-bold text-surface-900"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Dokumen SK</span>
                            <span id="sum-sk" class="font-semibold text-surface-700 break-all"></span>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <button type="button" id="btnSubmitAnother" class="w-full sm:w-auto px-6 py-3.5 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-nu-green-600/20">
                            Input Data Pengurus Lainnya
                        </button>
                        <a href="{{ route('pendataan-wakaf.menu') }}" class="w-full sm:w-auto px-6 py-3.5 bg-surface-100 hover:bg-surface-200 text-surface-700 rounded-xl font-bold text-sm transition-all">
                            Kembali ke Menu Pendataan Wakaf
                        </a>
                    </div>
                </div>

                <!-- Registration Form -->
                <form id="pengurusLwpForm"
                      method="POST"
                      action="{{ route('lwp-pengurus.store') }}"
                      enctype="multipart/form-data"
                      aria-labelledby="form-heading"
                      novalidate
                      class="p-6 sm:p-8 md:p-12 space-y-7">
                    @csrf

                    <!-- Honeypot field for spam protection -->
                    <div class="sr-only" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- Section 1: Pilihan LWP PCNU -->
                    <fieldset class="space-y-5">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">1</span>
                            Identitas LWP PCNU
                        </legend>

                        <div class="space-y-1.5">
                            <label for="pcnu_id" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                Pilihan LWP PCNU se-Jawa Timur <span class="text-red-500" aria-hidden="true">*</span>
                            </label>
                            <select id="pcnu_id"
                                    name="pcnu_id"
                                    required
                                    aria-describedby="hint-pcnu_id error-pcnu_id"
                                    class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-semibold focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <option value="">-- Pilih LWP PCNU se-Jawa Timur --</option>
                                @foreach($pcnus as $pcnu)
                                    <option value="{{ $pcnu->ID_PCNU }}" {{ old('pcnu_id') == $pcnu->ID_PCNU ? 'selected' : '' }}>
                                        LWP {{ $pcnu->NAMA_PCNU }}
                                    </option>
                                @endforeach
                            </select>
                            <p id="hint-pcnu_id" class="text-xs text-surface-400">
                                Pilih cabang LWP PCNU wilayah Jawa Timur sesuai SK kepengurusan.
                            </p>
                            <p id="error-pcnu_id" class="text-xs font-bold text-red-600 {{ $errors->has('pcnu_id') ? '' : 'hidden' }}" role="alert">
                                {{ $errors->first('pcnu_id') }}
                            </p>
                        </div>
                    </fieldset>

                    <!-- Section 2: Data Pengurus Inti -->
                    <fieldset class="space-y-5">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">2</span>
                            Data Ketua &amp; Sekretaris LWP PCNU
                        </legend>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Ketua -->
                            <div class="space-y-1.5">
                                <label for="nama_ketua" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Nama Ketua <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <input type="text"
                                       id="nama_ketua"
                                       name="nama_ketua"
                                       value="{{ old('nama_ketua') }}"
                                       required
                                       maxlength="150"
                                       autocomplete="name"
                                       enterkeyhint="next"
                                       aria-describedby="error-nama_ketua"
                                       placeholder="Nama lengkap Ketua LWP PCNU"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="error-nama_ketua" class="text-xs font-bold text-red-600 {{ $errors->has('nama_ketua') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('nama_ketua') }}
                                </p>
                            </div>

                            <!-- No HP Ketua -->
                            <div class="space-y-1.5">
                                <label for="hp_ketua" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    No. HP / WhatsApp Ketua <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <input type="tel"
                                       id="hp_ketua"
                                       name="hp_ketua"
                                       value="{{ old('hp_ketua') }}"
                                       required
                                       maxlength="30"
                                       inputmode="tel"
                                       autocomplete="tel"
                                       enterkeyhint="next"
                                       pattern="[0-9+\-\s()]{8,25}"
                                       aria-describedby="hint-hp_ketua error-hp_ketua"
                                       placeholder="Contoh: 081234567890"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="hint-hp_ketua" class="text-xs text-surface-400">Nomor aktif yang terhubung WhatsApp.</p>
                                <p id="error-hp_ketua" class="text-xs font-bold text-red-600 {{ $errors->has('hp_ketua') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('hp_ketua') }}
                                </p>
                            </div>

                            <!-- Nama Sekretaris -->
                            <div class="space-y-1.5">
                                <label for="nama_sekretaris" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Nama Sekretaris <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <input type="text"
                                       id="nama_sekretaris"
                                       name="nama_sekretaris"
                                       value="{{ old('nama_sekretaris') }}"
                                       required
                                       maxlength="150"
                                       enterkeyhint="next"
                                       aria-describedby="error-nama_sekretaris"
                                       placeholder="Nama lengkap Sekretaris LWP PCNU"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="error-nama_sekretaris" class="text-xs font-bold text-red-600 {{ $errors->has('nama_sekretaris') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('nama_sekretaris') }}
                                </p>
                            </div>

                            <!-- No HP Sekretaris -->
                            <div class="space-y-1.5">
                                <label for="hp_sekretaris" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    No. HP / WhatsApp Sekretaris <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <input type="tel"
                                       id="hp_sekretaris"
                                       name="hp_sekretaris"
                                       value="{{ old('hp_sekretaris') }}"
                                       required
                                       maxlength="30"
                                       inputmode="tel"
                                       enterkeyhint="done"
                                       pattern="[0-9+\-\s()]{8,25}"
                                       aria-describedby="hint-hp_sekretaris error-hp_sekretaris"
                                       placeholder="Contoh: 081234567890"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="hint-hp_sekretaris" class="text-xs text-surface-400">Nomor aktif yang terhubung WhatsApp.</p>
                                <p id="error-hp_sekretaris" class="text-xs font-bold text-red-600 {{ $errors->has('hp_sekretaris') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('hp_sekretaris') }}
                                </p>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 3: Upload SK Kepengurusan -->
                    <fieldset class="space-y-4">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">3</span>
                            Dokumen SK Kepengurusan
                        </legend>

                        <div class="space-y-2">
                            <label for="file_sk" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                Upload SK Kepengurusan LWP PCNU (File PDF) <span class="text-red-500" aria-hidden="true">*</span>
                            </label>

                            <div id="dropzoneSk" class="relative rounded-2xl border-2 border-dashed border-surface-300 bg-surface-50/70 hover:border-nu-green-500 hover:bg-nu-green-50/30 transition-all p-6 text-center">
                                <input type="file"
                                       id="file_sk"
                                       name="file_sk"
                                       accept="application/pdf,.pdf"
                                       required
                                       aria-describedby="hint-file_sk error-file_sk"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                                <div id="dropzonePlaceholder" class="space-y-2 pointer-events-none">
                                    <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mx-auto">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="text-sm font-bold text-surface-800">
                                        Klik untuk memilih file PDF atau seret ke sini
                                    </div>
                                    <p id="hint-file_sk" class="text-xs text-surface-500">
                                        Hanya menerima format <strong class="text-surface-700">.PDF</strong> dengan ukuran maksimal <strong class="text-surface-700">10 MB</strong>.
                                    </p>
                                </div>

                                <!-- File Preview State -->
                                <div id="filePreviewBox" class="hidden relative z-20 flex items-center justify-between gap-3 bg-white p-3.5 rounded-xl border border-nu-green-200 shadow-sm text-left">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0 font-black text-[10px]">
                                            PDF
                                        </div>
                                        <div class="min-w-0">
                                            <p id="filePreviewName" class="text-sm font-bold text-surface-900 truncate"></p>
                                            <p id="filePreviewSize" class="text-xs text-surface-500"></p>
                                        </div>
                                    </div>
                                    <button type="button" id="btnRemoveFile" class="px-3 py-1.5 rounded-lg text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 transition-colors shrink-0">
                                        Ganti / Hapus
                                    </button>
                                </div>
                            </div>

                            <p id="error-file_sk" class="text-xs font-bold text-red-600 {{ $errors->has('file_sk') ? '' : 'hidden' }}" role="alert">
                                {{ $errors->first('file_sk') }}
                            </p>
                        </div>
                    </fieldset>

                    <!-- Submit Button with Embedded Progress Bar & Spinner -->
                    <div class="pt-4 border-t border-surface-100">
                        <button type="submit"
                                id="submitBtn"
                                class="relative w-full overflow-hidden min-h-[54px] px-6 py-4 rounded-2xl bg-nu-green-600 hover:bg-nu-green-700 active:scale-[0.99] text-white font-black text-sm uppercase tracking-widest shadow-lg shadow-nu-green-600/25 transition-all disabled:opacity-80 disabled:cursor-not-allowed focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-nu-green-600">
                            <!-- Button Progress Bar Fill Overlay -->
                            <span id="btnProgressFill"
                                  class="absolute inset-y-0 left-0 bg-nu-green-700/90 transition-all duration-150 ease-out pointer-events-none"
                                  style="width: 0%"
                                  aria-hidden="true"></span>
                            <!-- Bottom Highlight Progress Strip inside Button -->
                            <span id="btnProgressStrip"
                                  class="absolute bottom-0 left-0 h-1 bg-nu-gold-500 transition-all duration-150 ease-out pointer-events-none"
                                  style="width: 0%"
                                  aria-hidden="true"></span>

                            <!-- Button Content -->
                            <span class="relative z-10 inline-flex items-center justify-center gap-3">
                                <svg id="btnSpinner" class="hidden w-5 h-5 animate-spin text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <svg id="btnSaveIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                <span id="btnLabel">Simpan Data Pengurus LWP</span>
                            </span>
                        </button>
                        <p class="text-[11px] text-surface-400 text-center mt-3">
                            Pastikan seluruh data dan file SK Kepengurusan (PDF) sudah benar sebelum menekan tombol simpan.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Modern non-intrusive invalid state after user interaction */
        #pengurusLwpForm input:user-invalid,
        #pengurusLwpForm select:user-invalid {
            border-color: #dc2626;
        }
        #pengurusLwpForm input:focus-visible,
        #pengurusLwpForm select:focus-visible {
            outline: 2px solid #006400;
            outline-offset: 2px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('pengurusLwpForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnSpinner = document.getElementById('btnSpinner');
            const btnSaveIcon = document.getElementById('btnSaveIcon');
            const btnLabel = document.getElementById('btnLabel');
            const btnProgressFill = document.getElementById('btnProgressFill');
            const btnProgressStrip = document.getElementById('btnProgressStrip');
            const topProgressTrack = document.getElementById('topProgressTrack');
            const topProgressBar = document.getElementById('topProgressBar');
            const alertBanner = document.getElementById('formAlertBanner');
            const successPanel = document.getElementById('successPanel');
            const btnSubmitAnother = document.getElementById('btnSubmitAnother');

            const fileInput = document.getElementById('file_sk');
            const dropzoneSk = document.getElementById('dropzoneSk');
            const dropzonePlaceholder = document.getElementById('dropzonePlaceholder');
            const filePreviewBox = document.getElementById('filePreviewBox');
            const filePreviewName = document.getElementById('filePreviewName');
            const filePreviewSize = document.getElementById('filePreviewSize');
            const btnRemoveFile = document.getElementById('btnRemoveFile');

            const MAX_FILE_BYTES = 10 * 1024 * 1024; // 10 MB
            const PHONE_REGEX = /^[0-9+\-\s()]{8,25}$/;
            const fieldIds = ['pcnu_id', 'nama_ketua', 'hp_ketua', 'nama_sekretaris', 'hp_sekretaris', 'file_sk'];

            function formatBytes(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }

            function setFieldError(fieldId, message) {
                const input = document.getElementById(fieldId);
                const errEl = document.getElementById('error-' + fieldId);
                if (input) {
                    input.setAttribute('aria-invalid', 'true');
                    if (fieldId === 'file_sk') {
                        dropzoneSk.classList.add('border-red-500', 'bg-red-50/40');
                        dropzoneSk.classList.remove('border-surface-300');
                    } else {
                        input.classList.add('border-red-500', 'ring-1', 'ring-red-500');
                        input.classList.remove('border-surface-300');
                    }
                }
                if (errEl) {
                    errEl.textContent = message;
                    errEl.classList.remove('hidden');
                }
            }

            function clearFieldError(fieldId) {
                const input = document.getElementById(fieldId);
                const errEl = document.getElementById('error-' + fieldId);
                if (input) {
                    input.removeAttribute('aria-invalid');
                    if (fieldId === 'file_sk') {
                        dropzoneSk.classList.remove('border-red-500', 'bg-red-50/40');
                        dropzoneSk.classList.add('border-surface-300');
                    } else {
                        input.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
                        input.classList.add('border-surface-300');
                    }
                }
                if (errEl) {
                    errEl.textContent = '';
                    errEl.classList.add('hidden');
                }
            }

            function clearAllErrors() {
                fieldIds.forEach(clearFieldError);
                alertBanner.classList.add('hidden');
                alertBanner.textContent = '';
            }

            function showBanner(type, message) {
                alertBanner.className = 'mx-6 md:mx-10 mt-8 p-4 rounded-2xl border text-sm font-semibold flex items-start gap-3';
                if (type === 'error') {
                    alertBanner.classList.add('bg-red-50', 'border-red-200', 'text-red-700');
                } else {
                    alertBanner.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-800');
                }
                alertBanner.textContent = message;
                alertBanner.classList.remove('hidden');
            }

            function validateField(fieldId) {
                const el = document.getElementById(fieldId);
                if (!el) return true;

                if (fieldId === 'pcnu_id') {
                    if (!el.value) {
                        setFieldError(fieldId, 'Silakan pilih LWP PCNU se-Jawa Timur.');
                        return false;
                    }
                } else if (fieldId === 'nama_ketua') {
                    if (!el.value.trim()) {
                        setFieldError(fieldId, 'Nama Ketua wajib diisi.');
                        return false;
                    }
                } else if (fieldId === 'nama_sekretaris') {
                    if (!el.value.trim()) {
                        setFieldError(fieldId, 'Nama Sekretaris wajib diisi.');
                        return false;
                    }
                } else if (fieldId === 'hp_ketua' || fieldId === 'hp_sekretaris') {
                    const label = fieldId === 'hp_ketua' ? 'No. HP Ketua' : 'No. HP Sekretaris';
                    const val = el.value.trim();
                    if (!val) {
                        setFieldError(fieldId, label + ' wajib diisi.');
                        return false;
                    }
                    if (!PHONE_REGEX.test(val)) {
                        setFieldError(fieldId, 'Format ' + label + ' tidak valid (minimal 8 digit angka).');
                        return false;
                    }
                } else if (fieldId === 'file_sk') {
                    if (!el.files || el.files.length === 0) {
                        setFieldError(fieldId, 'File SK Kepengurusan LWP PCNU (PDF) wajib diunggah.');
                        return false;
                    }
                    const file = el.files[0];
                    const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                    if (!isPdf) {
                        setFieldError(fieldId, 'File SK harus berformat PDF (.pdf).');
                        return false;
                    }
                    if (file.size > MAX_FILE_BYTES) {
                        setFieldError(fieldId, 'Ukuran file SK melebihi batas maksimal 10 MB.');
                        return false;
                    }
                }

                clearFieldError(fieldId);
                return true;
            }

            // Validate on blur (after interaction) and clear error on input
            fieldIds.forEach(function (id) {
                const el = document.getElementById(id);
                if (!el) return;
                let touched = false;

                el.addEventListener('input', function () {
                    touched = true;
                    clearFieldError(id);
                });
                el.addEventListener('change', function () {
                    touched = true;
                    clearFieldError(id);
                    if (id === 'pcnu_id' || id === 'file_sk') {
                        validateField(id);
                    }
                });
                el.addEventListener('blur', function () {
                    if (touched) {
                        validateField(id);
                    }
                });
            });

            // File input preview & drag-drop visual highlight
            function updateFilePreview() {
                if (fileInput.files && fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    filePreviewName.textContent = file.name;
                    filePreviewSize.textContent = formatBytes(file.size);
                    dropzonePlaceholder.classList.add('hidden');
                    filePreviewBox.classList.remove('hidden');
                } else {
                    filePreviewName.textContent = '';
                    filePreviewSize.textContent = '';
                    filePreviewBox.classList.add('hidden');
                    dropzonePlaceholder.classList.remove('hidden');
                }
            }

            fileInput.addEventListener('change', updateFilePreview);

            btnRemoveFile.addEventListener('click', function () {
                fileInput.value = '';
                updateFilePreview();
                clearFieldError('file_sk');
                fileInput.focus();
            });

            ['dragenter', 'dragover'].forEach(function (evtName) {
                dropzoneSk.addEventListener(evtName, function () {
                    dropzoneSk.classList.add('border-nu-green-600', 'bg-nu-green-50/50');
                });
            });
            ['dragleave', 'drop'].forEach(function (evtName) {
                dropzoneSk.addEventListener(evtName, function () {
                    dropzoneSk.classList.remove('border-nu-green-600', 'bg-nu-green-50/50');
                });
            });

            // Loading / Progress UI helpers
            function setSavingState(isSaving, percent) {
                if (isSaving) {
                    const pct = typeof percent === 'number' ? Math.max(0, Math.min(100, percent)) : 0;
                    submitBtn.disabled = true;
                    submitBtn.setAttribute('aria-busy', 'true');
                    btnSpinner.classList.remove('hidden');
                    btnSaveIcon.classList.add('hidden');
                    topProgressTrack.classList.remove('hidden');

                    btnProgressFill.style.width = pct + '%';
                    btnProgressStrip.style.width = pct + '%';
                    topProgressBar.style.width = pct + '%';

                    if (pct >= 100) {
                        btnLabel.textContent = 'Memproses Data...';
                    } else if (pct > 0) {
                        btnLabel.textContent = 'Menyimpan... ' + pct + '%';
                    } else {
                        btnLabel.textContent = 'Menyimpan Data...';
                    }
                } else {
                    submitBtn.disabled = false;
                    submitBtn.removeAttribute('aria-busy');
                    btnSpinner.classList.add('hidden');
                    btnSaveIcon.classList.remove('hidden');
                    btnLabel.textContent = 'Simpan Data Pengurus LWP';
                    btnProgressFill.style.width = '0%';
                    btnProgressStrip.style.width = '0%';
                    topProgressBar.style.width = '0%';
                    topProgressTrack.classList.add('hidden');
                }
            }

            // AJAX Form Submission with real upload progress via XMLHttpRequest
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                clearAllErrors();

                // Client-side validation gate
                let firstInvalidEl = null;
                fieldIds.forEach(function (id) {
                    const valid = validateField(id);
                    if (!valid && !firstInvalidEl) {
                        firstInvalidEl = document.getElementById(id);
                    }
                });

                if (firstInvalidEl) {
                    showBanner('error', 'Mohon lengkapi atau perbaiki data yang ditandai merah terlebih dahulu.');
                    firstInvalidEl.focus();
                    firstInvalidEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                const formData = new FormData(form);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    || form.querySelector('input[name="_token"]')?.value
                    || '';

                setSavingState(true, 5);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');
                if (csrfToken) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                }

                xhr.upload.addEventListener('progress', function (evt) {
                    if (evt.lengthComputable && evt.total > 0) {
                        const pct = Math.round((evt.loaded / evt.total) * 100);
                        setSavingState(true, pct);
                    }
                });

                xhr.addEventListener('load', function () {
                    let payload = null;
                    try {
                        payload = JSON.parse(xhr.responseText);
                    } catch (err) {
                        payload = null;
                    }

                    if (xhr.status >= 200 && xhr.status < 300 && payload && payload.success) {
                        setSavingState(false);

                        const d = payload.data || {};
                        document.getElementById('successMessageText').textContent = payload.message || 'Data pengurus LWP berhasil disimpan.';
                        document.getElementById('sum-pcnu').textContent = d.nama_lwp_pcnu || '-';
                        document.getElementById('sum-ketua').textContent = (d.nama_ketua || '-') + ' (' + (d.hp_ketua || '-') + ')';
                        document.getElementById('sum-sekretaris').textContent = (d.nama_sekretaris || '-') + ' (' + (d.hp_sekretaris || '-') + ')';
                        document.getElementById('sum-sk').textContent = d.file_sk_original_name || 'SK Kepengurusan.pdf';

                        form.reset();
                        updateFilePreview();
                        form.classList.add('hidden');
                        successPanel.classList.remove('hidden');
                        successPanel.focus();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                        return;
                    }

                    setSavingState(false);

                    if (xhr.status === 422 && payload && payload.errors) {
                        let firstServerInvalid = null;
                        Object.keys(payload.errors).forEach(function (field) {
                            const msg = Array.isArray(payload.errors[field])
                                ? payload.errors[field][0]
                                : payload.errors[field];
                            setFieldError(field, msg);
                            if (!firstServerInvalid) {
                                firstServerInvalid = document.getElementById(field);
                            }
                        });
                        showBanner('error', payload.message || 'Terdapat kesalahan pada isian formulir. Silakan periksa kembali.');
                        if (firstServerInvalid) {
                            firstServerInvalid.focus();
                            firstServerInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    } else if (xhr.status === 413) {
                        setFieldError('file_sk', 'Ukuran file SK terlalu besar untuk server. Gunakan file PDF maksimal 10 MB.');
                        showBanner('error', 'Ukuran file yang diunggah melebihi batas server.');
                        fileInput.focus();
                    } else {
                        const msg = (payload && payload.message)
                            ? payload.message
                            : 'Terjadi kesalahan saat menyimpan data. Silakan coba beberapa saat lagi.';
                        showBanner('error', msg);
                    }
                });

                xhr.addEventListener('error', function () {
                    setSavingState(false);
                    showBanner('error', 'Gagal terhubung ke server. Periksa koneksi internet Anda lalu coba lagi.');
                });

                xhr.addEventListener('abort', function () {
                    setSavingState(false);
                    showBanner('error', 'Proses penyimpanan dibatalkan.');
                });

                xhr.send(formData);
            });

            btnSubmitAnother.addEventListener('click', function () {
                clearAllErrors();
                successPanel.classList.add('hidden');
                form.classList.remove('hidden');
                document.getElementById('pcnu_id').focus();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    </script>
</x-public-layout>
