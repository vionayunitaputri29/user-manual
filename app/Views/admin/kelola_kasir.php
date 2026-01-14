<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- Page Heading (Optional, or keep it clean inside card) -->
    <!-- <h1 class="h3 mb-4 text-gray-800">Kelola Kasir</h1> -->

    <!-- Card Container -->
    <div class="card shadow-sm border-0 mb-4">
        
        <!-- Card Header: Distinct Color (Green/Success) -->
        <div class="card-header bg-gradient-success text-white py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 fw-bold">
                <i class="fas fa-users me-2"></i> Data Kasir
            </h6>
            <a href="<?= base_url('admin/kelola-kasir/tambah') ?>" class="btn btn-sm btn-light text-success fw-bold shadow-sm">
                <i class="fas fa-plus fa-sm"></i> Tambah Kasir
            </a>
        </div>

        <div class="card-body">
            
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="table-light text-success">
                        <tr>
                            <th width="5%" class="rounded-start">No</th>
                            <th width="30%">Username</th>
                            <th width="30%">Email</th>
                            <th width="15%">Role</th>
                            <th width="20%" class="text-center rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($kasir)) : ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                    Data kasir belum tersedia
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($kasir as $k): ?>
                            <tr>
                                <td class="text-center fw-bold text-secondary"><?= $no++ ?></td>
                                <td class="fw-bold text-dark">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle me-2">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <?= esc($k['username']) ?>
                                    </div>
                                </td>
                                <td><?= esc($k['email'] ?? '-') ?></td>
                                <td>
                                    <span class="badge bg-success bg-opacity-75 rounded-pill px-3">
                                        <?= esc($k['role']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?= base_url('admin/kelola-kasir/edit/'.$k['id']) ?>" 
                                           class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a href="<?= base_url('admin/kelola-kasir/delete/'.$k['id']) ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus kasir ini?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 text-end text-muted small">
                Total Kasir: <?= count($kasir) ?>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
