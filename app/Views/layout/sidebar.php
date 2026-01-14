<?php
$uri = service('uri')->getSegment(2);
?>

<div class="sidebar bg-dark text-white vh-100 p-3" style="width:250px">
    <h5 class="mb-4">Warung/Toko Des</h5>

    <ul class="nav nav-pills flex-column gap-1">

        <li class="nav-item">
            <a href="<?= base_url('admin') ?>"
               class="nav-link text-white <?= $uri == null ? 'active' : '' ?>">
                <i class="fa fa-home me-2"></i> Dashboard
            </a>
        </li>

        <hr class="text-secondary">

        <li class="nav-item">
            <a href="<?= base_url('admin/kelola-admin') ?>"
               class="nav-link text-white <?= $uri == 'kelola-admin' ? 'active' : '' ?>">
                <i class="fa fa-user-shield me-2"></i> Kelola Admin
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('admin/kelola-kasir') ?>"
               class="nav-link text-white <?= $uri == 'kelola-kasir' ? 'active' : '' ?>">
                <i class="fa fa-user me-2"></i> Kelola Kasir
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('admin/produk') ?>"
               class="nav-link text-white <?= $uri == 'produk' ? 'active' : '' ?>">
                <i class="fa fa-box me-2"></i> Produk
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('admin/saldo') ?>"
               class="nav-link text-white <?= $uri == 'saldo' ? 'active' : '' ?>">
                <i class="fa fa-wallet me-2"></i> Saldo
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('admin/transaksi') ?>"
               class="nav-link text-white <?= $uri == 'transaksi' ? 'active' : '' ?>">
                <i class="fa fa-receipt me-2"></i> Transaksi
            </a>
        </li>

        <hr class="text-secondary">

        <li class="nav-item">
            <a href="<?= base_url('logout') ?>" class="nav-link text-danger">
                <i class="fa fa-sign-out-alt me-2"></i> Logout
            </a>
        </li>

    </ul>
</div>

