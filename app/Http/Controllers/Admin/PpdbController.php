<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ppdb;

class PpdbController extends Controller
{
    public function index()
    {
        $ppdbs = Ppdb::latest()->get();
        return view('admin.ppdb.index', compact('ppdbs'));
    }

    public function show($id)
    {
        $ppdb = Ppdb::findOrFail($id);
        return view('admin.ppdb.show', compact('ppdb'));
    }

    public function verifikasi(Request $request, $id)
    {
        $ppdb = Ppdb::findOrFail($id);
        $request->validate([
            'status' => 'required|in:pending,diterima,ditolak'
        ]);
        
        $ppdb->update([
            'status' => $request->status
        ]);
        
        $statusText = $request->status == 'diterima' ? 'Diterima' : ($request->status == 'ditolak' ? 'Ditolak' : 'Pending');
        return redirect()->back()->with('success', 'Status pendaftar berhasil diubah menjadi ' . $statusText . '.');
    }

    public function destroy($id)
    {
        $ppdb = Ppdb::findOrFail($id);
        $ppdb->delete();
        
        return redirect()->route('admin.ppdb.index')->with('success', 'Data Pendaftar berhasil dihapus.');
    }
}
