<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= html_escape($title); ?></title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #000000; padding: 8px 10px; font-size: 11pt; }
        th { background-color: #e2e8f0; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .header-title { font-size: 14pt; font-weight: bold; text-align: center; margin-bottom: 4px; }
        .header-meta { font-size: 10pt; color: #475569; text-align: center; margin-bottom: 14px; }
    </style>
</head>
<body>
    <div class="header-title"><?= html_escape(strtoupper($title)); ?></div>
    <div class="header-meta">Waktu Ekspor: <?= html_escape($exported_at); ?> | Oleh: <?= html_escape($exported_by); ?></div>

    <?php if ($report_type === 'bahan') : ?>
        <table>
            <thead>
                <tr>
                    <th style="width:40px;">No</th>
                    <th>Nama Bahan</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Stok Min</th>
                    <th>Lokasi</th>
                    <th>Kedaluwarsa</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($records as $row) : ?>
                    <?php $badge = status_bahan_badge($row->stok, $row->stok_minimum, $row->tanggal_kedaluwarsa); ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= html_escape(format_title_text($row->nama)); ?></td>
                        <td><?= html_escape(format_title_text($row->nama_kategori)); ?></td>
                        <td class="text-right"><?= html_escape(format_qty($row->stok)); ?></td>
                        <td><?= html_escape($row->satuan); ?></td>
                        <td class="text-right"><?= html_escape(format_qty($row->stok_minimum)); ?></td>
                        <td><?= html_escape(format_title_text($row->lokasi_simpan)); ?></td>
                        <td class="text-center"><?= html_escape(format_date_id($row->tanggal_kedaluwarsa)); ?></td>
                        <td class="text-center"><?= html_escape($badge['label']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <table>
            <thead>
                <tr>
                    <th style="width:40px;">No</th>
                    <th>Nama Item</th>
                    <th>Jumlah</th>
                    <th>Satuan</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($records as $row) : ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= html_escape(format_title_text($row->nama_item)); ?></td>
                        <td class="text-right"><?= html_escape(format_qty($row->jumlah_beli)); ?></td>
                        <td><?= html_escape($row->satuan); ?></td>
                        <td class="text-center"><?= html_escape(ucfirst($row->prioritas)); ?></td>
                        <td class="text-center"><?= ($row->status === 'dibeli') ? 'Sudah Dibeli' : 'Belum Dibeli'; ?></td>
                        <td><?= html_escape(format_sentence_text($row->catatan)); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
