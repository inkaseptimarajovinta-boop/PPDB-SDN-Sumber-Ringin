class GaleriModel {
  final int id;
  final String judul;
  final String? gambar;
  final String? deskripsi;
  final String tanggal;

  GaleriModel({
    required this.id,
    required this.judul,
    this.gambar,
    this.deskripsi,
    required this.tanggal,
  });

  factory GaleriModel.fromJson(Map<String, dynamic> json) => GaleriModel(
        id: json['id'] ?? 0,
        judul: json['judul'] ?? '',
        gambar: json['gambar'],
        deskripsi: json['deskripsi'],
        tanggal: json['tanggal'] ?? '',
      );
}
