{{-- resources/views/pages/mahasiswa/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Mahasiswa')
@section('page_title', 'Mahasiswa')

@section('content')
<div class="ph">
  <div class="ph-text">
    <h2>Mahasiswa</h2>
    <p>Manajemen data mahasiswa aktif</p>
  </div>
  <button class="btn btn-primary btn-sm" onclick="openModal('mMhs')">
    <i class="fas fa-plus"></i> Tambah Mahasiswa
  </button>
</div>

@if(session('success'))
  <div class="alert alert-success"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>
@endif

<div class="card">
  <div class="toolbar">
    <div class="t-left">
      <div class="search"><i class="fas fa-search search-ic"></i><input type="text" placeholder="Cari mahasiswa..."></div>
      <select class="t-select">
        <option>Semua Semester</option>
        @for($i = 1; $i <= 8; $i++)
          <option>{{ $i }}</option>
        @endfor
      </select>
      <select class="t-select">
        <option>Semua Prodi</option>
        <option>Teknik Informatika</option>
        <option>Teknik Elektro</option>
        <option>Manajemen Bisnis</option>
      </select>
    </div>
  </div>

  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>NIM</th>
          <th>Nama Lengkap</th>
          <th>Program Studi</th>
          <th>Angkatan</th>
          <th>Semester</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="td-strong">12345</td>
          <td>Budi Santoso</td>
          <td>Teknik Informatika</td>
          <td>2022</td>
          <td>4</td>
          <td><span class="badge b-success">Aktif</span></td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-warning btn-xs" onclick="openEditMhs('12345','Budi Santoso','Teknik Informatika','2022','4','budi@mahasiswa.polibatam.ac.id')">
                <i class="fas fa-pen"></i>
              </button>
              <button class="btn btn-danger btn-xs" onclick="confirmDelete('Mahasiswa Budi Santoso')">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        <tr>
          <td class="td-strong">12346</td>
          <td>Sari Dewi Rahayu</td>
          <td>Teknik Informatika</td>
          <td>2022</td>
          <td>4</td>
          <td><span class="badge b-success">Aktif</span></td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-warning btn-xs"
                onclick="openEditMhs('12346','Sari Dewi Rahayu','Teknik Informatika','2022','4','sari@mahasiswa.polibatam.ac.id')">
                <i class="fas fa-pen"></i>
                </button>
              <button class="btn btn-danger btn-xs" onclick="confirmDelete('Mahasiswa Sari Dewi')"><i class="fas fa-trash"></i></button>
            </div>
          </td>
        </tr>
        <tr>
          <td class="td-strong">12347</td>
          <td>Ahmad Fauzi</td>
          <td>Teknik Elektro</td>
          <td>2021</td>
          <td>6</td>
          <td><span class="badge b-success">Aktif</span></td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-warning btn-xs"
                onclick="openEditMhs('12347','Ahmad Fauzi','Teknik Elektro','2021','6','ahmad@mahasiswa.polibatam.ac.id')">
                <i class="fas fa-pen"></i>
              </button>
              <button class="btn btn-danger btn-xs" onclick="confirmDelete('Mahasiswa Ahmad Fauzi')"><i class="fas fa-trash"></i></button>
            </div>
          </td>
        </tr>
        <tr>
          <td class="td-strong">12348</td>
          <td>Rina Wati</td>
          <td>Manajemen Bisnis</td>
          <td>2023</td>
          <td>2</td>
          <td><span class="badge b-warning">Cuti</span></td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-warning btn-xs"
                onclick="openEditMhs('12348','Rina Wati','Manajemen Bisnis','2023','2','rina@mahasiswa.polibatam.ac.id')">
                <i class="fas fa-pen"></i>
              </button>
              <button class="btn btn-danger btn-xs" onclick="confirmDelete('Mahasiswa Rina Wati')"><i class="fas fa-trash"></i></button>
            </div>
          </td>
        </tr>
        <tr>
          <td class="td-strong">12349</td>
          <td>Dian Pratama</td>
          <td>Teknik Informatika</td>
          <td>2020</td>
          <td>8</td>
          <td><span class="badge b-info">Lulus</span></td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-warning btn-xs"
                onclick="openEditMhs('12349','Dian Pratama','Teknik Informatika','2020','8','dian@mahasiswa.polibatam.ac.id')">
                <i class="fas fa-pen"></i>
              </button>
              <button class="btn btn-danger btn-xs" onclick="confirmDelete('Mahasiswa Dian Pratama')"><i class="fas fa-trash"></i></button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="pagination">
    <span class="pg-info">Menampilkan 5 dari 1.250 data</span>
    <div class="pg-btns">
      <div class="pg-btn pg-arr">‹</div>
      <div class="pg-btn active">1</div>
      <div class="pg-btn">2</div>
      <div class="pg-btn">3</div>
      <div class="pg-btn pg-arr">›</div>
    </div>
  </div>
</div>
@endsection

{{-- Tambah Mahasiswa --}}
<div id="mMhs" class="overlay">
  <div class="modal">
    <div class="modal-hd">
      <h4><i class="fas fa-user-graduate" style="color:var(--blue);margin-right:8px"></i>Tambah Mahasiswa</h4>
      <div class="modal-x" onclick="closeModal('mMhs')"><i class="fas fa-times"></i></div>
    </div>
    <form onsubmit="saveMhs(event)" novalidate>
      <div class="modal-bd">
        <div class="f-grid f-grid-2">
          <div><label class="f-lbl">NIM</label><input class="f-ctrl" name="nim" placeholder="Nomor Induk Mahasiswa" required></div>
          <div><label class="f-lbl">Nama Lengkap</label><input class="f-ctrl" name="nama" placeholder="Nama lengkap" required></div>
          <div>
            <label class="f-lbl">Program Studi</label>
            <select class="f-sel" name="prodi">
              <option>Teknik Informatika</option>
              <option>Teknik Elektro</option>
              <option>Manajemen Bisnis</option>
            </select>
          </div>
          <div>
            <label class="f-lbl">Angkatan</label>
            <select class="f-sel" name="angkatan">
              @for($y = date('Y'); $y >= 2020; $y--)
                <option value="{{ $y }}">{{ $y }}</option>
              @endfor
            </select>
          </div>
          <div>
            <label class="f-lbl">Semester</label>
            <select class="f-sel" name="semester">
              @for($i = 1; $i <= 8; $i++)
                <option value="{{ $i }}">{{ $i }}</option>
              @endfor
            </select>
          </div>
          <div><label class="f-lbl">Email</label><input class="f-ctrl" type="email" name="email" placeholder="email@polibatam.ac.id"></div>
        </div>
      </div>
      <div class="modal-ft">
        <button type="button" class="btn btn-ghost" onclick="closeModal('mMhs')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Mahasiswa --}}
<div id="eMhs" class="overlay">
  <div class="modal">
    <div class="modal-hd">
      <h4><i class="fas fa-pen" style="color:var(--warning);margin-right:8px"></i>Edit Mahasiswa</h4>
      <div class="modal-x" onclick="closeModal('eMhs')"><i class="fas fa-times"></i></div>
    </div>
    <form onsubmit="saveEditMhs(event)" novalidate>
      @method('PUT')
      <div class="modal-bd">
        <div class="f-grid f-grid-2">
          <div><label class="f-lbl">NIM</label><input class="f-ctrl" id="editMhsNim" name="nim" required></div>
          <div><label class="f-lbl">Nama Lengkap</label><input class="f-ctrl" id="editMhsNama" name="nama" required></div>
          <div>
            <label class="f-lbl">Program Studi</label>
            <select class="f-sel" id="editMhsProdi" name="prodi">
              <option>Teknik Informatika</option>
              <option>Teknik Elektro</option>
              <option>Manajemen Bisnis</option>
            </select>
          </div>
          <div>
            <label class="f-lbl">Angkatan</label>
            <select class="f-sel" id="editMhsAngkatan" name="angkatan">
              @for($y = date('Y'); $y >= 2020; $y--)
                <option value="{{ $y }}">{{ $y }}</option>
              @endfor
            </select>
          </div>
          <div>
            <label class="f-lbl">Semester</label>
            <select class="f-sel" id="editMhsSemester" name="semester">
              @for($i = 1; $i <= 8; $i++)
                <option value="{{ $i }}">{{ $i }}</option>
              @endfor
            </select>
          </div>
          <div><label class="f-lbl">Email</label><input class="f-ctrl" type="email" id="editMhsEmail" name="email"></div>
        </div>
      </div>
      <div class="modal-ft">
        <button type="button" class="btn btn-ghost" onclick="closeModal('eMhs')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
function saveMhs(e) {
  e.preventDefault();

  const data = {
    nim: document.getElementById('nim').value,
    nama: document.getElementById('nama').value,
    prodi: document.getElementById('prodi').value,
    angkatan: document.getElementById('angkatan').value,
    semester: document.getElementById('semester').value,
    email: document.getElementById('email').value
  };

  alert(
    "Mahasiswa berhasil ditambahkan (DEMO)\n\n" +
    "NIM: " + data.nim + "\n" +
    "Nama: " + data.nama
  );

  closeModal('mMhs');
}

function openEditMhs(nim, nama, prodi, angkatan, semester, email) {
  document.getElementById('editMhsNim').value      = nim;
  document.getElementById('editMhsNama').value     = nama;
  document.getElementById('editMhsProdi').value    = prodi;
  document.getElementById('editMhsAngkatan').value = angkatan;
  document.getElementById('editMhsSemester').value = semester;
  document.getElementById('editMhsEmail').value    = email;

  openModal('eMhs');
}

function saveEditMhs(e) {
  e.preventDefault();

  alert("Data mahasiswa berhasil diupdate (DEMO)");

  closeModal('eMhs');
}

function doDelete() {
  if (currentRow) {
    currentRow.style.transition = "0.3s";
    currentRow.style.opacity = "0";

    setTimeout(() => {
      currentRow.remove();
    }, 300);
  }

  closeModal('mDelete');
}
</script>