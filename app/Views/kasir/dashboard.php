<?= $this->extend('layout/kasir') ?>
<?= $this->section('content') ?>

<h3>Dashboard Kasir</h3>
<p>Selamat datang, <?= session()->get('username') ?></p>

<?= $this->endSection() ?>