<div class="container">
    <h1 class="judul">🛒 Keranjang Sushi</h1>

    <?php if ($empty): ?>
        <p>Keranjang masih kosong.</p>
        <a class="btn" href="<?= $baseUrl ?>/menu">⬅️ Kembali ke Menu</a>

    <?php else: ?>
        <form method="post" action="<?= $baseUrl ?>/cart/update">
            <table class="tabel" border="1" cellpadding="10">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>

                <?php foreach ($items as $i => $c):
                    $subtotal = $c['harga'] * $c['qty'];
                ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($c['nama']) ?></td>
                    <td>Rp <?= number_format($c['harga']) ?></td>
                    <td>
                        <input type="number" name="qty[<?= $i ?>]" value="<?= $c['qty'] ?>" min="1">
                    </td>
                    <td>Rp <?= number_format($subtotal) ?></td>
                    <td>
                        <a href="<?= $baseUrl ?>/cart/remove?i=<?= $i ?>"
                           onclick="return confirm('Hapus item ini?')">❌ Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>

                <tr>
                    <td colspan="4"><b>Total</b></td>
                    <td colspan="2"><b>Rp <?= number_format($total) ?></b></td>
                </tr>
            </table>

            <br>
            <button type="submit" class="btn">✏️ Update Jumlah</button>
        </form>

        <br>
        <a class="btn btn-danger" href="<?= $baseUrl ?>/cart/clear"
           onclick="return confirm('Kosongkan semua keranjang?')">🗑️ Kosongkan Keranjang</a>

        <a class="btn btn-success" href="<?= $baseUrl ?>/checkout">💳 Checkout</a>

        <br><br>
        <a class="link" href="<?= $baseUrl ?>/menu">⬅️ Kembali ke Menu</a>
    <?php endif; ?>
</div>
