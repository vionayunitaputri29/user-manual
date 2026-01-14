<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-lg mt-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 font-weight-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru</h4>
                </div>
                <div class="card-body p-5">
                    
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('admin/produk/store') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-4">
                            <label for="nama_produk" class="form-label fw-bold">Nama Produk</label>
                            <input type="text" class="form-control form-control-lg" id="nama_produk" name="nama" placeholder="Contoh: Kopi Susu Gula Aren" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="harga" class="form-label fw-bold">Harga Satuan (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold">Rp</span>
                                    <input type="number" class="form-control form-control-lg" id="harga" name="harga" placeholder="0" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="stok" class="form-label fw-bold">Stok Awal</label>
                                <input type="number" class="form-control form-control-lg" id="stok" name="stok" placeholder="0" min="0" required>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="gambar" class="form-label fw-bold">Gambar Produk</label>
                            <input type="file" class="form-control" id="gambar" name="foto" accept="image/*">
                            <div class="form-text text-muted">Format yang didukung: JPG, JPEG, PNG. Maksimal 2MB.</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('admin/produk') ?>" class="btn btn-secondary btn-lg px-4 me-md-2">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="fas fa-save me-1"></i> Simpan Produk
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
