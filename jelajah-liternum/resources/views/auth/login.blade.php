@extends('layouts.app')

@section('title', 'Login Guru — Jelajah LiterNum')

@php($hideNav = true)

@section('content')
<div class="login-wrap">
  <div class="login-brand-row">
    <div class="umk-crest">
      <img src="{{ asset('images/logo-umk.png') }}" alt="Logo Universitas Muhammadiyah Kendari" />
    </div>
    <div>
      <h1 class="login-brand-title">Jelajah LiterNum</h1>
      <div class="login-inst-label">Pendidikan Teknologi Informasi · FKIP Universitas Muhammadiyah Kendari</div>
    </div>
  </div>

  <div class="login-card">
    <div class="login-top-accent" aria-hidden="true"></div>
    <p class="login-subtitle">Literasi dan numerasi untuk guru SMA Muhammadiyah se-Sulawesi Tenggara.</p>

    <form action="{{ route('login.submit') }}" method="POST" novalidate>
      @csrf
      <div class="form-group">
        <label for="input-teacher-name">Nama guru</label>
        <input
          type="text"
          id="input-teacher-name"
          name="name"
          value="{{ old('name') }}"
          class="form-control @error('name') invalid @enderror"
          autocomplete="name"
          maxlength="100"
          required
        />
        @error('name')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="input-teacher-school">Asal sekolah</label>
        <input
          type="text"
          id="input-teacher-school"
          name="school"
          value="{{ old('school') }}"
          class="form-control @error('school') invalid @enderror"
          placeholder="SMA Muhammadiyah ..."
          autocomplete="organization"
          maxlength="140"
          required
        />
        @error('school')
          <span class="field-error">{{ $message }}</span>
        @enderror
      </div>

      <button type="submit" class="btn-masuk">Masuk</button>
    </form>

    @if($recentTeachers->isNotEmpty())
      <div class="recent-profiles">
        <div class="recent-label">Riwayat guru di database:</div>
        <div class="recent-list">
          @foreach($recentTeachers as $rt)
            <button
              type="button"
              class="recent-chip"
              onclick="document.getElementById('input-teacher-name').value='{{ addslashes($rt->name) }}';document.getElementById('input-teacher-school').value='{{ addslashes($rt->school) }}';"
            >
              {{ $rt->name }} · {{ $rt->school }}
            </button>
          @endforeach
        </div>
      </div>
    @endif

    <div style="margin-top:20px;padding-top:14px;border-top:1px solid var(--border);text-align:center;">
      <a href="{{ route('admin.login') }}" style="font-size:0.84rem;color:var(--text-soft);text-decoration:none;font-weight:600;">
        Panel Admin &rarr;
      </a>
    </div>
  </div>
</div>
@endsection
