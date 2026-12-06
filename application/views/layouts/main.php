<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= isset($page_title) ? html_escape($page_title) . ' — Manajemen Barang' : 'Manajemen Barang Gudang'; ?></title>
    <meta name="description" content="Sistem Manajemen Barang dan Inventaris Gudang Real-Time">
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon.ico'); ?>">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.min.css">

    <!-- Tailwind CSS CLI + Design System -->
    <link rel="stylesheet" href="<?= base_url('assets/css/tailwind.css?v=' . (file_exists(FCPATH . 'assets/css/tailwind.css') ? filemtime(FCPATH . 'assets/css/tailwind.css') : '3.0.0')); ?>">

    <script>
        // Tab-scoped session guard: if opened in a fresh tab without login, force redirect to logout
        if (!sessionStorage.getItem('mb_tab_auth')) {
            window.location.replace('<?= site_url("logout"); ?>');
        }

        // Inline early script to set theme without flash (Multi-Palette 6 Themes)
        (function() {
            var validThemes = ['light', 'dark', 'sepia', 'navy', 'oled', 'forest'];
            var savedTheme = localStorage.getItem('theme') || 'system';
            var effectiveTheme = savedTheme === 'system'
                ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                : (validThemes.indexOf(savedTheme) !== -1 ? savedTheme : 'light');
            document.documentElement.setAttribute('data-bs-theme', effectiveTheme);
        })();
        window.BASE_URL = '<?= rtrim(base_url(), '/') . '/'; ?>';
        window.CSRF_TOKEN_NAME = '<?= $csrf_token_name ?? 'csrf_token'; ?>';
        window.CSRF_HASH = '<?= $csrf_hash ?? ''; ?>';
        window.USER_ROLE = '<?= html_escape($user_role ?? ($user['role'] ?? 'petugas')); ?>';
    </script>
</head>
<body>
    <div class="app-wrapper">
        <!-- Sidebar Navigation -->
        <?php $this->load->view('partials/sidebar'); ?>
        <div class="sidebar-backdrop"></div>

        <!-- Main Content Wrapper -->
        <div class="app-main">
            <!-- Header Bar -->
            <?php $this->load->view('partials/header'); ?>

            <!-- Page Body View -->
            <main class="app-content">
                <noscript>
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="mb-alert mb-alert-success mb-4" role="alert">
                            <i class="bi bi-check-circle-fill text-lg shrink-0"></i>
                            <div class="flex-1"><?= html_escape($this->session->flashdata('success')); ?></div>
                            <button type="button" class="text-current opacity-70 hover:opacity-100" data-mb-dismiss="alert" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="mb-alert mb-alert-danger mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill text-lg shrink-0"></i>
                            <div class="flex-1"><?= html_escape($this->session->flashdata('error')); ?></div>
                            <button type="button" class="text-current opacity-70 hover:opacity-100" data-mb-dismiss="alert" aria-label="Close"><i class="bi bi-x-lg"></i></button>
                        </div>
                    <?php endif; ?>
                </noscript>

                <?php $this->load->view($content_view); ?>
            </main>

            <!-- Footer -->
            <?php $this->load->view('partials/footer'); ?>
        </div>
    </div>

    <!-- Mobile Bottom Navigation Dock (Visible on Tablets & Phones) -->
    <?php $this->load->view('partials/bottom_nav'); ?>

    <!-- Vanilla JS UI Kit (Modals, Dropdowns, Tabs, Alerts) -->
    <script src="<?= base_url('assets/js/ui-kit.js?v=' . (file_exists(FCPATH . 'assets/js/ui-kit.js') ? filemtime(FCPATH . 'assets/js/ui-kit.js') : '3.0.0')); ?>"></script>

    <!-- Chart.js 4.4 UMD -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.all.min.js"></script>

    <!-- Theme JS -->
    <script src="<?= base_url('assets/js/theme.js?v=' . (file_exists(FCPATH . 'assets/js/theme.js') ? filemtime(FCPATH . 'assets/js/theme.js') : '3.0.0')); ?>"></script>

    <!-- Flash Data Server Transfer -->
    <script>
        window.FLASH_DATA = {
            success: <?= json_encode($this->session->flashdata('success')); ?>,
            error: <?= json_encode($this->session->flashdata('error')); ?>,
            warning: <?= json_encode($this->session->flashdata('warning')); ?>,
            info: <?= json_encode($this->session->flashdata('info')); ?>
        };
    </script>

    <!-- CRUD Pop-up & Interactive Alert Handler -->
    <script src="<?= base_url('assets/js/crud-alerts.js?v=' . (file_exists(FCPATH . 'assets/js/crud-alerts.js') ? filemtime(FCPATH . 'assets/js/crud-alerts.js') : '3.0.0')); ?>"></script>

    <!-- Optional Page Specific Scripts -->
    <?php if (isset($extra_js)): ?>
        <?php foreach ($extra_js as $js): ?>
            <script src="<?= base_url($js . '?v=' . (file_exists(FCPATH . $js) ? filemtime(FCPATH . $js) : '3.0.0')); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
