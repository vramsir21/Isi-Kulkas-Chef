<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = ($mode === 'edit' && !empty($record));
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;"><?= $is_edit ? 'Edit Bahan Makanan' : 'Tambah Bahan Makanan'; ?></h2>
        <div class="page-header-sub">Lengkapi detail bahan, batas stok minimum, dan tanggal kedaluwarsa</div>
    </div>
</div>

<div class="card" style="max-width:860px;">
    <form method="post" action="<?= $form_action; ?>" enctype="multipart/form-data">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="inputNama" class="form-label">Nama Bahan <span style="color:#dc2626;">*</span></label>
                <input type="text" name="nama" id="inputNama" class="form-control" value="<?= html_escape($is_edit ? $record->nama : ''); ?>" placeholder="Contoh: Bayam Segar" required>
            </div>

            <div class="form-group">
                <label for="inputKategori" class="form-label">Kategori <span style="color:#dc2626;">*</span></label>
                <select name="kategori_id" id="inputKategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($kategori_list as $kat) : ?>
                        <option value="<?= (int)$kat->id; ?>" <?= ($is_edit && (int)$record->kategori_id === (int)$kat->id) ? 'selected' : ''; ?>>
                            <?= html_escape(format_title_text($kat->nama)); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if (!$is_edit) : ?>
            <div class="form-group">
                <label for="inputStok" class="form-label">Stok Awal <span style="color:#dc2626;">*</span></label>
                <input type="number" step="0.01" min="0" name="stok" id="inputStok" class="form-control" value="1" required>
            </div>
            <?php else : ?>
            <div class="form-group">
                <label class="form-label">Stok Saat Ini</label>
                <input type="text" class="form-control" value="<?= html_escape(format_qty($record->stok) . ' ' . $record->satuan); ?>" disabled>
                <div class="form-help">Perubahan jumlah stok dilakukan melalui menu Mutasi Stok agar tercatat di riwayat.</div>
            </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="inputSatuan" class="form-label">Satuan <span style="color:#dc2626;">*</span></label>
                <input type="text" name="satuan" id="inputSatuan" class="form-control" value="<?= html_escape($is_edit ? $record->satuan : 'pcs'); ?>" placeholder="gram / buah / ikat / botol / butir" required>
            </div>

            <div class="form-group">
                <label for="inputStokMin" class="form-label">Stok Minimum Peringatan <span style="color:#dc2626;">*</span></label>
                <input type="number" step="0.01" min="0" name="stok_minimum" id="inputStokMin" class="form-control" value="<?= html_escape($is_edit ? $record->stok_minimum : '1'); ?>" required>
            </div>

            <div class="form-group">
                <label for="inputExp" class="form-label">Tanggal Kedaluwarsa</label>
                <input type="date" name="tanggal_kedaluwarsa" id="inputExp" class="form-control" value="<?= html_escape($is_edit && !empty($record->tanggal_kedaluwarsa) ? $record->tanggal_kedaluwarsa : ''); ?>">
            </div>

            <div class="form-group">
                <label for="inputLokasi" class="form-label">Lokasi Simpan <span style="color:#dc2626;">*</span></label>
                <select name="lokasi_simpan" id="inputLokasi" class="form-control" required>
                    <?php foreach ($lokasi_list as $lok) : ?>
                        <option value="<?= html_escape($lok); ?>" <?= ($is_edit && $record->lokasi_simpan === $lok) ? 'selected' : ''; ?>>
                            <?= html_escape($lok); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="inputFoto" class="form-label">Foto Bahan (Opsional, JPG/PNG/WEBP maks 2MB)</label>
                <input type="file" name="foto" id="inputFoto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <?php if ($is_edit && !empty($record->foto_path)) : ?>
                    <div class="form-help">Foto saat ini tersedia. Unggah file baru jika ingin mengganti.</div>
                <?php endif; ?>
            </div>

            <div class="form-group form-group-full">
                <label for="inputCatatan" class="form-label">Catatan Penyimpanan</label>
                <textarea name="catatan" id="inputCatatan" rows="3" class="form-control" placeholder="Catatan kondisi atau rencana pengolahan"><?= html_escape($is_edit ? (string)$record->catatan : ''); ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= base_url('bahan'); ?>" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>
