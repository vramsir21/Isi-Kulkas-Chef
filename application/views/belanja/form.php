<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = ($mode === 'edit' && !empty($record));
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;"><?= $is_edit ? 'Edit Item Belanja' : 'Tambah Item Belanja'; ?></h2>
        <div class="page-header-sub">Tambahkan kebutuhan belanja dapur secara manual atau kaitkan ke bahan kulkas</div>
    </div>
</div>

<div class="card" style="max-width:720px;">
    <form method="post" action="<?= $form_action; ?>">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="inputBahan" class="form-label">Tautkan ke Bahan Kulkas (Opsional)</label>
                <select name="bahan_id" id="inputBahan" class="form-control">
                    <option value="">-- Item Baru / Tidak Tertaut --</option>
                    <?php foreach ($bahan_list as $b) : ?>
                        <option value="<?= (int)$b->id; ?>" <?= ($is_edit && (int)$record->bahan_id === (int)$b->id) ? 'selected' : ''; ?>>
                            <?= html_escape(format_title_text($b->nama) . ' (' . $b->satuan . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="inputNamaItem" class="form-label">Nama Item Belanja <span style="color:#dc2626;">*</span></label>
                <input type="text" name="nama_item" id="inputNamaItem" class="form-control" value="<?= html_escape($is_edit ? $record->nama_item : ''); ?>" placeholder="Contoh: Minyak Goreng" required>
            </div>

            <div class="form-group">
                <label for="inputJumlah" class="form-label">Jumlah Beli <span style="color:#dc2626;">*</span></label>
                <input type="number" step="0.01" min="0.01" name="jumlah_beli" id="inputJumlah" class="form-control" value="<?= html_escape($is_edit ? $record->jumlah_beli : '1'); ?>" required>
            </div>

            <div class="form-group">
                <label for="inputSatuan" class="form-label">Satuan <span style="color:#dc2626;">*</span></label>
                <input type="text" name="satuan" id="inputSatuan" class="form-control" value="<?= html_escape($is_edit ? $record->satuan : 'pcs'); ?>" placeholder="liter / botol / kg / pcs" required>
            </div>

            <div class="form-group">
                <label for="inputPrioritas" class="form-label">Prioritas <span style="color:#dc2626;">*</span></label>
                <select name="prioritas" id="inputPrioritas" class="form-control" required>
                    <option value="tinggi" <?= ($is_edit && $record->prioritas === 'tinggi') ? 'selected' : ''; ?>>Tinggi (Segera)</option>
                    <option value="sedang" <?= (!$is_edit || $record->prioritas === 'sedang') ? 'selected' : ''; ?>>Sedang</option>
                    <option value="rendah" <?= ($is_edit && $record->prioritas === 'rendah') ? 'selected' : ''; ?>>Rendah</option>
                </select>
            </div>

            <div class="form-group form-group-full">
                <label for="inputCatatan" class="form-label">Catatan</label>
                <textarea name="catatan" id="inputCatatan" rows="3" class="form-control" placeholder="Merek pilihan atau catatan toko"><?= html_escape($is_edit ? (string)$record->catatan : ''); ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= base_url('belanja'); ?>" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>
