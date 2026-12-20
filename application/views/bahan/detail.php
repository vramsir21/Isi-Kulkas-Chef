<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$badge = status_bahan_badge($record->stok, $record->stok_minimum, $record->tanggal_kedaluwarsa);
$hash = encode_id($record->id);
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;"><?= html_escape(format_title_text($record->nama)); ?></h2>
        <div class="page-header-sub">Detail informasi bahan makanan dan riwayat mutasi stok</div>
    </div>
    <div class="btn-group-inline">
        <a href="<?= base_url('bahan'); ?>" class="btn btn-secondary">Kembali</a>
        <a href="<?= base_url('mutasi/tambah?bahan=' . $hash); ?>" class="btn btn-info">+ Catat Mutasi</a>
        <a href="<?= base_url('bahan/edit/' . $hash); ?>" class="btn btn-primary">Edit Bahan</a>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Informasi Bahan</div>
            <span class="badge <?= html_escape($badge['class']); ?>"><?= html_escape($badge['label']); ?></span>
        </div>
        <table class="table">
            <tbody>
                <tr>
                    <th style="width:180px;">Kategori</th>
                    <td><?= html_escape(format_title_text($record->nama_kategori)); ?></td>
                </tr>
                <tr>
                    <th>Stok Saat Ini</th>
                    <td><strong><?= html_escape(format_qty($record->stok) . ' ' . $record->satuan); ?></strong></td>
                </tr>
                <tr>
                    <th>Stok Minimum</th>
                    <td><?= html_escape(format_qty($record->stok_minimum) . ' ' . $record->satuan); ?></td>
                </tr>
                <tr>
                    <th>Lokasi Simpan</th>
                    <td><?= html_escape(format_title_text($record->lokasi_simpan)); ?></td>
                </tr>
                <tr>
                    <th>Tanggal Kedaluwarsa</th>
                    <td><?= html_escape(format_date_id($record->tanggal_kedaluwarsa)); ?></td>
                </tr>
                <tr>
                    <th>Catatan</th>
                    <td><?= html_escape(format_sentence_text($record->catatan)); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Foto Bahan (Privat &amp; Terproteksi)</div>
        </div>
        <?php if (!empty($record->foto_path)) : ?>
            <img src="<?= html_escape(file_serve_url('bahan', $record->foto_path)); ?>" alt="<?= html_escape($record->nama); ?>" class="detail-foto">
        <?php else : ?>
            <p style="color:#64748b;font-size:13px;">Belum ada foto yang diunggah untuk bahan ini.</p>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Riwayat Mutasi Bahan Ini</div>
    </div>
    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="table dataTable" data-dt-length="10,25,50">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Waktu</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Stok Sebelum</th>
                    <th>Stok Sesudah</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($mutasi_list as $m) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= html_escape(format_unix_id($m->created_at)); ?></td>
                        <td><span class="badge <?= ($m->jenis === 'masuk') ? 'badge-success' : 'badge-warning'; ?>"><?= html_escape(ucfirst($m->jenis)); ?></span></td>
                        <td><?= html_escape(format_qty($m->jumlah) . ' ' . $m->satuan); ?></td>
                        <td><?= html_escape(format_qty($m->stok_sebelum)); ?></td>
                        <td><?= html_escape(format_qty($m->stok_sesudah)); ?></td>
                        <td><?= html_escape(format_sentence_text($m->catatan)); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
