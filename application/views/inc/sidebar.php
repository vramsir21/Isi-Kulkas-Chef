<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$seg1 = strtolower((string)$this->uri->segment(1));
$site_name = isset($app_name) ? $app_name : (defined('APP_NAME') ? APP_NAME : 'Isi Kulkas Chef');
?>
<aside id="sidebarPanel" class="sidebar-panel">
    <a href="<?= base_url('dashboard'); ?>" class="sidebar-brand">
        <span class="sidebar-brand-title"><?= html_escape($site_name); ?></span>
        <span class="sidebar-brand-sub">Manajemen Kulkas &amp; Resep</span>
    </a>
    <ul class="sidebar-menu">
        <li class="sidebar-section-label">Utama</li>
        <li>
            <a href="<?= base_url('dashboard'); ?>" class="<?= ($seg1 === 'dashboard' || $seg1 === '') ? 'active' : ''; ?>">Dashboard</a>
        </li>

        <li class="sidebar-section-label">Inventaris Kulkas</li>
        <li>
            <a href="<?= base_url('bahan'); ?>" class="<?= ($seg1 === 'bahan') ? 'active' : ''; ?>">Bahan Makanan</a>
        </li>
        <li>
            <a href="<?= base_url('kategori'); ?>" class="<?= ($seg1 === 'kategori') ? 'active' : ''; ?>">Kategori Bahan</a>
        </li>
        <li>
            <a href="<?= base_url('mutasi'); ?>" class="<?= ($seg1 === 'mutasi') ? 'active' : ''; ?>">Mutasi Stok</a>
        </li>

        <li class="sidebar-section-label">Dapur &amp; Belanja</li>
        <li>
            <a href="<?= base_url('belanja'); ?>" class="<?= ($seg1 === 'belanja') ? 'active' : ''; ?>">Daftar Belanja</a>
        </li>
        <li>
            <a href="<?= base_url('resep'); ?>" class="<?= ($seg1 === 'resep') ? 'active' : ''; ?>">Rekomendasi Resep</a>
        </li>
        <li>
            <a href="<?= base_url('export'); ?>" class="<?= ($seg1 === 'export') ? 'active' : ''; ?>">Ekspor Laporan</a>
        </li>
    </ul>
    <div class="sidebar-footer">
        &copy; <?= date('Y'); ?> <?= html_escape($site_name); ?>
    </div>
</aside>
