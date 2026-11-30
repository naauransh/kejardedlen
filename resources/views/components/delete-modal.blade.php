<!-- ===== MODAL HAPUS TERPUSAT ===== -->
<div class="modal" id="confirm-modal" aria-hidden="true">
  <div class="modal-box modal-sm" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-desc">

    <button type="button" class="modal-close" data-close-confirm aria-label="Tutup">×</button>

    <h3 id="confirm-title">Yakin?</h3>
    <p class="modal-sub" id="confirm-desc">Tindakan ini tidak bisa dibatalkan.</p>

    <div class="modal-actions">
      <button type="button" class="btn-cancel" data-close-confirm>Batal</button>
      
      <!-- Form untuk eksekusi method DELETE di Laravel -->
      <form id="delete-form" action="" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-send" id="confirm-ok">Hapus</button>
      </form>
    </div>
  </div>
</div>