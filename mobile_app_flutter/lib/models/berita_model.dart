class BeritaModel {
  final int id;
  final String judul;
  final String slug;
  final String? gambar;
  final String? kategori;
  final int views;
  final String tanggal;
  final String? ringkasan;
  final String? konten;

  BeritaModel({
    required this.id,
    required this.judul,
    required this.slug,
    this.gambar,
    this.kategori,
    required this.views,
    required this.tanggal,
    this.ringkasan,
    this.konten,
  });

  factory BeritaModel.fromJson(Map<String, dynamic> json) => BeritaModel(
        id: json['id'] ?? 0,
        judul: json['judul'] ?? '',
        slug: json['slug'] ?? '',
        gambar: json['gambar'],
        kategori: json['kategori'],
        views: json['views'] ?? 0,
        tanggal: json['tanggal'] ?? '',
        ringkasan: json['ringkasan'],
        konten: json['konten'],
      );
}
