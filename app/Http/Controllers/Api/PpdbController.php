<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ppdb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PpdbController extends Controller
{
    /**
     * Submit pendaftaran PPDB baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap'    => 'required|string|max:255',
            'nisn'            => 'nullable|string|max:20',
            'tempat_lahir'    => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date',
            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'agama'           => 'required|string|max:50',
            'alamat'          => 'required|string',
            'nama_ayah'       => 'required|string|max:255',
            'pekerjaan_ayah'  => 'required|string|max:100',
            'nama_ibu'        => 'required|string|max:255',
            'pekerjaan_ibu'   => 'required|string|max:100',
            'no_telp'         => 'required|string|max:20',
            'pas_foto'        => 'nullable|image|max:2048',
            'kk'              => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'akta_kelahiran'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Generate nomor pendaftaran otomatis
        $noPendaftaran = 'PPDB-' . date('Y') . '-' . str_pad(Ppdb::whereYear('created_at', date('Y'))->count() + 1, 4, '0', STR_PAD_LEFT);

        // Handle file uploads
        $pasFoto       = null;
        $kk            = null;
        $aktaKelahiran = null;

        if ($request->hasFile('pas_foto')) {
            $pasFoto = $request->file('pas_foto')->store('ppdb/foto', 'public');
        }
        if ($request->hasFile('kk')) {
            $kk = $request->file('kk')->store('ppdb/kk', 'public');
        }
        if ($request->hasFile('akta_kelahiran')) {
            $aktaKelahiran = $request->file('akta_kelahiran')->store('ppdb/akta', 'public');
        }

        $ppdb = Ppdb::create([
            'no_pendaftaran'  => $noPendaftaran,
            'nama_lengkap'    => $request->nama_lengkap,
            'nisn'            => $request->nisn,
            'tempat_lahir'    => $request->tempat_lahir,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'agama'           => $request->agama,
            'alamat'          => $request->alamat,
            'nama_ayah'       => $request->nama_ayah,
            'pekerjaan_ayah'  => $request->pekerjaan_ayah,
            'nama_ibu'        => $request->nama_ibu,
            'pekerjaan_ibu'   => $request->pekerjaan_ibu,
            'no_telp'         => $request->no_telp,
            'pas_foto'        => $pasFoto,
            'kk'              => $kk,
            'akta_kelahiran'  => $aktaKelahiran,
            'status'          => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran PPDB berhasil dikirim!',
            'data'    => $this->formatPpdb($ppdb),
        ], 201);
    }

    /**
     * Cek status pendaftaran berdasarkan nomor pendaftaran
     */
    public function cekStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_pendaftaran' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor pendaftaran wajib diisi',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $ppdb = Ppdb::where('no_pendaftaran', $request->no_pendaftaran)->first();

        if (!$ppdb) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor pendaftaran tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $this->formatPpdb($ppdb),
        ]);
    }

    /**
     * Get data PPDB milik user yang login
     */
    public function myPpdb(Request $request)
    {
        // Cari berdasarkan no_telp yang sesuai jika user tidak punya relasi ppdb
        $ppdb = Ppdb::where('no_telp', $request->user()->phone ?? '')
                    ->orWhere('no_pendaftaran', $request->query('no_pendaftaran'))
                    ->latest()
                    ->first();

        if (!$ppdb) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada pendaftaran',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $this->formatPpdb($ppdb),
        ]);
    }

    // ===================== HELPERS =====================

    private function formatPpdb(Ppdb $ppdb): array
    {
        $statusLabel = [
            'pending'  => 'Menunggu Verifikasi',
            'diterima' => 'Diterima',
            'ditolak'  => 'Ditolak',
        ];

        $statusColor = [
            'pending'  => 'orange',
            'diterima' => 'green',
            'ditolak'  => 'red',
        ];

        return [
            'id'             => $ppdb->id,
            'no_pendaftaran' => $ppdb->no_pendaftaran,
            'nama_lengkap'   => $ppdb->nama_lengkap,
            'nisn'           => $ppdb->nisn,
            'tempat_lahir'   => $ppdb->tempat_lahir,
            'tanggal_lahir'  => $ppdb->tanggal_lahir,
            'jenis_kelamin'  => $ppdb->jenis_kelamin,
            'agama'          => $ppdb->agama,
            'alamat'         => $ppdb->alamat,
            'nama_ayah'      => $ppdb->nama_ayah,
            'pekerjaan_ayah' => $ppdb->pekerjaan_ayah,
            'nama_ibu'       => $ppdb->nama_ibu,
            'pekerjaan_ibu'  => $ppdb->pekerjaan_ibu,
            'no_telp'        => $ppdb->no_telp,
            'pas_foto'       => $ppdb->pas_foto ? asset('storage/' . $ppdb->pas_foto) : null,
            'kk'             => $ppdb->kk ? asset('storage/' . $ppdb->kk) : null,
            'akta_kelahiran' => $ppdb->akta_kelahiran ? asset('storage/' . $ppdb->akta_kelahiran) : null,
            'status'         => $ppdb->status,
            'status_label'   => $statusLabel[$ppdb->status] ?? $ppdb->status,
            'status_color'   => $statusColor[$ppdb->status] ?? 'grey',
            'tanggal_daftar' => $ppdb->created_at->format('d M Y, H:i'),
        ];
    }
}
