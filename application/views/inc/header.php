<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$page_title = isset($title) ? $title : 'Dashboard';
$site_name = isset($app_name) ? $app_name : (defined('APP_NAME') ? APP_NAME : 'Isi Kulkas Chef');
$actor_name = 'Pengguna';
if (isset($current_user) && !empty($current_user))
{
    $raw_actor = trim((string)$current_user->first_name . ' ' . (string)$current_user->last_name);
    if ($raw_actor === '')
    {
        $raw_actor = (string)$current_user->username;
    }
    $actor_name = format_title_text($raw_actor);
}
$flash_success = $this->session->flashdata('flash_success');
$flash_error = $this->session->flashdata('flash_error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($page_title); ?> - <?= html_escape($site_name); ?></title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>
<div class="layout-wrapper">
    <?php $this->load->view('inc/sidebar'); ?>
    <div class="content-area">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" id="btnMobileSidebar" class="mobile-menu-btn" aria-label="Buka menu navigasi">Menu</button>
                <div class="topbar-title"><?= html_escape($page_title); ?></div>
            </div>
            <div class="topbar-right">
                <span class="user-pill">Halo, <strong><?= html_escape($actor_name); ?></strong></span>
                <form method="post" action="<?= base_url('auth/logout'); ?>" style="display:inline;">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                </form>
            </div>
        </header>
        <main class="main-content">
            <div class="container">
                <?php if (!empty($flash_success)) : ?>
                    <div class="alert alert-success"><?= html_escape($flash_success); ?></div>
                <?php endif; ?>
                <?php if (!empty($flash_error)) : ?>
                    <div class="alert alert-danger"><?= html_escape($flash_error); ?></div>
                <?php endif; ?>
