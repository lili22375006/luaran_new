@extends('layouts.app')

@section('title', 'Panduan — Jelajah LiterNum')

@section('content')
<div class="container">
  <div class="page-head">
    <div>
      <h2>Panduan Jelajah LiterNum</h2>
      <p>Petunjuk singkat penggunaan, aturan permainan, dan informasi pengembangan versi Laravel + PHP.</p>
    </div>
  </div>

  <div class="guide-grid">
    <div class="card guide-card">
      <h3>Alur Permainan</h3>
      <ol class="guide-list">
        <li><strong>Login guru:</strong> Masukkan nama guru dan asal sekolah (misal: SMA Muhammadiyah Kendari).</li>
        <li><strong>Pilih game &amp; level:</strong> Pilih salah satu dari 3 permainan dan mulai dari level <strong>Mudah</strong>.</li>
        <li><strong>Jawab soal:</strong> Jawaban benar memberi poin (ditambah bonus kecepatan &amp; combo) dan memajukan permainan.</li>
        <li><strong>Cara benar saat salah:</strong> Jika jawaban belum tepat, sistem menampilkan langkah pengerjaan yang benar sebelum lanjut.</li>
        <li><strong>Syarat lulus 70%:</strong> Setelah soal habis, skor tersimpan otomatis di database MySQL. Level berikutnya terbuka jika jawaban benar minimal <strong>70%</strong>.</li>
      </ol>
    </div>

    <div class="card guide-card">
      <h3>3 Tema Permainan</h3>
      @foreach($subjects as $sub)
        <div class="guide-game-row">
          <span class="guide-emoji {{ $sub['id'] === 'matematika' ? 'bg-blue' : ($sub['id'] === 'bahasa' ? 'bg-olive' : 'bg-green') }}">{{ $sub['emoji'] }}</span>
          <div>
            <strong>{{ $sub['game_name'] }} — {{ $sub['name'] }}</strong>
            <p>{{ $sub['desc'] }}</p>
          </div>
        </div>
      @endforeach
    </div>

    <div class="card guide-card">
      <h3>Fitur Pendukung</h3>
      <ul class="guide-list">
        <li><strong>Bonus Kecepatan:</strong> Jawab cepat (&lt; 10 detik) untuk memperoleh bonus +10 poin.</li>
        <li><strong>Combo Beruntun:</strong> Menjawab benar berturut-turut memberi bonus +10 poin.</li>
        <li><strong>Bantuan 50:50:</strong> Tersedia 1 kali per sesi untuk menghapus 2 pilihan jawaban salah.</li>
        <li><strong>Bank Soal Database:</strong> Guru dapat menambah, mengedit, atau menghapus soal yang tersimpan permanen di database.</li>
        <li><strong>Mode 3 / 5 Soal:</strong> Pilih mode cepat (3 soal) atau lengkap (5 soal) langsung di halaman Menu.</li>
      </ul>
    </div>

    <div class="card guide-card">
      <div class="guide-credit-head">
        <div class="umk-crest umk-crest-sm">
          <img src="{{ asset('images/logo-umk.png') }}" alt="Logo Universitas Muhammadiyah Kendari" />
        </div>
        <h3 style="margin:0">Tentang Proyek</h3>
      </div>
      <p class="guide-meta">
        <strong>Jelajah LiterNum</strong> dibangun dengan framework <strong>Laravel {{ app()->version() }} (PHP {{ PHP_VERSION }})</strong> dan database MySQL.
      </p>
      <div class="guide-credit-box">
        <div><strong>Penyusun:</strong> Lili Mahdaniati (NIM. 22375006)</div>
        <div><strong>Program Studi:</strong> Pendidikan Teknologi Informasi</div>
        <div><strong>Fakultas:</strong> FKIP — Universitas Muhammadiyah Kendari</div>
        <div><strong>Tahun:</strong> 2026</div>
      </div>
    </div>
  </div>
</div>
@endsection
