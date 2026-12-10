<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;">Ekspor Laporan Kulkas &amp; Belanja</h2>
        <div class="page-header-sub">Unduh rekap data dalam format Excel (.xls) atau cetak PDF siap arsip</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Laporan Stok Bahan Kulkas</div>
            <span class="badge badge-info"><?= count($bahan_records); ?> item</span>
        </div>
        <p style="font-size:13px;color:#475569;margin-bottom:16px;">
            Mencakup seluruh bahan makanan aktif, kategori, jumlah stok saat ini, stok minimum, lokasi simpan, dan tanggal kedaluwarsa.
        </p>
        <div class="btn-group-inline">
            <a href="<?= base_url('export/excel'); ?>" class="btn btn-primary">Unduh Excel (.xls)</a>
            <a href="<?= base_url('export/pdf'); ?>" target="_blank" class="btn btn-dark">Buka Cetak PDF</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Laporan Daftar Belanja</div>
            <span class="badge badge-info"><?= count($belanja_records); ?> item</span>
        </div>
        <p style="font-size:13px;color:#475569;margin-bottom:16px;">
            Mencakup daftar item belanja, jumlah kebutuhan, tingkat prioritas, status pembelian, dan catatan tambahan.
        </p>
        <div class="btn-group-inline">
            <a href="<?= base_url('export/belanja_excel'); ?>" class="btn btn-primary">Unduh Excel (.xls)</a>
            <a href="<?= base_url('export/belanja_pdf'); ?>" target="_blank" class="btn btn-dark">Buka Cetak PDF</a>
        </div>
    </div>
</div>
