<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Ppdb;
use App\Models\Berita;
use App\Models\Galeri;

class DashboardController extends Controller
{
    public function index()
    {
        $total_ppdb = Ppdb::count();
        $diterima = Ppdb::where('status', 'diterima')->count();
        $ditolak = Ppdb::where('status', 'ditolak')->count();
        $pending = Ppdb::where('status', 'pending')->count();
        
        $total_berita = Berita::count();
        $total_galeri = Galeri::count();
        
        $recent_ppdb = Ppdb::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard.index', compact(
            'total_ppdb', 'diterima', 'ditolak', 'pending', 
            'total_berita', 'total_galeri', 'recent_ppdb'
        ));
    }
}
