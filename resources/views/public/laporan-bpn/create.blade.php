<x-public-layout>
    @section('title', 'Pelaporan Berkas Masuk BPN Belum Terproses')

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
                    Monitoring Sertipikasi Wakaf BPN Jawa Timur
                </div>
                <h1 id="form-heading" class="text-3xl md:text-4xl font-black text-surface-900 tracking-tight">
                    Pelaporan Berkas Masuk BPN
                </h1>
                <p class="text-surface-500 mt-3 font-medium text-sm md:text-base max-w-2xl mx-auto">
                    Formulir pelaporan berkas tanah wakaf yang <strong class="text-nu-green-700 font-bold">sudah masuk di Kantor Pertanahan (BPN) Jawa Timur</strong> namun belum terproses sertipikat wakafnya.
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
                    <h2 class="text-2xl font-black text-surface-900">Laporan Berhasil Disimpan!</h2>
                    <p id="successMessageText" class="text-surface-500 text-sm mt-2 max-w-md mx-auto">
                        Terima kasih, laporan berkas masuk BPN telah tercatat untuk ditindaklanjuti.
                    </p>

                    <div class="mt-8 bg-surface-50 rounded-2xl p-6 border border-surface-100 text-left space-y-3 text-sm">
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">No. Berkas / Tgl Kantah</span>
                            <span id="sum-berkas" class="font-black text-nu-green-700"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Nama Pemohon</span>
                            <span id="sum-pemohon" class="font-bold text-surface-900"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Letak Tanah</span>
                            <span id="sum-lokasi" class="font-bold text-surface-800 sm:text-right"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Luas Tanah</span>
                            <span id="sum-luas" class="font-bold text-surface-900"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 pb-3 border-b border-surface-200/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Penggunaan</span>
                            <span id="sum-penggunaan" class="font-bold text-surface-900"></span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                            <span class="text-xs font-bold uppercase tracking-wider text-surface-400">Bukti Pendaftaran</span>
                            <span id="sum-bukti" class="font-semibold text-surface-700 break-all"></span>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <button type="button" id="btnSubmitAnother" class="w-full sm:w-auto px-6 py-3.5 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-nu-green-600/20">
                            Laporkan Berkas Lainnya
                        </button>
                        <a href="{{ route('pendataan-wakaf.menu') }}" class="w-full sm:w-auto px-6 py-3.5 bg-surface-100 hover:bg-surface-200 text-surface-700 rounded-xl font-bold text-sm transition-all">
                            Kembali ke Menu Pendataan Wakaf
                        </a>
                    </div>
                </div>

                <!-- Report Form -->
                <form id="laporanBpnForm"
                      method="POST"
                      action="{{ route('laporan-bpn.store') }}"
                      enctype="multipart/form-data"
                      aria-labelledby="form-heading"
                      novalidate
                      class="p-6 sm:p-8 md:p-12 space-y-7">
                    @csrf

                    <!-- Honeypot -->
                    <div class="sr-only" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- Section 1: Data Berkas & Pemohon -->
                    <fieldset class="space-y-5">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">1</span>
                            Identitas Berkas &amp; Pemohon
                        </legend>

                        <div class="p-3.5 rounded-2xl bg-amber-50/80 border border-amber-200/80 text-xs text-amber-900 font-medium">
                            Isi <strong>No. Berkas BPN</strong> jika sudah tersedia. Apabila belum ada nomor berkas, wajib isi <strong>Tanggal Terima Kantah</strong> (atau isi keduanya bila ada).
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- No Berkas -->
                            <div class="space-y-1.5">
                                <label for="no_berkas" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    No. Berkas BPN
                                </label>
                                <input type="text"
                                       id="no_berkas"
                                       name="no_berkas"
                                       value="{{ old('no_berkas') }}"
                                       maxlength="150"
                                       enterkeyhint="next"
                                       aria-describedby="hint-no_berkas error-no_berkas"
                                       placeholder="Contoh: 12345/2025"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="hint-no_berkas" class="text-xs text-surface-400">Kosongkan bila belum mendapatkan nomor berkas.</p>
                                <p id="error-no_berkas" class="text-xs font-bold text-red-600 {{ $errors->has('no_berkas') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('no_berkas') }}
                                </p>
                            </div>

                            <!-- Tanggal Terima Kantah -->
                            <div class="space-y-1.5">
                                <label for="tgl_terima_kantah" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Tanggal Terima Kantah
                                </label>
                                <input type="date"
                                       id="tgl_terima_kantah"
                                       name="tgl_terima_kantah"
                                       value="{{ old('tgl_terima_kantah') }}"
                                       aria-describedby="hint-tgl_terima_kantah error-tgl_terima_kantah"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="hint-tgl_terima_kantah" class="text-xs text-surface-400">Wajib diisi apabila No. Berkas belum ada.</p>
                                <p id="error-tgl_terima_kantah" class="text-xs font-bold text-red-600 {{ $errors->has('tgl_terima_kantah') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('tgl_terima_kantah') }}
                                </p>
                            </div>

                            <!-- Nama Pemohon -->
                            <div class="md:col-span-2 space-y-1.5">
                                <label for="nama_pemohon" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Nama Pemohon <span class="text-red-500" aria-hidden="true">*</span>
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
                                       placeholder="Nama lengkap pemohon / nazhir / kuasa pemohon"
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="error-nama_pemohon" class="text-xs font-bold text-red-600 {{ $errors->has('nama_pemohon') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('nama_pemohon') }}
                                </p>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 2: Letak Tanah (Dropdown Berjenjang) -->
                    <fieldset class="space-y-5">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">2</span>
                            Letak Tanah Wakaf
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
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-semibold focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->kode_lokasi }}" {{ old('provinsi_id', $defaultProvinsi) == $prov->kode_lokasi ? 'selected' : '' }}>
                                            {{ $prov->nama_lokasi }}
                                        </option>
                                    @endforeach
                                </select>
                                <p id="error-provinsi_id" class="text-xs font-bold text-red-600 {{ $errors->has('provinsi_id') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('provinsi_id') }}
                                </p>
                            </div>

                            <!-- Kota / Kabupaten -->
                            <div class="space-y-1.5">
                                <label for="kabupaten_id" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Kota / Kabupaten <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <select id="kabupaten_id"
                                        name="kabupaten_id"
                                        required
                                        aria-describedby="error-kabupaten_id"
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-semibold focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                    <option value="">-- Pilih Kota / Kabupaten --</option>
                                    @foreach($jatimKabupatens as $kab)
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
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-surface-50 border border-surface-300 text-surface-900 text-base font-semibold focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 cursor-not-allowed transition-all">
                                    <option value="">-- Pilih Kecamatan --</option>
                                </select>
                                <p id="error-kecamatan_id" class="text-xs font-bold text-red-600 {{ $errors->has('kecamatan_id') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('kecamatan_id') }}
                                </p>
                            </div>

                            <!-- Kelurahan / Desa -->
                            <div class="space-y-1.5">
                                <label for="kelurahan_id" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Kelurahan / Desa <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <select id="kelurahan_id"
                                        name="kelurahan_id"
                                        required
                                        disabled
                                        aria-describedby="error-kelurahan_id"
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-surface-50 border border-surface-300 text-surface-900 text-base font-semibold focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 cursor-not-allowed transition-all">
                                    <option value="">-- Pilih Kelurahan / Desa --</option>
                                </select>
                                <p id="error-kelurahan_id" class="text-xs font-bold text-red-600 {{ $errors->has('kelurahan_id') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('kelurahan_id') }}
                                </p>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 3: Luas & Penggunaan -->
                    <fieldset class="space-y-5">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">3</span>
                            Luas &amp; Penggunaan Tanah
                        </legend>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Luas -->
                            <div class="space-y-1.5">
                                <label for="luas" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Luas Tanah (m²) <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text"
                                           id="luas"
                                           name="luas"
                                           value="{{ old('luas') }}"
                                           required
                                           inputmode="decimal"
                                           enterkeyhint="next"
                                           aria-describedby="hint-luas error-luas"
                                           placeholder="Contoh: 250 atau 125.5"
                                           class="w-full pl-4 pr-14 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-black text-surface-400 pointer-events-none">m²</span>
                                </div>
                                <p id="hint-luas" class="text-xs text-surface-400">Masukkan luas tanah dalam satuan meter persegi.</p>
                                <p id="error-luas" class="text-xs font-bold text-red-600 {{ $errors->has('luas') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('luas') }}
                                </p>
                            </div>

                            <!-- Penggunaan -->
                            <div class="space-y-1.5">
                                <label for="penggunaan" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Penggunaan <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <select id="penggunaan"
                                        name="penggunaan"
                                        required
                                        aria-describedby="error-penggunaan"
                                        class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-semibold focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                    <option value="">-- Pilih Penggunaan --</option>
                                    @foreach($usages as $use)
                                        <option value="{{ $use->PENGGUNAAN }}" {{ old('penggunaan') == $use->PENGGUNAAN ? 'selected' : '' }}>
                                            {{ $use->PENGGUNAAN }}
                                        </option>
                                    @endforeach
                                    <option value="LAINNYA" {{ old('penggunaan') == 'LAINNYA' ? 'selected' : '' }}>LAINNYA (Ketik Manual)</option>
                                </select>
                                <p id="error-penggunaan" class="text-xs font-bold text-red-600 {{ $errors->has('penggunaan') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('penggunaan') }}
                                </p>
                            </div>

                            <!-- Penggunaan Lainnya (conditional) -->
                            <div id="penggunaanLainnyaWrap" class="md:col-span-2 space-y-1.5 {{ old('penggunaan') === 'LAINNYA' ? '' : 'hidden' }}">
                                <label for="penggunaan_lainnya" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                    Sebutkan Jenis Penggunaan Lainnya <span class="text-red-500" aria-hidden="true">*</span>
                                </label>
                                <input type="text"
                                       id="penggunaan_lainnya"
                                       name="penggunaan_lainnya"
                                       value="{{ old('penggunaan_lainnya') }}"
                                       maxlength="150"
                                       aria-describedby="error-penggunaan_lainnya"
                                       placeholder="Tuliskan jenis penggunaan tanah wakaf..."
                                       class="w-full px-4 py-3.5 min-h-[48px] rounded-xl bg-white border border-surface-300 text-surface-900 text-base font-medium focus:outline-none focus:ring-2 focus:ring-nu-green-600 focus:border-nu-green-600 transition-all">
                                <p id="error-penggunaan_lainnya" class="text-xs font-bold text-red-600 {{ $errors->has('penggunaan_lainnya') ? '' : 'hidden' }}" role="alert">
                                    {{ $errors->first('penggunaan_lainnya') }}
                                </p>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 4: Upload Bukti Pendaftaran Berkas ke BPN (Opsional) -->
                    <fieldset class="space-y-4">
                        <legend class="text-base font-black text-surface-900 flex items-center gap-2.5 pb-3 border-b border-surface-100 w-full">
                            <span class="w-7 h-7 rounded-lg bg-nu-green-50 text-nu-green-700 flex items-center justify-center text-xs font-black">4</span>
                            Bukti Pendaftaran Berkas ke BPN
                            <span class="ml-auto px-2.5 py-0.5 rounded-full bg-surface-100 text-surface-500 text-[10px] font-bold uppercase tracking-wider">Opsional</span>
                        </legend>

                        <div class="space-y-2">
                            <label for="file_bukti" class="block text-xs font-extrabold text-surface-700 uppercase tracking-wider">
                                Upload Bukti Pendaftaran (Gambar / File PDF)
                            </label>

                            <div id="dropzoneBukti" class="relative rounded-2xl border-2 border-dashed border-surface-300 bg-surface-50/70 hover:border-nu-green-500 hover:bg-nu-green-50/30 transition-all p-6 text-center">
                                <input type="file"
                                       id="file_bukti"
                                       name="file_bukti"
                                       accept="application/pdf,.pdf,image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"
                                       aria-describedby="hint-file_bukti error-file_bukti"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                                <div id="dropzoneBuktiPlaceholder" class="space-y-2 pointer-events-none">
                                    <div class="w-12 h-12 rounded-2xl bg-nu-green-50 text-nu-green-700 flex items-center justify-center mx-auto">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="text-sm font-bold text-surface-800">
                                        Klik untuk memilih foto/scan bukti atau seret ke sini
                                    </div>
                                    <p id="hint-file_bukti" class="text-xs text-surface-500">
                                        Opsional. Menerima format <strong class="text-surface-700">JPG, PNG, WEBP, atau PDF</strong> dengan ukuran maksimal <strong class="text-surface-700">10 MB</strong>.
                                    </p>
                                </div>

                                <div id="buktiPreviewBox" class="hidden relative z-20 flex items-center justify-between gap-3 bg-white p-3.5 rounded-xl border border-nu-green-200 shadow-sm text-left">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img id="buktiPreviewThumb" src="" alt="Pratinjau bukti" class="hidden w-12 h-12 rounded-xl object-cover border border-surface-200 shrink-0">
                                        <div id="buktiPreviewBadge" class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0 font-black text-[10px]">
                                            PDF
                                        </div>
                                        <div class="min-w-0">
                                            <p id="buktiPreviewName" class="text-sm font-bold text-surface-900 truncate"></p>
                                            <p id="buktiPreviewSize" class="text-xs text-surface-500"></p>
                                        </div>
                                    </div>
                                    <button type="button" id="btnRemoveBukti" class="px-3 py-1.5 rounded-lg text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 transition-colors shrink-0">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <p id="error-file_bukti" class="text-xs font-bold text-red-600 {{ $errors->has('file_bukti') ? '' : 'hidden' }}" role="alert">
                                {{ $errors->first('file_bukti') }}
                            </p>
                        </div>
                    </fieldset>

                    <!-- Submit Button with Spinner & Progress Bar -->
                    <div class="pt-4 border-t border-surface-100">
                        <button type="submit"
                                id="submitBtn"
                                class="relative w-full overflow-hidden min-h-[54px] px-6 py-4 rounded-2xl bg-nu-green-600 hover:bg-nu-green-700 active:scale-[0.99] text-white font-black text-sm uppercase tracking-widest shadow-lg shadow-nu-green-600/25 transition-all disabled:opacity-80 disabled:cursor-not-allowed focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-nu-green-600">
                            <span id="btnProgressFill"
                                  class="absolute inset-y-0 left-0 bg-nu-green-700/90 transition-all duration-150 ease-out pointer-events-none"
                                  style="width: 0%"
                                  aria-hidden="true"></span>
                            <span id="btnProgressStrip"
                                  class="absolute bottom-0 left-0 h-1 bg-nu-gold-500 transition-all duration-150 ease-out pointer-events-none"
                                  style="width: 0%"
                                  aria-hidden="true"></span>
                            <span class="relative z-10 inline-flex items-center justify-center gap-3">
                                <svg id="btnSpinner" class="hidden w-5 h-5 animate-spin text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <svg id="btnSaveIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                <span id="btnLabel">Kirim Laporan Berkas BPN</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        #laporanBpnForm input:focus-visible,
        #laporanBpnForm select:focus-visible {
            outline: 2px solid #006400;
            outline-offset: 2px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('laporanBpnForm');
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

            const provSelect = document.getElementById('provinsi_id');
            const kabSelect = document.getElementById('kabupaten_id');
            const kecSelect = document.getElementById('kecamatan_id');
            const kelSelect = document.getElementById('kelurahan_id');
            const penggunaanSelect = document.getElementById('penggunaan');
            const penggunaanLainnyaWrap = document.getElementById('penggunaanLainnyaWrap');
            const penggunaanLainnyaInput = document.getElementById('penggunaan_lainnya');

            const fileBuktiInput = document.getElementById('file_bukti');
            const dropzoneBukti = document.getElementById('dropzoneBukti');
            const dropzoneBuktiPlaceholder = document.getElementById('dropzoneBuktiPlaceholder');
            const buktiPreviewBox = document.getElementById('buktiPreviewBox');
            const buktiPreviewThumb = document.getElementById('buktiPreviewThumb');
            const buktiPreviewBadge = document.getElementById('buktiPreviewBadge');
            const buktiPreviewName = document.getElementById('buktiPreviewName');
            const buktiPreviewSize = document.getElementById('buktiPreviewSize');
            const btnRemoveBukti = document.getElementById('btnRemoveBukti');
            const MAX_FILE_BYTES = 10 * 1024 * 1024;
            const ALLOWED_EXTENSIONS = ['.pdf', '.jpg', '.jpeg', '.png', '.webp'];
            const ALLOWED_MIMES = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];
            let thumbObjectUrl = null;

            const locationLevels = [
                { el: provSelect, placeholder: '-- Pilih Provinsi --', nextLength: 5 },
                { el: kabSelect, placeholder: '-- Pilih Kota / Kabupaten --', nextLength: 8 },
                { el: kecSelect, placeholder: '-- Pilih Kecamatan --', nextLength: 13 },
                { el: kelSelect, placeholder: '-- Pilih Kelurahan / Desa --', nextLength: null },
            ];

            const fieldIds = [
                'no_berkas', 'tgl_terima_kantah', 'nama_pemohon',
                'provinsi_id', 'kabupaten_id', 'kecamatan_id', 'kelurahan_id',
                'luas', 'penggunaan', 'penggunaan_lainnya', 'file_bukti'
            ];

            function formatBytes(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }

            function updateBuktiPreview() {
                if (thumbObjectUrl) {
                    URL.revokeObjectURL(thumbObjectUrl);
                    thumbObjectUrl = null;
                }
                if (fileBuktiInput.files && fileBuktiInput.files.length > 0) {
                    const file = fileBuktiInput.files[0];
                    buktiPreviewName.textContent = file.name;
                    buktiPreviewSize.textContent = formatBytes(file.size);
                    if (file.type && file.type.startsWith('image/')) {
                        thumbObjectUrl = URL.createObjectURL(file);
                        buktiPreviewThumb.src = thumbObjectUrl;
                        buktiPreviewThumb.classList.remove('hidden');
                        buktiPreviewBadge.classList.add('hidden');
                    } else {
                        buktiPreviewThumb.src = '';
                        buktiPreviewThumb.classList.add('hidden');
                        buktiPreviewBadge.classList.remove('hidden');
                        buktiPreviewBadge.textContent = file.name.toLowerCase().endsWith('.pdf') ? 'PDF' : 'FILE';
                    }
                    dropzoneBuktiPlaceholder.classList.add('hidden');
                    buktiPreviewBox.classList.remove('hidden');
                } else {
                    buktiPreviewThumb.src = '';
                    buktiPreviewThumb.classList.add('hidden');
                    buktiPreviewBox.classList.add('hidden');
                    dropzoneBuktiPlaceholder.classList.remove('hidden');
                }
            }

            fileBuktiInput.addEventListener('change', function () {
                clearFieldError('file_bukti');
                updateBuktiPreview();
                validateBuktiFile();
            });

            btnRemoveBukti.addEventListener('click', function () {
                fileBuktiInput.value = '';
                updateBuktiPreview();
                clearFieldError('file_bukti');
            });

            ['dragenter', 'dragover'].forEach(function (evtName) {
                dropzoneBukti.addEventListener(evtName, function () {
                    dropzoneBukti.classList.add('border-nu-green-600', 'bg-nu-green-50/50');
                });
            });
            ['dragleave', 'drop'].forEach(function (evtName) {
                dropzoneBukti.addEventListener(evtName, function () {
                    dropzoneBukti.classList.remove('border-nu-green-600', 'bg-nu-green-50/50');
                });
            });

            function validateBuktiFile() {
                if (!fileBuktiInput.files || fileBuktiInput.files.length === 0) {
                    return true; // optional
                }
                const file = fileBuktiInput.files[0];
                const lowerName = file.name.toLowerCase();
                const validExt = ALLOWED_EXTENSIONS.some(ext => lowerName.endsWith(ext));
                const validMime = ALLOWED_MIMES.includes(file.type);
                if (!validExt && !validMime) {
                    setFieldError('file_bukti', 'Bukti pendaftaran harus berupa gambar (JPG, PNG, WEBP) atau file PDF.');
                    return false;
                }
                if (file.size > MAX_FILE_BYTES) {
                    setFieldError('file_bukti', 'Ukuran file bukti pendaftaran maksimal 10 MB.');
                    return false;
                }
                clearFieldError('file_bukti');
                return true;
            }

            function resetSelect(selectEl, placeholder, disable) {
                selectEl.innerHTML = `<option value="">${placeholder}</option>`;
                selectEl.disabled = !!disable;
                if (disable) {
                    selectEl.classList.add('bg-surface-50', 'cursor-not-allowed');
                    selectEl.classList.remove('bg-white');
                } else {
                    selectEl.classList.remove('bg-surface-50', 'cursor-not-allowed');
                    selectEl.classList.add('bg-white');
                }
            }

            async function loadChildLocations(parentCode, targetEl, targetPlaceholder, targetLength) {
                targetEl.innerHTML = '<option value="">Memuat data...</option>';
                targetEl.disabled = true;
                targetEl.classList.add('bg-surface-50', 'cursor-not-allowed');

                try {
                    const url = `{{ route('land-waqf.locations') }}?parent=${encodeURIComponent(parentCode)}&length=${targetLength}`;
                    const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    const data = await res.json();
                    resetSelect(targetEl, targetPlaceholder, false);
                    data.forEach(function (loc) {
                        const opt = document.createElement('option');
                        opt.value = loc.kode_lokasi;
                        opt.textContent = loc.nama_lokasi;
                        targetEl.appendChild(opt);
                    });
                } catch (err) {
                    resetSelect(targetEl, 'Gagal memuat data, coba lagi', true);
                }
            }

            locationLevels.forEach(function (level, idx) {
                level.el.addEventListener('change', function () {
                    clearFieldError(level.el.id);
                    for (let i = idx + 1; i < locationLevels.length; i++) {
                        resetSelect(locationLevels[i].el, locationLevels[i].placeholder, true);
                        clearFieldError(locationLevels[i].el.id);
                    }
                    if (this.value && idx < locationLevels.length - 1) {
                        const next = locationLevels[idx + 1];
                        loadChildLocations(this.value, next.el, next.placeholder, level.nextLength);
                    }
                });
            });

            penggunaanSelect.addEventListener('change', function () {
                clearFieldError('penggunaan');
                clearFieldError('penggunaan_lainnya');
                if (this.value === 'LAINNYA') {
                    penggunaanLainnyaWrap.classList.remove('hidden');
                    penggunaanLainnyaInput.required = true;
                    penggunaanLainnyaInput.focus();
                } else {
                    penggunaanLainnyaWrap.classList.add('hidden');
                    penggunaanLainnyaInput.required = false;
                    penggunaanLainnyaInput.value = '';
                }
            });

            function setFieldError(fieldId, message) {
                const input = document.getElementById(fieldId);
                const errEl = document.getElementById('error-' + fieldId);
                if (input) {
                    input.setAttribute('aria-invalid', 'true');
                    if (fieldId === 'file_bukti') {
                        dropzoneBukti.classList.add('border-red-500', 'bg-red-50/40');
                        dropzoneBukti.classList.remove('border-surface-300');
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
                    if (fieldId === 'file_bukti') {
                        dropzoneBukti.classList.remove('border-red-500', 'bg-red-50/40');
                        dropzoneBukti.classList.add('border-surface-300');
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

            function validateAllClient() {
                let firstInvalid = null;

                const noBerkas = document.getElementById('no_berkas').value.trim();
                const tglKantah = document.getElementById('tgl_terima_kantah').value.trim();
                if (!noBerkas && !tglKantah) {
                    setFieldError('no_berkas', 'Isi No. Berkas BPN atau sebutkan Tanggal Terima Kantah jika belum ada.');
                    setFieldError('tgl_terima_kantah', 'Wajib diisi apabila No. Berkas belum ada.');
                    firstInvalid = firstInvalid || document.getElementById('no_berkas');
                }

                const pemohon = document.getElementById('nama_pemohon');
                if (!pemohon.value.trim()) {
                    setFieldError('nama_pemohon', 'Nama Pemohon wajib diisi.');
                    firstInvalid = firstInvalid || pemohon;
                }

                [
                    { id: 'provinsi_id', msg: 'Provinsi wajib dipilih.' },
                    { id: 'kabupaten_id', msg: 'Kota / Kabupaten wajib dipilih.' },
                    { id: 'kecamatan_id', msg: 'Kecamatan wajib dipilih.' },
                    { id: 'kelurahan_id', msg: 'Kelurahan / Desa wajib dipilih.' },
                ].forEach(function (loc) {
                    const el = document.getElementById(loc.id);
                    if (!el.value) {
                        setFieldError(loc.id, loc.msg);
                        firstInvalid = firstInvalid || el;
                    }
                });

                const luasEl = document.getElementById('luas');
                const luasNum = parseFloat(luasEl.value.trim().replace(',', '.'));
                if (!luasEl.value.trim() || isNaN(luasNum) || luasNum <= 0) {
                    setFieldError('luas', 'Luas tanah harus berupa angka lebih besar dari 0.');
                    firstInvalid = firstInvalid || luasEl;
                }

                if (!penggunaanSelect.value) {
                    setFieldError('penggunaan', 'Jenis penggunaan wajib dipilih.');
                    firstInvalid = firstInvalid || penggunaanSelect;
                } else if (penggunaanSelect.value === 'LAINNYA' && !penggunaanLainnyaInput.value.trim()) {
                    setFieldError('penggunaan_lainnya', 'Sebutkan jenis penggunaan tanah wakaf.');
                    firstInvalid = firstInvalid || penggunaanLainnyaInput;
                }

                if (!validateBuktiFile()) {
                    firstInvalid = firstInvalid || fileBuktiInput;
                }

                return firstInvalid;
            }

            fieldIds.forEach(function (id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.addEventListener('input', function () {
                    clearFieldError(id);
                    if (id === 'no_berkas' || id === 'tgl_terima_kantah') {
                        clearFieldError('no_berkas');
                        clearFieldError('tgl_terima_kantah');
                    }
                });
            });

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
                    btnLabel.textContent = pct >= 90 ? 'Menyimpan Laporan...' : 'Mengirim... ' + pct + '%';
                } else {
                    submitBtn.disabled = false;
                    submitBtn.removeAttribute('aria-busy');
                    btnSpinner.classList.add('hidden');
                    btnSaveIcon.classList.remove('hidden');
                    btnLabel.textContent = 'Kirim Laporan Berkas BPN';
                    btnProgressFill.style.width = '0%';
                    btnProgressStrip.style.width = '0%';
                    topProgressBar.style.width = '0%';
                    topProgressTrack.classList.add('hidden');
                }
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                clearAllErrors();

                const firstInvalid = validateAllClient();
                if (firstInvalid) {
                    showBanner('error', 'Mohon lengkapi atau perbaiki kolom yang ditandai merah terlebih dahulu.');
                    firstInvalid.focus();
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                const formData = new FormData(form);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    || form.querySelector('input[name="_token"]')?.value
                    || '';

                setSavingState(true, 30);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');
                if (csrfToken) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                }

                xhr.upload.addEventListener('progress', function (evt) {
                    if (evt.lengthComputable && evt.total > 0) {
                        const pct = Math.max(30, Math.round((evt.loaded / evt.total) * 100));
                        setSavingState(true, pct);
                    }
                });

                xhr.addEventListener('load', function () {
                    let payload = null;
                    try { payload = JSON.parse(xhr.responseText); } catch (err) { payload = null; }

                    if (xhr.status >= 200 && xhr.status < 300 && payload && payload.success) {
                        setSavingState(false);
                        const d = payload.data || {};
                        document.getElementById('successMessageText').textContent = payload.message || 'Laporan berhasil disimpan.';
                        document.getElementById('sum-berkas').textContent = d.no_berkas_label || '-';
                        document.getElementById('sum-pemohon').textContent = d.nama_pemohon || '-';
                        document.getElementById('sum-lokasi').textContent = d.letak_tanah || '-';
                        document.getElementById('sum-luas').textContent = d.luas_formatted || '-';
                        document.getElementById('sum-penggunaan').textContent = d.penggunaan || '-';
                        document.getElementById('sum-bukti').textContent = d.file_bukti_original_name || 'Tidak diunggah';

                        form.reset();
                        updateBuktiPreview();
                        penggunaanLainnyaWrap.classList.add('hidden');
                        penggunaanLainnyaInput.required = false;
                        // Keep Jawa Timur selected & reset Kec/Kel
                        provSelect.value = '{{ $defaultProvinsi }}';
                        kabSelect.value = '';
                        resetSelect(kecSelect, '-- Pilih Kecamatan --', true);
                        resetSelect(kelSelect, '-- Pilih Kelurahan / Desa --', true);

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
                            const msg = Array.isArray(payload.errors[field]) ? payload.errors[field][0] : payload.errors[field];
                            setFieldError(field, msg);
                            if (!firstServerInvalid) {
                                firstServerInvalid = document.getElementById(field);
                            }
                        });
                        showBanner('error', payload.message || 'Terdapat kesalahan pada isian formulir.');
                        if (firstServerInvalid) {
                            firstServerInvalid.focus();
                            firstServerInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    } else {
                        showBanner('error', (payload && payload.message) || 'Terjadi kesalahan saat menyimpan laporan.');
                    }
                });

                xhr.addEventListener('error', function () {
                    setSavingState(false);
                    showBanner('error', 'Gagal terhubung ke server. Periksa koneksi internet Anda lalu coba lagi.');
                });

                xhr.send(formData);
            });

            btnSubmitAnother.addEventListener('click', function () {
                clearAllErrors();
                successPanel.classList.add('hidden');
                form.classList.remove('hidden');
                document.getElementById('no_berkas').focus();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    </script>
</x-public-layout>
