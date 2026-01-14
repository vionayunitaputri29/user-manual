<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold"><i class="fas fa-receipt me-2"></i>Data Transaksi</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <!-- Total Transaksi Count -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow-sm h-100 py-2 card-hover border-0">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Transaksi</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                <?= $totalTransaksi ?? 0 ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-info text-white p-3 rounded-circle">
                                <i class="fas fa-clipboard-list fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Masuk -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow-sm h-100 py-2 card-hover border-0">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pemasukan</div>
                            <div class="h3 mb-0 font-weight-bold text-success">
                                + Rp <?= number_format($totalMasuk ?? 0, 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-success text-white p-3 rounded-circle">
                                <i class="fas fa-arrow-down fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Keluar -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow-sm h-100 py-2 card-hover border-0">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pengeluaran</div>
                            <div class="h3 mb-0 font-weight-bold text-danger">
                                - Rp <?= number_format($totalKeluar ?? 0, 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-danger text-white p-3 rounded-circle">
                                <i class="fas fa-arrow-up fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header py-3 bg-white border-0">
            <h6 class="m-0 font-weight-bold text-dark">Daftar Riwayat Transaksi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle w-100" cellspacing="0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="border-0 rounded-start">No</th>
                            <th class="border-0">ID Transaksi</th>
                            <th class="border-0">Tanggal</th>
                            <th class="border-0">Keterangan</th>
                            <th class="border-0">Tipe</th>
                            <th class="border-0 text-end rounded-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach (($transaksi ?? []) as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold text-primary"><?= esc($t['id']) ?></td>
                            <td><?= esc($t['tanggal']) ?></td>
                            <td><?= esc($t['keterangan']) ?></td>
                            <td>
                                <span class="badge rounded-pill <?= $t['tipe']=='masuk' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?> px-3 py-2">
                                    <?= strtoupper($t['tipe']) ?>
                                </span>
                            </td>
                            <td class="text-end fw-bold <?= $t['tipe'] == 'masuk' ? 'text-success' : 'text-danger' ?>">
                                <?= $t['tipe'] == 'masuk' ? '+' : '-' ?> Rp <?= number_format($t['total'],0,',','.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($transaksi)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data transaksi</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<style>
.border-left-info { border-left: 5px solid #36b9cc !important; }
.card-hover:hover { transform: translateY(-3px); transition: all 0.3s ease; }
</style>
<?= $this->endSection() ?>
