<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'AdminLTE CI4' ?></title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.2/css/all.min.css">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- AdminLTE 3 (CDN via JSDelivr) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>
    </nav>
    <!-- /Navbar -->

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="#" class="brand-link">
            <span class="brand-text font-weight-light">Wilayah App</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">

                    <li class="nav-item">
                        <a href="/kota" class="nav-link <?= uri_string() == 'kota' ? 'active' : '' ?>">
                            <i class="nav-icon fas fa-city"></i>
                            <p>Kota</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/provinsi" class="nav-link <?= uri_string() == 'provinsi' ? 'active' : '' ?>"></a>
                            <i class="nav-icon fas fa-map"></i>
                            <p>Provinsi</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>

    </aside>
    <!-- /Sidebar -->

    <!-- Content -->
    <div class="content-wrapper p-4">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Footer -->
    <footer class="main-footer text-center">
        <strong>Wilayah App © 2025</strong>
    </footer>

</div>

<!-- jQuery -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE JS -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
