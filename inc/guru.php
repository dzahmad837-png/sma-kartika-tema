<?php
if (!defined('ABSPATH')) exit;

/* Data guru & tenaga kependidikan. Untuk menambah/mengubah, edit daftar di bawah ini.
   'jab'  = kategori filter: Guru | Tendik (Tenaga Kependidikan)
   'peran'= jabatan/mapel yang tampil di kartu
   'foto' = nama berkas di assets/foto/guru/ (tanpa .jpg) */
function kartika_guru_default() {
  $F = ''; // foto diambil dari Media (uploads/2026/10) bila ada, jika tidak dari assets/foto/guru
  return [
    'kepsek' => ['nama' => 'Iwan Abdillah', 'jab' => 'Kepala Sekolah', 'foto' => kartika_foto_guru('pak-iwaan.jpg'), 'kutipan' => 'Ketika masalah melilitmu, hadapi dengan tenang dan yakinlah pasti ada jalan untuk menyelesaikan. Jangan selalu berharap hidup tanpa masalah, tapi berdoalah agar engkau diberikan kekuatan untuk bisa menyelesaikan masalahmu.'],
    'daftar' => [
      ['nama' => 'Aria Ika Susanti', 'jab' => 'Guru', 'peran' => 'Guru Seni Budaya', 'foto' => kartika_foto_guru('ARIA-IKAa.jpg'), 'kutipan' => 'Ilmu seperti tinggi rendahnya alunan nada yang dapat mengubah dunia', 'bio' => 'Aria Ika Susanti, yang akrab disapa Bu Ika, lahir pada 15 Januari 1978 di Jember, Jawa Timur. Beliau menempuh pendidikan dasar di SDN Baratan 01 (1984–1990), SMPN 1 Jember (1990–1993), dan SMAN 1 Jember (1993–1996). Gelar sarjana diraih dari Universitas Negeri Jember pada 2004, dilanjutkan magister di Universitas Adibuana yang selesai pada 2008.

Setelah lulus, beliau mengajar di SMA Kartika IV-2 Jember sebagai guru Seni Budaya dan pengampu Prakarya dan Kewirausahaan (PKWU).

Bagi beliau, mengajar Seni Budaya adalah cara melestarikan kesenian dan kebudayaan Indonesia bersama generasi muda, sekaligus membagikan ilmu agar bermanfaat bagi seluruh anak didiknya.'],
      ['nama' => 'Sri Wahyuni Ari Murti, S.Pd.', 'jab' => 'Guru', 'peran' => 'Guru Bahasa Indonesia', 'foto' => kartika_foto_guru('SRI-WAHYUNI.jpg'), 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Vita Dwi Kusmayanti, S.Pd.', 'jab' => 'Guru', 'peran' => 'Guru Bahasa Inggris', 'foto' => kartika_foto_guru('vita-dwi.jpg'), 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Dra. Ninik Wuryani', 'jab' => 'Guru', 'peran' => 'Guru Ekonomi', 'foto' => kartika_foto_guru('NINIK-WURYANI.jpg'), 'kutipan' => 'Jujur, kreatif, sopan santun adalah hal penting untuk bekal kita nantinya', 'bio' => ''],
      ['nama' => 'Amir Rohli, S.Pd', 'jab' => 'Guru', 'peran' => 'Guru Fisika', 'foto' => kartika_foto_guru('AMIR-ROHhLI.jpg'), 'kutipan' => 'Jika hari ini kamu gagal, percayalah suatu saat nanti kamu akan sukses. Sampai saat itu tiba tetaplah berusaha dan berdoa', 'bio' => ''],
      ['nama' => 'Sapta Okky Nugroho, S.Pd', 'jab' => 'Guru', 'peran' => 'Guru BK', 'foto' => kartika_foto_guru('SAPTA.jpg'), 'kutipan' => 'Jangan pernah berhenti belajar karena hidup tidak pernah berhenti memberikan pengajaran.', 'bio' => ''],
      ['nama' => 'Dolok Umar Efendi', 'jab' => 'Guru', 'peran' => 'Guru Pendidikan Pancasila', 'foto' => kartika_foto_guru('DOLOK-UMAR.png'), 'kutipan' => 'Sebaik-baik manusia adalah yang paling bermanfaat untuk orang lain (Al-Hadits)', 'bio' => ''],
      ['nama' => 'Ratna', 'jab' => 'Guru', 'peran' => 'Guru Biologi', 'foto' => kartika_foto_guru('Bu-Ratnaa.jpg'), 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Unun', 'jab' => 'Guru', 'peran' => 'Guru Matematika', 'foto' => kartika_foto_guru('Bu-Unun.jpg'), 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Sahna', 'jab' => 'Guru', 'peran' => 'Guru Kimia', 'foto' => kartika_foto_guru('sahna.jpg'), 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Nabila', 'jab' => 'Guru', 'peran' => 'Guru Pendidikan Agama dan Budi Pekerti', 'foto' => kartika_foto_guru('NABILA.jpeg'), 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Rima Maulia', 'jab' => 'Guru', 'peran' => 'Guru PKWU', 'foto' => kartika_foto_guru('RIMAa-MAULIA.jpeg'), 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Wahyu Miftahul', 'jab' => 'Guru', 'peran' => 'Guru PJOK', 'foto' => kartika_foto_guru('wahyuu-miftahul.jpg'), 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Yasin', 'jab' => 'Tendik', 'peran' => 'Tata Usaha (TU)', 'foto' => kartika_foto_guru('pak-yasin.png'), 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Ahmad Jihad Dzulfikar, S.Kom.', 'jab' => 'Tendik', 'peran' => 'Operator Sekolah', 'foto' => kartika_foto_guru('JIHADa-KW.jpg'), 'kutipan' => 'Bijaksana merupakan sikap yang sangat ideal untuk diimplementasikan di seluruh aspek kehidupan', 'bio' => ''],
      ['nama' => 'Moch. Romiyono', 'jab' => 'Tendik', 'peran' => 'Karyawan', 'foto' => kartika_foto_guru('romiyonoa.png'), 'kutipan' => 'Ingatlah, hanya dengan mengingat Allah hati menjadi tenteram', 'bio' => ''],
    ],
  ];
}

/* alamat foto: utamakan berkas di Media (uploads/2026/10), cadangan salinan di tema */
function kartika_foto_guru(string $f): string {
  $u = wp_get_upload_dir();
  if (file_exists($u['basedir'] . '/2026/10/' . $f)) return $u['baseurl'] . '/2026/10/' . $f;
  return get_template_directory_uri() . '/assets/foto/guru/' . $f;
}
