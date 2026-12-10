<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$site_name = isset($app_name) ? $app_name : 'Isi Kulkas Chef';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($site_name); ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body class="auth-page">
    <div style="max-width:720px;margin:0 auto;">
        <div class="card" style="padding:32px;">
            <div style="margin-bottom:18px;">
                <span class="badge badge-success">Aplikasi Dapur &amp; Kulkas</span>
                <h1 style="font-size:26px;margin-top:10px;color:#0f172a;"><?= html_escape($site_name); ?></h1>
                <p style="color:#475569;margin-top:8px;">Pantau stok bahan makanan di kulkas, deteksi bahan yang hampir kedaluwarsa sebelum terbuang, kelola daftar belanja otomatis, dan temukan rekomendasi resep dari bahan yang tersedia.</p>
            </div>
            <div class="grid-3" style="margin-top:20px;">
                <div class="kpi-card kpi-success">
                    <div class="kpi-label">Pantau Stok</div>
                    <div style="font-size:13px;color:#334155;margin-top:6px;">Catat stok masuk, keluar, dan pemakaian harian secara atomik.</div>
                </div>
                <div class="kpi-card kpi-warning">
                    <div class="kpi-label">Peringatan Kedaluwarsa</div>
                    <div style="font-size:13px;color:#334155;margin-top:6px;">Deteksi otomatis bahan kurang dari 3 hari agar segera diolah.</div>
                </div>
                <div class="kpi-card kpi-info">
                    <div class="kpi-label">Rekomendasi Resep</div>
                    <div style="font-size:13px;color:#334155;margin-top:6px;">Cocokkan isi kulkas dengan katalog resep rumahan + hook AI opsional.</div>
                </div>
            </div>
            <div class="btn-group-inline" style="margin-top:8px;">
                <a href="<?= base_url('auth/login'); ?>" class="btn btn-primary">Masuk ke Aplikasi</a>
                <a href="<?= base_url('auth/register'); ?>" class="btn btn-secondary">Daftar Akun Baru</a>
            </div>
        </div>
    </div>
</body>
</html>
