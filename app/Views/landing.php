<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Toko Des | Sistem Kasir Modern</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="landing-body">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-landing">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="#">
                <i class="fa fa-store me-2"></i> Warung Toko Des
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
                    <li class="nav-item ms-lg-3">
                        <?php if (session()->get('username')): ?>
                            <a href="<?= base_url(session()->get('role') == 'admin' ? '/admin' : '/kasir') ?>" class="btn btn-light rounded-pill px-4 fw-bold text-primary">
                                <i class="fa fa-tachometer-alt me-1"></i> Dashboard
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('login') ?>" class="btn btn-light rounded-pill px-4 fw-bold text-primary">
                                Login <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        <?php endif ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="home" class="hero-section text-center text-lg-start">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-text">
                    <h1>Kelola Usaha Warung Jadi Lebih Mudah</h1>
                    <p>Sistem kasir dan manajemen stok modern untuk membantu Warung Toko Des berkembang lebih pesat. Pantau penjualan, stok, dan laporan di satu tempat.</p>
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                        <?php if (!session()->get('username')): ?>
                            <a href="<?= base_url('login') ?>" class="btn btn-hero btn-hero-primary">
                                Mulai Sekarang
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url(session()->get('role') == 'admin' ? '/admin' : '/kasir') ?>" class="btn btn-hero btn-hero-primary">
                                Buka Aplikasi
                            </a>
                        <?php endif ?>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 text-center">
                    <img src="https://brainwareadv.com/wp-content/uploads/2020/11/Banner-Spanduk-Brainware_uk-kecil-02.png" alt="Hero Illustration" class="img-fluid" style="max-height: 400px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));">
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="features" class="features-section">
        <div class="container">
            <h2>Kenapa Memilih Kami?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa fa-cash-register"></i>
                        </div>
                        <h4 class="feature-title">Point of Sales</h4>
                        <p class="feature-desc">Transaksi kasir cepat dan akurat dengan antarmuka yang user-friendly dan responsif.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa fa-boxes"></i>
                        </div>
                        <h4 class="feature-title">Manajemen Stok</h4>
                        <p class="feature-desc">Pantau stok barang secara real-time. Dapatkan peringatan saat stok mulai menipis.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fa fa-chart-line"></i>
                        </div>
                        <h4 class="feature-title">Laporan Lengkap</h4>
                        <p class="feature-desc">Analisa performa penjualan dengan laporan harian, bulanan, dan grafik interaktif.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-landing">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Warung Toko Des. All rights reserved.</p>
            <small class="text-white-50">Built with <i class="fa fa-heart text-danger"></i> & CodeIgniter 4</small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>