<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold"><i class="fas fa-wallet me-2"></i>Saldo Warung</h1>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <!-- Total Saldo -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow-sm h-100 py-2 card-hover border-0">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Saldo Saat Ini</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($totalSaldo ?? 0, 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-circle bg-primary text-white p-3 rounded-circle">
                                <i class="fas fa-wallet fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Saldo Masuk -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow-sm h-100 py-2 card-hover border-0">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Saldo Masuk</div>
                            <div class="h3 mb-0 font-weight-bold text-success">
                                + Rp <?= number_format($saldoMasuk ?? 0, 0, ',', '.') ?>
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

        <!-- Saldo Keluar -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow-sm h-100 py-2 card-hover border-0">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Saldo Keluar</div>
                            <div class="h3 mb-0 font-weight-bold text-danger">
                                - Rp <?= number_format($saldoKeluar ?? 0, 0, ',', '.') ?>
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

    <!-- Riwayat Table -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header py-3 bg-white border-0 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Transaksi Saldo</h6>
            <button class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-download me-1"></i> Export</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="border-0 rounded-start">#</th>
                            <th class="border-0">Tanggal</th>
                            <th class="border-0">Keterangan</th>
                            <th class="border-0">Jenis</th>
                            <th class="border-0 text-end rounded-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach (($riwayat ?? []) as $r): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold"><?= esc($r['tanggal']) ?></td>
                            <td><?= esc($r['keterangan']) ?></td>
                            <td>
                                <span class="badge rounded-pill <?= $r['jenis'] == 'masuk' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' ?> px-3 py-2">
                                    <?= ucfirst($r['jenis']) ?>
                                </span>
                            </td>
                            <td class="text-end fw-bold <?= $r['jenis'] == 'masuk' ? 'text-success' : 'text-danger' ?>">
                                <?= $r['jenis'] == 'masuk' ? '+' : '-' ?> Rp <?= number_format($r['nominal'], 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($riwayat)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" height="150" alt="Empty">
                                <p class="mt-3">Belum ada riwayat transaksi saldo.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<style>
/* Custom Style for this page only if needed */
.icon-circle {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.border-left-primary { border-left: 5px solid #4e73df !important; }
.border-left-success { border-left: 5px solid #1cc88a !important; }
.border-left-danger { border-left: 5px solid #e74a3b !important; }
</style>
<?= $this->endSection() ?>
