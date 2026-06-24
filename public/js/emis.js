$(function() {
    // Dark Mode
    const theme = localStorage.getItem('emis-theme') || 'light';
    $('html').attr('data-theme', theme);
    updateDarkModeIcon(theme);

    $('#darkModeToggle').on('click', function() {
        const current = $('html').attr('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        $('html').attr('data-theme', next);
        localStorage.setItem('emis-theme', next);
        updateDarkModeIcon(next);
    });

    function updateDarkModeIcon(t) {
        $('#darkModeToggle i').attr('class', t === 'dark' ? 'fas fa-sun' : 'fas fa-moon');
    }

    // Sidebar Toggle (mobile)
    $('#sidebarToggle').on('click', function() {
        $('#sidebar').toggleClass('show-mobile');
    });

    // Auto-hide alerts
    setTimeout(function() {
        $('.alert-dismissible').fadeOut(500, function() { $(this).remove(); });
    }, 5000);

    // Initialize DataTables
    if ($.fn.DataTable) {
        $('.data-table').each(function() {
            const table = $(this);
            const hasExport = table.data('export') !== undefined;
            const buttons = hasExport ? [
                { extend: 'copy', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'excel', className: 'btn btn-sm btn-outline-success' },
                { extend: 'pdf', className: 'btn btn-sm btn-outline-danger' },
                { extend: 'print', className: 'btn btn-sm btn-outline-info' }
            ] : [];

            table.DataTable({
                responsive: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
                dom: "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                     "<'row'<'col-sm-12'tr>>" +
                     "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                language: {
                    search: '<i class="fas fa-search"></i>',
                    searchPlaceholder: 'Search...',
                    lengthMenu: 'Show _MENU_ entries',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    infoEmpty: 'No entries',
                    infoFiltered: '(filtered from _MAX_ total)',
                },
                initComplete: function() {
                    if (hasExport) {
                        new $.fn.dataTable.Buttons(table, { buttons: buttons });
                        table.buttons().container().appendTo(table.closest('.dataTables_wrapper').find('.row:first'));
                    }
                }
            });
        });
    }

    // Delete confirmation with SweetAlert
    $(document).on('submit', '.delete-form', function(e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            showLoaderOnConfirm: true,
            preConfirm: function() {
                return new Promise(function(resolve) {
                    form.submit();
                    resolve();
                });
            }
        });
    });

    // Tooltip
    $('[data-bs-toggle="tooltip"]').tooltip();
});
