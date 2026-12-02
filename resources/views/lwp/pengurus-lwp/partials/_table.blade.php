{{-- Desktop Table View (>= md) --}}
<div tabindex="0" role="region" aria-labelledby="table-pengurus-caption" class="hidden md:block table-container overflow-x-auto max-h-[70vh]">
    <table class="w-full text-left border-collapse">
        <caption id="table-pengurus-caption" class="sr-only">Daftar hasil entrian form pendataan pengurus LWP PCNU se-Jawa Timur</caption>
        <thead class="sticky top-0 z-10 bg-slate-50 border-b border-slate-100">
            <tr>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider w-14">No</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">LWP PCNU</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">Ketua &amp; No. HP</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">Sekretaris &amp; No. HP</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">SK Kepengurusan</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider">Waktu Entri</th>
                <th scope="col" class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-wider text-right w-24">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($items as $item)
                @php
                    $waKetua = preg_replace('/[^0-9]/', '', $item->hp_ketua);
                    if (str_starts_with($waKetua, '0')) { $waKetua = '62' . substr($waKetua, 1); }
                    $waSekretaris = preg_replace('/[^0-9]/', '', $item->hp_sekretaris);
                    if (str_starts_with($waSekretaris, '0')) { $waSekretaris = '62' . substr($waSekretaris, 1); }
                @endphp
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-4 text-xs font-bold text-slate-400 align-top">
                        {{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}
                    </td>
                    <th scope="row" class="px-6 py-4 align-top font-normal">
                        <div class="text-sm font-black text-nu-green-700">{{ $item->nama_lwp_pcnu }}</div>
                        @if($item->kode_pcnu)
                            <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-mono font-bold">
                                Kode: {{ $item->kode_pcnu }}
                            </span>
                        @endif
                    </th>
                    <td class="px-6 py-4 align-top">
                        <div class="text-xs font-black text-slate-900">{{ $item->nama_ketua }}</div>
                        <a href="https://wa.me/{{ $waKetua }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 hover:underline mt-1">
                            <span>{{ $item->hp_ketua }}</span>
                        </a>
                    </td>
                    <td class="px-6 py-4 align-top">
                        <div class="text-xs font-black text-slate-900">{{ $item->nama_sekretaris }}</div>
                        <a href="https://wa.me/{{ $waSekretaris }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 hover:underline mt-1">
                            <span>{{ $item->hp_sekretaris }}</span>
                        </a>
                    </td>
                    <td class="px-6 py-4 align-top">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button"
                               data-preview-pdf
                               data-pdf-url="{{ route('lwp.pengurus-lwp.view-sk', $item->id) }}"
                               data-download-url="{{ route('lwp.pengurus-lwp.download-sk', $item->id) }}"
                               data-pdf-title="SK Kepengurusan - {{ $item->nama_lwp_pcnu }}"
                               data-pdf-filename="{{ $item->file_sk_original_name ?: ('SK_' . $item->nama_lwp_pcnu . '.pdf') }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-red-50 text-red-700 hover:bg-red-100 text-[11px] font-black transition-colors cursor-pointer"
                               title="Pratinjau SK PDF">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Lihat PDF
                            </button>
                            <a href="{{ route('lwp.pengurus-lwp.download-sk', $item->id) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-nu-green-50 hover:text-nu-green-700 text-[11px] font-black transition-colors"
                               title="Unduh SK PDF">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                Unduh
                            </a>
                        </div>
                        @if($item->file_sk_original_name)
                            <div class="text-[10px] text-slate-400 font-semibold mt-1 max-w-[200px] truncate" title="{{ $item->file_sk_original_name }}">
                                {{ $item->file_sk_original_name }}
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 align-top">
                        <div class="text-xs font-bold text-slate-700">{{ $item->created_at?->format('d M Y') }}</div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">{{ $item->created_at?->format('H:i') }} WIB</div>
                    </td>
                    <td class="px-6 py-4 text-right align-top">
                        <button type="button"
                                data-delete-id="{{ $item->id }}"
                                data-delete-name="{{ $item->nama_lwp_pcnu }}"
                                data-delete-url="{{ route('lwp.pengurus-lwp.destroy', $item->id) }}"
                                class="p-2 rounded-xl text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Hapus Data">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center">
                        <div class="max-w-sm mx-auto flex flex-col items-center">
                            <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h4 class="text-base font-black text-slate-800 mb-1">Belum Ada Data Pengurus LWP</h4>
                            <p class="text-xs font-semibold text-slate-400">Belum ada hasil entrian form pendataan pengurus LWP yang sesuai dengan pencarian Anda.</p>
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
        @php
            $waKetua = preg_replace('/[^0-9]/', '', $item->hp_ketua);
            if (str_starts_with($waKetua, '0')) { $waKetua = '62' . substr($waKetua, 1); }
            $waSekretaris = preg_replace('/[^0-9]/', '', $item->hp_sekretaris);
            if (str_starts_with($waSekretaris, '0')) { $waSekretaris = '62' . substr($waSekretaris, 1); }
        @endphp
        <div class="p-5 space-y-3">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">
                        #{{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }} • {{ $item->created_at?->format('d M Y H:i') }} WIB
                    </span>
                    <h4 class="text-sm font-black text-nu-green-700 mt-0.5">{{ $item->nama_lwp_pcnu }}</h4>
                </div>
                <button type="button"
                        data-delete-id="{{ $item->id }}"
                        data-delete-name="{{ $item->nama_lwp_pcnu }}"
                        data-delete-url="{{ route('lwp.pengurus-lwp.destroy', $item->id) }}"
                        class="p-2 rounded-xl text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                        title="Hapus Data">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-1 gap-2 bg-slate-50 rounded-2xl p-3.5 text-xs">
                <div>
                    <span class="text-[10px] font-black uppercase text-slate-400 block">Ketua</span>
                    <span class="font-bold text-slate-900">{{ $item->nama_ketua }}</span>
                    <a href="https://wa.me/{{ $waKetua }}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 font-bold ml-1.5">{{ $item->hp_ketua }}</a>
                </div>
                <div class="pt-2 border-t border-slate-200/70">
                    <span class="text-[10px] font-black uppercase text-slate-400 block">Sekretaris</span>
                    <span class="font-bold text-slate-900">{{ $item->nama_sekretaris }}</span>
                    <a href="https://wa.me/{{ $waSekretaris }}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 font-bold ml-1.5">{{ $item->hp_sekretaris }}</a>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <button type="button"
                   data-preview-pdf
                   data-pdf-url="{{ route('lwp.pengurus-lwp.view-sk', $item->id) }}"
                   data-download-url="{{ route('lwp.pengurus-lwp.download-sk', $item->id) }}"
                   data-pdf-title="SK Kepengurusan - {{ $item->nama_lwp_pcnu }}"
                   data-pdf-filename="{{ $item->file_sk_original_name ?: ('SK_' . $item->nama_lwp_pcnu . '.pdf') }}"
                   class="flex-1 text-center px-3 py-2 rounded-xl bg-red-50 text-red-700 hover:bg-red-100 font-black text-xs transition-colors">
                    Lihat SK (PDF)
                </button>
                <a href="{{ route('lwp.pengurus-lwp.download-sk', $item->id) }}" class="flex-1 text-center px-3 py-2 rounded-xl bg-slate-100 text-slate-700 font-black text-xs">
                    Unduh SK
                </a>
            </div>
        </div>
    @empty
        <div class="p-10 text-center">
            <h4 class="text-sm font-black text-slate-800 mb-1">Belum Ada Data Pengurus LWP</h4>
            <p class="text-xs font-semibold text-slate-400">Belum ada hasil entrian form pendataan pengurus LWP.</p>
        </div>
    @endforelse
</div>

{{-- Pagination Footer --}}
@if($items->hasPages())
    <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="text-xs font-bold text-slate-400">
            Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} entrian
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
