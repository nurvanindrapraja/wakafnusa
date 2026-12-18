<x-public-layout>
    @section('title', 'Menu Pendataan Tanah Wakaf & Pengurus LAW')

    <style>
        .pendataan-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.75rem;
            border-radius: 1.5rem;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        @media (min-width: 640px) {
            .pendataan-card {
                padding: 2rem;
            }
        }
        .pendataan-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px -8px rgba(15, 23, 42, 0.12);
        }
        .pendataan-card--featured {
            border: 2px solid #bbf7d0;
        }
        .pendataan-card--featured:hover {
            border-color: #006400;
        }
        .pendataan-card--nu:hover { border-color: #86efac; }
        .pendataan-card--emerald:hover { border-color: #6ee7b7; }
        .pendataan-card--amber:hover { border-color: #fcd34d; }
        .pendataan-card--blue:hover { border-color: #93c5fd; }

        .pendataan-icon {
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .pendataan-icon--nu { background-color: #f0fdf4; color: #006400; }
        .pendataan-card--nu:hover .pendataan-icon--nu { background-color: #006400; color: #ffffff; }

        .pendataan-icon--emerald { background-color: #ecfdf5; color: #047857; }
        .pendataan-card--emerald:hover .pendataan-icon--emerald { background-color: #059669; color: #ffffff; }

        .pendataan-icon--amber { background-color: #fffbeb; color: #b45309; }
        .pendataan-card--amber:hover .pendataan-icon--amber { background-color: #d97706; color: #ffffff; }

        .pendataan-icon--featured { background-color: #006400; color: #ffffff; box-shadow: 0 10px 20px -4px rgba(0, 100, 0, 0.25); }
        .pendataan-card--featured:hover .pendataan-icon--featured { background-color: #004d00; }

        .pendataan-icon--blue { background-color: #eff6ff; color: #1d4ed8; }
        .pendataan-card--blue:hover .pendataan-icon--blue { background-color: #2563eb; color: #ffffff; }

        .pendataan-badge {
            display: inline-block;
            padding: 0.3rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .pendataan-badge--nu { background-color: #f0fdf4; color: #006400; }
        .pendataan-badge--emerald { background-color: #ecfdf5; color: #047857; }
        .pendataan-badge--amber { background-color: #fffbeb; color: #b45309; }
        .pendataan-badge--gold { background-color: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .pendataan-badge--blue { background-color: #eff6ff; color: #1d4ed8; }

        .pendataan-card-footer {
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            font-weight: 800;
        }
    </style>

    <div class="pb-12 pt-32 bg-surface-50 min-h-screen" style="padding-top: 7.5rem;">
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
                <a href="{{ route('lwp-pengurus.form') }}" class="group pendataan-card pendataan-card--nu">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <div class="pendataan-icon pendataan-icon--nu">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <span class="pendataan-badge pendataan-badge--nu">Kelembagaan</span>
                        </div>
                        <h2 class="text-lg font-black text-surface-900 leading-snug">
                            Pendataan Pengurus LAW
                        </h2>
                        <p class="text-xs font-bold mt-1" style="color: #006400;">Lembaga Aset dan Wakaf (PCNU)</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Formulir pendataan pengurus LAW / LWP PCNU meliputi data ketua, sekretaris, kontak aktif, dan unggah SK kepengurusan (PDF).
                        </p>
                    </div>
                    <div class="pendataan-card-footer" style="color: #006400;">
                        <span>Buka Formulir</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- Menu 2: Tanah Wakaf Sudah Bersertipikat Wakaf NU -->
                <a href="{{ route('land-waqf.register.form') }}" class="group pendataan-card pendataan-card--emerald">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <div class="pendataan-icon pendataan-icon--emerald">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <span class="pendataan-badge pendataan-badge--emerald">Sudah Sertipikat</span>
                        </div>
                        <h2 class="text-lg font-black text-surface-900 leading-snug">
                            Tanah Wakaf Sudah Bersertipikat Wakaf NU
                        </h2>
                        <p class="text-xs font-bold mt-1" style="color: #047857;">Atas Nama NU / Sudah Terbit Sertipikat</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Pendataan bidang tanah wakaf yang sudah terbit sertipikat wakafnya atau sudah bersertipikat atas nama Nahdlatul Ulama untuk dicatat di SIWAKNU.
                        </p>
                    </div>
                    <div class="pendataan-card-footer" style="color: #047857;">
                        <span>Daftarkan Aset Wakaf</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- Menu 3: Tanah Wakaf Sudah Masuk BPN Belum Terbit Sertipikat -->
                <a href="{{ route('laporan-bpn.form') }}" class="group pendataan-card pendataan-card--amber">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <div class="pendataan-icon pendataan-icon--amber">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="pendataan-badge pendataan-badge--amber">Proses di BPN</span>
                        </div>
                        <h2 class="text-lg font-black text-surface-900 leading-snug">
                            Tanah Wakaf Sedang Diajukan ke BPN
                        </h2>
                        <p class="text-xs font-bold mt-1" style="color: #b45309;">Sudah Masuk BPN • Belum Terbit Sertipikat</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Pelaporan berkas pendaftaran tanah wakaf yang sudah dimasukkan ke Kantor Pertanahan (BPN) namun sertipikat wakafnya belum terbit.
                        </p>
                    </div>
                    <div class="pendataan-card-footer" style="color: #b45309;">
                        <span>Laporkan Berkas BPN</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- Menu 4: Tanah Wakaf Akan Diajukan ke BPN (NEW) -->
                <a href="{{ route('pengajuan-bpn.form') }}" class="group pendataan-card pendataan-card--featured md:col-span-2 lg:col-span-2 relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                            <div class="pendataan-icon pendataan-icon--featured">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <span class="pendataan-badge pendataan-badge--gold">
                                Persiapan Berkas &amp; Template Dokumen
                            </span>
                        </div>
                        <h2 class="text-xl font-black text-surface-900 leading-snug">
                            Pendataan Tanah Wakaf yang Akan Diajukan ke BPN
                        </h2>
                        <p class="text-xs font-bold mt-1" style="color: #006400;">Sesuai Jenis Tanah • Permen ATR/Kepala BPN Nomor 2 Tahun 2017</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Pendataan lokasi bidang tanah dan unggah kelengkapan dokumen persyaratan berdasarkan 6 jenis tanah (Hak Milik, Tanah Adat, HGU/HGB/HP atas Tanah Negara, HGB/HP di atas HPL/HM, Sarusun, Tanah Negara). Dilengkapi <strong>template dokumen Word (.docx) &amp; PDF</strong> siap unduh untuk diisi dan diunggah kembali.
                        </p>
                    </div>
                    <div class="relative z-10 pendataan-card-footer" style="color: #006400;">
                        <span>Mulai Pendataan &amp; Siapkan Dokumen BPN</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </div>
                </a>

                <!-- Menu 5: Cek Status Pendaftaran Tanah Wakaf -->
                <a href="{{ route('land-waqf.check-status.form') }}" class="group pendataan-card pendataan-card--blue">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <div class="pendataan-icon pendataan-icon--blue">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <span class="pendataan-badge pendataan-badge--blue">Pelacakan</span>
                        </div>
                        <h2 class="text-lg font-black text-surface-900 leading-snug">
                            Cek Status Pendaftaran Tanah Wakaf
                        </h2>
                        <p class="text-xs font-bold mt-1" style="color: #1d4ed8;">Pantau Progres Verifikasi</p>
                        <p class="text-sm text-surface-500 mt-3 leading-relaxed">
                            Periksa status verifikasi lapangan, kelengkapan berkas, dan tindak lanjut pendaftaran aset wakaf menggunakan nomor pengajuan atau kontak terdaftar.
                        </p>
                    </div>
                    <div class="pendataan-card-footer" style="color: #1d4ed8;">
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
