<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = ($mode === 'edit' && !empty($record));
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;"><?= $is_edit ? 'Edit Kategori Bahan' : 'Tambah Kategori Bahan'; ?></h2>
        <div class="page-header-sub">Atur nama kategori dan warna label untuk grafik kulkas</div>
    </div>
</div>

<div class="card" style="max-width:680px;">
    <form method="post" action="<?= $form_action; ?>">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

        <div class="form-group">
            <label for="inputNama" class="form-label">Nama Kategori <span style="color:#dc2626;">*</span></label>
            <input type="text" name="nama" id="inputNama" class="form-control" value="<?= html_escape($is_edit ? $record->nama : ''); ?>" placeholder="Contoh: Sayuran &amp; Buah" required>
        </div>

        <div class="form-group">
            <label for="inputDeskripsi" class="form-label">Deskripsi</label>
            <input type="text" name="deskripsi" id="inputDeskripsi" class="form-control" value="<?= html_escape($is_edit ? (string)$record->deskripsi : ''); ?>" placeholder="Keterangan singkat isi kategori">
        </div>

        <div class="form-group">
            <label for="inputWarna" class="form-label">Warna Label <span style="color:#dc2626;">*</span></label>
            <input type="color" name="warna" id="inputWarna" class="form-control" style="width:90px;height:40px;padding:4px;" value="<?= html_escape($is_edit ? $record->warna : '#15803d'); ?>" required>
        </div>

        <div class="form-actions">
            <a href="<?= base_url('kategori'); ?>" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>
