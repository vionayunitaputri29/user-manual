<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-gradient-primary text-white fw-bold">
        <i class="fa fa-user-shield me-2"></i> Kelola Admin
    </div>

    <div class="card-body">

        <p class="text-muted mb-3">
            Halaman ini digunakan untuk mengelola data admin.
        </p>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Admin</th>
                    <th>Email</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Admin Utama</td>
                    <td>admin@email.com</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-warning">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="#" class="btn btn-sm btn-danger">
                            <i class="fa fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>
</div>

<?= $this->endSection() ?>
