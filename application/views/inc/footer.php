            </div>
        </main>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<?php if (!empty($load_chartjs)) : ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<?php endif; ?>
<script src="<?= base_url('assets/js/app.js'); ?>"></script>
<?php if (!empty($inline_page_script)) : ?>
<?= $inline_page_script; ?>
<?php endif; ?>
</body>
</html>
