<?= view('layout/header') ?>

<h2 style="text-align:center">Daftar Produk</h2>

<div class="produk-container">
    <?php foreach ($produk as $p): ?>
        <div class="produk-card">
            <a href="<?= base_url('produk/detail/'.$p['id']) ?>">
                <img src="<?= base_url('uploads/produk/'.$p['gambar']) ?>" alt="<?= esc($p['nama']) ?>">
            </a>

            <h3><?= esc($p['nama']) ?></h3>
            <p class="harga">Rp <?= number_format($p['harga']) ?></p>
            <p class="stok">Stok: <?= esc($p['stok']) ?></p>

            <a href="<?= base_url('produk/detail/'.$p['id']) ?>" class="btn-detail">
                Lihat Detail
            </a>
        </div>
    <?php endforeach?>
</div>

<?= view('layout/footer') ?>
