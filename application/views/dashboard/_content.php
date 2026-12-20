<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;color:#0f172a;">Ringkasan Isi Kulkas</h2>
        <div class="page-header-sub">Pantau stok bahan, batas kedaluwarsa, dan kebutuhan belanja harian</div>
    </div>
    <div class="btn-group-inline">
        <a href="<?= base_url('bahan/tambah'); ?>" class="btn btn-primary">+ Tambah Bahan</a>
        <a href="<?= base_url('resep'); ?>" class="btn btn-dark">Rekomendasi Resep</a>
    </div>
</div>

<div class="grid-kpi">
    <div class="kpi-card kpi-success">
        <div class="kpi-label">Total Bahan Aktif</div>
        <div class="kpi-value"><?= (int)$kpi['total_bahan']; ?></div>
        <div class="kpi-note"><a href="<?= base_url('bahan'); ?>">Lihat semua bahan</a></div>
    </div>
    <div class="kpi-card kpi-warning">
        <div class="kpi-label">Segera Kedaluwarsa (&lt; 3 Hr)</div>
        <div class="kpi-value"><?= (int)$kpi['segera_kedaluwarsa']; ?></div>
        <div class="kpi-note"><a href="<?= base_url('bahan?status=segera'); ?>">Prioritaskan dimasak</a></div>
    </div>
    <div class="kpi-card kpi-danger">
        <div class="kpi-label">Sudah Kedaluwarsa</div>
        <div class="kpi-value"><?= (int)$kpi['sudah_kedaluwarsa']; ?></div>
        <div class="kpi-note"><a href="<?= base_url('bahan?status=kedaluwarsa'); ?>">Segera periksa &amp; bersihkan</a></div>
    </div>
    <div class="kpi-card kpi-info">
        <div class="kpi-label">Stok Menipis / Habis</div>
        <div class="kpi-value"><?= (int)$kpi['stok_menipis']; ?></div>
        <div class="kpi-note"><a href="<?= base_url('belanja'); ?>"><?= (int)$kpi['belanja_aktif']; ?> item di daftar belanja</a></div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Distribusi Bahan per Kategori</div>
        </div>
        <div class="chart-box">
            <canvas id="chartKategori"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <div class="card-title">Distribusi Bahan per Lokasi Simpan</div>
        </div>
        <div class="chart-box">
            <canvas id="chartLokasi"></canvas>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Peringatan Kedaluwarsa (&le; 2 Hari &amp; Lewat)</div>
            <a href="<?= base_url('resep?mode=prioritas'); ?>" class="btn btn-sm btn-warning">Cari Resep Penyelamat</a>
        </div>
        <?php if (empty($peringatan_exp)) : ?>
            <p style="color:#64748b;font-size:13px;">Tidak ada bahan yang mendekati kedaluwarsa saat ini.</p>
        <?php else : ?>
            <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
        <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Bahan</th>
                            <th>Stok</th>
                            <th>Kedaluwarsa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($peringatan_exp as $item) : ?>
                            <?php $badge = status_bahan_badge($item->stok, $item->stok_minimum, $item->tanggal_kedaluwarsa); ?>
                            <tr>
                                <td>
                                    <a href="<?= base_url('bahan/detail/' . encode_id($item->id)); ?>" style="font-weight:600;color:#0f172a;">
                                        <?= html_escape(format_title_text($item->nama)); ?>
                                    </a>
                                    <div style="font-size:11px;color:#64748b;"><?= html_escape(format_title_text($item->lokasi_simpan)); ?></div>
                                </td>
                                <td><?= html_escape(format_qty($item->stok) . ' ' . $item->satuan); ?></td>
                                <td><?= html_escape(format_date_id($item->tanggal_kedaluwarsa)); ?></td>
                                <td><span class="badge <?= html_escape($badge['class']); ?>"><?= html_escape($badge['label']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Bahan Stok Menipis / Habis</div>
            <form method="post" action="<?= base_url('belanja/generate_otomatis'); ?>" style="display:inline;">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <button type="submit" class="btn btn-sm btn-primary">Buat Daftar Belanja</button>
            </form>
        </div>
        <?php if (empty($stok_menipis)) : ?>
            <p style="color:#64748b;font-size:13px;">Semua stok bahan berada di atas batas minimum.</p>
        <?php else : ?>
            <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
        <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Bahan</th>
                            <th>Stok</th>
                            <th>Minimum</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stok_menipis as $item) : ?>
                            <tr>
                                <td><strong><?= html_escape(format_title_text($item->nama)); ?></strong></td>
                                <td>
                                    <span class="badge <?= ((float)$item->stok <= 0) ? 'badge-danger' : 'badge-warning'; ?>">
                                        <?= html_escape(format_qty($item->stok) . ' ' . $item->satuan); ?>
                                    </span>
                                </td>
                                <td><?= html_escape(format_qty($item->stok_minimum) . ' ' . $item->satuan); ?></td>
                                <td>
                                    <a href="<?= base_url('mutasi/tambah?bahan=' . encode_id($item->id)); ?>" class="btn btn-sm btn-secondary">+ Stok</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Aktivitas Mutasi Stok Terbaru</div>
        <a href="<?= base_url('mutasi'); ?>" class="btn btn-sm btn-secondary">Lihat Semua Mutasi</a>
    </div>
    <?php if (empty($mutasi_terbaru)) : ?>
        <p style="color:#64748b;font-size:13px;">Belum ada riwayat mutasi stok.</p>
    <?php else : ?>
        <p class="mobile-scroll-hint">Geser tabel ke kiri/kanan untuk melihat seluruh kolom.</p>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Bahan</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Perubahan Stok</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mutasi_terbaru as $m) : ?>
                        <?php
                        $jenis_class = 'badge-neutral';
                        if ($m->jenis === 'masuk')
                        {
                            $jenis_class = 'badge-success';
                        }
                        elseif ($m->jenis === 'pakai')
                        {
                            $jenis_class = 'badge-info';
                        }
                        else
                        {
                            $jenis_class = 'badge-warning';
                        }
                        ?>
                        <tr>
                            <td><?= html_escape(format_unix_id($m->created_at)); ?></td>
                            <td><strong><?= html_escape(format_title_text($m->nama_bahan)); ?></strong></td>
                            <td><span class="badge <?= $jenis_class; ?>"><?= html_escape(ucfirst($m->jenis)); ?></span></td>
                            <td><?= html_escape(format_qty($m->jumlah) . ' ' . $m->satuan); ?></td>
                            <td><?= html_escape(format_qty($m->stok_sebelum) . ' -> ' . format_qty($m->stok_sesudah)); ?></td>
                            <td><?= html_escape(format_sentence_text($m->catatan)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
