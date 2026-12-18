<x-public-layout>
    @section('title', 'Pendataan Tanah Wakaf yang Akan Diajukan ke BPN')

    <div class="pb-12 pt-32 bg-surface-50 min-h-screen" style="padding-top: 7.5rem;">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Back Link -->
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('pendataan-wakaf.menu') }}" class="inline-flex items-center gap-2 text-xs font-bold text-surface-500 hover:text-nu-green-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Menu Pendataan Tanah Wakaf
                </a>
                <span class="text-[11px] font-bold text-surface-400">
                    Rujukan: Permen ATR/Kepala BPN Nomor 2 Tahun 2017
                </span>
            </div>

            <!-- Header Section -->
            <div class="text-center mb-10">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-nu-green-50 border border-nu-green-100 text-nu-green-700 text-[11px] font-black uppercase tracking-widest mb-4">
                    <span class="w-2 h-2 rounded-full bg-nu-green-600" aria-hidden="true"></span>
                    Persiapan Berkas Pendaftaran Tanah Wakaf ke BPN
                </div>
                <h1 id="form-heading" class="text-3xl md:text-4xl font-black text-surface-900 tracking-tight">
                    Pendataan Tanah Wakaf Akan Diajukan ke BPN
                </h1>
                <p class="text-surface-500 mt-3 font-medium text-sm md:text-base max-w-2xl mx-auto">
                    Pilih jenis tanah wakaf, lengkapi lokasi bidang tanah, dan unggah dokumen persyaratan sesuai <strong class="text-nu-green-700 font-bold">Permen ATR/BPN No. 2 Tahun 2017</strong>. Jika dokumen belum tersedia, unduh template Word/PDF untuk diisi dan diunggah kembali.
                </p>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-[2rem] shadow-card overflow-hidden border border-surface-100 relative">
                <!-- Top Card Progress Bar -->
                <div id="topProgressTrack" class="absolute top-0 left-0 right-0 h-1.5 bg-surface-100 overflow-hidden hidden" aria-hidden="true">
                    <div id="topProgressBar" class="h-full bg-nu-green-600 transition-all duration-200 ease-out" style="width: 0%"></div>
                </div>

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

                <!-- Success Panel -->
                <div id="successPanel" class="hidden p-8 md:p-12 text-center" tabindex="-1">
                    <div class="w-20 h-20 rounded-full bg-emerald-50 border-4 border-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-black text-surface-900">Pendataan Berhasil Disimpan!</h2>
                    <p id="successMessageText" class="text-surface-500 text-sm mt-2 max-w-lg mx-auto">
                        Data tanah wakaf dan dokumen persyaratan Anda telah tercatat untuk diverifikasi sebelum pengajuan ke Kantor Pertanahan (BPN).
                    </p>

                    <div class="mt-8 bg-surface-50 rounded-2xl p-6 border border-surface-100 text-left space-y-3 text-sm">
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Kode Pendataan</span>
                            <span id="sum-kode" class="font-black text-nu-green-700 font-mono text-base"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Jenis Tanah</span>
                            <span id="sum-jenis" class="font-bold text-surface-900 sm:text-right"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Pemohon / Wakif</span>
                            <span id="sum-pemohon" class="font-bold text-surface-900 sm:text-right"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Letak Bidang Tanah</span>
                            <span id="sum-lokasi" class="font-bold text-surface-800 sm:text-right"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Luas &amp; Penggunaan</span>
                            <span id="sum-luas" class="font-bold text-surface-900 sm:text-right"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Kelengkapan Dokumen</span>
                            <span id="sum-docs" class="font-black text-emerald-700 sm:text-right"></span>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <button type="button" id="btnSubmitAnother" class="w-full sm:w-auto px-6 py-3.5 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-nu-green-600/20">
                            Input Bidang Tanah Lainnya
                        </button>
                        <a href="{{ route('pendataan-wakaf.menu') }}" class="w-full sm:w-auto px-6 py-3.5 bg-surface-100 hover:bg-surface-200 text-surface-700 rounded-xl font-bold text-sm transition-all">
                            Kembali ke Menu Pendataan
                        </a>
                    </div>
                </div>

                <!-- Main Form -->
                <form id="pengajuanBpnForm"
                      method="POST"
                      action="{{ route('pengajuan-bpn.store') }}"
                      enctype="multipart/form-data"
                      aria-labelledby="form-heading"
                      novalidate
                      class="p-6 sm:p-8 md:p-12 space-y-8">
                    @csrf

                    <!-- Honeypot -->
                    <div class="sr-only" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- SECTION 1: Jenis Tanah Wakaf -->
                    <fieldset class="space-y-5">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">1</span>
                            Jenis Tanah yang Akan Didaftarkan Wakaf
                        </legend>

                        <div class="space-y-1.5">
                            <label for="jenis_tanah" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                Pilih Jenis / Status Tanah <span class="text-red-500" aria-hidden="true">*</span>
                            </label>
                            <select id="jenis_tanah"
                                    name="jenis_tanah"
                                    required
                                    aria-describedby="hint-jenis_tanah error-jenis_tanah"
                                    class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-semibold focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <option value="">-- Pilih Jenis Tanah Wakaf (6 Kategori Permen ATR/BPN No. 2/2017) --</option>
                                @foreach($jenisTanahSpec as $key => $spec)
                                    <option value="{{ $key }}" {{ old('jenis_tanah') === $key ? 'selected' : '' }}>
                                        {{ $spec['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            <p id="hint-jenis_tanah" class="text-xs text-surface-400">
                                Daftar dokumen persyaratan dan template surat akan otomatis menyesuaikan jenis tanah yang dipilih.
                            </p>
                            <p id="error-jenis_tanah" class="text-xs font-bold text-red-600 {{ $errors->has('jenis_tanah') ? '' : 'hidden' }}" role="alert">
                                {{ $errors->first('jenis_tanah') }}
                            </p>
                        </div>

                        <!-- Dynamic Info Box for Selected Jenis Tanah -->
                        <div id="jenisTanahInfoCard" class="hidden rounded-2xl bg-nu-green-50 border border-nu-green-200 p-5 space-y-3 text-xs text-surface-700">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span id="info-dasar-pasal" class="font-black text-nu-green-800 uppercase tracking-wider text-[11px]"></span>
                                <span id="info-selama-lamanya" class="px-2.5 py-1 rounded-full bg-white border border-nu-green-200 text-nu-green-800 font-bold text-[11px]"></span>
                            </div>
                            <p><strong class="text-surface-900">Ketentuan Khusus:</strong> <span id="info-ketentuan"></span></p>
                            <p><strong class="text-surface-900">Alur di BPN:</strong> <span id="info-prosedur"></span></p>

                            <!-- Conditional options for HM -->
                            <div id="opt-wakaf-sebagian" class="hidden pt-2 border-t border-nu-green-200">
                                <label class="inline-flex items-start gap-2.5 cursor-pointer select-none">
                                    <input type="checkbox" id="wakaf_sebagian" name="wakaf_sebagian" value="1" {{ old('wakaf_sebagian') ? 'checked' : '' }} class="mt-0.5 w-4 h-4 rounded" style="accent-color: #006400;">
                                    <span class="font-semibold text-surface-800">Hanya sebagian dari bidang Hak Milik yang diwakafkan <span class="text-surface-500 font-normal">(wajib pengukuran &amp; pemisahan sertipikat terlebih dahulu)</span></span>
                                </label>
                            </div>

                            <!-- Conditional options for HGU/HGB/HP atas TN -->
                            <div id="opt-catatan-izin" class="hidden pt-2 border-t border-nu-green-200">
                                <label class="inline-flex items-start gap-2.5 cursor-pointer select-none">
                                    <input type="checkbox" id="memuat_catatan_izin" name="memuat_catatan_izin" value="1" {{ old('memuat_catatan_izin') ? 'checked' : '' }} class="mt-0.5 w-4 h-4 rounded" style="accent-color: #006400;">
                                    <span class="font-semibold text-surface-800">Sertipikat memuat catatan wajib izin pengalihan <span class="text-surface-500 font-normal">(wajib melampirkan Izin Pejabat Berwenang sebelum AIW ditandatangani)</span></span>
                                </label>
                            </div>
                        </div>
                    </fieldset>

                    <!-- SECTION 2: Identitas Pemohon & Data Aset -->
                    <fieldset class="space-y-5">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">2</span>
                            Identitas Pemohon &amp; Data Bidang Tanah
                        </legend>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1.5">
                                <label for="nama_pemohon" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Nama Pemohon / Pengurus Nazhir <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <input type="text"
                                       id="nama_pemohon"
                                       name="nama_pemohon"
                                       value="{{ old('nama_pemohon') }}"
                                       required
                                       maxlength="150"
                                       autocomplete="name"
                                       enterkeyhint="next"
                                       aria-describedby="error-nama_pemohon"
                                       placeholder="Nama lengkap penanggung jawab berkas"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="error-nama_pemohon" class="text-xs font-bold text-red-600 {{ $errors->has('nama_pemohon') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('nama_pemohon') }}
                                </p>
                            </div>

                            <div class="space-y-1.5">
                                <label for="no_hp" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    No. HP / WhatsApp Aktif <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <input type="tel"
                                       id="no_hp"
                                       name="no_hp"
                                       value="{{ old('no_hp') }}"
                                       required
                                       inputmode="tel"
                                       autocomplete="tel"
                                       maxlength="40"
                                       enterkeyhint="next"
                                       aria-describedby="error-no_hp"
                                       placeholder="Contoh: 081234567890"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="error-no_hp" class="text-xs font-bold text-red-600 {{ $errors->has('no_hp') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('no_hp') }}
                                </p>
                            </div>

                            <div class="space-y-1.5">
                                <label for="nama_wakif" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Nama Wakif <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <input type="text"
                                       id="nama_wakif"
                                       name="nama_wakif"
                                       value="{{ old('nama_wakif') }}"
                                       required
                                       maxlength="150"
                                       enterkeyhint="next"
                                       aria-describedby="error-nama_wakif"
                                       placeholder="Nama pihak yang mewakafkan tanah"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="error-nama_wakif" class="text-xs font-bold text-red-600 {{ $errors->has('nama_wakif') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('nama_wakif') }}
                                </p>
                            </div>

                            <div class="space-y-1.5">
                                <label for="nama_nazhir" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Nama Nazhir
                                </label>
                                <input type="text"
                                       id="nama_nazhir"
                                       name="nama_nazhir"
                                       value="{{ old('nama_nazhir', 'Perkumpulan Nahdlatul Ulama') }}"
                                       maxlength="150"
                                       enterkeyhint="next"
                                       aria-describedby="hint-nama_nazhir error-nama_nazhir"
                                       placeholder="Contoh: Perkumpulan Nahdlatul Ulama"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="hint-nama_nazhir" class="text-xs text-surface-400">Sertipikat Tanah Wakaf akan diterbitkan atas nama Nazhir ini.</p>
                                <p id="error-nama_nazhir" class="text-xs font-bold text-red-600 {{ $errors->has('nama_nazhir') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('nama_nazhir') }}
                                </p>
                            </div>

                            <div class="space-y-1.5">
                                <label for="luas" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Luas Tanah (m²) <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number"
                                           id="luas"
                                           name="luas"
                                           value="{{ old('luas') }}"
                                           required
                                           step="0.01"
                                           min="0.01"
                                           inputmode="decimal"
                                           enterkeyhint="next"
                                           aria-describedby="error-luas"
                                           placeholder="Contoh: 500"
                                           class="w-full pl-4 pr-14 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-black text-surface-400 pointer-events-none">m²</span>
                                </div>
                                <p id="error-luas" class="text-xs font-bold text-red-600 {{ $errors->has('luas') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('luas') }}
                                </p>
                            </div>

                            <div class="space-y-1.5">
                                <label for="penggunaan" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Penggunaan / Peruntukan <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <select id="penggunaan"
                                        name="penggunaan"
                                        required
                                        aria-describedby="error-penggunaan"
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                    <option value="">-- Pilih Penggunaan --</option>
                                    @foreach($usages as $u)
                                        <option value="{{ $u->PENGGUNAAN }}" {{ old('penggunaan') === $u->PENGGUNAAN ? 'selected' : '' }}>
                                            {{ $u->PENGGUNAAN }}
                                        </option>
                                    @endforeach
                                    <option value="__LAINNYA__" {{ old('penggunaan') === '__LAINNYA__' ? 'selected' : '' }}>Lainnya (Tulis Sendiri)</option>
                                </select>
                                <p id="error-penggunaan" class="text-xs font-bold text-red-600 {{ $errors->has('penggunaan') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('penggunaan') }}
                                </p>
                            </div>
                        </div>

                        <div id="penggunaanLainnyaWrap" class="{{ old('penggunaan') === '__LAINNYA__' ? '' : 'hidden' }} space-y-1.5">
                            <label for="penggunaan_lainnya" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                Sebutkan Jenis Penggunaan <span class="text-red-500" aria-hidden="true">*</span>
                            </label>
                            <input type="text"
                                   id="penggunaan_lainnya"
                                   name="penggunaan_lainnya"
                                   value="{{ old('penggunaan_lainnya') }}"
                                   maxlength="150"
                                   aria-describedby="error-penggunaan_lainnya"
                                   placeholder="Contoh: Klinik NU, TPQ, Kantor MWC NU..."
                                   class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                            <p id="error-penggunaan_lainnya" class="text-xs font-bold text-red-600 {{ $errors->has('penggunaan_lainnya') ? '' : 'hidden' }}" role="alert">
                                {{ $errors->first('penggunaan_lainnya') }}
                            </p>
                        </div>
                    </fieldset>

                    <!-- SECTION 3: Lokasi Bidang Tanah -->
                    <fieldset class="space-y-5">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">3</span>
                            Lokasi Bidang Tanah
                        </legend>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Provinsi -->
                            <div class="space-y-1.5">
                                <label for="provinsi_id" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Provinsi <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <select id="provinsi_id"
                                        name="provinsi_id"
                                        required
                                        aria-describedby="error-provinsi_id"
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->kode_lokasi }}" {{ (old('provinsi_id', $defaultProvinsi) == $prov->kode_lokasi) ? 'selected' : '' }}>
                                            {{ $prov->nama_lokasi }}
                                        </option>
                                    @endforeach
                                </select>
                                <p id="error-provinsi_id" class="text-xs font-bold text-red-600 {{ $errors->has('provinsi_id') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('provinsi_id') }}
                                </p>
                            </div>

                            <!-- Kabupaten / Kota -->
                            <div class="space-y-1.5">
                                <label for="kabupaten_id" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Kabupaten / Kota <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <select id="kabupaten_id"
                                        name="kabupaten_id"
                                        required
                                        {{ $defaultKabupatens->isEmpty() ? 'disabled' : '' }}
                                        aria-describedby="error-kabupaten_id"
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all {{ $defaultKabupatens->isEmpty() ? 'bg-surface-100 cursor-not-allowed' : 'bg-white' }}">
                                    <option value="">-- Pilih Kabupaten / Kota --</option>
                                    @foreach($defaultKabupatens as $kab)
                                        <option value="{{ $kab->kode_lokasi }}" {{ old('kabupaten_id') == $kab->kode_lokasi ? 'selected' : '' }}>
                                            {{ $kab->nama_lokasi }}
                                        </option>
                                    @endforeach
                                </select>
                                <p id="error-kabupaten_id" class="text-xs font-bold text-red-600 {{ $errors->has('kabupaten_id') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('kabupaten_id') }}
                                </p>
                            </div>

                            <!-- Kecamatan -->
                            <div class="space-y-1.5">
                                <label for="kecamatan_id" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Kecamatan <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <select id="kecamatan_id"
                                        name="kecamatan_id"
                                        required
                                        disabled
                                        aria-describedby="error-kecamatan_id"
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-surface-100 border border-surface-300 text-surface-900 text-base font-medium cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                    <option value="">-- Pilih Kecamatan --</option>
                                </select>
                                <p id="error-kecamatan_id" class="text-xs font-bold text-red-600 {{ $errors->has('kecamatan_id') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('kecamatan_id') }}
                                </p>
                            </div>

                            <!-- Desa / Kelurahan -->
                            <div class="space-y-1.5">
                                <label for="kelurahan_id" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Desa / Kelurahan <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <select id="kelurahan_id"
                                        name="kelurahan_id"
                                        required
                                        disabled
                                        aria-describedby="error-kelurahan_id"
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-surface-100 border border-surface-300 text-surface-900 text-base font-medium cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                    <option value="">-- Pilih Desa / Kelurahan --</option>
                                </select>
                                <p id="error-kelurahan_id" class="text-xs font-bold text-red-600 {{ $errors->has('kelurahan_id') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('kelurahan_id') }}
                                </p>
                            </div>
                        </div>

                        <!-- Alamat Lengkap -->
                        <div class="space-y-1.5">
                            <label for="alamat" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                Alamat Lengkap Bidang Tanah <span class="text-red-500" aria-hidden="true">*</span>
                            </label>
                            <textarea id="alamat"
                                      name="alamat"
                                      rows="3"
                                      required
                                      maxlength="1000"
                                      autocomplete="street-address"
                                      aria-describedby="hint-alamat error-alamat"
                                      placeholder="Tulis nama jalan, dusun, RT/RW, atau patokan lokasi bidang tanah..."
                                      class="w-full px-4 py-3 rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">{{ old('alamat') }}</textarea>
                            <p id="hint-alamat" class="text-xs text-surface-400">Cantumkan RT/RW, Dusun, atau batas terdekat agar memudahkan pengecekan lokasi.</p>
                            <p id="error-alamat" class="text-xs font-bold text-red-600 {{ $errors->has('alamat') ? '' : 'hidden' }}" role="alert">
                                {{ $errors->first('alamat') }}
                            </p>
                        </div>
                    </fieldset>

                    <!-- SECTION 4: Upload Dokumen Persyaratan & Template -->
                    <fieldset class="space-y-5">
                        <legend class="text-base font-black text-surface-900 flex items-center justify-between gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">4</span>
                                Upload Dokumen Persyaratan &amp; Unduh Template
                            </span>
                            <span id="docCompletenessBadge" class="hidden px-3 py-1 rounded-full bg-surface-100 text-surface-700 text-xs font-black">
                                0 / 0 Dokumen
                            </span>
                        </legend>

                        <!-- Placeholder when Jenis Tanah not chosen yet -->
                        <div id="docsEmptyState" class="rounded-2xl border-2 border-dashed border-surface-200 bg-surface-50 p-8 text-center">
                            <svg class="w-10 h-10 text-surface-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-sm font-bold text-surface-600">Pilih Jenis Tanah pada Bagian 1 terlebih dahulu</p>
                            <p class="text-xs text-surface-400 mt-1">Daftar dokumen yang dipersyaratkan beserta tombol download template (Word &amp; PDF) akan muncul otomatis sesuai jenis tanah.</p>
                        </div>

                        <!-- Helper note when Jenis Tanah selected -->
                        <div id="docsHelperBanner" class="hidden p-4 rounded-2xl bg-amber-50/80 border border-amber-200/80 text-xs text-amber-900 space-y-1">
                            <p class="font-bold">Petunjuk Pengisian &amp; Pengunggahan Dokumen:</p>
                            <ul class="list-disc list-inside space-y-0.5 font-medium">
                                <li>Format file yang diterima: <strong>PDF, JPG, PNG, WEBP, DOC, atau DOCX</strong> (maks. <strong>5 MB</strong> per dokumen).</li>
                                <li>Jika dokumen belum ada, klik tombol <strong>Template Word (.docx)</strong> atau <strong>PDF</strong> di masing-masing dokumen (otomatis terisi data yang sudah Anda ketik di atas), lalu isi, tanda tangani, scan/foto, dan unggah kembali.</li>
                                <li>Anda tetap dapat menyimpan pendataan sekarang meskipun sebagian berkas masih dalam proses dilengkapi.</li>
                            </ul>
                        </div>

                        <!-- Dynamic Document Upload Cards Container -->
                        <div id="documentsContainer" class="space-y-4"></div>
                    </fieldset>

                    <!-- SECTION 5: Catatan Tambahan -->
                    <fieldset class="space-y-4">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">5</span>
                            Catatan Tambahan (Opsional)
                        </legend>
                        <div class="space-y-1.5">
                            <label for="catatan" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                Keterangan / Kendala Lapangan
                            </label>
                            <textarea id="catatan"
                                      name="catatan"
                                      rows="2"
                                      maxlength="1500"
                                      placeholder="Misal: AIW sedang proses di KUA, menunggu pengukuran BPN, dsb..."
                                      class="w-full px-4 py-3 rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">{{ old('catatan') }}</textarea>
                        </div>
                    </fieldset>

                    <!-- Submit Button + Progress -->
                    <div class="pt-4 border-t border-surface-100 space-y-4">
                        <div id="uploadProgressWrap" class="hidden space-y-1.5">
                            <div class="flex justify-between text-xs font-bold text-nu-green-700">
                                <span id="uploadProgressLabel">Mengunggah berkas &amp; menyimpan data...</span>
                                <span id="uploadProgressPct">0%</span>
                            </div>
                            <div class="w-full h-2.5 bg-surface-100 rounded-full overflow-hidden">
                                <div id="uploadProgressFill" class="h-full bg-nu-green-600 transition-all duration-200 rounded-full" style="width: 0%"></div>
                            </div>
                        </div>

                        <button type="submit"
                                id="btnSubmitForm"
                                class="w-full py-4 px-6 bg-nu-green-600 hover:bg-nu-green-700 disabled:opacity-60 disabled:cursor-not-allowed text-white rounded-2xl font-black text-sm uppercase tracking-widest transition-all shadow-xl shadow-nu-green-600/20 flex items-center justify-center gap-3">
                            <svg id="submitSpinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span id="submitBtnText">Simpan Pendataan Pengajuan ke BPN</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Native Modal Dialog: Pratinjau Template PDF sebelum Download -->
    <style>
        dialog#templatePdfPreviewDialog {
            width: min(94vw, 960px);
            height: 88vh;
            max-width: 960px;
            max-height: 88vh;
            margin: auto;
            padding: 0;
            border: 1px solid #cbd5e1;
            border-radius: 1.5rem;
            background: #ffffff;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);
            overflow: hidden;
        }
        dialog#templatePdfPreviewDialog[open] {
            display: flex;
            flex-direction: column;
        }
        dialog#templatePdfPreviewDialog:modal {
            overscroll-behavior: contain;
        }
        dialog#templatePdfPreviewDialog::backdrop {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            overflow: hidden;
            overscroll-behavior: contain;
        }
        .tpl-modal-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem 1rem;
            padding: 1rem 1.5rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .tpl-modal-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }
        .tpl-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.55rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.78rem;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }
        .tpl-btn--word {
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .tpl-btn--word:hover {
            background-color: #dbeafe;
            border-color: #93c5fd;
        }
        .tpl-btn--pdf {
            background-color: #006400;
            color: #ffffff;
            border: 1px solid #006400;
        }
        .tpl-btn--pdf:hover {
            background-color: #004d00;
            border-color: #004d00;
        }
        .tpl-btn--pdf-outline {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .tpl-btn--pdf-outline:hover {
            background-color: #fee2e2;
            border-color: #fca5a5;
        }
        .tpl-btn--sm {
            padding: 0.42rem 0.8rem;
            font-size: 0.75rem;
            border-radius: 0.6rem;
        }
        .tpl-close-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .tpl-close-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        .tpl-modal-body {
            flex: 1;
            position: relative;
            background: #f1f5f9;
            padding: 0.75rem;
            min-height: 0;
        }
        .tpl-modal-iframe {
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 0.75rem;
            background: #ffffff;
        }
    </style>

    <dialog id="templatePdfPreviewDialog" closedby="any" aria-labelledby="tplPreviewTitle">
        <div class="tpl-modal-header">
            <div style="min-width: 0; flex: 1;">
                <h1 id="tplPreviewTitle" class="text-sm font-black text-surface-900 truncate">Pratinjau Template Dokumen PDF</h1>
                <p class="text-xs text-surface-500">Periksa isi template sebelum mengunduh untuk dicetak atau diedit.</p>
            </div>
            <div class="tpl-modal-actions">
                <a id="tplPreviewDownloadDocx" href="#" class="tpl-btn tpl-btn--word">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Download Word (.docx)
                </a>
                <a id="tplPreviewDownloadPdf" href="#" class="tpl-btn tpl-btn--pdf">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download PDF
                </a>
                <form method="dialog" style="margin: 0;">
                    <button type="submit" value="close" class="tpl-close-btn" aria-label="Tutup pratinjau template">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        <div class="tpl-modal-body">
            <div id="tplPreviewLoading" class="flex items-center justify-center h-full text-xs font-bold text-surface-500">
                Memuat pratinjau PDF...
            </div>
            <iframe id="tplPreviewIframe" src="about:blank" title="Pratinjau Template PDF" class="tpl-modal-iframe hidden"></iframe>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const JENIS_SPEC = @json($jenisTanahSpec);
            const TEMPLATE_BASE_URL = @json(url('/pengajuan-tanah-wakaf-bpn/template'));
            const LOCATIONS_URL = @json(route('land-waqf.locations'));

            const form = document.getElementById('pengajuanBpnForm');
            const jenisSelect = document.getElementById('jenis_tanah');
            const infoCard = document.getElementById('jenisTanahInfoCard');
            const optWakafSebagian = document.getElementById('opt-wakaf-sebagian');
            const optCatatanIzin = document.getElementById('opt-catatan-izin');
            const cbCatatanIzin = document.getElementById('memuat_catatan_izin');
            const docsEmptyState = document.getElementById('docsEmptyState');
            const docsHelperBanner = document.getElementById('docsHelperBanner');
            const docsContainer = document.getElementById('documentsContainer');
            const completenessBadge = document.getElementById('docCompletenessBadge');

            const penggunaanSelect = document.getElementById('penggunaan');
            const penggunaanLainnyaWrap = document.getElementById('penggunaanLainnyaWrap');
            const penggunaanLainnyaInput = document.getElementById('penggunaan_lainnya');

            const alertBanner = document.getElementById('formAlertBanner');
            const successPanel = document.getElementById('successPanel');
            const btnSubmit = document.getElementById('btnSubmitForm');
            const submitSpinner = document.getElementById('submitSpinner');
            const submitBtnText = document.getElementById('submitBtnText');
            const topProgressTrack = document.getElementById('topProgressTrack');
            const topProgressBar = document.getElementById('topProgressBar');
            const uploadProgressWrap = document.getElementById('uploadProgressWrap');
            const uploadProgressFill = document.getElementById('uploadProgressFill');
            const uploadProgressPct = document.getElementById('uploadProgressPct');

            // ── Penggunaan Lainnya toggle ─────────────────────────────────
            function togglePenggunaanLainnya() {
                const isOther = penggunaanSelect.value === '__LAINNYA__';
                penggunaanLainnyaWrap.classList.toggle('hidden', !isOther);
                penggunaanLainnyaInput.required = isOther;
                if (!isOther) {
                    penggunaanLainnyaInput.value = '';
                }
            }
            penggunaanSelect.addEventListener('change', togglePenggunaanLainnya);
            togglePenggunaanLainnya();

            // ── Cascading Location Dropdowns ──────────────────────────────
            const locLevels = [
                { id: 'provinsi_id', placeholder: '-- Pilih Provinsi --', length: 2 },
                { id: 'kabupaten_id', placeholder: '-- Pilih Kabupaten / Kota --', length: 5 },
                { id: 'kecamatan_id', placeholder: '-- Pilih Kecamatan --', length: 8 },
                { id: 'kelurahan_id', placeholder: '-- Pilih Desa / Kelurahan --', length: 13 },
            ];

            locLevels.forEach((level, index) => {
                const el = document.getElementById(level.id);
                if (!el) return;
                el.addEventListener('change', function () {
                    const value = this.value;
                    clearFieldError(level.id);

                    for (let i = index + 1; i < locLevels.length; i++) {
                        const child = document.getElementById(locLevels[i].id);
                        child.innerHTML = `<option value="">${locLevels[i].placeholder}</option>`;
                        child.disabled = true;
                        child.classList.add('bg-surface-100', 'cursor-not-allowed');
                        child.classList.remove('bg-white');
                    }

                    if (value && index < locLevels.length - 1) {
                        const next = locLevels[index + 1];
                        const nextEl = document.getElementById(next.id);
                        nextEl.innerHTML = '<option value="">Memuat data wilayah...</option>';

                        fetch(`${LOCATIONS_URL}?parent=${encodeURIComponent(value)}&length=${next.length}`)
                            .then((res) => res.json())
                            .then((rows) => {
                                nextEl.innerHTML = `<option value="">${next.placeholder}</option>`;
                                rows.forEach((loc) => {
                                    const opt = document.createElement('option');
                                    opt.value = loc.kode_lokasi;
                                    opt.textContent = loc.nama_lokasi;
                                    nextEl.appendChild(opt);
                                });
                                nextEl.disabled = false;
                                nextEl.classList.remove('bg-surface-100', 'cursor-not-allowed');
                                nextEl.classList.add('bg-white');
                            })
                            .catch(() => {
                                nextEl.innerHTML = `<option value="">${next.placeholder}</option>`;
                            });
                    }
                });
            });

            // ── Build prefill query string for template downloads ─────────
            function getSelectedText(selectId) {
                const el = document.getElementById(selectId);
                if (!el || !el.value) return '';
                const opt = el.options[el.selectedIndex];
                return opt ? opt.textContent.trim() : '';
            }

            function buildTemplateUrl(templateKey, format, preview = false) {
                const params = new URLSearchParams();
                params.set('format', format);
                if (preview) {
                    params.set('preview', '1');
                }

                const pairs = {
                    nama_pemohon: document.getElementById('nama_pemohon')?.value || '',
                    no_hp: document.getElementById('no_hp')?.value || '',
                    nama_wakif: document.getElementById('nama_wakif')?.value || '',
                    nama_nazhir: document.getElementById('nama_nazhir')?.value || '',
                    luas: document.getElementById('luas')?.value || '',
                    penggunaan: penggunaanSelect.value === '__LAINNYA__'
                        ? (penggunaanLainnyaInput.value || '')
                        : (penggunaanSelect.value || ''),
                    alamat: document.getElementById('alamat')?.value || '',
                    provinsi: getSelectedText('provinsi_id'),
                    kabupaten: getSelectedText('kabupaten_id'),
                    kecamatan: getSelectedText('kecamatan_id'),
                    kelurahan: getSelectedText('kelurahan_id'),
                    jenis_tanah_label: JENIS_SPEC[jenisSelect.value]?.label || '',
                };

                Object.entries(pairs).forEach(([k, val]) => {
                    if (val.trim() !== '') params.set(k, val.trim());
                });

                return `${TEMPLATE_BASE_URL}/${encodeURIComponent(templateKey)}?${params.toString()}`;
            }

            // ── Render Dynamic Document Upload Cards ──────────────────────
            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function updateCompletenessCounter() {
                const spec = JENIS_SPEC[jenisSelect.value];
                if (!spec) {
                    completenessBadge.classList.add('hidden');
                    return;
                }
                const memuatIzin = cbCatatanIzin && cbCatatanIzin.checked;
                let totalReq = 0;
                let filledReq = 0;

                spec.documents.forEach((doc) => {
                    const isReq = doc.required || (doc.conditional && memuatIzin);
                    if (isReq) {
                        totalReq++;
                        const inp = document.getElementById(`dokumen_${doc.key}`);
                        if (inp && inp.files && inp.files.length > 0) {
                            filledReq++;
                        }
                    }
                });

                completenessBadge.classList.remove('hidden');
                completenessBadge.textContent = `${filledReq} / ${totalReq} Dokumen Wajib Siap`;
                if (filledReq === totalReq && totalReq > 0) {
                    completenessBadge.className = 'px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-black';
                } else {
                    completenessBadge.className = 'px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-black';
                }
            }

            function renderDocumentsForJenis() {
                const val = jenisSelect.value;
                const spec = JENIS_SPEC[val];

                if (!spec) {
                    infoCard.classList.add('hidden');
                    docsEmptyState.classList.remove('hidden');
                    docsHelperBanner.classList.add('hidden');
                    docsContainer.innerHTML = '';
                    completenessBadge.classList.add('hidden');
                    return;
                }

                // Update info card
                document.getElementById('info-dasar-pasal').textContent = spec.dasar_pasal;
                document.getElementById('info-selama-lamanya').textContent = 'Selama-lamanya: ' + spec.selama_lamanya;
                document.getElementById('info-ketentuan').textContent = spec.ketentuan_khusus;
                document.getElementById('info-prosedur').textContent = spec.prosedur_ringkas;
                infoCard.classList.remove('hidden');

                optWakafSebagian.classList.toggle('hidden', val !== 'hak_milik');
                optCatatanIzin.classList.toggle('hidden', val !== 'hgu_hgb_hp_tn');

                docsEmptyState.classList.add('hidden');
                docsHelperBanner.classList.remove('hidden');

                const memuatIzin = val === 'hgu_hgb_hp_tn' && cbCatatanIzin.checked;

                docsContainer.innerHTML = spec.documents.map((doc, idx) => {
                    const isReq = doc.required || (doc.conditional && memuatIzin);
                    const badgeHtml = isReq
                        ? '<span class="px-2.5 py-0.5 rounded-full bg-nu-green-100 text-nu-green-800 text-[10px] font-black uppercase tracking-wider">Wajib BPN</span>'
                        : '<span class="px-2.5 py-0.5 rounded-full bg-surface-100 text-surface-600 text-[10px] font-black uppercase tracking-wider">Kondisional</span>';

                    const templateHtml = doc.has_template
                        ? `
                        <div class="mt-3 pt-3 border-t border-surface-100 flex flex-wrap items-center justify-between gap-2">
                            <span class="text-[11px] font-semibold text-surface-500">
                                Belum punya dokumen ini? Unduh template untuk diisi lalu unggah kembali:
                            </span>
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button"
                                        data-template-key="${escapeHtml(doc.template_key)}"
                                        data-template-format="docx"
                                        class="btn-download-template tpl-btn tpl-btn--word tpl-btn--sm">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    Template Word (.docx)
                                </button>
                                <button type="button"
                                        data-template-key="${escapeHtml(doc.template_key)}"
                                        data-template-format="pdf"
                                        data-template-title="${escapeHtml(doc.template_label || doc.label)}"
                                        class="btn-download-template tpl-btn tpl-btn--pdf-outline tpl-btn--sm">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    Preview &amp; Template PDF
                                </button>
                            </div>
                        </div>`
                        : '';

                    return `
                    <div class="rounded-2xl border border-surface-200 bg-white p-5 hover:border-nu-green-300 transition-all" data-doc-card="${escapeHtml(doc.key)}">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div class="space-y-1 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="w-6 h-6 rounded-md bg-surface-100 text-surface-700 text-xs font-black inline-flex items-center justify-center">${idx + 1}</span>
                                    <label for="dokumen_${escapeHtml(doc.key)}" class="text-sm font-black text-surface-900">
                                        ${escapeHtml(doc.label)}
                                    </label>
                                    ${badgeHtml}
                                </div>
                                <p class="text-xs text-surface-500 pl-8">${escapeHtml(doc.description)}</p>
                            </div>
                            <div class="sm:w-64 shrink-0 pl-8 sm:pl-0">
                                <input type="file"
                                       id="dokumen_${escapeHtml(doc.key)}"
                                       name="dokumen[${escapeHtml(doc.key)}]"
                                       accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,application/pdf,image/*"
                                       class="doc-file-input block w-full text-xs text-surface-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-nu-green-50 file:text-nu-green-700 hover:file:bg-nu-green-100 cursor-pointer">
                                <div id="file-info-${escapeHtml(doc.key)}" class="hidden mt-1.5 flex items-center justify-between gap-2 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg">
                                    <span class="truncate" data-filename></span>
                                    <button type="button" data-clear-doc="${escapeHtml(doc.key)}" class="text-red-500 hover:text-red-700 shrink-0 font-black" aria-label="Hapus file">×</button>
                                </div>
                                <p id="error-dokumen.${escapeHtml(doc.key)}" class="text-xs font-bold text-red-600 mt-1 hidden" role="alert"></p>
                            </div>
                        </div>
                        ${templateHtml}
                    </div>`;
                }).join('');

                updateCompletenessCounter();
            }

            jenisSelect.addEventListener('change', function () {
                clearFieldError('jenis_tanah');
                renderDocumentsForJenis();
            });

            if (cbCatatanIzin) {
                cbCatatanIzin.addEventListener('change', renderDocumentsForJenis);
            }

            // ── Template PDF Preview Modal ────────────────────────────────
            const tplDialog = document.getElementById('templatePdfPreviewDialog');
            const tplTitle = document.getElementById('tplPreviewTitle');
            const tplIframe = document.getElementById('tplPreviewIframe');
            const tplLoading = document.getElementById('tplPreviewLoading');
            const tplDownloadPdf = document.getElementById('tplPreviewDownloadPdf');
            const tplDownloadDocx = document.getElementById('tplPreviewDownloadDocx');

            if (tplDialog && !('closedBy' in HTMLDialogElement.prototype)) {
                const isOutside = (ev) => {
                    const r = tplDialog.getBoundingClientRect();
                    return ev.clientX < r.left || ev.clientX > r.right || ev.clientY < r.top || ev.clientY > r.bottom;
                };
                let downOut = false;
                tplDialog.addEventListener('pointerdown', (ev) => { downOut = isOutside(ev); });
                tplDialog.addEventListener('pointerup', (ev) => { if (downOut && isOutside(ev)) tplDialog.close(); });
            }

            if (tplDialog) {
                tplDialog.addEventListener('close', () => {
                    tplIframe.src = 'about:blank';
                    tplIframe.classList.add('hidden');
                    tplLoading.classList.remove('hidden');
                    tplDialog.returnValue = '';
                });
            }

            if (tplIframe) {
                tplIframe.addEventListener('load', () => {
                    if (tplIframe.src && tplIframe.src !== 'about:blank') {
                        tplLoading.classList.add('hidden');
                        tplIframe.classList.remove('hidden');
                    }
                });
            }

            function openTemplatePdfPreview(templateKey, titleText) {
                if (!tplDialog) {
                    window.location.href = buildTemplateUrl(templateKey, 'pdf', false);
                    return;
                }
                tplTitle.textContent = titleText || 'Pratinjau Template Dokumen PDF';
                tplDownloadPdf.href = buildTemplateUrl(templateKey, 'pdf', false);
                tplDownloadDocx.href = buildTemplateUrl(templateKey, 'docx', false);
                tplIframe.classList.add('hidden');
                tplLoading.classList.remove('hidden');
                tplIframe.src = buildTemplateUrl(templateKey, 'pdf', true);
                tplDialog.showModal();
            }

            // Event delegation for template download/preview, file selection, and clear file
            docsContainer.addEventListener('click', function (e) {
                const tplBtn = e.target.closest('.btn-download-template');
                if (tplBtn) {
                    const key = tplBtn.dataset.templateKey;
                    const fmt = tplBtn.dataset.templateFormat || 'docx';
                    if (fmt === 'pdf') {
                        openTemplatePdfPreview(key, tplBtn.dataset.templateTitle || 'Pratinjau Template Dokumen PDF');
                    } else {
                        window.location.href = buildTemplateUrl(key, fmt, false);
                    }
                    return;
                }

                const clearBtn = e.target.closest('[data-clear-doc]');
                if (clearBtn) {
                    const key = clearBtn.dataset.clearDoc;
                    const inp = document.getElementById(`dokumen_${key}`);
                    const info = document.getElementById(`file-info-${key}`);
                    if (inp) inp.value = '';
                    if (info) info.classList.add('hidden');
                    updateCompletenessCounter();
                }
            });

            docsContainer.addEventListener('change', function (e) {
                const inp = e.target.closest('.doc-file-input');
                if (!inp) return;
                const key = inp.id.replace('dokumen_', '');
                const info = document.getElementById(`file-info-${key}`);
                const errEl = document.getElementById(`error-dokumen.${key}`);
                if (errEl) {
                    errEl.textContent = '';
                    errEl.classList.add('hidden');
                }

                const file = inp.files && inp.files[0];
                if (!file) {
                    if (info) info.classList.add('hidden');
                    updateCompletenessCounter();
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    inp.value = '';
                    if (info) info.classList.add('hidden');
                    if (errEl) {
                        errEl.textContent = 'Ukuran file melebihi batas maksimal 5 MB.';
                        errEl.classList.remove('hidden');
                    }
                    updateCompletenessCounter();
                    return;
                }

                if (info) {
                    const sizeKb = (file.size / 1024).toFixed(0);
                    info.querySelector('[data-filename]').textContent = `${file.name} (${sizeKb} KB)`;
                    info.classList.remove('hidden');
                }
                updateCompletenessCounter();
            });

            if (jenisSelect.value) {
                renderDocumentsForJenis();
            }

            // ── Validation & Error Helpers ────────────────────────────────
            function showFieldError(fieldName, message) {
                const errEl = document.getElementById(`error-${fieldName}`);
                if (errEl) {
                    errEl.textContent = message;
                    errEl.classList.remove('hidden');
                }
                const fieldId = fieldName.startsWith('dokumen.')
                    ? fieldName.replace('dokumen.', 'dokumen_')
                    : fieldName;
                const input = document.getElementById(fieldId);
                if (input) {
                    input.setAttribute('aria-invalid', 'true');
                    input.classList.add('border-red-500');
                }
            }

            function clearFieldError(fieldName) {
                const errEl = document.getElementById(`error-${fieldName}`);
                if (errEl) {
                    errEl.textContent = '';
                    errEl.classList.add('hidden');
                }
                const input = document.getElementById(fieldName);
                if (input) {
                    input.removeAttribute('aria-invalid');
                    input.classList.remove('border-red-500');
                }
            }

            function clearAllErrors() {
                alertBanner.classList.add('hidden');
                alertBanner.innerHTML = '';
                form.querySelectorAll('[id^="error-"]').forEach((el) => {
                    el.textContent = '';
                    el.classList.add('hidden');
                });
                form.querySelectorAll('[aria-invalid="true"]').forEach((el) => {
                    el.removeAttribute('aria-invalid');
                    el.classList.remove('border-red-500');
                });
            }

            function showAlert(type, message) {
                const isError = type === 'error';
                alertBanner.className = isError
                    ? 'mx-6 md:mx-10 mt-8 p-4 rounded-2xl border bg-red-50 border-red-200 text-red-700 text-sm font-semibold flex items-start gap-3'
                    : 'mx-6 md:mx-10 mt-8 p-4 rounded-2xl border bg-emerald-50 border-emerald-200 text-emerald-800 text-sm font-semibold flex items-start gap-3';
                alertBanner.textContent = message;
                alertBanner.classList.remove('hidden');
            }

            // Clear errors on input once user fixes them
            ['nama_pemohon', 'no_hp', 'nama_wakif', 'luas', 'penggunaan', 'penggunaan_lainnya', 'alamat'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('input', () => clearFieldError(id));
                    el.addEventListener('change', () => clearFieldError(id));
                }
            });

            // ── AJAX Submit with Upload Progress Bar ──────────────────────
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                clearAllErrors();

                // Client-side required check with focus routing
                const requiredChecks = [
                    { id: 'jenis_tanah', msg: 'Pilih jenis tanah wakaf terlebih dahulu.' },
                    { id: 'nama_pemohon', msg: 'Nama pemohon wajib diisi.' },
                    { id: 'no_hp', msg: 'No. HP / WhatsApp wajib diisi.' },
                    { id: 'nama_wakif', msg: 'Nama Wakif wajib diisi.' },
                    { id: 'luas', msg: 'Luas tanah wajib diisi (lebih dari 0).' },
                    { id: 'penggunaan', msg: 'Pilih penggunaan tanah.' },
                    { id: 'provinsi_id', msg: 'Pilih provinsi.' },
                    { id: 'kabupaten_id', msg: 'Pilih kabupaten / kota.' },
                    { id: 'kecamatan_id', msg: 'Pilih kecamatan.' },
                    { id: 'kelurahan_id', msg: 'Pilih desa / kelurahan.' },
                    { id: 'alamat', msg: 'Alamat lengkap bidang tanah wajib diisi.' },
                ];

                if (penggunaanSelect.value === '__LAINNYA__') {
                    requiredChecks.push({ id: 'penggunaan_lainnya', msg: 'Sebutkan jenis penggunaan tanah.' });
                }

                let firstInvalidEl = null;
                requiredChecks.forEach((chk) => {
                    const el = document.getElementById(chk.id);
                    const val = el ? String(el.value || '').trim() : '';
                    const invalid = val === '' || (chk.id === 'luas' && parseFloat(val) <= 0);
                    if (invalid) {
                        showFieldError(chk.id, chk.msg);
                        if (!firstInvalidEl && el) firstInvalidEl = el;
                    }
                });

                if (firstInvalidEl) {
                    showAlert('error', 'Mohon lengkapi kolom wajib yang ditandai merah.');
                    firstInvalidEl.focus();
                    firstInvalidEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                // Disable button & show progress
                btnSubmit.disabled = true;
                submitSpinner.classList.remove('hidden');
                submitBtnText.textContent = 'Mengunggah & Menyimpan...';
                topProgressTrack.classList.remove('hidden');
                topProgressBar.style.width = '10%';
                uploadProgressWrap.classList.remove('hidden');
                uploadProgressFill.style.width = '10%';
                uploadProgressPct.textContent = '10%';

                const xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');

                xhr.upload.addEventListener('progress', function (ev) {
                    if (ev.lengthComputable) {
                        const pct = Math.min(95, Math.max(10, Math.round((ev.loaded / ev.total) * 100)));
                        topProgressBar.style.width = pct + '%';
                        uploadProgressFill.style.width = pct + '%';
                        uploadProgressPct.textContent = pct + '%';
                    }
                });

                xhr.addEventListener('load', function () {
                    btnSubmit.disabled = false;
                    submitSpinner.classList.add('hidden');
                    submitBtnText.textContent = 'Simpan Pendataan Pengajuan ke BPN';
                    topProgressBar.style.width = '100%';
                    uploadProgressFill.style.width = '100%';
                    uploadProgressPct.textContent = '100%';

                    let payload = null;
                    try {
                        payload = JSON.parse(xhr.responseText);
                    } catch (_) {
                        payload = null;
                    }

                    if (xhr.status >= 200 && xhr.status < 300 && payload && payload.success) {
                        const d = payload.data;
                        document.getElementById('successMessageText').textContent = payload.message;
                        document.getElementById('sum-kode').textContent = d.kode_pengajuan;
                        document.getElementById('sum-jenis').textContent = d.jenis_tanah_label;
                        document.getElementById('sum-pemohon').textContent = `${d.nama_pemohon} (Wakif: ${d.nama_wakif})`;
                        document.getElementById('sum-lokasi').textContent = `${d.alamat} — ${d.letak_tanah}`;
                        document.getElementById('sum-luas').textContent = `${d.luas} • ${d.penggunaan}`;
                        document.getElementById('sum-docs').textContent = `${d.uploaded_required} dari ${d.total_required} dokumen wajib terunggah (${d.status_label})`;

                        form.classList.add('hidden');
                        topProgressTrack.classList.add('hidden');
                        uploadProgressWrap.classList.add('hidden');
                        successPanel.classList.remove('hidden');
                        successPanel.focus();
                        successPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        return;
                    }

                    setTimeout(() => {
                        topProgressTrack.classList.add('hidden');
                        uploadProgressWrap.classList.add('hidden');
                    }, 300);

                    if (payload && payload.errors) {
                        let firstServerInvalid = null;
                        Object.entries(payload.errors).forEach(([field, msgs]) => {
                            const msg = Array.isArray(msgs) ? msgs[0] : String(msgs);
                            showFieldError(field, msg);
                            if (!firstServerInvalid) {
                                const elId = field.startsWith('dokumen.') ? field.replace('dokumen.', 'dokumen_') : field;
                                firstServerInvalid = document.getElementById(elId);
                            }
                        });
                        showAlert('error', payload.message || 'Terdapat kesalahan pada isian formulir.');
                        if (firstServerInvalid) {
                            firstServerInvalid.focus();
                            firstServerInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    } else {
                        showAlert('error', (payload && payload.message) || 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
                    }
                });

                xhr.addEventListener('error', function () {
                    btnSubmit.disabled = false;
                    submitSpinner.classList.add('hidden');
                    submitBtnText.textContent = 'Simpan Pendataan Pengajuan ke BPN';
                    topProgressTrack.classList.add('hidden');
                    uploadProgressWrap.classList.add('hidden');
                    showAlert('error', 'Koneksi terputus saat mengunggah berkas. Periksa internet Anda lalu coba lagi.');
                });

                xhr.send(new FormData(form));
            });

            document.getElementById('btnSubmitAnother').addEventListener('click', function () {
                form.reset();
                renderDocumentsForJenis();
                togglePenggunaanLainnya();
                clearAllErrors();
                successPanel.classList.add('hidden');
                form.classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    </script>
</x-public-layout>
