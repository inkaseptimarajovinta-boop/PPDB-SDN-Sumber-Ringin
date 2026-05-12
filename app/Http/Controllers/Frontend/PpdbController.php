<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ppdb;
use Illuminate\Support\Str;

class PpdbController extends Controller
{
    public function create()
    {
        return view('frontend.ppdb.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:20',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'pas_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kk' => 'nullable|mimes:pdf,jpeg,png,jpg|max:2048',
            'akta_kelahiran' => 'nullable|mimes:pdf,jpeg,png,jpg|max:2048',
        ]);

        // Generate No Pendaftaran (Format: PPDB-YEAR-RANDOM)
        $validatedData['no_pendaftaran'] = 'PPDB-' . date('Y') . '-' . strtoupper(Str::random(6));

        // Handle File Uploads
        if ($request->hasFile('pas_foto')) {
            $validatedData['pas_foto'] = $request->file('pas_foto')->store('ppdb/foto', 'public');
        }
        if ($request->hasFile('kk')) {
            $validatedData['kk'] = $request->file('kk')->store('ppdb/kk', 'public');
        }
        if ($request->hasFile('akta_kelahiran')) {
            $validatedData['akta_kelahiran'] = $request->file('akta_kelahiran')->store('ppdb/akta', 'public');
        }

        $validatedData['status'] = 'pending';

        $ppdb = Ppdb::create($validatedData);

        return redirect()->route('ppdb.success', $ppdb->no_pendaftaran)->with('success', 'Pendaftaran berhasil dikirim!');
    }

    public function success($no_pendaftaran)
    {
        $ppdb = Ppdb::where('no_pendaftaran', $no_pendaftaran)->firstOrFail();
        return view('frontend.ppdb.success', compact('ppdb'));
    }
}
