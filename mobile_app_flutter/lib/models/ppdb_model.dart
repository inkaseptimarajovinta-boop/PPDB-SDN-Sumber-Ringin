class PpdbModel {
  final int id;
  final String noPendaftaran;
  final String namaLengkap;
  final String? nisn;
  final String tempatLahir;
  final String tanggalLahir;
  final String jenisKelamin;
  final String agama;
  final String alamat;
  final String namaAyah;
  final String pekerjaanAyah;
  final String namaIbu;
  final String pekerjaanIbu;
  final String noTelp;
  final String? pasFoto;
  final String? kk;
  final String? aktaKelahiran;
  final String status;
  final String statusLabel;
  final String statusColor;
  final String tanggalDaftar;

  PpdbModel({
    required this.id,
    required this.noPendaftaran,
    required this.namaLengkap,
    this.nisn,
    required this.tempatLahir,
    required this.tanggalLahir,
    required this.jenisKelamin,
    required this.agama,
    required this.alamat,
    required this.namaAyah,
    required this.pekerjaanAyah,
    required this.namaIbu,
    required this.pekerjaanIbu,
    required this.noTelp,
    this.pasFoto,
    this.kk,
    this.aktaKelahiran,
    required this.status,
    required this.statusLabel,
    required this.statusColor,
    required this.tanggalDaftar,
  });

  factory PpdbModel.fromJson(Map<String, dynamic> json) => PpdbModel(
        id: json['id'] ?? 0,
        noPendaftaran: json['no_pendaftaran'] ?? '',
        namaLengkap: json['nama_lengkap'] ?? '',
        nisn: json['nisn'],
        tempatLahir: json['tempat_lahir'] ?? '',
        tanggalLahir: json['tanggal_lahir'] ?? '',
        jenisKelamin: json['jenis_kelamin'] ?? '',
        agama: json['agama'] ?? '',
        alamat: json['alamat'] ?? '',
        namaAyah: json['nama_ayah'] ?? '',
        pekerjaanAyah: json['pekerjaan_ayah'] ?? '',
        namaIbu: json['nama_ibu'] ?? '',
        pekerjaanIbu: json['pekerjaan_ibu'] ?? '',
        noTelp: json['no_telp'] ?? '',
        pasFoto: json['pas_foto'],
        kk: json['kk'],
        aktaKelahiran: json['akta_kelahiran'],
        status: json['status'] ?? 'pending',
        statusLabel: json['status_label'] ?? 'Menunggu Verifikasi',
        statusColor: json['status_color'] ?? 'orange',
        tanggalDaftar: json['tanggal_daftar'] ?? '',
      );
}
