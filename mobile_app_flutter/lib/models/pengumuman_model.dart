class PengumumanModel {
  final int id;
  final String judul;
  final String isi;
  final String? file;
  final String tanggal;

  PengumumanModel({
    required this.id,
    required this.judul,
    required this.isi,
    this.file,
    required this.tanggal,
  });

  factory PengumumanModel.fromJson(Map<String, dynamic> json) => PengumumanModel(
        id: json['id'] ?? 0,
        judul: json['judul'] ?? '',
        isi: json['isi'] ?? '',
        file: json['file'],
        tanggal: json['tanggal'] ?? '',
      );
}
