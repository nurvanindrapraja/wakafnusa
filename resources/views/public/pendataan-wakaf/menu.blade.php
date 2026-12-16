<x-public-layout>
    @section('title', 'Menu Pendataan Tanah Wakaf & Pengurus LAW')

    <div class="py-12 pt-32 md:pt-36 bg-surface-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Top Navigation Bar -->
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('land-waqf.catalog') }}" class="inline-flex items-center gap-2 text-xs font-bold text-surface-500 hover:text-nu-green-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Katalog Wakaf Tanah
                </a>
                <a href="{{ route('lwp.login') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white ring-1 ring-surface-200 text-nu-green-700 rounded-xl font-bold text-xs hover:bg-nu-green-50 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Login Pengurus LAW / LWP
                </a>
            </div>

            <!-- Hero Header -->
            <div class="text-center mb-12">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-nu-green-50 border border-nu-green-100 text-nu-green-700 text-[11px] font-black uppercase tracking-widest mb-4">
                    <span class="w-2 h-2 rounded-full bg-nu-green-600" aria-hidden="true"></span>
                    Lembaga Aset dan Wakaf Nahdlatul Ulama • SIWAKNU
                </div>
                <h1 class="text-3xl md:text-5xl font-black text-surface-900 tracking-tight">
                    Portal Layanan Pendataan Tanah Wakaf
                </h1>
                <p class="text-surface-500 mt-4 font-medium text-sm md:text-base max-w-3xl mx-auto">
                    Pilih layanan pendataan pengurus, pelaporan sertipikasi, persiapan pengajuan berkas ke BPN, atau pengecekan status pendaftaran aset wakaf Nahdlatul Ulama.
                </p>
            </div>

            <!-- 5 Menu Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Menu 1: Pendataan Pengurus LAW -->
                <a href="{{ route('lwp-pengurus.form') }}" class="group bg-white rounded-[2rem] p-7 border border-surface-100 shadow-card hover:shadow-xl hover:border-nu-green-200 hover:-translate-y-1 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-nu-green-50 text-nu-green-700 group-hover:bg-nu-green-600 group-hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-nu-green-50 text-nu-green-700 text-[10px] font-black uppercase tracking-wider">Kelembagaan</span>
                        </div>
                        <h2 class="text-lg font-black text-surface-900 group-hover:text-nu-green-700 transition-colors leading-snug">
                            Pendataan Pengurus LAW
                        </h2>
                        <p class="text-xs font-bold text-nu-green-700 mt-1">Lembaga Aset dan Wakaf (PCNU)</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Formulir pendataan pengurus LAW / LWP PCNU meliputi data ketua, sekretaris, kontak aktif, dan unggah SK kepengurusan (PDF).
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-surface-100 flex items-center justify-between text-xs font-black text-nu-green-700">
                        <span>Buka Formulir</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- Menu 2: Tanah Wakaf Sudah Bersertipikat Wakaf NU -->
                <a href="{{ route('land-waqf.register.form') }}" class="group bg-white rounded-[2rem] p-7 border border-surface-100 shadow-card hover:shadow-xl hover:border-emerald-200 hover:-translate-y-1 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-wider">Sudah Sertipikat</span>
                        </div>
                        <h2 class="text-lg font-black text-surface-900 group-hover:text-emerald-700 transition-colors leading-snug">
                            Tanah Wakaf Sudah Bersertipikat Wakaf NU
                        </h2>
                        <p class="text-xs font-bold text-emerald-700 mt-1">Atas Nama NU / Sudah Terbit Sertipikat</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Pendataan bidang tanah wakaf yang sudah terbit sertipikat wakafnya atau sudah bersertipikat atas nama Nahdlatul Ulama untuk dicatat di SIWAKNU.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-surface-100 flex items-center justify-between text-xs font-black text-emerald-700">
                        <span>Daftarkan Aset Wakaf</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- Menu 3: Tanah Wakaf Sudah Masuk BPN Belum Terbit Sertipikat -->
                <a href="{{ route('laporan-bpn.form') }}" class="group bg-white rounded-[2rem] p-7 border border-surface-100 shadow-card hover:shadow-xl hover:border-amber-200 hover:-translate-y-1 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-700 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-black uppercase tracking-wider">Proses di BPN</span>
                        </div>
                        <h2 class="text-lg font-black text-surface-900 group-hover:text-amber-700 transition-colors leading-snug">
                            Tanah Wakaf Sedang Diajukan ke BPN
                        </h2>
                        <p class="text-xs font-bold text-amber-700 mt-1">Sudah Masuk BPN • Belum Terbit Sertipikat</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Pelaporan berkas pendaftaran tanah wakaf yang sudah dimasukkan ke Kantor Pertanahan (BPN) namun sertipikat wakafnya belum terbit.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-surface-100 flex items-center justify-between text-xs font-black text-amber-700">
                        <span>Laporkan Berkas BPN</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- Menu 4: Tanah Wakaf Akan Diajukan ke BPN (NEW) -->
                <a href="{{ route('pengajuan-bpn.form') }}" class="group bg-white rounded-[2rem] p-7 border-2 border-nu-green-200 shadow-card hover:shadow-xl hover:border-nu-green-500 hover:-translate-y-1 transition-all flex flex-col justify-between md:col-span-2 lg:col-span-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-nu-green-50 rounded-bl-full -z-0 opacity-60" aria-hidden="true"></div>
                    <div class="relative z-10">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-nu-green-600 text-white group-hover:bg-nu-green-700 flex items-center justify-center transition-colors shadow-lg shadow-nu-green-600/20">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-nu-gold-50 text-nu-gold-600 border border-nu-gold-500/30 text-[10px] font-black uppercase tracking-wider">
                                Persiapan Berkas &amp; Template Dokumen
                            </span>
                        </div>
                        <h2 class="text-xl font-black text-surface-900 group-hover:text-nu-green-700 transition-colors leading-snug">
                            Pendataan Tanah Wakaf yang Akan Diajukan ke BPN
                        </h2>
                        <p class="text-xs font-bold text-nu-green-700 mt-1">Sesuai Jenis Tanah • Permen ATR/Kepala BPN Nomor 2 Tahun 2017</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Pendataan lokasi bidang tanah dan unggah kelengkapan dokumen persyaratan berdasarkan 6 jenis tanah (Hak Milik, Tanah Adat, HGU/HGB/HP atas Tanah Negara, HGB/HP di atas HPL/HM, Sarusun, Tanah Negara). Dilengkapi <strong>template dokumen Word (.docx) &amp; PDF</strong> siap unduh untuk diisi dan diunggah kembali.
                        </p>
                    </div>
                    <div class="relative z-10 mt-6 pt-4 border-t border-surface-100 flex items-center justify-between text-xs font-black text-nu-green-700">
                        <span>Mulai Pendataan &amp; Siapkan Dokumen BPN</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- Menu 5: Cek Status Pendaftaran Tanah Wakaf -->
                <a href="{{ route('land-waqf.check-status.form') }}" class="group bg-white rounded-[2rem] p-7 border border-surface-100 shadow-card hover:shadow-xl hover:border-blue-200 hover:-translate-y-1 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-700 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-[10px] font-black uppercase tracking-wider">Pelacakan</span>
                        </div>
                        <h2 class="text-lg font-black text-surface-900 group-hover:text-blue-700 transition-colors leading-snug">
                            Cek Status Pendaftaran Tanah Wakaf
                        </h2>
                        <p class="text-xs font-bold text-blue-700 mt-1">Pantau Progres Verifikasi</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Periksa status verifikasi lapangan, kelengkapan berkas, dan tindak lanjut pendaftaran aset wakaf menggunakan nomor pengajuan atau kontak terdaftar.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-surface-100 flex items-center justify-between text-xs font-black text-blue-700">
                        <span>Cek Status Sekarang</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-public-layout>
