$(document).ready(function () {
    $(document).on('click', '[data-toggle-password]', function () {
        var targetId = $(this).attr('data-toggle-password');
        var inputEl = document.getElementById(targetId);
        if (!inputEl) {
            return;
        }
        var isHidden = inputEl.getAttribute('type') === 'password';
        inputEl.setAttribute('type', isHidden ? 'text' : 'password');
        $(this).text(isHidden ? 'Tutup' : 'Lihat');
        $(this).attr('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
    });

    $(document).on('click', '#btnMobileSidebar', function () {
        $('#sidebarPanel').toggleClass('open');
    });

    $(document).on('submit', 'form[data-confirm]', function (e) {
        var msg = $(this).attr('data-confirm') || 'Apakah Anda yakin ingin melanjutkan?';
        if (!window.confirm(msg)) {
            e.preventDefault();
            return false;
        }
        return true;
    });

    if ($.fn.DataTable) {
        $('.dataTable').each(function () {
            var $table = $(this);
            var rawLengths = $table.attr('data-dt-length');
            var lengthValues = [10, 25, 50, 100];
            var lengthLabels = [10, 25, 50, 100];

            if (rawLengths) {
                var parsed = rawLengths.split(',').map(function (item) {
                    return parseInt($.trim(item), 10);
                }).filter(function (num) {
                    return !isNaN(num) && num !== 0;
                });

                if (parsed.length > 0) {
                    lengthValues = parsed;
                    lengthLabels = parsed.map(function (num) {
                        return num === -1 ? 'Semua' : num;
                    });
                }
            }

            var storageKey = 'dtPanjang:' + window.location.pathname;
            var savedLen = parseInt(window.localStorage.getItem(storageKey), 10);
            var initialLen = lengthValues.indexOf(savedLen) !== -1 ? savedLen : lengthValues[0];

            var dt = $table.DataTable({
                responsive: true,
                pageLength: initialLen,
                lengthMenu: [lengthValues, lengthLabels],
                columnDefs: [
                    { targets: 0, orderable: false, searchable: false },
                    { targets: -1, orderable: false, searchable: false }
                ],
                order: [],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ada data yang cocok',
                    paginate: {
                        previous: '<',
                        next: '>'
                    }
                },
                drawCallback: function () {
                    var api = this.api();
                    var pageInfo = api.page.info();
                    api.column(0, { search: 'applied', order: 'applied', page: 'current' }).nodes().each(function (cell, i) {
                        cell.innerHTML = pageInfo.start + i + 1;
                    });
                }
            });

            $table.on('length.dt', function (e, settings, len) {
                try {
                    window.localStorage.setItem(storageKey, String(len));
                } catch (err) {
                }
            });
        });
    }
});
