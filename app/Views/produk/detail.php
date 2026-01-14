<?= view('layout/header') ?>

<div class="detail-container">
    <div class="detail-card">

        <div class="detail-img">
            <?php if (!empty($produk['gambar'])) : ?>
                <img 
                    src="<?= base_url('uploads/produk/' . $produk['gambar']) ?>" 
                    alt="<?= esc($produk['nama'] ?? 'Produk') ?>"
                >
            <?php else : ?>
                <img 
                    src="<?= base_url('assets/img/no-image.png') ?>" 
                    alt="Tidak ada gambar"
                >
            <?php endif; ?>
        </div>

        <div class="detail-info">
            <h2><?= esc($produk['nama'] ?? '-') ?></h2>

            <p class="harga">
                Rp <?= isset($produk['harga']) ? number_format($produk['harga']) : '0' ?>
            </p>

            <p class="stok">
                Stok: <?= esc($produk['stok'] ?? '0') ?>
            </p>

            <p class="deskripsi">
                <?= esc($produk['deskripsi'] ?? 'Tidak ada deskripsi produk.') ?>
            </p>

            <a href="<?= base_url('produk') ?>" class="btn-back">
                ← Kembali
            </a>

            <?php if (!empty($produk['id'])) : ?>
                <a href="<?= base_url('cart/add/' . $produk['id']) ?>" class="btn-cart">
                    + Tambah ke Keranjang
                </a>
            <?php endif; ?>
        </div>

    </div>
</div>

<?= view('layout/footer') ?>
