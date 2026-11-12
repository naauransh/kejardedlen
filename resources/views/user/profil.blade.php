@extends('layouts.app')

@section('title', 'Profil')

@section('header-title', 'Profil')

@section('content')
<!-- ===== KONTEN UTAMA ===== -->
<main class="dash-content">
 
      <div class="pf-layout">
 
        <!-- Ringkasan akun (kiri) -->
        <aside class="pf-summary">
          <span class="pf-avatar" aria-hidden="true">NM</span>
          <h2 class="pf-name">Naura Mantep</h2>
          <p class="pf-email">naura@gmail.com</p>
 
          <div class="pf-stats">
            <div><strong>5</strong><span>Total</span></div>
            <div><strong>1</strong><span>Proses</span></div>
            <div><strong>2</strong><span>Selesai</span></div>
          </div>
        </aside>
 
        <!-- Form (kanan) -->
        <form class="pf-card" action="#" method="post">
 
          <h2 class="pf-title">Profil saya</h2>
          <p class="pf-sub">Perbarui informasi akunmu.</p>
 
          <div class="pf-grid">
            <div class="pf-field">
              <label for="nama">Nama</label>
              <input type="text" id="nama" name="nama" value="Naura Mantep" autocomplete="name" required>
            </div>
 
            <div class="pf-field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" value="naura@gmail.com" autocomplete="email" required>
            </div>
          </div>
 
          <!-- Ganti password -->
          <section class="pf-section">
            <h3>Ganti password</h3>
            <p class="pf-section-sub">Kosongkan kalau kamu tidak ingin mengganti password.</p>
 
            <div class="pf-grid">
              <div class="pf-field">
                <label for="password-lama">Password lama</label>
                <input type="password" id="password-lama" name="password_lama" autocomplete="current-password">
              </div>
 
              <div class="pf-field">
                <label for="password-baru">Password baru</label>
                <input type="password" id="password-baru" name="password_baru" autocomplete="new-password">
                <p class="pf-help">Minimal 8 karakter.</p>
              </div>
            </div>
          </section>
 
          <div class="pf-actions">
            <button type="submit" class="pf-save">Simpan perubahan</button>
          </div>
 
        </form>
 
      </div>
 
    </main>
@endsection