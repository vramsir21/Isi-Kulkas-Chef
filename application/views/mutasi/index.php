<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;">Riwayat Mutasi Stok</h2>
        <div class="page-header-sub">Pencatatan stok masuk, keluar, dan pemakaian masak secara atomik</div>
    </div>
    <a href="<?= base_url('mutasi/tambah'); ?>" class="btn btn-primary">+ Catat Mutasi</a>
</div>

<div class="card">
    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="table dataTable" data-dt-length="10,25,50,100">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Waktu</th>
                    <th>Bahan Makanan</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Sebelum</th>
                    <th>Sesudah</th>
                    <th>Catatan</th>
                    <th style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($records as $row) : ?>
                    <?php
                    $jenis_class = 'badge-warning';
                    if ($row->jenis === 'masuk')
                    {
                        $jenis_class = 'badge-success';
                    }
                    elseif ($row->jenis === 'pakai')
                    {
                        $jenis_class = 'badge-info';
                    }
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= html_escape(format_unix_id($row->created_at)); ?></td>
                        <td><strong><?= html_escape(format_title_text($row->nama_bahan)); ?></strong></td>
                        <td><span class="badge <?= $jenis_class; ?>"><?= html_escape(ucfirst($row->jenis)); ?></span></td>
                        <td><?= html_escape(format_qty($row->jumlah) . ' ' . $row->satuan); ?></td>
                        <td><?= html_escape(format_qty($row->stok_sebelum)); ?></td>
                        <td><strong><?= html_escape(format_qty($row->stok_sesudah)); ?></strong></td>
                        <td><?= html_escape(format_sentence_text($row->catatan)); ?></td>
                        <td>
                            <form method="post" action="<?= base_url('mutasi/hapus/' . encode_id($row->id)); ?>" data-confirm="Batalkan mutasi ini dan kembalikan stok?" style="display:inline;">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
