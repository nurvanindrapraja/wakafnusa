<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\LaporanBpn;
use App\Models\Location;
use App\Models\Usage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LaporanBpnController extends Controller
{
    /**
     * Show the public BPN pending certificate reporting form.
     */
    public function showForm()
    {
        $provinces = Location::provinsi()
            ->orderBy('nama_lokasi')
            ->get();

        $defaultProvinsi = '35'; // Jawa Timur
        $jatimKabupatens = Location::kabupaten($defaultProvinsi)
            ->orderBy('nama_lokasi')
            ->get();

        $usages = Usage::active()
            ->orderBy('KODE_PENG')
            ->get();

        return view('public.laporan-bpn.create', compact(
            'provinces',
            'defaultProvinsi',
            'jatimKabupatens',
            'usages'
        ));
    }

    /**
     * Store a new BPN pending certificate report via AJAX or standard POST.
     */
    public function store(Request $request)
    {
        // Honeypot spam protection
        if ($request->filled('website_url')) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Laporan berkas BPN berhasil disimpan.',
                ]);
            }
            return back()->with('success', 'Laporan berkas BPN berhasil disimpan.');
        }

        // Normalize comma decimal separator on luas if user enters e.g. "125,5"
        if ($request->filled('luas') && is_string($request->input('luas'))) {
            $normalizedLuas = str_replace(',', '.', trim($request->input('luas')));
            $request->merge(['luas' => $normalizedLuas]);
        }

        $validated = $request->validate([
            'no_berkas' => ['nullable', 'required_without:tgl_terima_kantah', 'string', 'max:150'],
            'tgl_terima_kantah' => ['nullable', 'required_without:no_berkas', 'date'],
            'nama_pemohon' => ['required', 'string', 'max:150'],
            'provinsi_id' => ['required', 'string', 'max:20'],
            'kabupaten_id' => ['required', 'string', 'max:20'],
            'kecamatan_id' => ['required', 'string', 'max:20'],
            'kelurahan_id' => ['required', 'string', 'max:20'],
            'luas' => ['required', 'numeric', 'min:0.01', 'max:999999999'],
            'penggunaan' => ['required', 'string', 'max:150'],
            'penggunaan_lainnya' => ['required_if:penggunaan,LAINNYA', 'nullable', 'string', 'max:150'],
            'file_bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'no_berkas.required_without' => 'No. Berkas wajib diisi (atau isi Tanggal Terima Kantah apabila No. Berkas belum ada).',
            'tgl_terima_kantah.required_without' => 'Tanggal Terima Kantah wajib diisi apabila No. Berkas belum ada.',
            'date' => 'Format :attribute tidak valid.',
            'numeric' => 'Kolom :attribute harus berupa angka.',
            'min' => 'Kolom :attribute harus lebih besar dari 0.',
            'max' => 'Kolom :attribute melebihi batas maksimal.',
            'penggunaan_lainnya.required_if' => 'Sebutkan jenis penggunaan lainnya.',
            'file_bukti.file' => 'Upload bukti pendaftaran harus berupa file yang valid.',
            'file_bukti.mimes' => 'Bukti pendaftaran harus berupa gambar (JPG, PNG, WEBP) atau file PDF.',
            'file_bukti.max' => 'Ukuran file bukti pendaftaran maksimal 10 MB.',
        ], [
            'no_berkas' => 'No. Berkas',
            'tgl_terima_kantah' => 'Tanggal Terima Kantah',
            'nama_pemohon' => 'Nama Pemohon',
            'provinsi_id' => 'Provinsi',
            'kabupaten_id' => 'Kota / Kabupaten',
            'kecamatan_id' => 'Kecamatan',
            'kelurahan_id' => 'Kelurahan / Desa',
            'luas' => 'Luas Tanah (m²)',
            'penggunaan' => 'Penggunaan',
            'penggunaan_lainnya' => 'Penggunaan Lainnya',
            'file_bukti' => 'Bukti Pendaftaran Berkas ke BPN',
        ]);

        // Resolve authoritative location names from wk_lokasi
        $locMap = Location::whereIn('kode_lokasi', [
            $validated['provinsi_id'],
            $validated['kabupaten_id'],
            $validated['kecamatan_id'],
            $validated['kelurahan_id'],
        ])->pluck('nama_lokasi', 'kode_lokasi');

        $locErrors = [];
        if (!$locMap->has($validated['provinsi_id'])) {
            $locErrors['provinsi_id'] = ['Pilihan Provinsi tidak valid.'];
        }
        if (!$locMap->has($validated['kabupaten_id'])) {
            $locErrors['kabupaten_id'] = ['Pilihan Kota / Kabupaten tidak valid.'];
        }
        if (!$locMap->has($validated['kecamatan_id'])) {
            $locErrors['kecamatan_id'] = ['Pilihan Kecamatan tidak valid.'];
        }
        if (!$locMap->has($validated['kelurahan_id'])) {
            $locErrors['kelurahan_id'] = ['Pilihan Kelurahan / Desa tidak valid.'];
        }
        if (!empty($locErrors)) {
            throw ValidationException::withMessages($locErrors);
        }

        $penggunaanFinal = $validated['penggunaan'] === 'LAINNYA'
            ? trim((string) $validated['penggunaan_lainnya'])
            : trim((string) $validated['penggunaan']);

        $fileBuktiPath = null;
        $fileBuktiOriginalName = null;
        $fileBuktiMime = null;

        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $fileBuktiOriginalName = $file->getClientOriginalName();
            $fileBuktiMime = $file->getMimeType();
            $ext = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'bin'));
            $slugPemohon = Str::slug(Str::limit($validated['nama_pemohon'], 40, ''), '_');
            $storedFilename = 'bukti_bpn_' . ($slugPemohon ?: 'berkas') . '_' . date('YmdHis') . '_' . Str::lower(Str::random(6)) . '.' . $ext;
            $fileBuktiPath = $file->storeAs('bukti-berkas-bpn', $storedFilename, 'public');
        }

        $laporan = LaporanBpn::create([
            'no_berkas' => filled($validated['no_berkas'] ?? null) ? trim($validated['no_berkas']) : null,
            'tgl_terima_kantah' => $validated['tgl_terima_kantah'] ?? null,
            'nama_pemohon' => trim($validated['nama_pemohon']),
            'provinsi_id' => $validated['provinsi_id'],
            'provinsi' => $locMap->get($validated['provinsi_id']),
            'kabupaten_id' => $validated['kabupaten_id'],
            'kabupaten' => $locMap->get($validated['kabupaten_id']),
            'kecamatan_id' => $validated['kecamatan_id'],
            'kecamatan' => $locMap->get($validated['kecamatan_id']),
            'kelurahan_id' => $validated['kelurahan_id'],
            'kelurahan' => $locMap->get($validated['kelurahan_id']),
            'luas' => $validated['luas'],
            'penggunaan' => $penggunaanFinal,
            'file_bukti_path' => $fileBuktiPath,
            'file_bukti_original_name' => $fileBuktiOriginalName,
            'file_bukti_mime' => $fileBuktiMime,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan berkas masuk BPN berhasil disimpan. Terima kasih atas partisipasi Anda.',
                'data' => [
                    'id' => $laporan->id,
                    'no_berkas_label' => $laporan->no_berkas_label,
                    'nama_pemohon' => $laporan->nama_pemohon,
                    'letak_tanah' => $laporan->letak_tanah,
                    'luas_formatted' => number_format((float) $laporan->luas, 2, ',', '.') . ' m²',
                    'penggunaan' => $laporan->penggunaan,
                    'file_bukti_original_name' => $laporan->file_bukti_original_name,
                    'created_at' => $laporan->created_at?->format('d M Y H:i') . ' WIB',
                ],
            ], 201);
        }

        return back()->with('success', 'Laporan berkas masuk BPN berhasil disimpan.');
    }
}
