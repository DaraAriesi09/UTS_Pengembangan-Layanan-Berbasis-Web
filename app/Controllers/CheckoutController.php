<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/CartModel.php';
require_once __DIR__ . '/../Models/PesananModel.php';

class CheckoutController extends Controller
{
    private CartModel    $cartModel;
    private PesananModel $pesananModel;

    public function __construct()
    {
        $this->cartModel    = new CartModel();
        $this->pesananModel = new PesananModel();
    }

    /** GET /checkout */
    public function index(): void
    {
        $this->view('checkout/index', [
            'title' => 'Checkout Pembayaran 💳',
        ]);
    }

    /** POST /checkout/process */
    public function process(): void
    {
        $nama   = htmlspecialchars(trim((string) filter_input(INPUT_POST, 'nama',   FILTER_DEFAULT)));
        $alamat = htmlspecialchars(trim((string) filter_input(INPUT_POST, 'alamat', FILTER_DEFAULT)));

        $items = $this->cartModel->getAll();
        $total = $this->cartModel->total();

        // Simpan ke database
        $pesananId = $this->pesananModel->simpan([
            'nama_pembeli' => $nama,
            'alamat'       => $alamat,
            'user_id'      => $_SESSION['user_id'] ?? null,
        ], $items);

        // Kosongkan keranjang setelah checkout
        $this->cartModel->clear();

        $this->view('checkout/selesai', [
            'title'      => 'Pembelian Selesai 🎉',
            'nama'       => $nama,
            'alamat'     => $alamat,
            'items'      => $items,
            'total'      => $total,
            'pesanan_id' => $pesananId,
        ]);
    }
}
