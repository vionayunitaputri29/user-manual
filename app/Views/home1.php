<?= view('layout/header') ?>

<section class="hero">
    <div class="hero-text">
        <h1>Toko Des</h1>
        <p>Warung sembako & kebutuhan harian terlengkap</p>
        <a href="<?= base_url('produk') ?>" class="btn">Lihat Produk</a>
    </div>
</section>

<section class="features">
    <div class="feature">
        <h3>🧴 Produk Lengkap</h3>
        <p>Shampo, sabun, rokok, dan kebutuhan harian lainnya.</p>
    </div>
    <div class="feature">
        <h3>💰 Harga Terjangkau</h3>
        <p>Harga bersahabat untuk warga sekitar.</p>
    </div>
    <div class="feature">
        <h3>⚡ Pelayanan Cepat</h3>
        <p>Melayani dengan cepat & ramah.</p>
    </div>
</section>

<?= view('layout/footer') ?>
