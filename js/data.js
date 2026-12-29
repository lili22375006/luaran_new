/* ============================================================
   Jelajah LiterNum — Data Bank (3 Game, 3 Level, 27 Soal SMA)
   Literasi & Numerasi untuk Guru SMA Muhammadiyah se-Sultra
   ============================================================ */
(function () {
  'use strict';

  const SUBJECTS = [
    {
      id: 'matematika',
      name: 'Matematika',
      gameName: 'Balap Angka',
      emoji: '🏎️',
      headClass: 'head-matematika',
      color: '#1c65b0',
      bg: 'rgba(28, 101, 176, 0.22)',
      desc: 'Jawaban benar memajukan mobil menuju garis finis.'
    },
    {
      id: 'bahasa',
      name: 'Bahasa Indonesia',
      gameName: 'Ular Tangga Teks',
      emoji: '🎲',
      headClass: 'head-bahasa',
      color: '#a3aa28',
      bg: 'rgba(111, 116, 28, 0.28)',
      desc: 'Jawaban benar naik, jawaban salah mundur.'
    },
    {
      id: 'inggris',
      name: 'Bahasa Inggris',
      gameName: 'Harta Karun Kata',
      emoji: '🗺️',
      headClass: 'head-inggris',
      color: '#22a06b',
      bg: 'rgba(31, 110, 73, 0.28)',
      desc: 'Jawaban benar melayarkan kapal menuju harta.'
    }
  ];

  const LEVELS = [
    { id: 1, name: 'Mudah', desc: 'Pemahaman dasar literasi dan numerasi.' },
    { id: 2, name: 'Sedang', desc: 'Penerapan konsep pada bacaan dan kasus nyata.' },
    { id: 3, name: 'Sulit', desc: 'Penalaran dan analisis tingkat SMA.' }
  ];

  const DEFAULT_QUESTIONS = [
    /* ===================== MATEMATIKA — BALAP ANGKA (9 SOAL) ===================== */
    // Mudah (3)
    {
      id: 'mtk-1-1',
      subject: 'matematika',
      level: 1,
      topic: 'Persentase',
      question: 'Sebuah koperasi sekolah membeli 100 buku seharga Rp20.000 per buku. Jika koperasi memberi diskon 15% saat menjual, berapakah harga jual per buku?',
      options: ['Rp15.000', 'Rp17.000', 'Rp18.000', 'Rp18.500'],
      correctIndex: 1,
      steps: [
        'Hitung besar diskon: 15% × Rp20.000 = Rp3.000.',
        'Kurangkan harga awal dengan diskon: Rp20.000 − Rp3.000.',
        'Harga jual per buku adalah Rp17.000.'
      ]
    },
    {
      id: 'mtk-1-2',
      subject: 'matematika',
      level: 1,
      topic: 'Rasio & Proporsi',
      question: 'Di kelas XI, perbandingan siswa laki-laki dan perempuan adalah 2 : 3. Jika jumlah seluruh siswa 35 orang, berapa banyak siswa perempuan?',
      options: ['14 orang', '18 orang', '21 orang', '24 orang'],
      correctIndex: 2,
      steps: [
        'Jumlahkan rasio: 2 + 3 = 5 bagian.',
        'Nilai 1 bagian = 35 ÷ 5 = 7 siswa.',
        'Banyak siswa perempuan (3 bagian) = 3 × 7 = 21 orang.'
      ]
    },
    {
      id: 'mtk-1-3',
      subject: 'matematika',
      level: 1,
      topic: 'Statistika Dasar',
      question: 'Nilai ulangan numerasi 5 siswa adalah 70, 80, 75, 85, dan 90. Berapakah rata-rata (mean) nilai mereka?',
      options: ['78', '80', '82', '85'],
      correctIndex: 1,
      steps: [
        'Jumlahkan seluruh nilai: 70 + 80 + 75 + 85 + 90 = 400.',
        'Bagi jumlah nilai dengan banyak siswa (5): 400 ÷ 5.',
        'Rata-rata nilai mereka adalah 80.'
      ]
    },
    {
      id: 'mtk-1-4',
      subject: 'matematika',
      level: 1,
      topic: 'Aritmetika Sosial',
      question: 'Panitia membeli 12 kotak konsumsi seharga Rp30.000 per kotak. Jika mendapat potongan harga Rp20.000 untuk total belanja, berapa total yang harus dibayar?',
      options: ['Rp320.000', 'Rp340.000', 'Rp360.000', 'Rp380.000'],
      correctIndex: 1,
      steps: [
        'Hitung harga sebelum potongan: 12 × Rp30.000 = Rp360.000.',
        'Kurangkan dengan potongan harga: Rp360.000 − Rp20.000.',
        'Total yang harus dibayar adalah Rp340.000.'
      ]
    },
    {
      id: 'mtk-1-5',
      subject: 'matematika',
      level: 1,
      topic: 'Skala & Jarak',
      question: 'Pada peta berskala 1 : 200.000, jarak dua kota adalah 4 cm. Berapakah jarak sebenarnya kedua kota tersebut?',
      options: ['4 km', '6 km', '8 km', '12 km'],
      correctIndex: 2,
      steps: [
        'Jarak sebenarnya = jarak pada peta × penyebut skala = 4 × 200.000 cm = 800.000 cm.',
        'Konversi cm ke km dengan membagi 100.000.',
        '800.000 ÷ 100.000 = 8 km.'
      ]
    },
    // Sedang (3)
    {
      id: 'mtk-2-1',
      subject: 'matematika',
      level: 2,
      topic: 'Fungsi Linear',
      question: 'Biaya cetak spanduk sekolah adalah Rp25.000 biaya desain ditambah Rp18.000 per meter. Jika total biaya Rp97.000, berapa meter panjang spanduknya?',
      options: ['3 meter', '4 meter', '5 meter', '6 meter'],
      correctIndex: 1,
      steps: [
        'Susun persamaan: 25.000 + 18.000x = 97.000.',
        'Kurangkan 25.000 pada kedua ruas: 18.000x = 72.000.',
        'Bagi kedua ruas dengan 18.000: x = 4 meter.'
      ]
    },
    {
      id: 'mtk-2-2',
      subject: 'matematika',
      level: 2,
      topic: 'Peluang',
      question: 'Sebuah kotak berisi 4 spidol biru, 3 spidol merah, dan 3 spidol hitam. Jika diambil 1 spidol secara acak, berapa peluang terambil spidol merah?',
      options: ['1/10', '3/10', '2/5', '1/3'],
      correctIndex: 1,
      steps: [
        'Hitung total spidol: 4 + 3 + 3 = 10.',
        'Banyak spidol merah: 3.',
        'Peluang = 3/10.'
      ]
    },
    {
      id: 'mtk-2-3',
      subject: 'matematika',
      level: 2,
      topic: 'Barisan Aritmetika',
      question: 'Tabungan Budi minggu ke-1 adalah Rp15.000, minggu ke-2 Rp20.000, minggu ke-3 Rp25.000, dan seterusnya tetap. Berapa besar tabungan pada minggu ke-8?',
      options: ['Rp45.000', 'Rp50.000', 'Rp55.000', 'Rp60.000'],
      correctIndex: 1,
      steps: [
        'Suku pertama a = 15.000 dan beda b = 5.000.',
        'Gunakan rumus Un = a + (n − 1) × b.',
        'U8 = 15.000 + (8 − 1) × 5.000 = 15.000 + 35.000 = Rp50.000.'
      ]
    },
    {
      id: 'mtk-2-4',
      subject: 'matematika',
      level: 2,
      topic: 'Geometri Ruang',
      question: 'Sebuah tandon air berbentuk balok berukuran panjang 2 m, lebar 1,5 m, dan tinggi 1 m. Berapakah volume maksimal tandon tersebut?',
      options: ['2.000 liter', '2.500 liter', '3.000 liter', '3.500 liter'],
      correctIndex: 2,
      steps: [
        'Hitung volume dalam m³: V = p × l × t = 2 × 1,5 × 1 = 3 m³.',
        'Ingat bahwa 1 m³ = 1.000 liter.',
        'Jadi volume maksimal adalah 3 × 1.000 = 3.000 liter.'
      ]
    },
    {
      id: 'mtk-2-5',
      subject: 'matematika',
      level: 2,
      topic: 'Median Data',
      question: 'Data waktu baca (dalam menit) 7 siswa adalah: 15, 25, 20, 30, 10, 20, 35. Berapakah median (nilai tengah) data tersebut?',
      options: ['15', '20', '25', '30'],
      correctIndex: 1,
      steps: [
        'Urutkan data dari terkecil ke terbesar: 10, 15, 20, 20, 25, 30, 35.',
        'Karena ada 7 data, nilai tengah berada pada posisi ke-4.',
        'Data ke-4 adalah 20.'
      ]
    },
    // Sulit (3)
    {
      id: 'mtk-3-1',
      subject: 'matematika',
      level: 3,
      topic: 'SPLDV',
      question: 'Harga 2 buku dan 1 pena adalah Rp17.000. Harga 1 buku dan 2 pena adalah Rp13.000. Berapakah harga 1 buku?',
      options: ['Rp5.000', 'Rp6.000', 'Rp7.000', 'Rp8.000'],
      correctIndex: 2,
      steps: [
        'Misalkan buku = b dan pena = p: (1) 2b + p = 17.000, (2) b + 2p = 13.000.',
        'Kalikan (1) dengan 2: 4b + 2p = 34.000.',
        'Eliminasi p: (4b + 2p) − (b + 2p) = 34.000 − 13.000 → 3b = 21.000 → b = Rp7.000.'
      ]
    },
    {
      id: 'mtk-3-2',
      subject: 'matematika',
      level: 3,
      topic: 'Pertumbuhan Persentase',
      question: 'Jumlah pembaca perpustakaan digital meningkat 20% pada tahun pertama, lalu meningkat lagi 10% pada tahun kedua. Berapa persen kenaikan total dibanding awal?',
      options: ['30%', '31%', '32%', '35%'],
      correctIndex: 2,
      steps: [
        'Misalkan jumlah awal = 100.',
        'Setelah tahun ke-1 (+20%): 100 × 1,2 = 120.',
        'Setelah tahun ke-2 (+10%): 120 × 1,1 = 132. Kenaikan total = 132 − 100 = 32%.'
      ]
    },
    {
      id: 'mtk-3-3',
      subject: 'matematika',
      level: 3,
      topic: 'Kombinatorika',
      question: 'Dari 5 calon pengurus OSIS akan dipilih 1 ketua dan 1 sekretaris yang berbeda. Berapa banyak susunan pasangan yang mungkin?',
      options: ['10', '15', '20', '25'],
      correctIndex: 2,
      steps: [
        'Karena jabatan ketua dan sekretaris berbeda, urutan diperhatikan (permutasi).',
        'Pilihan ketua = 5 orang, tersisa 4 pilihan untuk sekretaris.',
        'Banyak susunan = 5 × 4 = 20.'
      ]
    },
    {
      id: 'mtk-3-4',
      subject: 'matematika',
      level: 3,
      topic: 'Fungsi Kuadrat',
      question: 'Tinggi bola (meter) setelah t detik dinyatakan oleh h(t) = 12t − 2t². Berapakah tinggi maksimum yang dicapai bola?',
      options: ['12 meter', '16 meter', '18 meter', '24 meter'],
      correctIndex: 2,
      steps: [
        'Waktu mencapai titik puncak: t = −b / (2a) = −12 / (2 × −2) = 3 detik.',
        'Substitusi t = 3 ke h(t): h(3) = 12(3) − 2(3²) = 36 − 18.',
        'Tinggi maksimum bola adalah 18 meter.'
      ]
    },
    {
      id: 'mtk-3-5',
      subject: 'matematika',
      level: 3,
      topic: 'Deret Geometri',
      question: 'Sebuah bakteri membelah diri menjadi 2 setiap jam. Jika awalnya terdapat 5 bakteri, berapa jumlah bakteri setelah 4 jam?',
      options: ['40', '60', '80', '160'],
      correctIndex: 2,
      steps: [
        'Gunakan rumus pertumbuhan: N = a × r^t dengan a = 5, r = 2, dan t = 4.',
        'Hitung 2⁴ = 16.',
        'Jumlah bakteri setelah 4 jam = 5 × 16 = 80 bakteri.'
      ]
    },

    /* ===================== BAHASA INDONESIA — ULAR TANGGA TEKS (9 SOAL) ===================== */
    // Mudah (3)
    {
      id: 'ind-1-1',
      subject: 'bahasa',
      level: 1,
      topic: 'Kata Baku',
      question: 'Manakah kalimat yang menggunakan seluruh kata BAKU sesuai KBBI?',
      options: [
        'Siswa melakukan aktifitas literasi setiap pagi.',
        'Guru membuat jadwal praktek laboratorium.',
        'Sekolah melakukan analisis hasil asesmen siswa.',
        'Panitia menanggung resiko kegiatan tersebut.'
      ],
      correctIndex: 2,
      steps: [
        'Bentuk tidak baku: aktifitas (seharusnya aktivitas), praktek (praktik), resiko (risiko).',
        'Kata "analisis" dan "asesmen" merupakan bentuk baku sesuai KBBI.',
        'Jadi kalimat yang seluruhnya baku adalah opsi C.'
      ]
    },
    {
      id: 'ind-1-2',
      subject: 'bahasa',
      level: 1,
      topic: 'Ide Pokok',
      question: 'Bacalah: "Membaca 15 menit sebelum pelajaran dimulai meningkatkan fokus siswa. Penelitian internal sekolah menunjukkan peserta didik lebih mudah memahami instruksi soal." Ide pokok paragraf tersebut adalah ...',
      options: [
        'Jenis buku favorit siswa SMA',
        'Manfaat membaca 15 menit sebelum pelajaran',
        'Cara menyusun soal ujian sekolah',
        'Waktu istirahat di perpustakaan'
      ],
      correctIndex: 1,
      steps: [
        'Paragraf ini bersifat deduktif (kalimat utama berada di awal).',
        'Kalimat kedua berisi data pendukung berupa hasil penelitian internal sekolah.',
        'Ide pokoknya adalah manfaat membaca 15 menit sebelum pelajaran.'
      ]
    },
    {
      id: 'ind-1-3',
      subject: 'bahasa',
      level: 1,
      topic: 'Imbuhan & Kata Depan',
      question: 'Penulisan "di" yang tepat sesuai EYD V terdapat pada kalimat ...',
      options: [
        'Buku itu disimpan didalam lemari kelas.',
        'Para guru berkumpul di aula sekolah.',
        'Pengumuman lomba di tempel di papan informasi.',
        'Artikel tersebut di tulis oleh siswa kelas XII.'
      ],
      correctIndex: 1,
      steps: [
        '"di" sebagai kata depan tempat ditulis terpisah (di aula, di dalam).',
        '"di-" sebagai awalan kata kerja pasif ditulis serangkai (ditempel, ditulis).',
        'Kalimat yang keduanya tepat adalah "Para guru berkumpul di aula sekolah."'
      ]
    },
    {
      id: 'ind-1-4',
      subject: 'bahasa',
      level: 1,
      topic: 'Sinonim',
      question: 'Persamaan kata (sinonim) dari kata "literasi" dalam konteks pendidikan yang paling dekat adalah ...',
      options: ['Keberaksaraan', 'Kecepatan', 'Kepatuhan', 'Kemandirian'],
      correctIndex: 0,
      steps: [
        'Literasi berasal dari kata Latin "littera" yang berkaitan dengan huruf/tulisan.',
        'Dalam KBBI, literasi bermakna kemampuan menulis dan membaca serta mengolah informasi (keberaksaraan).',
        'Maka sinonim paling dekat adalah "Keberaksaraan".'
      ]
    },
    {
      id: 'ind-1-5',
      subject: 'bahasa',
      level: 1,
      topic: 'Tanda Baca',
      question: 'Penggunaan tanda koma (,) yang tepat untuk perincian tiga unsur adalah ...',
      options: [
        'Kami membawa buku, pensil dan penggaris.',
        'Kami membawa buku, pensil, dan penggaris.',
        'Kami membawa, buku pensil, dan penggaris.',
        'Kami, membawa buku pensil dan penggaris.'
      ],
      correctIndex: 1,
      steps: [
        'Menurut EYD V, tanda koma dipakai di antara unsur-unsur dalam pemerincian.',
        'Untuk tiga unsur atau lebih, koma tetap dipakai sebelum kata hubung "dan".',
        'Kalimat tepat: "Kami membawa buku, pensil, dan penggaris."'
      ]
    },
    // Sedang (3)
    {
      id: 'ind-2-1',
      subject: 'bahasa',
      level: 2,
      topic: 'Kalimat Efektif',
      question: 'Manakah kalimat berikut yang termasuk kalimat efektif?',
      options: [
        'Para hadirin sekalian dimohon segera memasuki ruangan.',
        'Agar supaya nilai meningkat, siswa harus rajin berlatih.',
        'Demi menjaga kebersihan, seluruh siswa membuang sampah pada tempatnya.',
        'Banyak siswa-siswa yang mengikuti lomba debat bahasa.'
      ],
      correctIndex: 2,
      steps: [
        'Hindari pleonasme: "para hadirin sekalian", "agar supaya", dan "banyak siswa-siswa".',
        'Kalimat efektif memiliki struktur jelas, hemat kata, dan tidak bermakna ganda.',
        'Opsi C padat, jelas, dan efektif.'
      ]
    },
    {
      id: 'ind-2-2',
      subject: 'bahasa',
      level: 2,
      topic: 'Fakta vs Opini',
      question: 'Manakah pernyataan yang merupakan FAKTA dalam teks laporan?',
      options: [
        'Kegiatan pelatihan ini terasa sangat seru dan menginspirasi.',
        'Pelatihan literasi dan numerasi dilaksanakan pada 10 Oktober 2026.',
        'Materi matematika merupakan bagian yang paling menantang.',
        'Seluruh peserta tampaknya sangat antusias sepanjang acara.'
      ],
      correctIndex: 1,
      steps: [
        'Fakta bersifat objektif, pasti, dan dapat diverifikasi dengan bukti atau catatan.',
        'Kata seperti "sangat seru", "paling menantang", dan "tampaknya" menunjukkan opini subjektif.',
        'Tanggal pelaksanaan 10 Oktober 2026 merupakan fakta.'
      ]
    },
    {
      id: 'ind-2-3',
      subject: 'bahasa',
      level: 2,
      topic: 'Majas',
      question: 'Ungkapan "Buku adalah jendela dunia yang membuka cakrawala berpikir" mengandung majas ...',
      options: ['Personifikasi', 'Metafora', 'Hiperbola', 'Ironi'],
      correctIndex: 1,
      steps: [
        'Kalimat tersebut membandingkan buku secara langsung dengan "jendela dunia".',
        'Perbandingan langsung tanpa kata "seperti" atau "bagai" disebut majas metafora.',
        'Jadi jawabannya adalah metafora.'
      ]
    },
    {
      id: 'ind-2-4',
      subject: 'bahasa',
      level: 2,
      topic: 'Teks Prosedur',
      question: 'Tujuan utama penggunaan kata kerja imperatif (perintah) seperti "klik", "pilih", dan "simpan" pada teks panduan adalah ...',
      options: [
        'Menghibur pembaca dengan cerita lucu',
        'Memandu pembaca melakukan langkah secara tepat',
        'Mengkritik kebijakan sekolah',
        'Menjelaskan sejarah perkembangan bahasa'
      ],
      correctIndex: 1,
      steps: [
        'Teks prosedur/panduan disusun agar pembaca mengikuti tahapan secara runtut.',
        'Kata kerja imperatif memberi instruksi tindakan yang jelas dan langsung.',
        'Jawabannya adalah memandu pembaca melakukan langkah secara tepat.'
      ]
    },
    {
      id: 'ind-2-5',
      subject: 'bahasa',
      level: 2,
      topic: 'Paragraf Induktif',
      question: 'Paragraf yang menyajikan contoh-contoh terlebih dahulu lalu diakhiri kalimat kesimpulan utama disebut paragraf ...',
      options: ['Deduktif', 'Induktif', 'Deskriptif', 'Persuasif'],
      correctIndex: 1,
      steps: [
        'Paragraf deduktif: kalimat utama di awal paragraf.',
        'Paragraf induktif: uraian khusus di awal, lalu kesimpulan/kalimat utama di akhir.',
        'Maka jawabannya adalah paragraf induktif.'
      ]
    },
    // Sulit (3)
    {
      id: 'ind-3-1',
      subject: 'bahasa',
      level: 3,
      topic: 'Konjungsi Antarkalimat',
      question: 'Lengkapi paragraf: "Sebagian siswa sudah terbiasa membaca teks panjang. ..., banyak siswa masih kesulitan menarik kesimpulan tersirat." Konjungsi yang paling tepat adalah ...',
      options: ['Oleh karena itu', 'Selain itu', 'Akan tetapi', 'Dengan demikian'],
      correctIndex: 2,
      steps: [
        'Kalimat pertama menyatakan hal positif (sudah terbiasa membaca teks panjang).',
        'Kalimat kedua menyatakan kendala (masih kesulitan menarik kesimpulan tersirat).',
        'Hubungan kedua kalimat adalah pertentangan, maka konjungsi tepat adalah "Akan tetapi".'
      ]
    },
    {
      id: 'ind-3-2',
      subject: 'bahasa',
      level: 3,
      topic: 'Simpulan Tersirat',
      question: 'Bacalah: "Sejak sekolah mengganti botol sekali pakai dengan dispenser air isi ulang, jumlah sampah plastik di kantin turun 60% dalam satu semester." Simpulan yang paling tepat adalah ...',
      options: [
        'Semua siswa berhenti minum air di sekolah.',
        'Penyediaan air isi ulang efektif menekan sampah plastik sekolah.',
        'Kantin sekolah tidak lagi menjual makanan ringan.',
        'Dispenser air hanya boleh dipakai oleh guru.'
      ],
      correctIndex: 1,
      steps: [
        'Identifikasi sebab: penggantian botol sekali pakai menjadi dispenser isi ulang.',
        'Identifikasi akibat: sampah plastik turun drastis hingga 60%.',
        'Simpulan logis yang sesuai bukti teks adalah opsi B.'
      ]
    },
    {
      id: 'ind-3-3',
      subject: 'bahasa',
      level: 3,
      topic: 'Struktur Eksposisi',
      question: 'Dalam teks eksposisi, bagian yang memuat bukti, data statistik, atau alasan logis untuk memperkuat pendapat penulis disebut ...',
      options: ['Tesis', 'Argumentasi', 'Orientasi', 'Koda'],
      correctIndex: 1,
      steps: [
        'Tesis berisi pernyataan pendapat awal penulis.',
        'Argumentasi memuat fakta, data, dan alasan yang mendukung tesis.',
        'Penegasan ulang merangkum kembali pendapat di akhir teks.'
      ]
    },
    {
      id: 'ind-3-4',
      subject: 'bahasa',
      level: 3,
      topic: 'Evaluasi Sumber',
      question: 'Seorang siswa ingin memastikan kebenaran sebuah berita kesehatan di media sosial. Langkah literasi informasi paling tepat adalah ...',
      options: [
        'Langsung menyebarkannya ke grup kelas agar cepat diketahui',
        'Mempercayainya jika jumlah suka (like) sudah ribuan',
        'Memeriksa kredibilitas sumber dan membandingkan dengan situs resmi',
        'Membaca judulnya saja tanpa membuka isi berita'
      ],
      correctIndex: 2,
      steps: [
        'Popularitas (like/share) dan judul provokatif tidak menjamin kebenaran informasi.',
        'Prinsip literasi digital mewajibkan verifikasi silang (fact-checking).',
        'Langkah paling tepat adalah memeriksa kredibilitas sumber dan rujukan resmi.'
      ]
    },
    {
      id: 'ind-3-5',
      subject: 'bahasa',
      level: 3,
      topic: 'Makna Kias',
      question: 'Kalimat "Ia tetap berbesar hati meski timnya belum berhasil melaju ke final" bermakna bahwa ia ...',
      options: [
        'Merasa sombong atas kekalahan',
        'Berlapang dada dan tetap tabah',
        'Menyalahkan rekan satu tim',
        'Enggan mengikuti pertandingan lagi'
      ],
      correctIndex: 1,
      steps: [
        'Perhatikan konteks ungkapan "berbesar hati" diikuti kata "meski belum berhasil".',
        'Dalam KBBI, ungkapan "berbesar hati" berarti tabah, bangga, atau berlapang dada.',
        'Maka makna yang tepat adalah berlapang dada dan tetap tabah.'
      ]
    },

    /* ===================== BAHASA INGGRIS — HARTA KARUN KATA (9 SOAL) ===================== */
    // Mudah (3)
    {
      id: 'ing-1-1',
      subject: 'inggris',
      level: 1,
      topic: 'Vocabulary',
      question: 'What is the closest meaning of the word "improve" in: "Reading every day helps students improve their comprehension"?',
      options: ['Reduce', 'Enhance', 'Forget', 'Delay'],
      correctIndex: 1,
      steps: [
        '"Improve" berarti meningkatkan atau memperbaiki menjadi lebih baik.',
        '"Reduce" = mengurangi; "Forget" = melupakan; "Delay" = menunda.',
        'Sinonim yang tepat adalah "Enhance" (meningkatkan).'
      ]
    },
    {
      id: 'ing-1-2',
      subject: 'inggris',
      level: 1,
      topic: 'Reading Notice',
      question: 'Notice: "QUIET ZONE — Please turn off your phone and speak softly inside the library." What should students do?',
      options: [
        'Play music loudly',
        'Make phone calls inside',
        'Keep silent and switch off phones',
        'Leave their books on the floor'
      ],
      correctIndex: 2,
      steps: [
        'Kata kunci: "QUIET ZONE", "turn off your phone", dan "speak softly".',
        'Artinya pengunjung harus menjaga ketenangan dan mematikan ponsel.',
        'Maka pilihan yang sesuai adalah "Keep silent and switch off phones".'
      ]
    },
    {
      id: 'ing-1-3',
      subject: 'inggris',
      level: 1,
      topic: 'Simple Present',
      question: 'Choose the correct verb: "Our school library _____ at 7.30 a.m. every weekday."',
      options: ['open', 'opens', 'opening', 'opened'],
      correctIndex: 1,
      steps: [
        'Keterangan waktu "every weekday" menandakan kebiasaan (Simple Present Tense).',
        'Subjek "Our school library" adalah tunggal (it).',
        'Kata kerja wajib ditambah -s menjadi "opens".'
      ]
    },
    {
      id: 'ing-1-4',
      subject: 'inggris',
      level: 1,
      topic: 'Antonym',
      question: 'What is the opposite (antonym) of the word "ancient"?',
      options: ['Old', 'Modern', 'Famous', 'Large'],
      correctIndex: 1,
      steps: [
        '"Ancient" berarti sangat tua atau kuno.',
        'Lawan kata dari kuno adalah baru/mutakhir.',
        'Maka antonim yang tepat adalah "Modern".'
      ]
    },
    {
      id: 'ing-1-5',
      subject: 'inggris',
      level: 1,
      topic: 'Preposition',
      question: 'Complete the sentence: "The workshop will be held _____ Monday morning."',
      options: ['in', 'at', 'on', 'by'],
      correctIndex: 2,
      steps: [
        'Gunakan "at" untuk jam spesifik, "in" untuk bulan/tahun, dan "on" untuk nama hari/tanggal.',
        'Karena diikuti "Monday morning" (hari spesifik), preposisi yang benar adalah "on".',
        'Kalimat tepat: "...on Monday morning."'
      ]
    },
    // Sedang (3)
    {
      id: 'ing-2-1',
      subject: 'inggris',
      level: 2,
      topic: 'Main Idea',
      question: 'Read: "Using educational games makes math practice less stressful. Students stay engaged longer and learn from instant feedback." What is the main idea?',
      options: [
        'Math is impossible to understand',
        'Educational games help students learn math better',
        'Teachers should stop giving homework',
        'Games only work for language classes'
      ],
      correctIndex: 1,
      steps: [
        'Kalimat pertama menjelaskan game edukasi membuat latihan matematika lebih nyaman.',
        'Kalimat kedua menjelaskan dampaknya: siswa lebih aktif dan belajar dari umpan balik.',
        'Ide utamanya adalah "Educational games help students learn math better".'
      ]
    },
    {
      id: 'ing-2-2',
      subject: 'inggris',
      level: 2,
      topic: 'Context Clue',
      question: 'Sentence: "Although the passage was lengthy, Nadia managed to summarize it in three clear sentences." The word "lengthy" means ...',
      options: ['Very short', 'Very long', 'Easy to draw', 'Confusingly loud'],
      correctIndex: 1,
      steps: [
        'Perhatikan kata penghubung pertentangan "Although" (meskipun).',
        'Nadia merangkumnya menjadi hanya 3 kalimat singkat (kontras dengan "lengthy").',
        'Maka "lengthy" berarti sangat panjang ("Very long").'
      ]
    },
    {
      id: 'ing-2-3',
      subject: 'inggris',
      level: 2,
      topic: 'Past Tense',
      question: 'Complete the sentence: "Yesterday, the teachers _____ a workshop on digital literacy in Kendari."',
      options: ['attend', 'attends', 'attended', 'attending'],
      correctIndex: 2,
      steps: [
        'Keterangan waktu "Yesterday" menunjukkan peristiwa lampau (Simple Past Tense).',
        'Kata kerja bentuk kedua (Verb 2) dari "attend" adalah "attended".',
        'Maka jawaban yang benar adalah "attended".'
      ]
    },
    {
      id: 'ing-2-4',
      subject: 'inggris',
      level: 2,
      topic: 'Comparative',
      question: 'Fill in the blank: "Digital books are often _____ to carry than ten heavy printed textbooks."',
      options: ['easy', 'easier', 'easiest', 'more easy'],
      correctIndex: 1,
      steps: [
        'Ada kata "than" yang menunjukkan perbandingan dua hal (Comparative Degree).',
        'Kata sifat berakhiran -y seperti "easy" berubah menjadi "easier" (bukan "more easy").',
        'Jadi jawabannya adalah "easier".'
      ]
    },
    {
      id: 'ing-2-5',
      subject: 'inggris',
      level: 2,
      topic: 'Short Message',
      question: 'Message: "Hi Rani, the English club meeting is moved to Room 4B at 2 p.m. Don’t forget your notes!" Why was this message sent?',
      options: [
        'To cancel the English club forever',
        'To inform Rani of the new meeting place and time',
        'To invite Rani to a birthday party',
        'To ask Rani to lend some money'
      ],
      correctIndex: 1,
      steps: [
        'Perhatikan kalimat inti: "is moved to Room 4B at 2 p.m."',
        'Pesan ini bertujuan memberi tahu perubahan ruang dan jadwal pertemuan.',
        'Maka jawabannya adalah opsi B.'
      ]
    },
    // Sulit (3)
    {
      id: 'ing-3-1',
      subject: 'inggris',
      level: 3,
      topic: 'Inference',
      question: 'Text: "Raka checked the explanation after every wrong answer. Within two weeks, his quiz scores jumped from 45% to 90%." What can be inferred?',
      options: [
        'Raka memorized questions without reading',
        'Learning from mistakes improved Raka’s performance',
        'The quizzes became much easier on week two',
        'Raka stopped practicing after one attempt'
      ],
      correctIndex: 1,
      steps: [
        'Raka selalu memeriksa pembahasan setiap kali menjawab salah.',
        'Hasilnya, skor kuisnya melonjak drastis dari 45% menjadi 90%.',
        'Kesimpulan tersirat yang logis: belajar dari kesalahan meningkatkan performa Raka.'
      ]
    },
    {
      id: 'ing-3-2',
      subject: 'inggris',
      level: 3,
      topic: 'Connector',
      question: 'Choose the best connector: "_____ the connection was slow, the students completed the online reading test on time."',
      options: ['Because', 'Therefore', 'Even though', 'So that'],
      correctIndex: 2,
      steps: [
        'Klausa 1: koneksi lambat (hambatan). Klausa 2: siswa selesai tepat waktu (hasil positif).',
        'Hubungan pertentangan membutuhkan konjungsi konsesif.',
        '"Even though" (walaupun) adalah pilihan yang paling tepat.'
      ]
    },
    {
      id: 'ing-3-3',
      subject: 'inggris',
      level: 3,
      topic: 'Reference',
      question: 'Text: "Teachers introduced interactive quizzes to their classes, and they noticed higher participation." What does "they" refer to?',
      options: ['Interactive quizzes', 'Students’ scores', 'Teachers', 'Classrooms'],
      correctIndex: 2,
      steps: [
        'Kata ganti "they" menggantikan subjek jamak yang melakukan tindakan "noticed".',
        'Subjek yang memperkenalkan kuis sekaligus mengamati partisipasi adalah "Teachers".',
        'Maka "they" merujuk pada "Teachers".'
      ]
    },
    {
      id: 'ing-3-4',
      subject: 'inggris',
      level: 3,
      topic: 'Author Purpose',
      question: 'A brochure explains how separating organic and plastic waste helps keep the schoolyard clean and invites students to start today. The author’s purpose is to ...',
      options: [
        'Entertain readers with a fictional story',
        'Persuade students to sort waste properly',
        'Complain about school cafeteria prices',
        'Describe the weather forecast for the week'
      ],
      correctIndex: 1,
      steps: [
        'Perhatikan kata kunci "helps keep... clean" dan ajakan "invites students to start today".',
        'Teks yang mengajak pembaca melakukan tindakan positif bertujuan untuk membujuk (persuade).',
        'Jadi jawabannya adalah opsi B.'
      ]
    },
    {
      id: 'ing-3-5',
      subject: 'inggris',
      level: 3,
      topic: 'Passive Voice',
      question: 'Convert to passive voice: "The committee announced the winners yesterday."',
      options: [
        'The winners are announced by the committee yesterday.',
        'The winners were announced by the committee yesterday.',
        'The winners announced the committee yesterday.',
        'The committee was announced by the winners yesterday.'
      ],
      correctIndex: 1,
      steps: [
        'Kalimat aktif menggunakan Simple Past Tense ("announced", "yesterday").',
        'Pola pasif Simple Past: Objek + was/were + Verb 3 + by Subjek.',
        'Karena "The winners" jamak, gunakan "were announced" → opsi B.'
      ]
    }
  ];

  const MATERI = [
    // Matematika
    {
      id: 'mat-m1',
      subject: 'matematika',
      level: 1,
      title: 'Persentase, Rasio & Mean',
      summary: 'Dasar numerasi sehari-hari untuk menghitung diskon, perbandingan, dan nilai rata-rata.',
      points: [
        'Diskon p% dari harga H = (p/100) × H; harga bayar = H − diskon.',
        'Pada rasio a : b dari total T, bagian a = (a / (a + b)) × T.',
        'Rata-rata (mean) = jumlah seluruh data ÷ banyaknya data.'
      ],
      example: 'Contoh: Diskon 15% dari Rp20.000 = Rp3.000 → bayar Rp17.000.'
    },
    {
      id: 'mat-m2',
      subject: 'matematika',
      level: 2,
      title: 'Fungsi Linear, Peluang & Barisan',
      summary: 'Memodelkan soal cerita biaya, peluang sederhana, dan pola bilangan aritmetika.',
      points: [
        'Persamaan linear y = a + bx memisahkan biaya tetap (a) dan biaya variabel (bx).',
        'Peluang kejadian A: P(A) = n(A) / n(S).',
        'Suku ke-n barisan aritmetika: Un = a + (n − 1) × b.'
      ],
      example: 'Contoh: Jika 25.000 + 18.000x = 97.000 → 18.000x = 72.000 → x = 4.'
    },
    {
      id: 'mat-m3',
      subject: 'matematika',
      level: 3,
      title: 'SPLDV, Pertumbuhan & Kombinatorika',
      summary: 'Strategi eliminasi dua variabel, persentase beruntun, dan permutasi dasar.',
      points: [
        'SPLDV dapat diselesaikan dengan eliminasi atau substitusi satu variabel.',
        'Kenaikan berturut-turut bersifat majemuk: nilai akhir = awal × (1 + r1) × (1 + r2).',
        'Jika urutan jabatan berbeda, gunakan kaidah perkalian / permutasi.'
      ],
      example: 'Contoh: Naik 20% lalu 10% → 1,2 × 1,1 = 1,32 (kenaikan total 32%).'
    },

    // Bahasa Indonesia
    {
      id: 'ind-m1',
      subject: 'bahasa',
      level: 1,
      title: 'Kata Baku, Ide Pokok & EYD V',
      summary: 'Menulis sesuai KBBI dan membedakan kata depan "di" dengan awalan "di-".',
      points: [
        'Kata baku: aktivitas, praktik, analisis, risiko, asesmen.',
        'Ide pokok adalah inti paragraf; kalimat penjelas berisi bukti/rincian.',
        '"di" tempat ditulis terpisah (di aula); "di-" pasif ditulis serangkai (ditulis).'
      ],
      example: 'Contoh: "Para guru berkumpul di aula saat pengumuman ditempel."'
    },
    {
      id: 'ind-m2',
      subject: 'bahasa',
      level: 2,
      title: 'Kalimat Efektif, Fakta & Majas',
      summary: 'Menyusun kalimat bebas pleonasme dan mengidentifikasi fakta dalam teks.',
      points: [
        'Hindari pemborosan kata seperti "para hadirin sekalian" atau "agar supaya".',
        'Fakta bersifat objektif dan dapat dibuktikan; opini bersifat penilaian subjektif.',
        'Metafora membandingkan langsung tanpa kata pembanding (seperti/bagai).'
      ],
      example: 'Contoh fakta: "Pelatihan dilaksanakan pada 10 Oktober 2026."'
    },
    {
      id: 'ind-m3',
      subject: 'bahasa',
      level: 3,
      title: 'Konjungsi, Simpulan & Eksposisi',
      summary: 'Membaca kritis hubungan antarkalimat, makna tersirat, dan struktur argumen.',
      points: [
        'Konjungsi pertentangan: akan tetapi, namun, meskipun demikian.',
        'Simpulan tersirat harus selaras dengan sebab-akibat di dalam teks.',
        'Struktur eksposisi: tesis → argumentasi (data/bukti) → penegasan ulang.'
      ],
      example: 'Contoh: Data turunnya sampah 60% membuktikan efektivitas program.'
    },

    // Bahasa Inggris
    {
      id: 'ing-m1',
      subject: 'inggris',
      level: 1,
      title: 'Vocabulary, Notice & Simple Present',
      summary: 'Memahami kosakata kunci, rambu informasi, dan pola kalimat kebiasaan.',
      points: [
        'Sinonim "improve" = enhance; "reduce" = mengurangi.',
        'Baca kata kunci imperatif pada notice (turn off, keep quiet, do not).',
        'Pada Simple Present dengan subjek tunggal (he/she/it), tambahkan -s/-es pada verb.'
      ],
      example: 'Example: "The library opens at 7.30 a.m. every weekday."'
    },
    {
      id: 'ing-m2',
      subject: 'inggris',
      level: 2,
      title: 'Main Idea, Context Clue & Past Tense',
      summary: 'Menangkap gagasan utama bacaan dan menebak arti kata dari konteks kalimat.',
      points: [
        'Perhatikan kalimat pertama dan pengulangan kata kunci untuk main idea.',
        'Konjungsi "although" memberi petunjuk makna berlawanan (context clue).',
        'Penanda lampau (yesterday, last week) memakai Verb 2 (misal: attended).'
      ],
      example: 'Example: "Although lengthy, she summarized it in three sentences."'
    },
    {
      id: 'ing-m3',
      subject: 'inggris',
      level: 3,
      title: 'Inference, Connectors & Reference',
      summary: 'Penalaran tersirat, kata penghubung konsesif, dan rujukan kata ganti.',
      points: [
        'Inference menggabungkan petunjuk teks dengan logika tanpa menambah asumsi liar.',
        'Gunakan "even though" untuk menyatakan kontras antara dua klausa.',
        'Cek kesesuaian jumlah (tunggal/jamak) untuk menentukan rujukan pronoun.'
      ],
      example: 'Example: "Even though it was slow, they finished on time."'
    }
  ];

  const MISSIONS = [
    { id: 'm-first', title: 'Langkah Pertama', desc: 'Selesaikan 1 permainan di game mana saja.', target: 1, reward: 50, metric: 'totalGames' },
    { id: 'm-pass', title: 'Penakluk Level', desc: 'Lulus minimal 1 level dengan jawaban benar ≥ 70%.', target: 1, reward: 80, metric: 'passedGames' },
    { id: 'm-mixed', title: 'Juara Misi Gabungan', desc: 'Selesaikan 1 kali mode Misi Gabungan 3 mapel.', target: 1, reward: 120, metric: 'mixedGames' },
    { id: 'm-materi', title: 'Guru Pembelajar', desc: 'Tandai minimal 3 materi sebagai sudah dibaca.', target: 3, reward: 60, metric: 'readMateriCount' },
    { id: 'm-bank', title: 'Kontributor Soal', desc: 'Tambahkan minimal 1 soal kustom di Bank Soal.', target: 1, reward: 90, metric: 'customQuestionsCount' },
    { id: 'm-all', title: 'Tiga Permainan', desc: 'Coba mainkan ketiga game (Balap Angka, Ular Tangga, Harta Karun).', target: 3, reward: 150, metric: 'subjectsPlayedCount' }
  ];

  window.AppData = {
    SUBJECTS,
    LEVELS,
    DEFAULT_QUESTIONS,
    MATERI,
    MISSIONS,
    PASS_THRESHOLD: 70,
    POINTS_PER_CORRECT: 20,
    COMBO_BONUS: 10,
    SPEED_BONUS: 10,
    SPEED_LIMIT_SEC: 10
  };
})();
