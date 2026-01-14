<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin | Warung Toko Des</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- CSS Lokal -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <aside class="sidebar bg-dark text-white p-3" style="width:250px">
        <h5 class="mb-4">Warung/Toko Des</h5>

        <ul class="nav flex-column gap-1">

            <li class="nav-item">
                <a href="<?= base_url('admin') ?>" class="nav-link text-white">
                    <i class="fa fa-home me-2"></i> Dashboard
                </a>
            </li>

            <hr class="text-secondary">

            <li class="nav-item">
                <a href="<?= base_url('admin/kelola-admin') ?>" class="nav-link text-white">
                    <i class="fa fa-user-shield me-2"></i> Kelola Admin
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('admin/kelola-kasir') ?>" class="nav-link text-white">
                    <i class="fa fa-user me-2"></i> Kelola Kasir
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('admin/produk') ?>" class="nav-link text-white">
                    <i class="fa fa-box me-2"></i> Produk
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('admin/saldo') ?>" class="nav-link text-white">
                    <i class="fa fa-wallet me-2"></i> Saldo
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('admin/transaksi') ?>" class="nav-link text-white">
                    <i class="fa fa-receipt me-2"></i> Transaksi
                </a>
            </li>

            <hr class="text-secondary">

            <li class="nav-item mt-2">
                <a href="<?= base_url('logout') ?>" class="nav-link text-danger">
                    <i class="fa fa-sign-out-alt me-2"></i> Logout
                </a>
            </li>

        </ul>
    </aside>

    <!-- KONTEN -->
    <main class="flex-fill p-4 bg-light min-vh-100">
        <?= $this->renderSection('content') ?>
    </main>
</div>

<!-- ================= SCRIPT GLOBAL ================= -->

<!-- Chart.js (WAJIB UNTUK GRAFIK) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Script khusus halaman -->
<?= $this->renderSection('script') ?>

</body>
</html>
