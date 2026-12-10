<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="page-header">
    <div>
        <h2 style="font-size:20px;font-weight:700;">Rekomendasi Resep dari Isi Kulkas</h2>
        <div class="page-header-sub">Pencocokan otomatis berbasis bahan tersedia dengan prioritas penyelamatan bahan hampir kedaluwarsa</div>
    </div>
    <a href="<?= base_url('bahan'); ?>" class="btn btn-secondary">Kelola Bahan Kulkas</a>
</div>

<?php if (!empty($expiring_items)) : ?>
<div class="alert alert-warning">
    <strong>Prioritas Selamatkan (&lt; 3 Hari Kedaluwarsa):</strong>
    <?php
    $exp_names = array();
    foreach ($expiring_items as $e)
    {
        $sisa = hitung_hari_kedaluwarsa($e->tanggal_kedaluwarsa);
        $ket = ($sisa === 0) ? 'hari ini' : $sisa . ' hari lagi';
        $exp_names[] = html_escape(format_title_text($e->nama)) . ' (' . $ket . ')';
    }
    echo implode(', ', $exp_names);
    ?>
</div>
<?php endif; ?>

<div class="card">
    <form method="get" action="<?= base_url('resep'); ?>" class="filter-bar" style="margin-bottom:0;padding-bottom:0;border-bottom:none;">
        <div class="filter-item">
            <label for="filterMode" class="form-label">Mode Tampilan</label>
            <select name="mode" id="filterMode" class="form-control">
                <option value="semua" <?= ($filters['mode'] === 'semua') ? 'selected' : ''; ?>>Semua Resep Terurut</option>
                <option value="prioritas" <?= ($filters['mode'] === 'prioritas') ? 'selected' : ''; ?>>Selamatkan Bahan Hampir Kedaluwarsa</option>
                <option value="siap_masak" <?= ($filters['mode'] === 'siap_masak') ? 'selected' : ''; ?>>Siap Masak (100% Bahan Ada)</option>
            </select>
        </div>

        <div class="filter-item" style="flex-grow:1;">
            <label for="filterQ" class="form-label">Cari Nama Resep</label>
            <input type="text" name="q" id="filterQ" class="form-control" value="<?= html_escape($filters['q']); ?>" placeholder="Contoh: bayam, ayam, telur, tahu">
        </div>

        <div class="btn-group-inline">
            <button type="submit" class="btn btn-dark">Cari Resep</button>
            <a href="<?= base_url('resep'); ?>" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</div>

<?php if (empty($recipes)) : ?>
    <div class="card">
        <p style="color:#64748b;">Tidak ditemukan resep yang sesuai filter saat ini.</p>
    </div>
<?php else : ?>
    <div class="grid-2">
        <?php foreach ($recipes as $r) : ?>
            <div class="recipe-card">
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:8px;">
                        <div>
                            <h3 style="font-size:16px;font-weight:700;color:#0f172a;"><?= html_escape($r['nama']); ?></h3>
                            <div style="font-size:12px;color:#64748b;margin-top:2px;">
                                <?= html_escape($r['kategori']); ?> &bull; <?= (int)$r['waktu_menit']; ?> menit &bull; <?= (int)$r['porsi']; ?> porsi &bull; <?= html_escape($r['tingkat']); ?>
                            </div>
                        </div>
                        <span class="badge <?= ($r['match_percent'] === 100) ? 'badge-success' : (($r['match_percent'] >= 60) ? 'badge-info' : 'badge-neutral'); ?>">
                            Cocok <?= (int)$r['match_percent']; ?>%
                        </span>
                    </div>

                    <?php if ($r['expiring_used_count'] > 0) : ?>
                        <div style="margin-bottom:10px;">
                            <span class="badge badge-warning">Menyelamatkan <?= (int)$r['expiring_used_count']; ?> bahan hampir kedaluwarsa</span>
                        </div>
                    <?php endif; ?>

                    <div style="margin-bottom:10px;font-size:13px;">
                        <strong>Bahan Tersedia di Kulkas:</strong>
                        <?php if (empty($r['matched_items'])) : ?>
                            <span style="color:#64748b;">Belum ada</span>
                        <?php else : ?>
                            <ul style="padding-left:18px;margin-top:4px;">
                                <?php foreach ($r['matched_items'] as $mi) : ?>
                                    <li>
                                        <?= html_escape($mi['nama_kulkas']); ?> (<?= html_escape($mi['stok_text']); ?>)
                                        <?php if ($mi['is_expiring']) : ?>
                                            <span class="badge badge-warning">Segera exp</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($r['missing_items'])) : ?>
                        <div style="margin-bottom:10px;font-size:13px;">
                            <strong style="color:#b91c1c;">Bahan Kurang:</strong>
                            <span><?= html_escape(implode(', ', $r['missing_items'])); ?></span>
                        </div>
                    <?php endif; ?>

                    <details style="font-size:13px;margin-top:8px;">
                        <summary style="cursor:pointer;font-weight:700;color:#15803d;">Lihat Langkah Memasak</summary>
                        <ol class="recipe-steps" style="margin-top:8px;">
                            <?php foreach ($r['langkah'] as $step) : ?>
                                <li><?= html_escape($step); ?></li>
                            <?php endforeach; ?>
                        </ol>
                        <div style="margin-top:6px;font-size:12px;color:#475569;"><strong>Tips:</strong> <?= html_escape($r['tips']); ?></div>
                    </details>
                </div>

                <?php if (!empty($r['missing_items'])) : ?>
                    <form method="post" action="<?= base_url('resep/tambah_belanja'); ?>" style="border-top:1px solid #e2e8f0;padding-top:10px;">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <?php foreach ($r['missing_items'] as $miss) : ?>
                            <input type="hidden" name="items[]" value="<?= html_escape($miss); ?>">
                        <?php endforeach; ?>
                        <button type="submit" class="btn btn-sm btn-secondary">+ Masukkan Bahan Kurang ke Daftar Belanja</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card" style="margin-top:20px;">
    <div class="card-header">
        <div class="card-title">Asisten Chef AI (Hook Opsional)</div>
        <span class="badge <?= $ai_configured ? 'badge-success' : 'badge-neutral'; ?>">
            <?= $ai_configured ? 'API Key Terkonfigurasi' : 'Mode Mandiri Lokal'; ?>
        </span>
    </div>
    <p style="font-size:13px;color:#475569;margin-bottom:12px;">
        Jika <code>AI_API_KEY</code> diisi di berkas <code>.env</code>, Anda dapat meminta variasi resep tambahan berbasis AI. Tanpa API key, mesin pencocokan resep lokal di atas tetap bekerja penuh.
    </p>
    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <input type="text" id="inputAiPref" class="form-control" style="max-width:380px;" placeholder="Preferensi opsional (misal: pedas, berkuah, rendah minyak)">
        <button type="button" id="btnAiSaran" class="btn btn-dark">Minta Saran AI</button>
    </div>
    <div id="aiResultBox" style="margin-top:12px;font-size:13px;"></div>
</div>

<?php
$csrf_name = $this->security->get_csrf_token_name();
$csrf_hash = $this->security->get_csrf_hash();
$ai_url = base_url('resep/ai_saran');
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('btnAiSaran');
    var box = document.getElementById('aiResultBox');
    if (!btn || !box) { return; }
    btn.addEventListener('click', function () {
        box.innerHTML = '<div class="alert alert-info">Memproses permintaan...</div>';
        var formData = new FormData();
        formData.append('<?= $csrf_name; ?>', '<?= $csrf_hash; ?>');
        formData.append('preferensi', document.getElementById('inputAiPref').value);

        fetch('<?= $ai_url; ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(function (res) { return res.json(); })
        .then(function (json) {
            if (!json.status) {
                box.innerHTML = '<div class="alert alert-warning">' + (json.message || 'Layanan AI belum aktif.') + '</div>';
                return;
            }
            var html = '<div class="alert alert-success">' + json.message + '</div>';
            if (json.data && Array.isArray(json.data.recipes) && json.data.recipes.length > 0) {
                json.data.recipes.forEach(function (rec) {
                    html += '<div class="card" style="margin-bottom:10px;"><strong>' + (rec.nama || 'Resep AI') + '</strong></div>';
                });
            } else if (json.data && json.data.raw_text) {
                html += '<pre style="white-space:pre-wrap;background:#f8fafc;padding:12px;border:1px solid #e2e8f0;border-radius:6px;">' + json.data.raw_text + '</pre>';
            }
            box.innerHTML = html;
        })
        .catch(function () {
            box.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan saat menghubungi endpoint AI.</div>';
        });
    });
});
</script>
