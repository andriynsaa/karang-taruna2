<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function index()
    {
        return view('public.registration.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => [
                'required',
                'string',
                'max:255',
            ],
            'tempat_lahir' => [
                'required',
                'string',
                'max:100',
            ],
            'tanggal_lahir' => [
                'required',
                'date',
                'before:today',
            ],
            'jenis_kelamin' => [
                'required',
                Rule::in(['laki_laki', 'perempuan']),
            ],
            'alamat' => [
                'required',
                'string',
                'max:2000',
            ],
            'nomor_whatsapp' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'jenis_kelamin.required' => 'Silakan pilih jenis kelamin.',
            'jenis_kelamin.in' => 'Pilihan jenis kelamin tidak valid.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
        ]);

        Registration::create([
            ...$validated,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('public.registration.index')
            ->with('success', 'Pendaftaran berhasil dikirim. Silakan menunggu proses verifikasi dari pengurus.');
    }
    public function history(Request $request)
    {
        $validated = $request->validate([
            'nomor_whatsapp' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],
        ], [
            'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
        ]);

        $nomor = preg_replace('/\D+/', '', $validated['nomor_whatsapp']);

        $pendaftaran = Registration::query()
            ->whereRaw(
                "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(nomor_whatsapp, ' ', ''), '-', ''), '+', ''), '(', ''), ')', '') = ?",
                [$nomor]
            )
            ->latest()
            ->get()
            ->map(fn($item) => [
                'nama' => $item->nama_lengkap,
                'status' => $item->status,
                'alasan' => $item->status === 'ditolak'
                    ? ($item->catatan_admin ?: 'Tidak ada alasan yang dicantumkan.')
                    : null,
                'tanggal' => $item->created_at->format('d M Y'),
            ])
            ->values();

        return response()->json([
            'success' => true,
            'data' => $pendaftaran,
        ]);
    }
}
