{{-- Desktop Table View (>= md) --}}
<div tabindex="0" role="region" aria-labelledby="table-bpn-caption" class="hidden md:block table-container overflow-x-auto max-h-[70vh]">
    <table class="w-full text-left border-collapse">
        <caption id="table-bpn-caption" class="sr-only">Daftar laporan berkas masuk BPN yang belum terproses sertipikat wakafnya</caption>
        <thead class="sticky top-0 z-10 bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider w-14">No</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">No. Berkas / Tgl Kantah</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">Nama Pemohon</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">Letak Tanah</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider text-right">Luas (m²)</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">Penggunaan</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">Waktu Lapor</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider text-right w-20">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($items as $item)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-4 text-xs font-bold text-slate-400 align-top">
                        {{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}
                    </td>
                    <th scope="row" class="px-6 py-4 align-top font-normal">
                        @if($item->no_berkas)
                            <div class="text-xs font-black text-nu-green-700">{{ $item->no_berkas }}</div>
                            @if($item->tgl_terima_kantah)
                                <div class="text-[10px] font-bold text-slate-400 mt-1">
                                    Tgl Kantah: {{ $item->tgl_terima_kantah->format('d M Y') }}
                                </div>
                            @endif
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 text-[10px] font-black uppercase">
                                Belum Ada No. Berkas
                            </span>
                            @if($item->tgl_terima_kantah)
                                <div class="text-xs font-bold text-slate-700 mt-1">
                                    Tgl Kantah: {{ $item->tgl_terima_kantah->format('d M Y') }}
                                </div>
                            @endif
                        @endif
                    </th>
                    <td class="px-6 py-4 align-top">
                        <div class="text-xs font-black text-slate-900">{{ $item->nama_pemohon }}</div>
                    </td>
                    <td class="px-6 py-4 align-top">
                        <div class="text-xs font-bold text-slate-800">Ds./Kel. {{ $item->kelurahan }}, Kec. {{ $item->kecamatan }}</div>
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-wider mt-0.5">
                            {{ $item->kabupaten }} • {{ $item->provinsi }}
                        </div>
                    </td>
                    <td class="px-6 py-4 align-top text-right">
                        <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 text-xs font-black">
                            {{ number_format((float) $item->luas, 2, ',', '.') }} m²
                        </span>
                    </td>
                    <td class="px-6 py-4 align-top">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl bg-nu-green-50 text-nu-green-700 text-[11px] font-black uppercase">
                            {{ $item->penggunaan }}
                        </span>
                    </td>
                    <td class="px-6 py-4 align-top">
                        <div class="text-xs font-bold text-slate-700">{{ $item->created_at?->format('d M Y') }}</div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">{{ $item->created_at?->format('H:i') }} WIB</div>
                    </td>
                    <td class="px-6 py-4 text-right align-top">
                        <button type="button"
                                data-delete-id="{{ $item->id }}"
                                data-delete-name="{{ $item->nama_pemohon }}"
                                data-delete-url="{{ route('lwp.laporan-bpn.destroy', $item->id) }}"
                                class="p-2 rounded-xl text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Hapus Laporan">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center">
                        <div class="max-w-sm mx-auto flex flex-col items-center">
                            <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h4 class="text-base font-black text-slate-800 mb-1">Belum Ada Laporan Berkas BPN</h4>
                            <p class="text-xs font-semibold text-slate-400">Belum ada data pelaporan berkas masuk BPN yang sesuai dengan pencarian Anda.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Mobile Card View (< md) --}}
<div class="block md:hidden divide-y divide-slate-100">
    @forelse($items as $item)
        <div class="p-5 space-y-3">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">
                        #{{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }} • {{ $item->created_at?->format('d M Y H:i') }} WIB
                    </span>
                    <h4 class="text-sm font-black text-nu-green-700 mt-0.5">{{ $item->no_berkas_label }}</h4>
                    <div class="text-xs font-bold text-slate-900 mt-0.5">Pemohon: {{ $item->nama_pemohon }}</div>
                </div>
                <button type="button"
                        data-delete-id="{{ $item->id }}"
                        data-delete-name="{{ $item->nama_pemohon }}"
                        data-delete-url="{{ route('lwp.laporan-bpn.destroy', $item->id) }}"
                        class="p-2 rounded-xl text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                        title="Hapus Laporan">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>

            <div class="bg-slate-50 rounded-2xl p-3.5 space-y-2 text-xs">
                <div>
                    <span class="text-[10px] font-black uppercase text-slate-400 block">Letak Tanah</span>
                    <span class="font-bold text-slate-800">{{ $item->letak_tanah }}</span>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-200/70">
                    <div>
                        <span class="text-[10px] font-black uppercase text-slate-400 block">Luas</span>
                        <span class="font-black text-slate-900">{{ number_format((float) $item->luas, 2, ',', '.') }} m²</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-xl bg-nu-green-50 text-nu-green-700 text-[10px] font-black uppercase">
                        {{ $item->penggunaan }}
                    </span>
                </div>
            </div>
        </div>
    @empty
        <div class="p-10 text-center">
            <h4 class="text-sm font-black text-slate-800 mb-1">Belum Ada Laporan Berkas BPN</h4>
            <p class="text-xs font-semibold text-slate-400">Belum ada data pelaporan berkas masuk BPN.</p>
        </div>
    @endforelse
</div>

{{-- Pagination Footer --}}
@if($items->hasPages())
    <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="text-xs font-bold text-slate-400">
            Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} laporan
        </div>
        <div class="flex items-center gap-1.5">
            @if($items->onFirstPage())
                <span class="px-3 py-2 rounded-xl bg-slate-50 text-slate-300 text-xs font-bold cursor-not-allowed">Sebelumnya</span>
            @else
                <a href="{{ $items->previousPageUrl() }}" data-ajax-page class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-nu-green-50 hover:text-nu-green-700 text-slate-700 text-xs font-bold transition-colors">Sebelumnya</a>
            @endif

            <span class="px-3 py-2 text-xs font-black text-slate-600">
                Hal {{ $items->currentPage() }} / {{ $items->lastPage() }}
            </span>

            @if($items->hasMorePages())
                <a href="{{ $items->nextPageUrl() }}" data-ajax-page class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-nu-green-50 hover:text-nu-green-700 text-slate-700 text-xs font-bold transition-colors">Berikutnya</a>
            @else
                <span class="px-3 py-2 rounded-xl bg-slate-50 text-slate-300 text-xs font-bold cursor-not-allowed">Berikutnya</span>
            @endif
        </div>
    </div>
@endif
