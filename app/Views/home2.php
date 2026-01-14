<?= view('layout/header') ?>

<section class="hero">
    <h1>Toko Des</h1>
    <p>Warung sembako & kebutuan harian</p>

    <!-- ✅ TOMBOL DITAMBAHKAN DI SINI -->
     <a href="<?= base_url('/produk') ?>" class="btn">Lihat Produk</a>
</section>

<?= view('layout/footer') ?>