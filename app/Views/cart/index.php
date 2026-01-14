<?= view('layout/header') ?>

<h2>Keranjang</h2>

<?php if (empty($cart)) : ?>
    <p>Keranjang masih kosong</p>
<?php else : ?>
<table border="1" cellpadding="10">
    <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Qty</th>
        <th>Total</th>
    </tr>

    <?php $grandTotal = 0; ?>
    <?php foreach ($cart as $item): ?>
        <?php $total = $item['harga'] * $item['qty']; ?>
        <?php $grandTotal += $total; ?>
        <tr>
            <td><?= esc($item['nama']) ?></td>
            <td>Rp <?= number_format($item['harga']) ?></td>
            <td><?= $item['qty'] ?></td>
            <td>Rp <?= number_format($total) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Total: Rp <?= number_format($grandTotal) ?></h3>
<?php endif; ?>
