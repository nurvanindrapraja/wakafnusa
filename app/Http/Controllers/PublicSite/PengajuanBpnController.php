<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\PengajuanBpn;
use App\Models\Usage;
use App\Services\PengajuanBpnTemplateService;
use App\Support\PengajuanBpnSpec;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PengajuanBpnController extends Controller
{
    /**
     * Halaman hub menu pendataan tanah wakaf & pengurus LAW.
     */
    public function menu()
    {
        return view('public.pendataan-wakaf.menu');
    }

    /**
     * Tampilkan formulir publik pendataan tanah wakaf yang akan diajukan ke BPN.
     */
    public function showForm()
    {
        $provinces = Location::provinsi()
            ->orderBy('nama_lokasi')
            ->get();

        $defaultProvinsi = $provinces->firstWhere('kode_lokasi', '35') ? '35' : '';
        $defaultKabupatens = $defaultProvinsi
            ? Location::kabupaten($defaultProvinsi)->orderBy('nama_lokasi')->get()
            : collect();

        $usages = Usage::active()
            ->orderBy('KODE_PENG')
            ->get();

        $jenisTanahSpec = PengajuanBpnSpec::frontendPayload();

        return view('public.pengajuan-bpn.create', compact(
            'provinces',
            'defaultProvinsi',
            'defaultKabupatens',
            'usages',
            'jenisTanahSpec'
        ));
    }

    /**
     * Unduh template dokumen persyaratan (.docx atau .pdf).
     */
    public function downloadTemplate(string $templateKey, Request $request, PengajuanBpnTemplateService $templateService)
    {
        return $templateService->download($templateKey, $request);
    }

    /**
     * Simpan pengajuan tanah wakaf yang akan diajukan ke BPN beserta file dokumen persyaratan.
     */
    public function store(Request $request)
    {
        // Honeypot anti-spam
        if ($request->filled('website_url')) {
            return $this->errorResponse($request, 'Permintaan tidak valid.', [], 422);
        }

        $allowedJenis = array_keys(PengajuanBpnSpec::jenisTanah());
        $allowedDocKeys = array_keys(PengajuanBpnSpec::documentsCatalog());

        $rules = [
            'jenis_tanah' => ['required', 'string', Rule::in($allowedJenis)],
            'wakaf_sebagian' => ['nullable', 'boolean'],
            'memuat_catatan_izin' => ['nullable', 'boolean'],
            'nama_pemohon' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:40', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'nama_wakif' => ['required', 'string', 'max:150'],
            'nama_nazhir' => ['nullable', 'string', 'max:150'],
            'luas' => ['required', 'numeric', 'min:0.01', 'max:999999999999'],
            'penggunaan' => ['required', 'string', 'max:150'],
            'penggunaan_lainnya' => ['nullable', 'string', 'max:150'],
            'provinsi_id' => ['required', 'string', 'max:20'],
            'kabupaten_id' => ['required', 'string', 'max:20'],
            'kecamatan_id' => ['required', 'string', 'max:20'],
            'kelurahan_id' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:1500'],
            'dokumen' => ['nullable', 'array'],
        ];

        foreach ($allowedDocKeys as $docKey) {
            $rules['dokumen.' . $docKey] = [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp,doc,docx',
                'max:5120',
            ];
        }

        $messages = [
            'required' => ':attribute wajib diisi.',
            'in' => 'Pilihan :attribute tidak valid.',
            'no_hp.regex' => 'Format nomor HP/WhatsApp tidak valid (gunakan angka 8–20 digit).',
            'luas.numeric' => 'Luas tanah harus berupa angka.',
            'luas.min' => 'Luas tanah harus lebih dari 0 m².',
            'mimes' => 'File :attribute harus berformat PDF, JPG, PNG, WEBP, DOC, atau DOCX.',
            'max' => 'Ukuran atau panjang :attribute melebihi batas maksimal (file maks. 5 MB).',
        ];

        $attributes = [
            'jenis_tanah' => 'Jenis tanah wakaf',
            'nama_pemohon' => 'Nama pemohon',
            'no_hp' => 'No. HP / WhatsApp',
            'nama_wakif' => 'Nama Wakif',
            'nama_nazhir' => 'Nama Nazhir',
            'luas' => 'Luas tanah',
            'penggunaan' => 'Penggunaan tanah',
            'provinsi_id' => 'Provinsi',
            'kabupaten_id' => 'Kabupaten / Kota',
            'kecamatan_id' => 'Kecamatan',
            'kelurahan_id' => 'Desa / Kelurahan',
            'alamat' => 'Alamat lengkap bidang tanah',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        $validator->after(function ($validator) use ($request) {
            if ($request->input('penggunaan') === '__LAINNYA__' && trim((string) $request->input('penggunaan_lainnya')) === '') {
                $validator->errors()->add('penggunaan_lainnya', 'Sebutkan jenis penggunaan tanah.');
            }
        });

        if ($validator->fails()) {
            return $this->errorResponse(
                $request,
                'Mohon periksa kembali isian formulir Anda.',
                $validator->errors()->toArray(),
                422
            );
        }

        // Resolve location names from master wk_lokasi
        $prov = Location::where('kode_lokasi', $request->input('provinsi_id'))->first();
        $kab = Location::where('kode_lokasi', $request->input('kabupaten_id'))->first();
        $kec = Location::where('kode_lokasi', $request->input('kecamatan_id'))->first();
        $kel = Location::where('kode_lokasi', $request->input('kelurahan_id'))->first();

        $locErrors = [];
        if (!$prov) {
            $locErrors['provinsi_id'] = ['Provinsi yang dipilih tidak ditemukan.'];
        }
        if (!$kab) {
            $locErrors['kabupaten_id'] = ['Kabupaten / Kota yang dipilih tidak ditemukan.'];
        }
        if (!$kec) {
            $locErrors['kecamatan_id'] = ['Kecamatan yang dipilih tidak ditemukan.'];
        }
        if (!$kel) {
            $locErrors['kelurahan_id'] = ['Desa / Kelurahan yang dipilih tidak ditemukan.'];
        }
        if (!empty($locErrors)) {
            return $this->errorResponse($request, 'Data lokasi wilayah tidak valid.', $locErrors, 422);
        }

        $penggunaanFinal = $request->input('penggunaan') === '__LAINNYA__'
            ? trim((string) $request->input('penggunaan_lainnya'))
            : trim((string) $request->input('penggunaan'));

        $jenisTanah = (string) $request->input('jenis_tanah');
        $wakafSebagian = $jenisTanah === 'hak_milik' && $request->boolean('wakaf_sebagian');
        $memuatCatatanIzin = $jenisTanah === 'hgu_hgb_hp_tn' && $request->boolean('memuat_catatan_izin');

        $kodePengajuan = 'BPN-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        // Simpan file dokumen yang diunggah sesuai spesifikasi jenis tanah
        $validSpecsForJenis = PengajuanBpnSpec::documentsForJenis($jenisTanah, $memuatCatatanIzin);
        $validDocKeysForJenis = array_column($validSpecsForJenis, 'key');

        $uploadedFilesMeta = [];
        foreach ($validDocKeysForJenis as $docKey) {
            if ($request->hasFile('dokumen.' . $docKey)) {
                $file = $request->file('dokumen.' . $docKey);
                if ($file && $file->isValid()) {
                    $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'pdf');
                    $safeName = $docKey . '_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $ext;
                    $storedPath = $file->storeAs('pengajuan-bpn/' . $kodePengajuan, $safeName, 'public');

                    $uploadedFilesMeta[$docKey] = [
                        'path' => $storedPath,
                        'original_name' => $file->getClientOriginalName(),
                        'mime' => $file->getMimeType() ?: $file->getClientMimeType(),
                        'size' => $file->getSize(),
                        'uploaded_at' => now()->toIso8601String(),
                    ];
                }
            }
        }

        // Cek apakah semua dokumen wajib sudah terunggah
        $requiredKeys = array_column(
            array_filter($validSpecsForJenis, fn (array $d) => $d['required']),
            'key'
        );
        $allRequiredUploaded = count($requiredKeys) > 0
            && count(array_diff($requiredKeys, array_keys($uploadedFilesMeta))) === 0;

        $entry = PengajuanBpn::create([
            'kode_pengajuan' => $kodePengajuan,
            'jenis_tanah' => $jenisTanah,
            'wakaf_sebagian' => $wakafSebagian,
            'memuat_catatan_izin' => $memuatCatatanIzin,
            'nama_pemohon' => trim((string) $request->input('nama_pemohon')),
            'no_hp' => trim((string) $request->input('no_hp')),
            'nama_wakif' => trim((string) $request->input('nama_wakif')),
            'nama_nazhir' => trim((string) ($request->input('nama_nazhir') ?: 'Perkumpulan Nahdlatul Ulama')),
            'luas' => (float) $request->input('luas'),
            'penggunaan' => $penggunaanFinal,
            'provinsi_id' => $prov->kode_lokasi,
            'provinsi' => $prov->nama_lokasi,
            'kabupaten_id' => $kab->kode_lokasi,
            'kabupaten' => $kab->nama_lokasi,
            'kecamatan_id' => $kec->kode_lokasi,
            'kecamatan' => $kec->nama_lokasi,
            'kelurahan_id' => $kel->kode_lokasi,
            'kelurahan' => $kel->nama_lokasi,
            'alamat' => trim((string) $request->input('alamat')),
            'dokumen_files' => $uploadedFilesMeta,
            'catatan' => trim((string) $request->input('catatan')) ?: null,
            'status' => $allRequiredUploaded ? PengajuanBpnSpec::STATUS_BERKAS_LENGKAP : PengajuanBpnSpec::STATUS_MENUNGGU,
        ]);

        $successMessage = 'Data tanah wakaf yang akan diajukan ke BPN berhasil disimpan dengan kode ' . $entry->kode_pengajuan . '.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'data' => [
                    'id' => $entry->id,
                    'kode_pengajuan' => $entry->kode_pengajuan,
                    'jenis_tanah_label' => $entry->jenis_tanah_label,
                    'nama_pemohon' => $entry->nama_pemohon,
                    'nama_wakif' => $entry->nama_wakif,
                    'letak_tanah' => $entry->letak_tanah,
                    'alamat' => $entry->alamat,
                    'luas' => number_format((float) $entry->luas, 2, ',', '.') . ' m²',
                    'penggunaan' => $entry->penggunaan,
                    'uploaded_required' => $entry->uploaded_required_docs_count,
                    'total_required' => $entry->required_docs_count,
                    'status_label' => $entry->status_label,
                ],
            ], 201);
        }

        return redirect()
            ->route('pengajuan-bpn.form')
            ->with('success', $successMessage);
    }

    private function errorResponse(Request $request, string $message, array $errors = [], int $status = 422)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => $errors,
            ], $status);
        }

        return back()->withErrors($errors)->withInput();
    }
}
