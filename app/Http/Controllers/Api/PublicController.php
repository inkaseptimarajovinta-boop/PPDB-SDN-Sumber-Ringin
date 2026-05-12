<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\KategoriBerita;
use App\Models\Pengumuman;
use App\Models\Faq;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // ===================== HOME =====================

    /**
     * Get all homepage data in one request
     */
    public function home()
    {
        $beritas     = Berita::with('kategoriBerita')->latest()->take(4)->get();
        $pengumumans = Pengumuman::latest()->take(5)->get();
        $galeris     = Galeri::latest()->take(6)->get();

        $stats = [
            'total_guru'       => Guru::count(),
            'total_siswa'      => 0, // can be updated with real data
            'tahun_berdiri'    => '1970',
            'akreditasi'       => 'A',
        ];

        return response()->json([
            'success' => true,
            'data'    => [
                'sambutan'     => [
                    'judul'    => 'Selamat Datang di SDN Sumber Ringin',
                    'isi'      => 'SDN Sumber Ringin adalah sekolah dasar negeri yang berkomitmen memberikan pendidikan berkualitas untuk generasi penerus bangsa.',
                    'nama_kepsek' => 'Kepala Sekolah SDN Sumber Ringin',
                ],
                'stats'        => $stats,
                'berita_terbaru' => $beritas->map(fn($b) => $this->formatBerita($b)),
                'pengumuman'   => $pengumumans->map(fn($p) => $this->formatPengumuman($p)),
                'galeri'       => $galeris->map(fn($g) => $this->formatGaleri($g)),
            ],
        ]);
    }

    // ===================== BERITA =====================

    public function beritaIndex(Request $request)
    {
        $query = Berita::with('kategoriBerita')->latest();

        if ($request->has('search') && $request->search !== '') {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kategori_id') && $request->kategori_id !== '') {
            $query->where('kategori_berita_id', $request->kategori_id);
        }

        $beritas = $query->paginate(10);

        return response()->json([
            'success'    => true,
            'data'       => $beritas->map(fn($b) => $this->formatBerita($b)),
            'pagination' => [
                'current_page' => $beritas->currentPage(),
                'last_page'    => $beritas->lastPage(),
                'per_page'     => $beritas->perPage(),
                'total'        => $beritas->total(),
            ],
        ]);
    }

    public function beritaShow($slug)
    {
        $berita = Berita::with('kategoriBerita')->where('slug', $slug)->first();

        if (!$berita) {
            return response()->json(['success' => false, 'message' => 'Berita tidak ditemukan'], 404);
        }

        $berita->increment('views');

        return response()->json([
            'success' => true,
            'data'    => $this->formatBerita($berita, true),
        ]);
    }

    public function kategoriBerita()
    {
        $kategoris = KategoriBerita::withCount('beritas')->get();

        return response()->json([
            'success' => true,
            'data'    => $kategoris->map(fn($k) => [
                'id'          => $k->id,
                'nama'        => $k->nama,
                'total_berita' => $k->beritas_count,
            ]),
        ]);
    }

    // ===================== GALERI =====================

    public function galeriIndex()
    {
        $galeris = Galeri::latest()->get();

        return response()->json([
            'success' => true,
            'data'    => $galeris->map(fn($g) => $this->formatGaleri($g)),
        ]);
    }

    // ===================== PENGUMUMAN =====================

    public function pengumumanIndex()
    {
        $pengumumans = Pengumuman::latest()->get();

        return response()->json([
            'success' => true,
            'data'    => $pengumumans->map(fn($p) => $this->formatPengumuman($p)),
        ]);
    }

    public function pengumumanShow($id)
    {
        $pengumuman = Pengumuman::find($id);

        if (!$pengumuman) {
            return response()->json(['success' => false, 'message' => 'Pengumuman tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $this->formatPengumuman($pengumuman),
        ]);
    }

    // ===================== GURU =====================

    public function guruIndex()
    {
        $gurus = Guru::all();

        return response()->json([
            'success' => true,
            'data'    => $gurus->map(fn($g) => [
                'id'      => $g->id,
                'nip'     => $g->nip,
                'nama'    => $g->nama,
                'jabatan' => $g->jabatan,
                'foto'    => $g->foto ? asset('storage/' . $g->foto) : null,
            ]),
        ]);
    }

    // ===================== FAQ =====================

    public function faqIndex()
    {
        $faqs = Faq::all();

        return response()->json([
            'success' => true,
            'data'    => $faqs->map(fn($f) => [
                'id'       => $f->id,
                'pertanyaan' => $f->pertanyaan,
                'jawaban'  => $f->jawaban,
            ]),
        ]);
    }

    // ===================== PROFIL SEKOLAH =====================

    public function profilSekolah()
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'nama'        => 'SDN Sumber Ringin',
                'npsn'        => '20503001',
                'alamat'      => 'Desa Sumber Ringin, Kecamatan Sumber Ringin',
                'telepon'     => '(0000) 000000',
                'email'       => 'sdn.sumberringin@gmail.com',
                'website'     => 'http://localhost/ppdb',
                'visi'        => 'Terwujudnya peserta didik yang beriman, bertaqwa, berakhlak mulia, cerdas, terampil, mandiri, dan berwawasan lingkungan.',
                'misi'        => [
                    'Meningkatkan keimanan dan ketaqwaan kepada Tuhan Yang Maha Esa',
                    'Menyelenggarakan pembelajaran yang aktif, kreatif, efektif, dan menyenangkan',
                    'Mengembangkan potensi peserta didik secara optimal',
                    'Menjalin kerjasama yang harmonis antara warga sekolah dan masyarakat',
                    'Meningkatkan prestasi akademik dan non-akademik',
                ],
                'sejarah'     => 'SDN Sumber Ringin didirikan pada tahun 1970 sebagai salah satu sekolah dasar yang melayani masyarakat di desa Sumber Ringin dan sekitarnya. Sekolah ini telah menghasilkan ribuan lulusan yang berkontribusi pada pembangunan daerah dan nasional.',
                'akreditasi'  => 'A',
                'tahun_berdiri' => '1970',
                'kepsek'      => [
                    'nama'    => 'Drs. Kepala Sekolah, M.Pd',
                    'nip'     => '196001011980011001',
                    'foto'    => null,
                    'sambutan' => 'Selamat datang di website SDN Sumber Ringin. Kami berkomitmen untuk memberikan pelayanan pendidikan yang terbaik bagi peserta didik.',
                ],
            ],
        ]);
    }

    // ===================== HELPERS =====================

    private function formatBerita($berita, $full = false): array
    {
        $data = [
            'id'       => $berita->id,
            'judul'    => $berita->judul,
            'slug'     => $berita->slug,
            'gambar'   => $berita->gambar ? asset('storage/' . $berita->gambar) : null,
            'kategori' => $berita->kategoriBerita ? $berita->kategoriBerita->nama : null,
            'views'    => $berita->views,
            'tanggal'  => $berita->created_at->format('d M Y'),
        ];

        if ($full) {
            $data['konten'] = $berita->konten;
        } else {
            $data['ringkasan'] = \Illuminate\Support\Str::limit(strip_tags($berita->konten), 150);
        }

        return $data;
    }

    private function formatGaleri($galeri): array
    {
        return [
            'id'        => $galeri->id,
            'judul'     => $galeri->judul,
            'gambar'    => $galeri->gambar ? asset('storage/' . $galeri->gambar) : null,
            'deskripsi' => $galeri->deskripsi,
            'tanggal'   => $galeri->created_at->format('d M Y'),
        ];
    }

    private function formatPengumuman($pengumuman): array
    {
        return [
            'id'      => $pengumuman->id,
            'judul'   => $pengumuman->judul,
            'isi'     => $pengumuman->isi,
            'file'    => $pengumuman->file ? asset('storage/' . $pengumuman->file) : null,
            'tanggal' => $pengumuman->created_at->format('d M Y'),
        ];
    }
}
