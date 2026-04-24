<div class="container">
    <h1 class="judul">🍣 Menu Sushi</h1>

    <table class="tabel">
        <tr>
            <th>Gambar</th>
            <th>Nama Sushi</th>
            <th>Harga</th>
            <th>Tambah</th>
        </tr>
        <?php foreach ($items as $m): ?>
        <tr>
            <td><img class="foto-menu" src="<?= $baseUrl ?>/<?= htmlspecialchars($m['img']) ?>" alt="<?= htmlspecialchars($m['nama']) ?>"></td>
            <td><?= htmlspecialchars($m['nama']) ?></td>
            <td>Rp <?= number_format($m['harga']) ?></td>
            <td>
                <a class="btn" href="<?= $baseUrl ?>/cart/add?nama=<?= urlencode($m['nama']) ?>&harga=<?= $m['harga'] ?>">
                    🛒 Tambah
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a class="link" href="<?= $baseUrl ?>/cart">🛒 Lihat Keranjang</a>
</div>
