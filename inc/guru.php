<?php
if (!defined('ABSPATH')) exit;

/* Data guru & tenaga kependidikan. Untuk menambah/mengubah, edit daftar di bawah ini.
   'jab' = Guru | Tendik | Karyawan. 'foto' = alamat gambar (boleh dari Media WordPress). */
function kartika_guru() {
  $U = 'https://smakartikajember.my.id/wp-content/uploads/';
  return [
    'kepsek' => ['nama' => 'Pelda Iwan Abdillah', 'jab' => 'Kepala Sekolah', 'foto' => 'https://smakartikajember.my.id/wp-content/uploads/2023/07/p.-Iwan.jpeg', 'kutipan' => 'Ketika masalah melilitmu, hadapi dengan tenang dan yakinlah pasti ada jalan untuk menyelesaikan. Jangan selalu berharap hidup tanpa masalah, tapi berdoalah agar engkau diberikan kekuatan untuk bisa menyelesaikan masalahmu.'],
    'daftar' => [
      ['nama' => 'Aria Ika Susanti', 'jab' => 'Guru', 'foto' => $U . '2023/07/Aria-Ika-Susanti.jpeg', 'kutipan' => 'Ilmu seperti tinggi rendahnya alunan nada yang dapat mengubah dunia', 'bio' => 'Aria Ika Susanti, yang akrab disapa Bu Ika, lahir pada 15 Januari 1978 di Jember, Jawa Timur. Beliau menempuh pendidikan dasar di SDN Baratan 01 (1984–1990), SMPN 1 Jember (1990–1993), dan SMAN 1 Jember (1993–1996). Gelar sarjana diraih dari Universitas Negeri Jember pada 2004, dilanjutkan magister di Universitas Adibuana yang selesai pada 2008.

Setelah lulus, beliau mengajar di SMA Kartika IV-2 Jember sebagai guru Seni Budaya dan pengampu Prakarya dan Kewirausahaan (PKWU).

Bagi beliau, mengajar Seni Budaya adalah cara melestarikan kesenian dan kebudayaan Indonesia bersama generasi muda, sekaligus membagikan ilmu agar bermanfaat bagi seluruh anak didiknya.'],
      ['nama' => 'Vita Dwi Kusmayanti, S.Pd.', 'jab' => 'Guru', 'foto' => $U . '2024/06/bu-yuni.jpeg', 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Sri Wahyuni Ari Murti, S.Pd.', 'jab' => 'Guru', 'foto' => $U . '2024/06/bu-vita.jpeg', 'kutipan' => '', 'bio' => ''],
      ['nama' => 'Karlina S.Si', 'jab' => 'Guru', 'foto' => $U . '2023/07/Karlina-S.Si_.jpeg', 'kutipan' => 'Hidup ini bukan mencari siapa yang terbaik melainkan siapa yang mau berbuat baik', 'bio' => ''],
      ['nama' => 'Dra. Ninik Wuryani', 'jab' => 'Guru', 'foto' => $U . '2023/07/bu-ninik-1.jpg', 'kutipan' => 'Jujur, kreatif, sopan santun adalah hal penting untuk bekal kita nantinya', 'bio' => ''],
      ['nama' => 'Amir Rohli, S.Pd', 'jab' => 'Guru', 'foto' => $U . '2023/07/Amir-Rohli-S.Pd_.jpeg', 'kutipan' => 'Jika hari ini kamu gagal, percayalah suatu saat nanti kamu akan sukses. Sampai saat itu tiba tetaplah berusaha dan berdoa', 'bio' => ''],
      ['nama' => 'Sapta Okky Nugroho, S.Pd', 'jab' => 'Guru', 'foto' => $U . '2024/11/WhatsApp-Image-2024-11-02-at-09.23.21.jpeg', 'kutipan' => 'Jangan pernah berhenti belajar karena hidup tidak pernah berhenti memberikan pengajaran.', 'bio' => ''],
      ['nama' => 'Dolok Umar Efendi', 'jab' => 'Guru', 'foto' => $U . '2023/07/p.-dolok.jpeg', 'kutipan' => 'Sebaik-baik manusia adalah yang paling bermanfaat untuk orang lain (Al-Hadits)', 'bio' => ''],
      ['nama' => 'Ahmad Jihad Dzulfikar, S.Kom.', 'jab' => 'Tendik', 'foto' => $U . '2023/08/jihad.jpg', 'kutipan' => 'Bijaksana merupakan sikap yang sangat ideal untuk diimplementasikan di seluruh aspek kehidupan', 'bio' => ''],
      ['nama' => 'Ratna Ditya Kresna', 'jab' => 'Tendik', 'foto' => $U . '2023/07/RATNA-DITYA-KRESNA.jpeg', 'kutipan' => 'Tut Wuri Handayani', 'bio' => ''],
      ['nama' => 'Moch. Romiyono', 'jab' => 'Karyawan', 'foto' => $U . '2023/07/Moch.Romiyono.jpeg', 'kutipan' => 'Ingatlah, hanya dengan mengingat Allah hati menjadi tenteram', 'bio' => ''],
    ],
  ];
}
