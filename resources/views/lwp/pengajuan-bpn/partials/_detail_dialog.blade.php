<!-- Native Modal Dialog: Detail Pengajuan BPN & Verifikasi Dokumen -->
<style>
    dialog.pengajuan-bpn-dialog:modal {
        overscroll-behavior: contain;
    }
    dialog.pengajuan-bpn-dialog::backdrop {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        overflow: hidden;
        overscroll-behavior: contain;
    }
</style>

<dialog id="pengajuanDetailDialog" closedby="any" aria-labelledby="detailDialogTitle"
        class="pengajuan-bpn-dialog w-full max-w-4xl rounded-3xl p-0 bg-white shadow-2xl border border-slate-200 max-h-[90vh] overflow-hidden m-auto">
    <div class="flex flex-col max-h-[90vh]">
        <!-- Header -->
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between gap-4">
            <div>
                <h1 id="detailDialogTitle" class="text-base font-black text-slate-900">Detail Pendataan Pengajuan ke BPN</h1>
                <p id="detailDialogSub" class="text-xs font-bold text-nu-green-700 font-mono mt-0.5"></p>
            </div>
            <form method="dialog">
                <button type="submit" value="close" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 transition-colors" aria-label="Tutup dialog">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </form>
        </div>

        <!-- Body -->
        <div id="detailDialogBody" class="p-6 overflow-y-auto space-y-6 text-sm">
            <p class="text-slate-400 text-center py-8">Memuat detail...</p>
        </div>
    </div>
</dialog>

<!-- Native Modal Dialog: Inline Preview Dokumen (PDF / Gambar) -->
<dialog id="docPreviewDialog" closedby="any" aria-labelledby="docPreviewTitle"
        class="pengajuan-bpn-dialog w-full max-w-5xl h-[88vh] rounded-3xl p-0 bg-white shadow-2xl border border-slate-200 overflow-hidden m-auto">
    <div class="flex flex-col h-full">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 id="docPreviewTitle" class="text-sm font-black text-slate-900 truncate">Pratinjau Dokumen</h1>
                <p id="docPreviewSubtitle" class="text-[11px] font-semibold text-slate-400 truncate"></p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="docPreviewDownloadLink" href="#" class="px-3.5 py-2 bg-nu-green-600 hover:bg-nu-green-700 text-white text-xs font-bold rounded-xl transition-colors">
                    Unduh File
                </a>
                <form method="dialog">
                    <button type="submit" value="close" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 transition-colors" aria-label="Tutup pratinjau">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        <div id="docPreviewContent" class="flex-1 bg-slate-100 p-4 flex items-center justify-center overflow-auto"></div>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const detailDialog = document.getElementById('pengajuanDetailDialog');
        const detailTitle = document.getElementById('detailDialogTitle');
        const detailSub = document.getElementById('detailDialogSub');
        const detailBody = document.getElementById('detailDialogBody');

        const previewDialog = document.getElementById('docPreviewDialog');
        const previewTitle = document.getElementById('docPreviewTitle');
        const previewSubtitle = document.getElementById('docPreviewSubtitle');
        const previewContent = document.getElementById('docPreviewContent');
        const previewDownload = document.getElementById('docPreviewDownloadLink');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const STATUS_OPTIONS = @json(\App\Support\PengajuanBpnSpec::statuses());

        // Fallback click-outside light dismiss for browsers without closedBy
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const isOutside = (e, dlg) => {
                const r = dlg.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            [detailDialog, previewDialog].forEach((dlg) => {
                if (!dlg) return;
                let downOut = false;
                dlg.addEventListener('pointerdown', (e) => { downOut = isOutside(e, dlg); });
                dlg.addEventListener('pointerup', (e) => { if (downOut && isOutside(e, dlg)) dlg.close(); });
            });
        }

        previewDialog?.addEventListener('close', () => {
            previewContent.innerHTML = '';
            previewDialog.returnValue = '';
        });

        detailDialog?.addEventListener('close', () => {
            detailDialog.returnValue = '';
        });

        function esc(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderDetailHtml(d) {
            const docsRows = (d.documents || []).map((doc, idx) => {
                const statusBadge = doc.uploaded
                    ? '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black">Terunggah</span>'
                    : (doc.required
                        ? '<span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-black">Belum Ada</span>'
                        : '<span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">Opsional</span>');

                let actionBtns = '<span class="text-xs text-slate-400">—</span>';
                if (doc.uploaded) {
                    const previewBtn = (doc.is_pdf || doc.is_image)
                        ? `<button type="button" class="btn-preview-doc px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold"
                                   data-url="${esc(doc.view_url)}"
                                   data-download="${esc(doc.download_url)}"
                                   data-title="${esc(doc.label)}"
                                   data-sub="${esc(doc.original_name || '')}"
                                   data-type="${doc.is_pdf ? 'pdf' : 'image'}">Pratinjau</button>`
                        : '';
                    actionBtns = `
                        <div class="inline-flex items-center gap-1.5">
                            ${previewBtn}
                            <a href="${esc(doc.download_url)}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Unduh</a>
                        </div>`;
                }

                return `
                    <tr class="border-b border-slate-100 last:border-0">
                        <td class="py-2.5 px-3 text-xs font-bold text-slate-400">${idx + 1}</td>
                        <td class="py-2.5 px-3">
                            <div class="text-xs font-bold text-slate-800">${esc(doc.label)}</div>
                            ${doc.original_name ? `<div class="text-[11px] text-slate-400 truncate max-w-xs">${esc(doc.original_name)}</div>` : ''}
                        </td>
                        <td class="py-2.5 px-3 text-center">${statusBadge}</td>
                        <td class="py-2.5 px-3 text-right">${actionBtns}</td>
                    </tr>`;
            }).join('');

            const statusOptsHtml = Object.entries(STATUS_OPTIONS).map(([k, cfg]) =>
                `<option value="${esc(k)}" ${d.status === k ? 'selected' : ''}>${esc(cfg.label)}</option>`
            ).join('');

            const flags = [];
            if (d.wakaf_sebagian) flags.push('Wakaf Sebagian Bidang HM (Perlu Pemisahan Sertipikat)');
            if (d.memuat_catatan_izin) flags.push('Sertipikat Memuat Catatan Izin Pengalihan');

            return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 rounded-2xl p-4 border border-slate-100 text-xs">
                    <div class="space-y-2">
                        <div><span class="text-slate-400 font-bold uppercase text-[10px] block">Jenis Tanah</span><strong class="text-slate-900">${esc(d.jenis_tanah_label)}</strong></div>
                        <div><span class="text-slate-400 font-bold uppercase text-[10px] block">Pemohon / Kontak</span><strong class="text-slate-900">${esc(d.nama_pemohon)}</strong> (${esc(d.no_hp)})</div>
                        <div><span class="text-slate-400 font-bold uppercase text-[10px] block">Wakif &amp; Nazhir</span>Wakif: <strong>${esc(d.nama_wakif)}</strong> • Nazhir: <strong>${esc(d.nama_nazhir)}</strong></div>
                        <div><span class="text-slate-400 font-bold uppercase text-[10px] block">Luas &amp; Penggunaan</span><strong>${esc(d.luas)}</strong> • ${esc(d.penggunaan)}</div>
                    </div>
                    <div class="space-y-2">
                        <div><span class="text-slate-400 font-bold uppercase text-[10px] block">Letak Wilayah</span><strong class="text-slate-900">${esc(d.letak_tanah)}</strong></div>
                        <div><span class="text-slate-400 font-bold uppercase text-[10px] block">Alamat Lengkap</span><span class="text-slate-700">${esc(d.alamat)}</span></div>
                        ${d.catatan ? `<div><span class="text-slate-400 font-bold uppercase text-[10px] block">Catatan Pemohon</span><span class="text-slate-700">${esc(d.catatan)}</span></div>` : ''}
                        ${flags.length ? `<div class="pt-1 flex flex-wrap gap-1.5">${flags.map(f => `<span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold text-[10px]">${esc(f)}</span>`).join('')}</div>` : ''}
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-xs font-black uppercase tracking-wider text-slate-700">Kelengkapan Dokumen Persyaratan</h2>
                        <span class="text-xs font-black text-nu-green-700">${d.uploaded_required} / ${d.total_required} Dokumen Wajib (${d.completeness_percent}%)</span>
                    </div>
                    <div class="rounded-2xl border border-slate-200 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-100">
                                <tr>
                                    <th class="py-2 px-3 w-8">#</th>
                                    <th class="py-2 px-3">Nama Dokumen</th>
                                    <th class="py-2 px-3 text-center">Status</th>
                                    <th class="py-2 px-3 text-right">Berkas</th>
                                </tr>
                            </thead>
                            <tbody>${docsRows}</tbody>
                        </table>
                    </div>
                </div>

                <form id="updateStatusForm" data-url="${esc(d.update_status_url)}" data-id="${d.id}" class="bg-nu-green-50/50 rounded-2xl p-4 border border-nu-green-100 space-y-3">
                    <h2 class="text-xs font-black uppercase tracking-wider text-nu-green-800">Pembaruan Status Verifikasi Admin</h2>
                    <div id="statusUpdateAlert" class="hidden text-xs font-bold p-2.5 rounded-xl" role="status" aria-live="polite"></div>
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-4">
                            <label for="modal_status_select" class="block text-[10px] font-black uppercase text-slate-500 mb-1">Status Verifikasi</label>
                            <select id="modal_status_select" name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-800">
                                ${statusOptsHtml}
                            </select>
                        </div>
                        <div class="md:col-span-5">
                            <label for="modal_catatan_admin" class="block text-[10px] font-black uppercase text-slate-500 mb-1">Catatan Verifikator</label>
                            <input type="text" id="modal_catatan_admin" name="catatan_admin" value="${esc(d.catatan_admin || '')}" placeholder="Catatan kelengkapan / arahan ke pemohon..." class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium text-slate-800">
                        </div>
                        <div class="md:col-span-3">
                            <button type="submit" id="btnSaveStatus" class="w-full px-4 py-2.5 bg-nu-green-600 hover:bg-nu-green-700 text-white rounded-xl text-xs font-black transition-all">
                                Simpan Status
                            </button>
                        </div>
                    </div>
                </form>`;
        }

        // Open Detail Modal
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-open-detail');
            if (!btn) return;
            const url = btn.dataset.detailUrl;
            if (!url) return;

            detailTitle.textContent = 'Memuat Detail Pendataan...';
            detailSub.textContent = '';
            detailBody.innerHTML = '<p class="text-slate-400 text-center py-10 text-xs font-bold">Mengambil data berkas...</p>';
            detailDialog.showModal();

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                .then((res) => res.json())
                .then((res) => {
                    if (!res.success || !res.data) {
                        detailBody.innerHTML = '<p class="text-red-600 text-center py-8 text-xs font-bold">Gagal memuat data pengajuan.</p>';
                        return;
                    }
                    detailTitle.textContent = 'Detail Pendataan Pengajuan ke BPN';
                    detailSub.textContent = `${res.data.kode_pengajuan} • Masuk ${res.data.created_at}`;
                    detailBody.innerHTML = renderDetailHtml(res.data);
                })
                .catch(() => {
                    detailBody.innerHTML = '<p class="text-red-600 text-center py-8 text-xs font-bold">Terjadi kesalahan jaringan.</p>';
                });
        });

        // Preview Document inside Detail Modal
        detailBody?.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-preview-doc');
            if (!btn) return;
            const url = btn.dataset.url;
            const dl = btn.dataset.download;
            const type = btn.dataset.type;

            previewTitle.textContent = btn.dataset.title || 'Pratinjau Dokumen';
            previewSubtitle.textContent = btn.dataset.sub || '';
            previewDownload.href = dl || url;

            if (type === 'image') {
                previewContent.innerHTML = `<img src="${esc(url)}" alt="${esc(btn.dataset.title)}" class="max-w-full max-h-full object-contain rounded-xl shadow-lg bg-white p-2">`;
            } else {
                previewContent.innerHTML = `<iframe src="${esc(url)}" class="w-full h-full rounded-xl border-0 bg-white shadow-inner" title="Pratinjau PDF"></iframe>`;
            }
            previewDialog.showModal();
        });

        // Save Status AJAX
        detailBody?.addEventListener('submit', function (e) {
            const statusForm = e.target.closest('#updateStatusForm');
            if (!statusForm) return;
            e.preventDefault();

            const saveBtn = statusForm.querySelector('#btnSaveStatus');
            const alertBox = statusForm.querySelector('#statusUpdateAlert');
            const itemId = statusForm.dataset.id;

            saveBtn.disabled = true;
            saveBtn.textContent = 'Menyimpan...';

            const fd = new FormData(statusForm);
            fd.append('_token', csrfToken);

            fetch(statusForm.dataset.url, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: fd,
            })
                .then((res) => res.json())
                .then((res) => {
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Simpan Status';

                    if (res.success) {
                        alertBox.className = 'text-xs font-bold p-2.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200';
                        alertBox.textContent = res.message;
                        alertBox.classList.remove('hidden');

                        const badge = document.querySelector(`[data-status-badge="${itemId}"]`);
                        if (badge && res.data) {
                            badge.textContent = res.data.status_label;
                            badge.className = `inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black border ${res.data.status_badge_class}`;
                        }
                    } else {
                        alertBox.className = 'text-xs font-bold p-2.5 rounded-xl bg-red-50 text-red-700 border border-red-200';
                        alertBox.textContent = res.message || 'Gagal memperbarui status.';
                        alertBox.classList.remove('hidden');
                    }
                })
                .catch(() => {
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Simpan Status';
                    alertBox.className = 'text-xs font-bold p-2.5 rounded-xl bg-red-50 text-red-700 border border-red-200';
                    alertBox.textContent = 'Kesalahan jaringan saat menyimpan status.';
                    alertBox.classList.remove('hidden');
                });
        });
    });
</script>
