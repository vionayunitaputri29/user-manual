<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<div class="main">

    <div class="topbar">
        <h1>Admin Dashboard</h1>
        <div class="user">
            <span>Selamat datang, <b>Admin</b></span>
        </div>
    </div>

    <div class="alert-success">
        ✅ Selamat datang di sistem Warung Toko Des
    </div>

    <!-- STATISTIK -->
    <div class="cards">
        <div class="card blue">
            <p>Total Produk</p>
            <h2>120</h2>
        </div>

        <div class="card green">
            <p>Stok Tersedia</p>
            <h2>95</h2>
        </div>

        <div class="card purple">
            <p>Total Transaksi</p>
            <h2>48</h2>
        </div>

        <div class="card orange">
            <p>Total User</p>
            <h2>4</h2>
        </div>
    </div>

    <!-- KONTEN -->
    <div class="content">
        <div class="box">
            <h3>Produk Terbaru</h3>
            <ul>
                <li>Rokok Camel</li>
                <li>Minyak Goreng</li>
                <li>Nescafe</li>
            </ul>
        </div>

        <div class="box">
            <h3>Aktivitas Terbaru</h3>
            <p>✔ Produk baru ditambahkan</p>
            <p>✔ Stok diperbarui</p>
            <p>✔ Transaksi berhasil</p>
        </div>
    </div>

</div>

<?= $this->include('layout/footer') ?>
