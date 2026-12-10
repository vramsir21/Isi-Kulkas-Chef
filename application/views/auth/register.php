<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$site_name = isset($app_name) ? $app_name : 'Isi Kulkas Chef';
$flash_success = $this->session->flashdata('flash_success');
$flash_error = $this->session->flashdata('flash_error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - <?= html_escape($site_name); ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Daftar Akun Baru</h1>
                <p>Mulai catat isi kulkas dan kurangi bahan terbuang</p>
            </div>

            <?php if (!empty($flash_success)) : ?>
                <div class="alert alert-success"><?= html_escape($flash_success); ?></div>
            <?php endif; ?>
            <?php if (!empty($flash_error)) : ?>
                <div class="alert alert-danger"><?= html_escape($flash_error); ?></div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('auth/register'); ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="form-group">
                    <label for="inputFirstName" class="form-label">Nama Lengkap</label>
                    <input type="text" name="first_name" id="inputFirstName" class="form-control" value="<?= set_value('first_name'); ?>" placeholder="Contoh: Budi Santoso" required>
                </div>

                <div class="form-group">
                    <label for="inputUsername" class="form-label">Username</label>
                    <input type="text" name="username" id="inputUsername" class="form-control" value="<?= set_value('username'); ?>" placeholder="Minimal 4 karakter (huruf/angka)" required>
                </div>

                <div class="form-group">
                    <label for="inputEmail" class="form-label">Email</label>
                    <input type="email" name="email" id="inputEmail" class="form-control" value="<?= set_value('email'); ?>" placeholder="nama@email.com" required>
                </div>

                <div class="form-group">
                    <label for="inputRegPassword" class="form-label">Kata Sandi</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="inputRegPassword" class="form-control" placeholder="Minimal 8 karakter" required>
                        <button type="button" class="toggle-password" data-toggle-password="inputRegPassword" aria-label="Tampilkan password">Lihat</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="inputRegPasswordConfirm" class="form-label">Konfirmasi Kata Sandi</label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirm" id="inputRegPasswordConfirm" class="form-control" placeholder="Ulangi kata sandi" required>
                        <button type="button" class="toggle-password" data-toggle-password="inputRegPasswordConfirm" aria-label="Tampilkan password">Lihat</button>
                    </div>
                </div>

                <div class="form-actions" style="justify-content:space-between;margin-top:12px;padding-top:12px;">
                    <a href="<?= base_url('auth/login'); ?>" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>
</html>
