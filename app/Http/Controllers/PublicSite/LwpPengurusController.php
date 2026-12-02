<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\LwpPengurus;
use App\Models\Pcnu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LwpPengurusController extends Controller
{
    /**
     * Show the public LWP Pengurus data collection form.
     */
    public function showForm()
    {
        $pcnus = Pcnu::jawaTimur()->get();

        return view('public.lwp-pengurus.create', compact('pcnus'));
    }

    /**
     * Store a new LWP Pengurus submission via AJAX (or standard POST fallback).
     */
    public function store(Request $request)
    {
        // Honeypot spam check (silently reject bots filling hidden field)
        if ($request->filled('website_url')) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data pengurus LWP berhasil disimpan.',
                ]);
            }
            return back()->with('success', 'Data pengurus LWP berhasil disimpan.');
        }

        $validated = $request->validate([
            'pcnu_id' => ['required', 'integer'],
            'nama_ketua' => ['required', 'string', 'max:150'],
            'nama_sekretaris' => ['required', 'string', 'max:150'],
            'hp_ketua' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'hp_sekretaris' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'file_sk' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:10240'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'integer' => 'Pilihan :attribute tidak valid.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'max' => 'Kolom :attribute maksimal :max karakter.',
            'hp_ketua.regex' => 'Format Nomor HP Ketua tidak valid (minimal 8 digit angka).',
            'hp_sekretaris.regex' => 'Format Nomor HP Sekretaris tidak valid (minimal 8 digit angka).',
            'file_sk.required' => 'File SK kepengurusan LWP PCNU (PDF) wajib diunggah.',
            'file_sk.file' => 'Upload SK harus berupa file yang valid.',
            'file_sk.mimes' => 'File SK harus berformat PDF (.pdf).',
            'file_sk.mimetypes' => 'File SK harus bertipe dokumen PDF yang valid.',
            'file_sk.max' => 'Ukuran file SK maksimal 10 MB.',
        ], [
            'pcnu_id' => 'LWP PCNU',
            'nama_ketua' => 'Nama Ketua',
            'nama_sekretaris' => 'Nama Sekretaris',
            'hp_ketua' => 'No. HP Ketua',
            'hp_sekretaris' => 'No. HP Sekretaris',
            'file_sk' => 'SK Kepengurusan LWP PCNU',
        ]);

        // Verify PCNU exists in East Java master list (mc_pcnu)
        $pcnu = Pcnu::jawaTimur()->where('ID_PCNU', $validated['pcnu_id'])->first();
        if (!$pcnu) {
            throw ValidationException::withMessages([
                'pcnu_id' => ['Pilihan LWP PCNU se-Jawa Timur tidak ditemukan atau tidak valid.'],
            ]);
        }

        $file = $request->file('file_sk');
        $originalName = $file->getClientOriginalName();
        $slugPcnu = Str::slug($pcnu->NAMA_PCNU, '_');
        $storedFilename = 'sk_' . $slugPcnu . '_' . date('YmdHis') . '_' . Str::lower(Str::random(6)) . '.pdf';
        $storedPath = $file->storeAs('sk-pengurus-lwp', $storedFilename, 'public');

        $pengurus = LwpPengurus::create([
            'pcnu_id' => $pcnu->ID_PCNU,
            'kode_pcnu' => $pcnu->KODE_PCNU,
            'nama_pcnu' => $pcnu->NAMA_PCNU,
            'nama_ketua' => trim($validated['nama_ketua']),
            'nama_sekretaris' => trim($validated['nama_sekretaris']),
            'hp_ketua' => trim($validated['hp_ketua']),
            'hp_sekretaris' => trim($validated['hp_sekretaris']),
            'file_sk_path' => $storedPath,
            'file_sk_original_name' => $originalName,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data pengurus ' . $pengurus->nama_lwp_pcnu . ' berhasil disimpan.',
                'data' => [
                    'id' => $pengurus->id,
                    'nama_lwp_pcnu' => $pengurus->nama_lwp_pcnu,
                    'kode_pcnu' => $pengurus->kode_pcnu,
                    'nama_ketua' => $pengurus->nama_ketua,
                    'hp_ketua' => $pengurus->hp_ketua,
                    'nama_sekretaris' => $pengurus->nama_sekretaris,
                    'hp_sekretaris' => $pengurus->hp_sekretaris,
                    'file_sk_original_name' => $pengurus->file_sk_original_name,
                    'created_at' => $pengurus->created_at?->format('d M Y H:i') . ' WIB',
                ],
            ], 201);
        }

        return back()->with('success', 'Data pengurus ' . $pengurus->nama_lwp_pcnu . ' berhasil disimpan.');
    }
}
