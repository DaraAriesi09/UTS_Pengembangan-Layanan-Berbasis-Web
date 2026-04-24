<div class="container">
    <h1 class="judul">💳 Checkout Pembayaran</h1>

    <form action="<?= $baseUrl ?>/checkout/process" method="post" class="form">
        <label>Nama Pembeli</label>
        <input type="text" name="nama" required placeholder="Masukkan nama lengkap">

        <label>Alamat Pengiriman</label>
        <textarea name="alamat" required placeholder="Masukkan alamat lengkap"></textarea>

        <button class="btn btn-success" type="submit">💳 Bayar Sekarang</button>
    </form>

    <a class="link" href="<?= $baseUrl ?>/cart">⬅️ Kembali ke Keranjang</a>
</div>
