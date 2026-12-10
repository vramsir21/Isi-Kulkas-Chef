<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;">Catat Mutasi Stok</h2>
        <div class="page-header-sub">Tambah stok baru atau catat bahan yang dipakai memasak</div>
    </div>
</div>

<div class="card" style="max-width:680px;">
    <form method="post" action="<?= $form_action; ?>">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

        <div class="form-group">
            <label for="inputBahan" class="form-label">Pilih Bahan Makanan <span style="color:#dc2626;">*</span></label>
            <select name="bahan_id" id="inputBahan" class="form-control" required>
                <option value="">-- Pilih Bahan --</option>
                <?php foreach ($bahan_list as $b) : ?>
                    <option value="<?= (int)$b->id; ?>" <?= ((int)$selected_bahan_id === (int)$b->id) ? 'selected' : ''; ?>>
                        <?= html_escape(format_title_text($b->nama) . ' (Stok: ' . format_qty($b->stok) . ' ' . $b->satuan . ')'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="inputJenis" class="form-label">Jenis Mutasi <span style="color:#dc2626;">*</span></label>
                <select name="jenis" id="inputJenis" class="form-control" required>
                    <option value="pakai">Pakai (Dipakai Memasak)</option>
                    <option value="masuk">Masuk (Tambah Stok / Belanja)</option>
                    <option value="keluar">Keluar (Buang / Rusak / Lainnya)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="inputJumlah" class="form-label">Jumlah <span style="color:#dc2626;">*</span></label>
                <input type="number" step="0.01" min="0.01" name="jumlah" id="inputJumlah" class="form-control" value="1" required>
            </div>
        </div>

        <div class="form-group">
            <label for="inputCatatan" class="form-label">Catatan</label>
            <textarea name="catatan" id="inputCatatan" rows="3" class="form-control" placeholder="Contoh: Dipakai masak tumis bayam makan siang"></textarea>
        </div>

        <div class="form-actions">
            <a href="<?= base_url('mutasi'); ?>" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>
