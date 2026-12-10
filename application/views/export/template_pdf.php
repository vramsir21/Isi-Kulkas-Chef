<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= html_escape($title); ?></title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; padding: 20px; margin: 0; font-size: 10pt; }
        .kop { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 16px; }
        .kop h2 { margin: 0 0 4px 0; font-size: 14pt; }
        .kop p { margin: 0; font-size: 9pt; color: #475569; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 14px; font-size: 9pt; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 9px; }
        th { background-color: #f1f5f9; font-weight: bold; text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="kop">
        <h2><?= html_escape(strtoupper($title)); ?></h2>
        <p>Isi Kulkas Chef &mdash; Sistem Manajemen Bahan Makanan &amp; Resep</p>
    </div>

    <div class="meta">
        <div>Dicetak oleh: <strong><?= html_escape($printed_by); ?></strong></div>
        <div>Waktu Cetak: <strong><?= html_escape($printed_at); ?></strong></div>
    </div>

    <?php if ($report_type === 'bahan') : ?>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width:36px;">No</th>
                    <th>Nama Bahan</th>
                    <th>Kategori</th>
                    <th class="text-right">Stok</th>
                    <th>Lokasi</th>
                    <th class="text-center">Kedaluwarsa</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($records as $row) : ?>
                    <?php $badge = status_bahan_badge($row->stok, $row->stok_minimum, $row->tanggal_kedaluwarsa); ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= html_escape(format_title_text($row->nama)); ?></td>
                        <td><?= html_escape(format_title_text($row->nama_kategori)); ?></td>
                        <td class="text-right"><?= html_escape(format_qty($row->stok) . ' ' . $row->satuan); ?></td>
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
                    <th class="text-center" style="width:36px;">No</th>
                    <th>Nama Item</th>
                    <th class="text-right">Jumlah Beli</th>
                    <th class="text-center">Prioritas</th>
                    <th class="text-center">Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($records as $row) : ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= html_escape(format_title_text($row->nama_item)); ?></td>
                        <td class="text-right"><?= html_escape(format_qty($row->jumlah_beli) . ' ' . $row->satuan); ?></td>
                        <td class="text-center"><?= html_escape(ucfirst($row->prioritas)); ?></td>
                        <td class="text-center"><?= ($row->status === 'dibeli') ? 'Sudah Dibeli' : 'Belum Dibeli'; ?></td>
                        <td><?= html_escape(format_sentence_text($row->catatan)); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="no-print" style="margin-top:24px;text-align:center;">
        <button onclick="window.print();" style="padding:9px 18px;font-weight:bold;background-color:#15803d;color:#fff;border:none;border-radius:6px;cursor:pointer;">Cetak Dokumen PDF</button>
        <button onclick="window.close();" style="padding:9px 18px;background-color:#e2e8f0;color:#334155;border:none;border-radius:6px;cursor:pointer;margin-left:8px;">Tutup</button>
    </div>
</body>
</html>
