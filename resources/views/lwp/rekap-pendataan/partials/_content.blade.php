@php
    $indexRoute = $indexRoute ?? 'lwp.rekap-pendataan-wakaf.index';
    $exportRoute = $exportRoute ?? 'lwp.rekap-pendataan-wakaf.export';
    $laporanBpnRoute = $laporanBpnRoute ?? 'lwp.laporan-bpn.index';
    $pengajuanBpnRoute = $pengajuanBpnRoute ?? 'lwp.pengajuan-bpn.index';
    $exportParams = array_filter([
        'provinsi_id' => $provinsiId,
        'kabupaten_id' => $kabupatenId,
        'sumber_sertifikat' => $sumberSertifikat,
    ]);
@endphp

<div class="space-y-6">
    <!-- 4 KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Kategori 1: Sudah Bersertipikat Wakaf NU -->
        <div class="bg-white rounded-3xl p-6 border border-emerald-100 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-600"></div>
            <span class="text-[10px] font-black uppercase text-emerald-700 tracking-wider block">1. Sudah Bersertipikat Wakaf NU</span>
            <div class="text-3xl font-black text-slate-900 mt-1.5">{{ number_format($summary['sert_count'], 0, ',', '.') }} <span class="text-xs font-bold text-slate-400">bidang</span></div>
            <div class="text-xs font-bold text-emerald-700 mt-1">
                {{ number_format($summary['sert_luas'] / 10000, 2, ',', '.') }} Ha
                <span class="text-slate-400 font-medium">({{ number_format($summary['sert_luas'], 2, ',', '.') }} m²)</span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 flex justify-between gap-2">
                <span>SIWAKNU: <strong>{{ number_format($summary['sert_siwaknu_count'], 0, ',', '.') }}</strong></span>
                <span>Form Publik: <strong>{{ number_format($summary['sert_publik_count'], 0, ',', '.') }}</strong></span>
            </div>
        </div>

        <!-- Kategori 2: Sedang Diajukan ke BPN -->
        <div class="bg-white rounded-3xl p-6 border border-amber-100 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
            <span class="text-[10px] font-black uppercase text-amber-700 tracking-wider block">2. Sedang Diajukan ke BPN</span>
            <div class="text-3xl font-black text-slate-900 mt-1.5">{{ number_format($summary['sedang_count'], 0, ',', '.') }} <span class="text-xs font-bold text-slate-400">bidang</span></div>
            <div class="text-xs font-bold text-amber-700 mt-1">
                {{ number_format($summary['sedang_luas'] / 10000, 2, ',', '.') }} Ha
                <span class="text-slate-400 font-medium">({{ number_format($summary['sedang_luas'], 2, ',', '.') }} m²)</span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-400">Belum terbit sertipikat</span>
                <a href="{{ route($laporanBpnRoute) }}" class="font-black text-amber-700 hover:underline">Lihat Detail →</a>
            </div>
        </div>

        <!-- Kategori 3: Akan Diajukan ke BPN -->
        <div class="bg-white rounded-3xl p-6 border border-blue-100 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
            <span class="text-[10px] font-black uppercase text-blue-700 tracking-wider block">3. Akan Diajukan ke BPN</span>
            <div class="text-3xl font-black text-slate-900 mt-1.5">{{ number_format($summary['akan_count'], 0, ',', '.') }} <span class="text-xs font-bold text-slate-400">bidang</span></div>
            <div class="text-xs font-bold text-blue-700 mt-1">
                {{ number_format($summary['akan_luas'] / 10000, 2, ',', '.') }} Ha
                <span class="text-slate-400 font-medium">({{ number_format($summary['akan_luas'], 2, ',', '.') }} m²)</span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-400">Persiapan berkas BPN</span>
                <a href="{{ route($pengajuanBpnRoute) }}" class="font-black text-blue-700 hover:underline">Lihat Detail →</a>
            </div>
        </div>

        <!-- Grand Total -->
        <div class="bg-nu-green-600 text-white rounded-3xl p-6 shadow-sm relative overflow-hidden">
            <span class="text-[10px] font-black uppercase text-nu-green-100 tracking-wider block">Total Keseluruhan (3 Kategori)</span>
            <div class="text-3xl font-black mt-1.5">{{ number_format($summary['grand_count'], 0, ',', '.') }} <span class="text-xs font-bold text-nu-green-100">bidang</span></div>
            <div class="text-xs font-bold text-amber-300 mt-1">
                {{ number_format($summary['grand_luas'] / 10000, 2, ',', '.') }} Ha
                <span class="text-nu-green-100 font-normal">({{ number_format($summary['grand_luas'], 2, ',', '.') }} m²)</span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-white/15 text-[11px] text-nu-green-100">
                Cakupan: <strong>{{ count($regionalRows) }} {{ $groupLabel }}</strong>
            </div>
        </div>
    </div>

    <!-- Filter & Export Bar -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:px-7 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-wide">Filter &amp; Ekspor Laporan Rekapitulasi</h3>
                <p class="text-xs text-slate-400 mt-0.5">{{ $filterInfo }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route($exportRoute, array_merge($exportParams, ['format' => 'excel'])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-sm">
                    Download Excel
                </a>
                <a href="{{ route($exportRoute, array_merge($exportParams, ['format' => 'pdf'])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-black transition-all shadow-sm">
                    Download PDF
                </a>
            </div>
        </div>

        <search class="block">
            <form method="GET" action="{{ route($indexRoute) }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-4">
                    <label for="rekap_provinsi_id" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1">Provinsi (Pilih untuk rincian Kab/Kota)</label>
                    <select id="rekap_provinsi_id" name="provinsi_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-nu-green-600">
                        <option value="">Semua Provinsi (Rekap Nasional)</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov->kode_lokasi }}" {{ (string) $provinsiId === (string) $prov->kode_lokasi ? 'selected' : '' }}>
                                {{ $prov->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="rekap_kabupaten_id" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1">Kabupaten / Kota</label>
                    <select id="rekap_kabupaten_id" name="kabupaten_id" {{ $provinsiId === '' ? 'disabled' : '' }} class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-nu-green-600 {{ $provinsiId === '' ? 'bg-slate-50 cursor-not-allowed' : '' }}">
                        <option value="">Semua Kab / Kota</option>
                        @foreach($kabupatens as $kab)
                            <option value="{{ $kab->kode_lokasi }}" {{ (string) $kabupatenId === (string) $kab->kode_lokasi ? 'selected' : '' }}>
                                {{ $kab->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="rekap_sumber" class="block text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1">Sumber Data Bersertipikat NU</label>
                    <select id="rekap_sumber" name="sumber_sertifikat" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-nu-green-600">
                        <option value="gabungan" {{ $sumberSertifikat === 'gabungan' ? 'selected' : '' }}>Gabungan (SIWAKNU + Form Publik)</option>
                        <option value="siwaknu" {{ $sumberSertifikat === 'siwaknu' ? 'selected' : '' }}>Master Database SIWAKNU</option>
                        <option value="publik" {{ $sumberSertifikat === 'publik' ? 'selected' : '' }}>Hanya Form Pendaftaran Publik</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-xl text-xs font-black transition-all">Terapkan</button>
                    <a href="{{ route($indexRoute) }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-all">Reset</a>
                </div>
            </form>
        </search>
    </div>

    <!-- Main Recap Table by Region -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-wide">Rekapitulasi Per {{ $groupLabel }}</h3>
                <p class="text-xs text-slate-400">Perbandingan jumlah bidang dan luas tanah wakaf pada ketiga tahapan sertipikasi.</p>
            </div>
        </div>

        <div tabindex="0" role="region" aria-labelledby="rekap-wilayah-caption" class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <caption id="rekap-wilayah-caption" class="sr-only">Tabel rekapitulasi pendataan tanah wakaf per wilayah</caption>
                <thead class="bg-slate-50 text-slate-500 text-[10px] uppercase font-black tracking-wider border-b border-slate-200">
                    <tr>
                        <th rowspan="2" scope="col" class="px-4 py-3 text-center border-r border-slate-200">No</th>
                        <th rowspan="2" scope="col" class="px-4 py-3 border-r border-slate-200">{{ $groupLabel }}</th>
                        <th colspan="2" scope="colgroup" class="px-4 py-2 text-center bg-emerald-50 text-emerald-800 border-r border-slate-200">Sudah Bersertipikat Wakaf NU</th>
                        <th colspan="2" scope="colgroup" class="px-4 py-2 text-center bg-amber-50 text-amber-800 border-r border-slate-200">Sedang Diajukan ke BPN</th>
                        <th colspan="2" scope="colgroup" class="px-4 py-2 text-center bg-blue-50 text-blue-800 border-r border-slate-200">Akan Diajukan ke BPN</th>
                        <th colspan="2" scope="colgroup" class="px-4 py-2 text-center bg-slate-100 text-slate-800">Total</th>
                    </tr>
                    <tr class="border-t border-slate-200">
                        <th scope="col" class="px-3 py-2 text-right bg-emerald-50/60">Bidang</th>
                        <th scope="col" class="px-3 py-2 text-right bg-emerald-50/60 border-r border-slate-200">Luas (m²)</th>
                        <th scope="col" class="px-3 py-2 text-right bg-amber-50/60">Bidang</th>
                        <th scope="col" class="px-3 py-2 text-right bg-amber-50/60 border-r border-slate-200">Luas (m²)</th>
                        <th scope="col" class="px-3 py-2 text-right bg-blue-50/60">Bidang</th>
                        <th scope="col" class="px-3 py-2 text-right bg-blue-50/60 border-r border-slate-200">Luas (m²)</th>
                        <th scope="col" class="px-3 py-2 text-right bg-slate-100/70">Bidang</th>
                        <th scope="col" class="px-3 py-2 text-right bg-slate-100/70">Luas (m²)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($regionalRows as $idx => $r)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-4 py-3 text-center font-bold text-slate-400 border-r border-slate-100">{{ $idx + 1 }}</td>
                            <td class="px-4 py-3 border-r border-slate-100">
                                <span class="inline-block px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 font-mono text-[10px] font-bold mr-1.5">{{ $r['kode'] }}</span>
                                <span class="font-bold text-slate-900">{{ $r['nama'] }}</span>
                            </td>
                            <td class="px-3 py-3 text-right font-black text-emerald-700">{{ number_format($r['sert_count'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3 text-right text-slate-600 border-r border-slate-100">{{ number_format($r['sert_luas'], 2, ',', '.') }}</td>
                            <td class="px-3 py-3 text-right font-black text-amber-700">{{ number_format($r['sedang_count'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3 text-right text-slate-600 border-r border-slate-100">{{ number_format($r['sedang_luas'], 2, ',', '.') }}</td>
                            <td class="px-3 py-3 text-right font-black text-blue-700">{{ number_format($r['akan_count'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3 text-right text-slate-600 border-r border-slate-100">{{ number_format($r['akan_luas'], 2, ',', '.') }}</td>
                            <td class="px-3 py-3 text-right font-black text-slate-900">{{ number_format($r['total_count'], 0, ',', '.') }}</td>
                            <td class="px-3 py-3 text-right font-bold text-slate-700">{{ number_format($r['total_luas'], 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-6 py-12 text-center text-slate-400 font-semibold">
                                Tidak ada data yang sesuai dengan filter wilayah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-nu-green-50 border-t-2 border-nu-green-200 text-nu-green-900 font-black">
                    <tr>
                        <td colspan="2" class="px-4 py-3.5 text-right uppercase tracking-wider border-r border-nu-green-200">Total Keseluruhan</td>
                        <td class="px-3 py-3.5 text-right">{{ number_format($summary['sert_count'], 0, ',', '.') }}</td>
                        <td class="px-3 py-3.5 text-right border-r border-nu-green-200">{{ number_format($summary['sert_luas'], 2, ',', '.') }}</td>
                        <td class="px-3 py-3.5 text-right">{{ number_format($summary['sedang_count'], 0, ',', '.') }}</td>
                        <td class="px-3 py-3.5 text-right border-r border-nu-green-200">{{ number_format($summary['sedang_luas'], 2, ',', '.') }}</td>
                        <td class="px-3 py-3.5 text-right">{{ number_format($summary['akan_count'], 0, ',', '.') }}</td>
                        <td class="px-3 py-3.5 text-right border-r border-nu-green-200">{{ number_format($summary['akan_luas'], 2, ',', '.') }}</td>
                        <td class="px-3 py-3.5 text-right">{{ number_format($summary['grand_count'], 0, ',', '.') }}</td>
                        <td class="px-3 py-3.5 text-right">{{ number_format($summary['grand_luas'], 2, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Breakdown by 6 Jenis Tanah for Category 3 (Akan Diajukan ke BPN) -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
        <div class="mb-4">
            <h3 class="text-sm font-black text-slate-900 uppercase tracking-wide">Rincian Kategori "Akan Diajukan ke BPN" Berdasarkan 6 Jenis Tanah</h3>
            <p class="text-xs text-slate-400">Sesuai klasifikasi objek tanah wakaf pada Peraturan Menteri ATR/Kepala BPN Nomor 2 Tahun 2017.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($akanByJenis as $jb)
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-xs font-black text-slate-800 truncate" title="{{ $jb['label'] }}">{{ $jb['label'] }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ number_format($jb['luas'], 2, ',', '.') }} m²</div>
                    </div>
                    <span class="px-3 py-1 rounded-xl bg-white border border-slate-200 text-sm font-black text-blue-700 shrink-0">
                        {{ number_format($jb['count'], 0, ',', '.') }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const provSelect = document.getElementById('rekap_provinsi_id');
        const kabSelect = document.getElementById('rekap_kabupaten_id');
        if (!provSelect || !kabSelect) return;

        provSelect.addEventListener('change', function () {
            const val = this.value;
            kabSelect.innerHTML = '<option value="">Semua Kab / Kota</option>';
            if (!val) {
                kabSelect.disabled = true;
                kabSelect.classList.add('bg-slate-50', 'cursor-not-allowed');
                return;
            }
            kabSelect.disabled = true;
            kabSelect.innerHTML = '<option value="">Memuat Kab / Kota...</option>';
            fetch(`{{ route('land-waqf.locations') }}?parent=${encodeURIComponent(val)}&length=5`)
                .then((res) => res.json())
                .then((rows) => {
                    kabSelect.innerHTML = '<option value="">Semua Kab / Kota</option>';
                    rows.forEach((loc) => {
                        const opt = document.createElement('option');
                        opt.value = loc.kode_lokasi;
                        opt.textContent = loc.nama_lokasi;
                        kabSelect.appendChild(opt);
                    });
                    kabSelect.disabled = false;
                    kabSelect.classList.remove('bg-slate-50', 'cursor-not-allowed');
                })
                .catch(() => {
                    kabSelect.innerHTML = '<option value="">Semua Kab / Kota</option>';
                    kabSelect.disabled = false;
                    kabSelect.classList.remove('bg-slate-50', 'cursor-not-allowed');
                });
        });
    });
</script>
