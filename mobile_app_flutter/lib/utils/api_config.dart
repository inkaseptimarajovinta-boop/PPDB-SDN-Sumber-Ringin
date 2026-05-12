class ApiConfig {
  // ============================================================
  // GANTI BASE URL sesuai environment Anda:
  //
  // Lokal XAMPP (emulator Android):
  //   static const String baseUrl = 'http://10.0.2.2/ppdb/public/api';
  //
  // Lokal XAMPP (perangkat fisik, ganti IP):
  //   static const String baseUrl = 'http://192.168.1.100/ppdb/public/api';
  //
  // Hosting/Production:
  //   static const String baseUrl = 'https://yourdomain.com/api';
  // ============================================================

  static const String baseUrl = 'http://10.0.2.2/ppdb/public/api';
  static const String storageUrl = 'http://10.0.2.2/ppdb/public/storage';

  static const Duration timeoutDuration = Duration(seconds: 30);

  // Endpoints
  static const String login = '/login';
  static const String register = '/register';
  static const String logout = '/logout';
  static const String profile = '/profile';
  static const String changePassword = '/profile/password';

  static const String home = '/home';
  static const String profilSekolah = '/profil-sekolah';

  static const String berita = '/berita';
  static const String kategoriBerita = '/kategori-berita';

  static const String galeri = '/galeri';

  static const String pengumuman = '/pengumuman';

  static const String guru = '/guru';
  static const String faq = '/faq';

  static const String ppdbSubmit = '/ppdb';
  static const String ppdbCekStatus = '/ppdb/cek-status';
  static const String ppdbMy = '/ppdb/my';
}
