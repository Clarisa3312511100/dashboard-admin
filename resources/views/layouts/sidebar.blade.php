{{-- resources/views/layouts/partials/sidebar.blade.php --}}
<aside class="sidebar" id="sidebar">
  <div class="sb-logo">
    <div class="sb-logo-icon">POLI<br>BATAM</div>
    <div>
      <div class="sb-logo-name">POLIBATAM</div>
      <div class="sb-logo-sub">Admin Panel</div>
    </div>
  </div>

  <div class="sb-user">
    <div class="sb-avatar">{{ strtoupper(substr('Ema Merlisa', 0, 2)) }}</div>
    <div>
      <div class="sb-uname">Ema Merlisa</div>
      <div class="sb-urole">Administrator</div>
    </div>
  </div>

  <nav class="sb-nav">
    <div class="sb-section">Menu Utama</div>

    <a href="/dashboard"
       class="sb-item">
      <i class="fas fa-th-large sb-ic"></i> Dashboard
    </a>

    <a href="/matakuliah"
       class="sb-item">
      <i class="fas fa-book sb-ic"></i> Mata Kuliah
    </a>

    <a href="/mahasiswa"
       class="sb-item">
      <i class="fas fa-user-graduate sb-ic"></i> Mahasiswa
    </a>

    <a href="/dosen"
       class="sb-item">
      <i class="fas fa-chalkboard-teacher sb-ic"></i> Dosen
    </a>

    <div class="sb-section">Akademik</div>

    <a href="/krs"
       class="sb-item">
      <i class="fas fa-file-alt sb-ic"></i> KRS
      @php $pendingKrs = 2; @endphp
      @if($pendingKrs > 0)
        <span class="sb-pill">{{ $pendingKrs }}</span>
      @endif
    </a>

    <a href="/khs"
       class="sb-item">
      <i class="fas fa-star sb-ic"></i> KHS
    </a>

    <div class="sb-section">Akun</div>

    <a href="/profil"
       class="sb-item">
      <i class="fas fa-user-circle sb-ic"></i> Profil
    </a>
  </nav>

    <div class="sb-bottom">
    <a href="/" class="sb-logout" style="text-decoration:none">
        <i class="fas fa-sign-out-alt"></i> Keluar
    </a>
    </div>
</aside>