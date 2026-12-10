<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$site_name = isset($app_name) ? $app_name : 'Isi Kulkas Chef';
$flash_success = $this->session->flashdata('flash_success');
$flash_error = $this->session->flashdata('flash_error');
$identity_val = isset($identity_value) ? $identity_value : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - <?= html_escape($site_name); ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1><?= html_escape($site_name); ?></h1>
                <p>Masuk untuk mengelola stok bahan kulkas &amp; resep harian</p>
            </div>

            <?php if (!empty($flash_success)) : ?>
                <div class="alert alert-success"><?= html_escape($flash_success); ?></div>
            <?php endif; ?>
            <?php if (!empty($flash_error)) : ?>
                <div class="alert alert-danger"><?= html_escape($flash_error); ?></div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('auth/login'); ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="form-group">
                    <label for="inputIdentity" class="form-label">Email</label>
                    <input type="email" name="identity" id="inputIdentity" class="form-control" value="<?= html_escape($identity_val); ?>" placeholder="admin@example.com" required autofocus>
                </div>

                <div class="form-group">
                    <label for="inputPassword" class="form-label">Kata Sandi</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="inputPassword" class="form-control" placeholder="Masukkan kata sandi" required>
                        <button type="button" class="toggle-password" data-toggle-password="inputPassword" aria-label="Tampilkan password">Lihat</button>
                    </div>
                </div>

                <div class="form-group" style="display:flex;align-items:center;justify-content:space-between;">
                    <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:#475569;cursor:pointer;">
                        <input type="checkbox" name="remember" value="1"> Ingat saya
                    </label>
                    <a href="<?= base_url('auth/register'); ?>" style="font-size:13px;font-weight:600;">Buat akun baru</a>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Masuk</button>
            </form>

            <div class="demo-box">
                <strong>Akun Demo Siap Pakai:</strong><br>
                Admin: <code>admin@example.com</code> / <code>password</code><br>
                Member: <code>chef@example.com</code> / <code>password</code>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>
</html>
