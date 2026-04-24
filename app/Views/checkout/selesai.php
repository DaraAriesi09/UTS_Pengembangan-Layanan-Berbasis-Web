<div class="container">
    <h1 class="judul">🎉 Terima Kasih!</h1>

    <div class="card">
        <?php if (!empty($pesanan_id)): ?>
            <p style="color:#27ae60;font-weight:bold;">✅ Nomor Pesanan: #<?= $pesanan_id ?></p>
        <?php endif; ?>
        <p><b><?= htmlspecialchars($nama) ?></b>, pesananmu akan dikirim ke:</p>
        <p><?= nl2br(htmlspecialchars($alamat)) ?></p>
    </div>

    <?php if (!empty($items)): ?>
    <h3>Ringkasan Pesanan</h3>
    <table class="tabel" border="1" cellpadding="8">
        <tr>
            <th>Nama</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['nama']) ?></td>
            <td><?= $item['qty'] ?></td>
            <td>Rp <?= number_format($item['harga'] * $item['qty']) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="2"><b>Total</b></td>
            <td><b>Rp <?= number_format($total) ?></b></td>
        </tr>
    </table>
    <?php endif; ?>

    <br>
    <a class="btn" href="<?= $baseUrl ?>/">⬅️ Kembali ke Beranda</a>
</div>
