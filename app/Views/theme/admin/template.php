<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-name"  content="<?= csrf_token() ?>">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BMIS | <?= isset($title) ? esc($title) : 'Dashboard' ?></title>

    <!-- AdminLTE (kept for Bootstrap grid/utilities + DataTables compat) -->
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/dist/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css') ?>">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">

    <!-- External CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/toastr/toastr.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Design System (Loaded ABSOLUTE LAST to override everything) -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bmis-design-system.css') ?>?v=<?= time() ?>">

    <!-- Final overrides — these load AFTER everything else -->
    <style>
        /* Kill AdminLTE layout */
        .main-sidebar, .main-header, .content-wrapper, .main-footer { display:none !important; }
        /* Force our design system on body */
        body {
            font-family: 'DM Sans', sans-serif !important;
            background-color: #f3f4f6 !important;
            color: #1f2937 !important;
            overflow-x: hidden;
        }
    </style>
</head>

<body>

    <?= $this->include('theme/admin/navbar') ?>

    <?php
    $role = strtolower(session()->get('role') ?? 'staff');
    if ($role === 'admin') {
        echo $this->include('theme/admin/sidebar');
    }
    ?>

    <main class="bmis-main">
        <?= $this->renderSection('content') ?>
    </main>

    <footer style="margin-left:var(--sidebar-w);padding:16px 24px;font-size:11px;color:var(--ink-soft);border-top:.5px solid var(--border);background:var(--white);">
        <strong>Copyright &copy; <?= date('Y') ?> <a href="#" style="color:var(--c-teal);text-decoration:none;">Glenn IT Solutions</a></strong>
        &nbsp;·&nbsp; BMIS v2.0
    </footer>

<!-- Scripts -->
<script>window.baseUrl = '<?= base_url() ?>' + (('<?= base_url() ?>'.endsWith('/')) ? '' : '/');</script>
<script src="<?= base_url('assets/adminlte/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- DataTables -->
<script src="<?= base_url('assets/adminlte/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script defer src="<?= base_url('assets/adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script defer src="<?= base_url('assets/adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>

<!-- External -->
<script defer src="<?= base_url('assets/adminlte/plugins/toastr/toastr.min.js') ?>"></script>
<script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script defer src="<?= base_url('js/blotter/notifications.js') ?>"></script>

<?= $this->renderSection('scripts') ?>

<script>
// Mobile sidebar toggle
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('mainSidebar');
    if (window.innerWidth <= 768 && sidebar) {
        // Add a toggle button on mobile
        const toggler = document.createElement('button');
        toggler.innerHTML = '<i class="fas fa-bars"></i>';
        toggler.className = 'tb-icon-btn';
        toggler.style.cssText = 'position:fixed;top:10px;left:10px;z-index:1050;';
        toggler.onclick = () => sidebar.classList.toggle('open');
        document.body.appendChild(toggler);
    }
});

// AJAX CSRF
$(document).ajaxSend(function(e, xhr, options) {
    if (options.type && options.type.toUpperCase() === 'POST') {
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    }
});

// Prevent double submit
$(document).on('submit', 'form', function() {
    const $form = $(this);
    if ($form.data('submitted') === true) return false;
    $form.data('submitted', true);
});
</script>
</body>
</html>