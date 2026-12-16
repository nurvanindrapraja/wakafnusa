@php
    $routePrefix = $routePrefix ?? 'lwp.pengajuan-bpn';
@endphp

<div tabindex="0" role="region" aria-labelledby="pengajuan-bpn-caption" class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <caption id="pengajuan-bpn-caption" class="sr-only">Daftar hasil pendataan tanah wakaf yang akan diajukan ke BPN</caption>
        <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase font-black tracking-widest border-b border-slate-100">
            <tr>
                <th scope="col" class="px-5 py-4">No</th>
                <th scope="col" class="px-5 py-4">Kode &amp; Jenis Tanah</th>
                <th scope="col" class="px-5 py-4">Pemohon / Wakif</th>
                <th scope="col" class="px-5 py-4">Lokasi Bidang Tanah</th>
                <th scope="col" class="px-5 py-4 text-right">Luas &amp; Penggunaan</th>
                <th scope="col" class="px-5 py-4 text-center">Dokumen</th>
                <th scope="col" class="px-5 py-4 text-center">Status</th>
                <th scope="col" class="px-5 py-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm">
            @forelse($items as $index => $item)
                <tr class="hover:bg-slate-50/70 transition-colors" data-row-id="{{ $item->id }}">
                    <td class="px-5 py-4 text-xs font-bold text-slate-400 align-top">
                        {{ $items->firstItem() + $index }}
                    </td>
                    <td class="px-5 py-4 align-top">
                        <div class="font-mono text-xs font-black text-nu-green-700">{{ $item->kode_pengajuan }}</div>
                        <div class="text-xs font-bold text-slate-800 mt-1">{{ $item->jenis_tanah_short_label }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $item->created_at?->format('d M Y H:i') }} WIB</div>
                    </td>
                    <td class="px-5 py-4 align-top">
                        <div class="font-bold text-slate-900 text-xs">{{ $item->nama_pemohon }}</div>
                        <div class="text-[11px] font-semibold text-nu-green-700">{{ $item->no_hp }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Wakif: {{ $item->nama_wakif }}</div>
                    </td>
                    <td class="px-5 py-4 align-top max-w-xs">
                        <div class="text-xs font-bold text-slate-800">{{ $item->letak_tanah }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5 line-clamp-2">{{ $item->alamat }}</div>
                    </td>
                    <td class="px-5 py-4 align-top text-right">
                        <div class="text-xs font-black text-slate-900">{{ number_format((float) $item->luas, 2, ',', '.') }} m²</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $item->penggunaan }}</div>
                    </td>
                    <td class="px-5 py-4 align-top text-center">
                        @php
                            $pct = $item->completeness_percent;
                            $barColor = $pct >= 100 ? 'bg-emerald-500' : ($pct >= 50 ? 'bg-amber-500' : 'bg-rose-400');
                        @endphp
                        <div class="inline-flex flex-col items-center gap-1 min-w-[92px]">
                            <span class="text-xs font-black text-slate-800">{{ $item->uploaded_required_docs_count }}/{{ $item->required_docs_count }} Wajib</span>
                            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $barColor }} rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 align-top text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black border {{ $item->status_badge_class }}" data-status-badge="{{ $item->id }}">
                            {{ $item->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 align-top text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <button type="button"
                                    class="btn-open-detail px-3 py-1.5 rounded-lg bg-nu-green-50 hover:bg-nu-green-100 text-nu-green-700 text-xs font-black transition-colors"
                                    data-detail-url="{{ route($routePrefix . '.show', $item->id) }}">
                                Detail &amp; Berkas
                            </button>
                            <form method="POST" action="{{ route($routePrefix . '.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Hapus data pengajuan {{ $item->kode_pengajuan }} beserta seluruh berkas yang diunggah?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Hapus Pengajuan" aria-label="Hapus pengajuan {{ $item->kode_pengajuan }}">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-14 text-center text-slate-400 text-sm font-semibold">
                        Belum ada data tanah wakaf yang akan diajukan ke BPN.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($items->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $items->links() }}
    </div>
@endif
