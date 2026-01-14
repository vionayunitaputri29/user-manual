<?= view('layout/header') ?>

<h2>Tambah Produk</h2>

<form action="<?= base_url('admin/produk/store') ?>" method="post" enctype="multipart/form-data">
    <input type="text" name="nama" placeholder="Nama Produk" required><br><br>
    <input type="number" name="harga" placeholder="Harga" required><br><br>
    <input type="number" name="stok" placeholder="Stok" required><br><br>
    <input type="file" name="gambar" required><br><br>

    <button type="submit">Simpan</button>
</form>