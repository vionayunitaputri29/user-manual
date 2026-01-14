<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0 font-weight-bold"><i class="fas fa-user-plus me-2"></i>Tambah Kasir Baru</h4>
                </div>
                <div class="card-body p-5">
                    
                    <form action="<?= base_url('admin/kelola-kasir/simpan') ?>" method="post">
                        <?= csrf_field() ?>

                        <?php if (session()->getFlashdata('error')) : ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= session()->getFlashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <div class="mb-4">
                            <label for="username" class="form-label fw-bold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control form-control-lg" id="username" name="username" placeholder="Masukkan username" required>
                            </div>
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">Email (Opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="Email (boleh kosong)">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="password" class="form-label fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Masukkan password" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('admin/kelola-kasir') ?>" class="btn btn-secondary btn-lg px-4 me-md-2">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-save me-1"></i> Simpan Kasir
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
