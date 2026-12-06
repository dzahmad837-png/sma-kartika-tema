/* ============================================================
   KONTEN WEBSITE — satu-satunya file yang perlu diubah isinya.
   Cara termudah: buka kelola.html, ubah, lalu klik "Unduh konten.js"
   dan timpa file ini. Semua angka & teks di bawah masih CONTOH.
   ============================================================ */
window.KONTEN = {
  sekolah: {
    nama: "SMA KARTIKA IV-2 JEMBER",
    yayasan: "Yayasan Kartika Jaya",
    alamat: "Jl. KH. Wahid Hasyim 14, Kepatihan, Jember",
    telepon: "",                       // contoh: "0331-000000"
    email: "",                         // contoh: "info@smakartikajember.my.id"
    whatsapp: "",                      // format 628xxxxxxxxxx (tanpa + dan spasi)
    peta: "SMA KARTIKA IV-2 JEMBER, Jl. KH. Wahid Hasyim 14 Kepatihan Jember"
  },
  sosial: {
    tiktok:    "https://www.tiktok.com/@smakartikajember",
    youtube:   "https://www.youtube.com/@smakartikajember",
    instagram: "https://www.instagram.com/smakartika42jember",
    facebook:  "https://www.facebook.com/smakartikajember",
    web:       "https://smakartikajember.my.id"
  },
  hero: {
    judul: "SMA KARTIKA IV-2 JEMBER",
    foto:  "assets/foto/hero-sekolah.jpg",   // foto latar beranda
    teks:  "Mewujudkan generasi Kartika yang berbudi luhur, disiplin, cinta tanah air, cerdas, dan terampil.",
    tombol: "Daftar SPMB"
  },
  angka: [
    { label: "Siswa aktif",     nilai: 450, akhiran: "" },
    { label: "Guru & staf",     nilai: 38,  akhiran: "" },
    { label: "Ekstrakurikuler", nilai: 12,  akhiran: "" },
    { label: "Alumni",          nilai: 2500, akhiran: "+" }
  ],
  mengapa: {
    pra: "Mengapa",
    sub: "Karakter kuat, prestasi nyata, dan jalan menuju cita-cita. Inilah yang membuat kami berbeda."
  },
  // nk: "ya" menampilkan daftar 5 Nilai Kartika di kartu. "ikon": shield, star, bolt, users, pen. "link": tujuan klik (#bagian).
  keunggulan: [
    { ikon: "star",   judul: "Tunas Kartika",                 teks: "Pembinaan khusus bagi siswa yang bercita-cita menjadi prajurit TNI AD.", link: "#unggulan", label: "Lihat program" },
    { ikon: "shield", judul: "Program 5 Nilai Kartika (5NK)",             teks: "Program Yayasan Kartika Jaya untuk membentuk generasi Kartika yang utuh.",       nk: "ya", link: "#nilai",    label: "Kenali nilai kami" },
    { ikon: "users",  judul: "Naungan Yayasan Kartika Jaya",  teks: "Dibina yayasan dengan nilai disiplin dan kebangsaan.",                  link: "#profil",   label: "Profil sekolah" },
    { ikon: "bolt",   judul: "Ekstrakurikuler Beragam",       teks: "Wadah bakat dan minat siswa di luar jam pelajaran.",                    link: "#ekskul",   label: "Lihat ekskul" },
    { ikon: "pen",    judul: "SPMB Mudah",                    teks: "Daftar online, panitia kami mendampingi setiap langkah.",               link: "#spmb",     label: "Daftar sekarang" }
  ],
  nilai: {
    teks: "",   // kalimat pengantar di bawah banner (kosong = tidak ditampilkan)
    item: [
      { judul: "Berbudi Luhur",   teks: "Berakhlak mulia, santun, dan menjunjung etika.",        gambar: "assets/png/nilai-berbudi-luhur.png" },
      { judul: "Disiplin",        teks: "Tepat waktu, tertib, dan bertanggung jawab.",            gambar: "assets/png/nilai-disiplin.png" },
      { judul: "Cinta Tanah Air", teks: "Bangga berbangsa dan siap mengabdi untuk negeri.",       gambar: "assets/png/nilai-cinta-tanah-air.png" },
      { judul: "Cerdas",          teks: "Haus ilmu, berpikir kritis, dan berprestasi.",           gambar: "assets/png/nilai-cerdas.png" },
      { judul: "Terampil",        teks: "Cakap berkarya dan siap menghadapi dunia nyata.",        gambar: "assets/png/nilai-terampil.png" }
    ]
  },
  unggulan: {
    judul: "Program Unggulan",
    teks:  "Pembinaan khusus yang membentuk generasi tangguh dan berkarakter."
  },
  tunas: {
    judul: "Tunas Kartika",
    teks:  "Wadah pembinaan bagi siswa yang ingin mengabdi sebagai prajurit TNI AD.",
    poin:  ["Kedisiplinan & baris-berbaris", "Kebugaran jasmani", "Wawasan kebangsaan", "Mental dan kepemimpinan"],
    foto:  ""                           // contoh: "assets/foto/tunas-kartika.jpg"
  },
  grafik: {
    siswa:    { judul: "Jumlah siswa per tahun",    label: ["2021","2022","2023","2024","2025"], nilai: [380, 405, 420, 440, 450] },
    ekskul:   { judul: "Peminat ekstrakurikuler",   label: ["Tunas Kartika","Pramuka","Olahraga","Seni","Lainnya"], nilai: [90, 70, 80, 50, 40] },
    prestasi: { judul: "Prestasi per tahun",        label: ["2021","2022","2023","2024","2025"], nilai: [4, 7, 9, 12, 15] }
  },
  spmb: {
    tahun: "2026/2027",
    buka: true,
    alur: [
      { judul: "Isi formulir",     teks: "Lengkapi data singkat calon siswa." },
      { judul: "Hubungi panitia",  teks: "Kami menindaklanjuti lewat WhatsApp." },
      { judul: "Verifikasi berkas",teks: "Serahkan berkas ke sekolah." },
      { judul: "Pengumuman",       teks: "Hasil seleksi diumumkan resmi." }
    ],
    jadwal: [
      { kegiatan: "Pendaftaran gelombang 1", tanggal: "Isi tanggal resmi" },
      { kegiatan: "Seleksi & verifikasi",    tanggal: "Isi tanggal resmi" },
      { kegiatan: "Pengumuman",              tanggal: "Isi tanggal resmi" },
      { kegiatan: "Daftar ulang",            tanggal: "Isi tanggal resmi" }
    ],
    syarat: ["Fotokopi ijazah / SKL SMP", "Fotokopi Kartu Keluarga", "Pas foto terbaru", "Fotokopi akta kelahiran"],
    minat: ["Umum", "Tunas Kartika (calon TNI AD)"]
  },
  // Berita & galeri dibaca otomatis dari WordPress (sumber: "wp"). Ganti ke "lokal" untuk memakai data/berita.js (panel admin PHP opsional).
  berita: { sumber: "wp", wpUrl: "https://smakartikajember.my.id", bagikanPhp: false },
  ekskul: [
    { nama: "Pramuka",       deskripsi: "Contoh deskripsi kegiatan." },
    { nama: "Paskibra",      deskripsi: "Contoh deskripsi kegiatan." },
    { nama: "PMR",           deskripsi: "Contoh deskripsi kegiatan." },
    { nama: "Olahraga",      deskripsi: "Contoh deskripsi kegiatan." },
    { nama: "Seni",          deskripsi: "Contoh deskripsi kegiatan." }
  ],
  guru: [
    { nama: "Nama Guru 1", jabatan: "Wakil Kepala Sekolah" },
    { nama: "Nama Guru 2", jabatan: "Guru Matematika" },
    { nama: "Nama Guru 3", jabatan: "Guru Bahasa Indonesia" },
    { nama: "Nama Guru 4", jabatan: "Guru Pendidikan Jasmani" }
  ],
  galeri: {
    // Salin foto ke assets/foto/galeri/ lalu tulis nama file-nya di sini.
    foto: [
      // { file: "upacara.jpg", judul: "Upacara bendera" },
    ],
    // Video: salin ke assets/video/ (file) ATAU isi tautan YouTube.
    video: [
      // { judul: "Profil sekolah", file: "profil.mp4" },
      // { judul: "Tunas Kartika",  youtube: "https://www.youtube.com/watch?v=XXXXXXXXXXX" },
    ]
  },
  profil: {
    kepsek: "Nama Kepala Sekolah",
    sambutan: "Selamat datang di SMA KARTIKA IV-2 JEMBER. Kami berkomitmen membentuk siswa yang cerdas, berkarakter, dan berjiwa pantang menyerah.",
    visi: "Semangat Untuk Bangkit: mencetak generasi unggul, disiplin, dan berkarakter kebangsaan.",
    misi: ["Menyelenggarakan pendidikan yang bermutu dan berkarakter.", "Membina bakat dan minat siswa secara terarah.", "Menumbuhkan disiplin, cinta tanah air, dan kepemimpinan."]
  }
};
