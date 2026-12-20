<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;">Daftar Bahan Makanan di Kulkas</h2>
        <div class="page-header-sub">Kelola stok, lokasi simpan, foto bahan, dan tanggal kedaluwarsa</div>
    </div>
    <div class="btn-group-inline">
        <a href="<?= base_url('export/excel'); ?>" class="btn btn-secondary">Ekspor Excel</a>
        <a href="<?= base_url('bahan/tambah'); ?>" class="btn btn-primary">+ Tambah Bahan</a>
    </div>
</div>

<div class="card">
    <form method="get" action="<?= base_url('bahan'); ?>" class="filter-bar">
        <div class="filter-item">
            <label for="filterKategori" class="form-label">Kategori</label>
            <select name="kategori" id="filterKategori" class="form-control">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategori_list as $kat) : ?>
                    <?php $kat_hash = encode_id($kat->id); ?>
                    <option value="<?= html_escape($kat_hash); ?>" <?= ($selected_kategori_hash === $kat_hash) ? 'selected' : ''; ?>>
                        <?= html_escape(format_title_text($kat->nama)); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-item">
            <label for="filterLokasi" class="form-label">Lokasi Simpan</label>
            <select name="lokasi" id="filterLokasi" class="form-control">
                <option value="">Semua Lokasi</option>
                <?php foreach ($lokasi_list as $lok) : ?>
                    <option value="<?= html_escape($lok); ?>" <?= ($filters['lokasi_simpan'] === $lok) ? 'selected' : ''; ?>>
                        <?= html_escape($lok); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-item">
            <label for="filterStatus" class="form-label">Kondisi</label>
            <select name="status" id="filterStatus" class="form-control">
                <option value="">Semua Kondisi</option>
                <option value="segera" <?= ($filters['status'] === 'segera') ? 'selected' : ''; ?>>Segera Kedaluwarsa (&lt; 3 Hari)</option>
                <option value="kedaluwarsa" <?= ($filters['status'] === 'kedaluwarsa') ? 'selected' : ''; ?>>Sudah Kedaluwarsa</option>
                <option value="menipis" <?= ($filters['status'] === 'menipis') ? 'selected' : ''; ?>>Stok Menipis / Habis</option>
            </select>
        </div>

        <div class="btn-group-inline">
            <button type="submit" class="btn btn-dark">Terapkan Filter</button>
            <a href="<?= base_url('bahan'); ?>" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="table dataTable" data-dt-length="10,25,50,100">
            <thead>
                <tr>
                    <th style="width:45px;">No</th>
                    <th style="width:60px;">Foto</th>
                    <th>Nama Bahan</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Lokasi</th>
                    <th>Kedaluwarsa</th>
                    <th>Status</th>
                    <th style="width:210px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($records as $row) : ?>
                    <?php
                    $badge = status_bahan_badge($row->stok, $row->stok_minimum, $row->tanggal_kedaluwarsa);
                    $hash = encode_id($row->id);
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <?php if (!empty($row->foto_path)) : ?>
                                <img src="<?= html_escape(file_serve_url('bahan', $row->foto_path)); ?>" alt="<?= html_escape($row->nama); ?>" class="thumb-foto">
                            <?php else : ?>
                                <div class="thumb-placeholder">Foto</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= base_url('bahan/detail/' . $hash); ?>" style="font-weight:700;color:#0f172a;">
                                <?= html_escape(format_title_text($row->nama)); ?>
                            </a>
                            <div style="font-size:11px;color:#64748b;">Min: <?= html_escape(format_qty($row->stok_minimum) . ' ' . $row->satuan); ?></div>
                        </td>
                        <td><?= html_escape(format_title_text($row->nama_kategori)); ?></td>
                        <td><strong><?= html_escape(format_qty($row->stok) . ' ' . $row->satuan); ?></strong></td>
                        <td><?= html_escape(format_title_text($row->lokasi_simpan)); ?></td>
                        <td><?= html_escape(format_date_id($row->tanggal_kedaluwarsa)); ?></td>
                        <td><span class="badge <?= html_escape($badge['class']); ?>"><?= html_escape($badge['label']); ?></span></td>
                        <td>
                            <div class="btn-group-inline">
                                <a href="<?= base_url('mutasi/tambah?bahan=' . $hash); ?>" class="btn btn-sm btn-info">Mutasi</a>
                                <a href="<?= base_url('bahan/edit/' . $hash); ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <form method="post" action="<?= base_url('bahan/hapus/' . $hash); ?>" data-confirm="Hapus bahan ini dari kulkas?" style="display:inline;">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
