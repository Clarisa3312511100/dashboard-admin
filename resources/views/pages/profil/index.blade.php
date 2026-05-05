{{-- resources/views/pages/profil/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Profil')
@section('page_title', 'Profil')

@section('content')
<div class="ph">
  <div class="ph-text">
    <h2>Profil Akun</h2>
    <p>Kelola informasi dan keamanan akun administrator</p>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>
@endif

<div class="profile-grid">
  {{-- Profile Card --}}
  <div class="profile-card">
    <div class="profile-av">{{ strtoupper(substr(auth()->user()->name ?? 'EM', 0, 2)) }}</div>
    <div class="profile-name">{{ auth()->user()->name ?? 'Ema Merlisa' }}</div>
    <div class="profile-role">{{ auth()->user()->role ?? 'Administrator Sistem' }}</div>
    <span class="badge b-success">Akun Aktif</span>

    <div class="profile-info">
      <div class="pi-label">Kontak</div>
      <div class="pi-row"><i class="fas fa-envelope"></i> {{ auth()->user()->email ?? 'ema@polibatam.ac.id' }}</div>
      <div class="pi-row"><i class="fas fa-phone"></i> +62 812-3456-7890</div>
      <div class="pi-row"><i class="fas fa-building"></i> Politeknik Negeri Batam</div>
    </div>

    <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
      <div class="pi-label">Statistik</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:8px">
        <div style="background:var(--surface-2);border-radius:8px;padding:10px;text-align:center">
          <div style="font-family:var(--font-head);font-size:20px;font-weight:800;color:var(--navy)">42</div>
          <div style="font-size:10px;color:var(--text-3)">Hari aktif</div>
        </div>
        <div style="background:var(--surface-2);border-radius:8px;padding:10px;text-align:center">
          <div style="font-family:var(--font-head);font-size:20px;font-weight:800;color:var(--navy)">1.2k</div>
          <div style="font-size:10px;color:var(--text-3)">Aksi sistem</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Edit Form --}}
  <div class="card">
    <div class="card-hd"><h3>Edit Profil</h3></div>
    <div class="card-bd">
      <form onsubmit="saveProfile(event)" novalidate>
        <div class="f-grid f-grid-2">
          <div>
            <label class="f-lbl">Nama Lengkap</label>
            <input class="f-ctrl" name="nama" value="{{ auth()->user()->name ?? 'Ema Merlisa' }}" required>
          </div>
          <div>
            <label class="f-lbl">Email</label>
            <input class="f-ctrl" type="email" name="email" value="{{ auth()->user()->email ?? 'ema@polibatam.ac.id' }}" required>
          </div>
          <div>
            <label class="f-lbl">No. Telepon</label>
            <input class="f-ctrl" name="telepon" value="+62 812-3456-7890">
          </div>
          <div>
            <label class="f-lbl">Jabatan</label>
            <input class="f-ctrl" name="jabatan" value="Administrator Sistem">
          </div>
        </div>
        <div class="f-actions">
          <button type="button" class="btn btn-ghost">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </div>
      </form>

      {{-- Change Password --}}
      <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--border)">
        <div style="font-size:14px;font-weight:700;color:var(--text);margin-bottom:16px;font-family:var(--font-head)">
          <i class="fas fa-lock" style="color:var(--text-3);margin-right:8px;font-size:13px"></i>Ubah Password
        </div>
        <form onsubmit="changePassword(event)" novalidate>
          <div class="f-grid f-grid-2">
            <div>
              <label class="f-lbl">Password Saat Ini</label>
              <input class="f-ctrl" type="password" name="current_password" placeholder="Masukkan password lama">
            </div>
            <div></div>
            <div>
              <label class="f-lbl">Password Baru</label>
              <input class="f-ctrl" type="password" name="password" placeholder="Min. 8 karakter">
            </div>
            <div>
              <label class="f-lbl">Konfirmasi Password</label>
              <input class="f-ctrl" type="password" name="password_confirmation" placeholder="Ulangi password baru">
            </div>
          </div>
          <div class="f-actions">
            <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Ubah Password</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

<script>
function saveProfile(e) {
  e.preventDefault();

  const form = e.target;

  const nama  = form.querySelector('[name="nama"]').value;
  const email = form.querySelector('[name="email"]').value;

  alert(
    "Profil berhasil diperbarui (DEMO)\n\n" +
    "Nama: " + nama + "\n" +
    "Email: " + email
  );
}

function changePassword(e) {
  e.preventDefault();

  const form = e.target;
  const pass = form.querySelector('[name="password"]').value;
  const conf = form.querySelector('[name="password_confirmation"]').value;

  if (pass !== conf) {
    alert("Konfirmasi password tidak sama!");
    return;
  }

  alert("Password berhasil diubah (DEMO)");
}
</script>