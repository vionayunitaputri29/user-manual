<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold"><i class="fas fa-boxes me-2"></i>Kelola Produk</h1>
        <a href="<?= base_url('admin/produk/create') ?>" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 me-1"></i> Tambah Produk Baru
        </a>
    </div>

    <!-- Product Grid -->
    <div class="row mb-5">
        <?php foreach ($produk as $p): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 card-hover overflow-hidden">
                <div class="position-relative">
                    <img src="<?= base_url(!empty($p['foto']) ? 'uploads/produk/'.$p['foto'] : 'assets/img/no-image.jpg') ?>" 
                         class="card-img-top" 
                         alt="<?= esc($p['nama']) ?>"
                         style="height: 180px; object-fit: cover;">
                    <span class="badge bg-primary position-absolute top-0 end-0 m-2 shadow-sm">
                        Stok: <?= esc($p['stok']) ?>
                    </span>
                </div>
                <div class="card-body">
                    <h5 class="card-title fw-bold text-dark text-truncate" title="<?= esc($p['nama']) ?>">
                        <?= esc($p['nama']) ?>
                    </h5>
                    <p class="card-text text-success fw-bold fs-5 mb-0">
                        Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                    </p>
                </div>
                <div class="card-footer bg-white border-0 pt-0 d-flex gap-2">
                    <a href="<?= base_url('admin/produk/edit/'.$p['id']) ?>" class="btn btn-outline-warning btn-sm flex-fill">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="<?= base_url('admin/produk/delete/'.$p['id']) ?>" 
                       class="btn btn-outline-danger btn-sm flex-fill"
                       onclick="return confirm('Yakin ingin menghapus produk ini?')">
                        <i class="fas fa-trash"></i> Hapus
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(empty($produk)): ?>
        <div class="col-12 text-center py-5">
            <h5 class="text-muted">Belum ada produk yang ditambahkan.</h5>
        </div>
        <?php endif; ?>
    </div>

    <!-- Product List Table (Detailed View) -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header py-3 bg-white border-0">
            <h6 class="m-0 font-weight-bold text-dark">Data Detail Produk</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle w-100" cellspacing="0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="border-0 rounded-start" width="5%">No</th>
                            <th class="border-0" width="10%">Foto</th>
                            <th class="border-0">Nama Produk</th>
                            <th class="border-0">Harga</th>
                            <th class="border-0">Stok</th>
                            <th class="border-0 text-end rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($produk as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <img src="<?= base_url(!empty($p['foto']) ? 'uploads/produk/'.$p['foto'] : 'assets/img/no-image.jpg') ?>" 
                                     class="rounded" width="50" height="50" style="object-fit: cover;">
                            </td>
                            <td class="fw-bold text-dark"><?= esc($p['nama']) ?></td>
                            <td class="text-success fw-bold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge <?= $p['stok'] > 10 ? 'bg-success' : 'bg-warning' ?>">
                                    <?= esc($p['stok']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= base_url('admin/produk/edit/'.$p['id']) ?>" class="btn btn-sm btn-info text-white me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('admin/produk/delete/'.$p['id']) ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Hapus produk ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<style>
.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    transition: all 0.3s ease;
}
</style>
<?= $this->endSection() ?>
