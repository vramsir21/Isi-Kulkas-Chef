<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;">Kategori Bahan Makanan</h2>
        <div class="page-header-sub">Kelompokkan isi kulkas agar pencarian dan pelaporan rapi</div>
    </div>
    <a href="<?= base_url('kategori/tambah'); ?>" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<div class="card">
    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="table dataTable" data-dt-length="10,25,50,100">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Warna</th>
                    <th>Jumlah Bahan</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($records as $row) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= html_escape(format_title_text($row->nama)); ?></strong></td>
                        <td><?= html_escape(format_sentence_text($row->deskripsi)); ?></td>
                        <td>
                            <span class="color-swatch" style="background-color:<?= html_escape($row->warna); ?>;"></span>
                            <code><?= html_escape($row->warna); ?></code>
                        </td>
                        <td><?= (int)$row->total_bahan; ?> item</td>
                        <td>
                            <div class="btn-group-inline">
                                <a href="<?= base_url('kategori/edit/' . encode_id($row->id)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <form method="post" action="<?= base_url('kategori/hapus/' . encode_id($row->id)); ?>" data-confirm="Hapus kategori ini?" style="display:inline;">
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
