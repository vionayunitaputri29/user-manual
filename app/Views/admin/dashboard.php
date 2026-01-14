<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<h3 class="mb-3">Dashboard Admin</h3>
<p class="text-muted">
    Selamat datang, <strong><?= esc(session()->get('username')) ?></strong>
</p>

<div class="alert alert-success">
    Selamat datang, <strong>Admin</strong>
</div>

<div class="row g-3 mb-4">

    <!-- Total Produk -->
    <div class="col-md-3">
        <a href="<?= base_url('admin/produk') ?>" class="text-decoration-none">
            <div class="card shadow-sm border-0 text-white bg-gradient-success card-hover">
                <div class="card-body">
                    <h6>Total Produk</h6>
                    <h3><?= $totalProduk ?? 0 ?></h3>
                </div>
            </div>
        </a>
    </div>

    <!-- Stok -->
    <div class="col-md-3">
        <a href="<?= base_url('admin/produk') ?>" class="text-decoration-none">
            <div class="card shadow-sm border-0 text-white bg-gradient-warning card-hover">
                <div class="card-body">
                    <h6 class="text-dark">Stok Tersedia</h6>
                    <h3 class="text-dark"><?= $stokTersedia ?? 0 ?></h3>
                </div>
            </div>
        </a>
    </div>

    <!-- Transaksi -->
    <div class="col-md-3">
        <a href="<?= base_url('admin/transaksi') ?>" class="text-decoration-none">
            <div class="card shadow-sm border-0 text-white bg-gradient-primary card-hover">
                <div class="card-body">
                    <h6>Total Transaksi</h6>
                    <h3><?= $totalTransaksi ?? 0 ?></h3>
                </div>
            </div>
        </a>
    </div>

    <!-- User -->
    <div class="col-md-3">
        <a href="<?= base_url('admin/kelola-kasir') ?>" class="text-decoration-none">
            <div class="card shadow-sm border-0 text-white bg-gradient-danger card-hover">
                <div class="card-body">
                    <h6>Total User</h6>
                    <h3><?= $totalUser ?? 0 ?></h3>
                </div>
            </div>
        </a>
    </div>

</div>

<div class="card shadow-sm">
    <div class="card-header fw-bold">Produk Terbaru</div>
    <ul class="list-group list-group-flush">
        <?php if (!empty($produkTerbaru)): ?>
            <?php foreach ($produkTerbaru as $p): ?>
                <li class="list-group-item"><?= esc($p) ?></li>
            <?php endforeach ?>
        <?php else: ?>
            <li class="list-group-item text-muted">Belum ada produk</li>
        <?php endif ?>
    </ul>
</div>

<?= $this->endSection() ?>
