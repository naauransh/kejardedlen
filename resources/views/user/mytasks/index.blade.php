@extends('layouts.app')

@section('title', 'My Task index')

@section('header-title', 'My Task')

@section('content')
<main class="dash-content">
 
      <!-- Banner deadline -->
      <div class="dash-alert tk-alert">
        <svg class="ic"><use href="#i-clock"/></svg>
        1 tugas mendekati deadline
        <a href="#" class="tk-alert-btn">Lihat</a>
      </div>
 
      <!-- Filter cepat -->
      <div class="tk-filter">
        <a href="#" class="tk-chip">
          <svg class="ic"><use href="#i-clock"/></svg>
          Mendekati (1)
        </a>
        <span class="tk-filter-note">Lihat loading</span>
      </div>
 
      <!-- Pencarian + filter + tombol tambah -->
      <div class="tk-toolbar">
        <label class="tk-search">
          <svg class="ic"><use href="#i-search"/></svg>
          <input type="text" placeholder="Cari judul tugas..." aria-label="Cari judul tugas">
        </label>
 
        <select class="tk-select" aria-label="Filter status">
          <option>Semua</option>
          <option>Belum</option>
          <option>Proses</option>
          <option>Selesai</option>
        </select>
 
        <select class="tk-select" aria-label="Filter prioritas">
          <option>Semua</option>
          <option>Tinggi</option>
          <option>Sedang</option>
          <option>Rendah</option>
        </select>
 
        <a href="{{ route('user.mytasks.create') }}" class="tk-add">
          <svg class="ic"><use href="#i-plus"/></svg>
          Tambah Tugas
        </a>
      </div>
 
      <!-- Daftar tugas -->
      <section class="tk-grid">
 
        <!-- Kartu 1: mendesak, status Belum -->
        <article class="tk-card tk-urgent">
          <div class="tk-head">
            <span class="tk-prio tk-prio-high">Tinggi</span>
          </div>
          <h3 class="tk-title"><a href="task-detail.html" class="tk-link">Revisi proposal skripsi</a></h3>
          <p class="tk-desc">Perbaiki latar belakang dan rumusan masalah.</p>
          <div class="tk-meta">
            <span class="tk-badge tk-badge-warn"><svg class="ic"><use href="#i-clock"/></svg>2 hari lagi</span>
            <span class="tk-date">5 Nov 2026</span>
          </div>
          <div class="tk-sub">
            <span>Sub-task 1/5</span><b>20%</b>
          </div>
          <div class="tk-progress"><i style="--p:20%"></i></div>
          <div class="tk-seg">
            <button type="button" class="active">Belum</button>
            <button type="button">Proses</button>
            <button type="button">Selesai</button>
          </div>
          <div class="tk-actions">
            <a href="{{ route('user.mytasks.edit') }}" class="tk-act tk-act-edit"><svg class="ic"><use href="#i-edit"/></svg>Edit</a>
            <button type="button" class="tk-act tk-act-del" data-open-delete><svg class="ic"><use href="#i-trash"/></svg>Hapus</button>
          </div>
        </article>
 
        <!-- Kartu 2: selesai -->
        <article class="tk-card tk-done">
          <div class="tk-head">
            <span class="tk-prio tk-prio-mid">Sedang</span>
          </div>
          <h3 class="tk-title"><a href="task-detail.html" class="tk-link">Bayar kos</a></h3>
          <p class="tk-desc">Transfer pembayaran bulan ini.</p>
          <div class="tk-meta">
            <span class="tk-badge tk-badge-done"><svg class="ic"><use href="#i-check"/></svg>Selesai</span>
            <span class="tk-date">31 Okt 2026</span>
          </div>
          <div class="tk-sub">
            <span>Sub-task 2/2</span><b>100%</b>
          </div>
          <div class="tk-progress"><i style="--p:100%"></i></div>
          <div class="tk-seg">
            <button type="button">Belum</button>
            <button type="button">Proses</button>
            <button type="button" class="active">Selesai</button>
          </div>
          <div class="tk-actions">
            <a href="edit-task.html" class="tk-act tk-act-edit"><svg class="ic"><use href="#i-edit"/></svg>Edit</a>
            <button type="button" class="tk-act tk-act-del" data-open-delete><svg class="ic"><use href="#i-trash"/></svg>Hapus</button>
          </div>
        </article>
 
        <!-- Kartu 3: proses -->
        <article class="tk-card">
          <div class="tk-head">
            <span class="tk-prio tk-prio-mid">Sedang</span>
          </div>
          <h3 class="tk-title"><a href="task-detail.html" class="tk-link">Belajar Eloquent</a></h3>
          <p class="tk-desc">Pelajari relasi model dan query builder.</p>
          <div class="tk-meta">
            <span class="tk-badge"><svg class="ic"><use href="#i-clock"/></svg>13 hari lagi</span>
            <span class="tk-date">16 Nov 2026</span>
          </div>
          <div class="tk-sub">
            <span>Sub-task 4/6</span><b>67%</b>
          </div>
          <div class="tk-progress"><i style="--p:67%"></i></div>
          <div class="tk-seg">
            <button type="button">Belum</button>
            <button type="button" class="active">Proses</button>
            <button type="button">Selesai</button>
          </div>
          <div class="tk-actions">
            <a href="edit-task.html" class="tk-act tk-act-edit"><svg class="ic"><use href="#i-edit"/></svg>Edit</a>
            <button type="button" class="tk-act tk-act-del" data-open-delete><svg class="ic"><use href="#i-trash"/></svg>Hapus</button>
          </div>
        </article>
 
        <!-- Kartu 4: selesai -->
        <article class="tk-card tk-done">
          <div class="tk-head">
            <span class="tk-prio tk-prio-low">Rendah</span>
          </div>
          <h3 class="tk-title"><a href="task-detail.html" class="tk-link">Olahraga pagi</a></h3>
          <p class="tk-desc">Lari pagi tiga putaran.</p>
          <div class="tk-meta">
            <span class="tk-badge tk-badge-done"><svg class="ic"><use href="#i-check"/></svg>Selesai</span>
            <span class="tk-date">3 Nov 2026</span>
          </div>
          <div class="tk-sub">
            <span>Sub-task 3/3</span><b>100%</b>
          </div>
          <div class="tk-progress"><i style="--p:100%"></i></div>
          <div class="tk-seg">
            <button type="button">Belum</button>
            <button type="button">Proses</button>
            <button type="button" class="active">Selesai</button>
          </div>
          <div class="tk-actions">
            <a href="edit-task.html" class="tk-act tk-act-edit"><svg class="ic"><use href="#i-edit"/></svg>Edit</a>
            <button type="button" class="tk-act tk-act-del" data-open-delete><svg class="ic"><use href="#i-trash"/></svg>Hapus</button>
          </div>
        </article>
 
        <!-- Kartu 5: belum -->
        <article class="tk-card">
          <div class="tk-head">
            <span class="tk-prio tk-prio-low">Rendah</span>
          </div>
          <h3 class="tk-title"><a href="task-detail.html" class="tk-link">Beli kado ulang tahun</a></h3>
          <p class="tk-desc">Cari kado untuk sahabat akhir pekan ini.</p>
          <div class="tk-meta">
            <span class="tk-badge"><svg class="ic"><use href="#i-clock"/></svg>21 hari lagi</span>
            <span class="tk-date">24 Nov 2026</span>
          </div>
          <div class="tk-sub">
            <span>Sub-task 0/2</span><b>0%</b>
          </div>
          <div class="tk-progress"><i style="--p:0%"></i></div>
          <div class="tk-seg">
            <button type="button" class="active">Belum</button>
            <button type="button">Proses</button>
            <button type="button">Selesai</button>
          </div>
          <div class="tk-actions">
            <a href="edit-task.html" class="tk-act tk-act-edit"><svg class="ic"><use href="#i-edit"/></svg>Edit</a>
            <button type="button" class="tk-act tk-act-del" data-open-delete><svg class="ic"><use href="#i-trash"/></svg>Hapus</button>
          </div>
        </article>
 
      </section>
 
    </main>
@endsection