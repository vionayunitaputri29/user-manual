<?= view('layout/header') ?>

<div class="container mt-4" style="max-width: 600px">
    <div class="card-header bg-primary text-white">
        <?=  isset($produk) ? 'Edit Produk' : 'Tambah Produk' ?>
    </div>

    <div class="card-body">
        <form method="post" enctype="multipart/form-data"
              action="<?= isset($produk) 
                ? base_url('admin/produk/update/'.$produk['id']) 
                : base_url('admin/produk/store')?>">
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="form-control"
                        value="<?= $produk['nama_produk'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
                 <label>Harga</label>
                 <input type="number" name="harga" class="form-control"
                        value="<?= $produk['harga'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control"
                        value="<?= $produk['stok'] ?? '' ?>" required>
            </div>
            
            <div class="mb-3">
                <label>Gambar</label>
                <input type="file" name="gambar" class="form-control"
                        <?= isset($produk) ? '' : 'required' ?>>
            </div>

            <button class="btn btn-priamry w-100">
                Simpan
            </button>
        </form>
    </div>
</div>

</div>

<?= view('layout/footer') ?>