<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;">Daftar Belanja Kulkas</h2>
        <div class="page-header-sub">
            <?= (int)$belum_count; ?> item belum dibeli &bull; <?= (int)$dibeli_count; ?> item sudah dibeli
        </div>
    </div>
    <div class="btn-group-inline">
        <form method="post" action="<?= base_url('belanja/generate_otomatis'); ?>" style="display:inline;">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            <button type="submit" class="btn btn-dark">Buat Otomatis dari Stok Menipis</button>
        </form>
        <a href="<?= base_url('belanja/tambah'); ?>" class="btn btn-primary">+ Tambah Manual</a>
    </div>
</div>

<div class="card">
    <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
    <div class="table-responsive">
        <table class="table dataTable" data-dt-length="10,25,50,100">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Nama Item</th>
                    <th>Jumlah Beli</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Catatan</th>
                    <th style="width:240px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($records as $row) : ?>
                    <?php
                    $hash = encode_id($row->id);
                    $prio_class = 'badge-neutral';
                    if ($row->prioritas === 'tinggi')
                    {
                        $prio_class = 'badge-danger';
                    }
                    elseif ($row->prioritas === 'sedang')
                    {
                        $prio_class = 'badge-warning';
                    }
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <strong><?= html_escape(format_title_text($row->nama_item)); ?></strong>
                            <?php if (!empty($row->nama_bahan_terkait)) : ?>
                                <div style="font-size:11px;color:#64748b;">Terkait stok: <?= html_escape(format_qty($row->stok_sekarang) . ' ' . $row->satuan); ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= html_escape(format_qty($row->jumlah_beli) . ' ' . $row->satuan); ?></td>
                        <td><span class="badge <?= $prio_class; ?>"><?= html_escape(ucfirst($row->prioritas)); ?></span></td>
                        <td>
                            <span class="badge <?= ($row->status === 'dibeli') ? 'badge-success' : 'badge-info'; ?>">
                                <?= ($row->status === 'dibeli') ? 'Sudah Dibeli' : 'Belum Dibeli'; ?>
                            </span>
                        </td>
                        <td><?= html_escape(format_sentence_text($row->catatan)); ?></td>
                        <td>
                            <div class="btn-group-inline">
                                <form method="post" action="<?= base_url('belanja/status/' . $hash); ?>" style="display:inline;">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                    <?php if ($row->status === 'belum' && !empty($row->bahan_id)) : ?>
                                        <input type="hidden" name="restock" value="1">
                                        <button type="submit" class="btn btn-sm btn-primary">Dibeli &amp; +Stok</button>
                                    <?php else : ?>
                                        <button type="submit" class="btn btn-sm btn-info">
                                            <?= ($row->status === 'belum') ? 'Tandai Dibeli' : 'Batal Dibeli'; ?>
                                        </button>
                                    <?php endif; ?>
                                </form>
                                <a href="<?= base_url('belanja/edit/' . $hash); ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <form method="post" action="<?= base_url('belanja/hapus/' . $hash); ?>" data-confirm="Hapus item belanja ini?" style="display:inline;">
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
