class GuruModel {
  final int id;
  final String? nip;
  final String nama;
  final String jabatan;
  final String? foto;

  GuruModel({
    required this.id,
    this.nip,
    required this.nama,
    required this.jabatan,
    this.foto,
  });

  factory GuruModel.fromJson(Map<String, dynamic> json) => GuruModel(
        id: json['id'] ?? 0,
        nip: json['nip'],
        nama: json['nama'] ?? '',
        jabatan: json['jabatan'] ?? '',
        foto: json['foto'],
      );
}

class KategoriBeritaModel {
  final int id;
  final String nama;
  final int totalBerita;

  KategoriBeritaModel({
    required this.id,
    required this.nama,
    required this.totalBerita,
  });

  factory KategoriBeritaModel.fromJson(Map<String, dynamic> json) => KategoriBeritaModel(
        id: json['id'] ?? 0,
        nama: json['nama'] ?? '',
        totalBerita: json['total_berita'] ?? 0,
      );
}

class FaqModel {
  final int id;
  final String pertanyaan;
  final String jawaban;

  FaqModel({required this.id, required this.pertanyaan, required this.jawaban});

  factory FaqModel.fromJson(Map<String, dynamic> json) => FaqModel(
        id: json['id'] ?? 0,
        pertanyaan: json['pertanyaan'] ?? '',
        jawaban: json['jawaban'] ?? '',
      );
}
