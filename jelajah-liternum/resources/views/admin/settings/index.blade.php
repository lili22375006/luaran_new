@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')
@section('heading', 'Pengaturan Sistem')
@section('subheading', 'Atur aturan permainan secara dinamis dan kelola akun administrator')

@section('content')
<div class="grid-2 grid-2-wrap">
  <!-- Aturan Permainan -->
  <section class="card">
    <div class="card-head">
      <div>
        <h3>Aturan Permainan (Live)</h3>
        <p>Perubahan langsung berlaku pada sesi permainan guru berikutnya</p>
      </div>
    </div>
    <form action="{{ route('admin.settings.game') }}" method="POST">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label for="s-pass">Batas Lulus KKM (%)</label>
        <input type="number" id="s-pass" name="pass_threshold" value="{{ old('pass_threshold', $settings['pass_threshold']) }}" class="form-control" min="50" max="100" required />
      </div>
      <div class="form-row form-row-2">
        <div class="form-group">
          <label for="s-pts">Poin per Jawaban Benar</label>
          <input type="number" id="s-pts" name="points_per_correct" value="{{ old('points_per_correct', $settings['points_per_correct']) }}" class="form-control" min="1" max="200" required />
        </div>
        <div class="form-group">
          <label for="s-combo">Bonus Combo Beruntun</label>
          <input type="number" id="s-combo" name="combo_bonus" value="{{ old('combo_bonus', $settings['combo_bonus']) }}" class="form-control" min="0" max="100" required />
        </div>
      </div>
      <div class="form-row form-row-2">
        <div class="form-group">
          <label for="s-speed">Bonus Jawaban Cepat</label>
          <input type="number" id="s-speed" name="speed_bonus" value="{{ old('speed_bonus', $settings['speed_bonus']) }}" class="form-control" min="0" max="100" required />
        </div>
        <div class="form-group">
          <label for="s-limit">Batas Waktu Cepat (detik)</label>
          <input type="number" id="s-limit" name="speed_limit_sec" value="{{ old('speed_limit_sec', $settings['speed_limit_sec']) }}" class="form-control" min="3" max="60" required />
        </div>
      </div>
      <button type="submit" class="btn btn-primary">Simpan Aturan Permainan</button>
    </form>
  </section>

  <div style="display:flex;flex-direction:column;gap:18px">
    <!-- Profil Admin -->
    <section class="card" style="margin:0">
      <div class="card-head">
        <div>
          <h3>Profil Administrator</h3>
          <p>Ubah nama tampilan dan email masuk Panel Admin</p>
        </div>
      </div>
      <form action="{{ route('admin.settings.profile') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
          <label for="a-name">Nama Admin</label>
          <input type="text" id="a-name" name="name" value="{{ old('name', $admin->name) }}" class="form-control" required />
        </div>
        <div class="form-group">
          <label for="a-email">Email Admin</label>
          <input type="email" id="a-email" name="email" value="{{ old('email', $admin->email) }}" class="form-control" required />
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Simpan Profil</button>
      </form>
    </section>

    <!-- Ganti Password -->
    <section class="card" style="margin:0">
      <div class="card-head">
        <div>
          <h3>Ganti Kata Sandi Admin</h3>
          <p>Gunakan minimal 8 karakter yang kuat</p>
        </div>
      </div>
      <form action="{{ route('admin.settings.password') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
          <label for="p-current">Kata Sandi Lama</label>
          <input type="password" id="p-current" name="current_password" class="form-control" required />
        </div>
        <div class="form-row form-row-2">
          <div class="form-group">
            <label for="p-new">Kata Sandi Baru</label>
            <input type="password" id="p-new" name="password" class="form-control" minlength="8" required />
          </div>
          <div class="form-group">
            <label for="p-conf">Ulangi Kata Sandi</label>
            <input type="password" id="p-conf" name="password_confirmation" class="form-control" minlength="8" required />
          </div>
        </div>
        <button type="submit" class="btn btn-outline btn-sm">Perbarui Kata Sandi</button>
      </form>
    </section>
  </div>
</div>
@endsection
