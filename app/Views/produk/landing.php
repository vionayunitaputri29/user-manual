<?= view('layout/header') ?>

<section class="produk-section">
    <h2>Produk Kami</h2>
    <p>Kebutuhan harian lengkap & harga terjangkau</p>

    <div class="produk-grid">
        <?php foreach ($produk as $p): ?>

            <?php 
            $gambarProduk = [
                'Shampo'            => 'shampo.png',
                'Sabun'             => 'sabun.png',
                'Sunlight'          => 'sunlight.png',
                'Rokok Surya'       => 'rokok_surya.png',
                'Camel'             => 'camel.png',
                'LA Ice'            => 'la_ice.png',
                'Baygon'            => 'baygon.png',
                'Minyak Kayu Putih' => 'minyak_kayu_putih.png',
                'Milku'             => 'milku.png',
                'Lasegar'           => 'lasegar.png',
                'Rokok Sampoerna'   => 'rokok_sampoerna.png',
                'Rokok Dunhill'     => 'rokok_dunhill.png'
            ];

            $gambar = $gambarProduk[$p['nama']] ?? 'default.png';
            ?>

            <div class="produk-card">
                <img src="<?= base_url('uploads/produk/' . $p['gambar']) ?>"alt="<?= esc($p['nama']) ?>" class="produk-img">
                <h3><?= esc($p['nama']) ?></h3>
                <p class="harga">Rp <?= number_format($p['harga']) ?></p>
                <p class="stok">Stok: <?= esc($p['stok']) ?></p>
            </div>

        <?php endforeach ?>
    </div>
</section>

<?= view('layout/footer') ?>