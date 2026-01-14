<h2>Riwayat Transaksi</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Total</th>
</tr>

<?php foreach ($transaksi as $t): ?>
<tr>
    <td><?= $t['id'] ?></td>
    <td>Rp <?= number_format($t['total']) ?></td>
</tr>
<?php endforeach; ?>
</table>
