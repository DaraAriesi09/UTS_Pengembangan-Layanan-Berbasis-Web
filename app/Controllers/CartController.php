<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/CartModel.php';

class CartController extends Controller
{
    private CartModel $cartModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
    }

    /** GET /cart – tampilkan keranjang */
    public function index(): void
    {
        $this->view('cart/index', [
            'title' => 'Keranjang Sushi 🛒',
            'items' => $this->cartModel->getAll(),
            'total' => $this->cartModel->total(),
            'empty' => $this->cartModel->isEmpty(),
        ]);
    }

    /** GET /cart/add?nama=...&harga=... – tambah item */
    public function add(): void
    {
        $nama  = filter_input(INPUT_GET, 'nama',  FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
        $harga = (int) filter_input(INPUT_GET, 'harga', FILTER_SANITIZE_NUMBER_INT);

        if ($nama !== '' && $harga > 0) {
            $this->cartModel->add($nama, $harga);
        }

        $this->redirect('/cart');
    }

    /** POST /cart/update – update jumlah */
    public function update(): void
    {
        if (isset($_POST['qty']) && is_array($_POST['qty'])) {
            $this->cartModel->update($_POST['qty']);
        }

        $this->redirect('/cart');
    }

    /** GET /cart/remove?i=... – hapus satu item */
    public function remove(): void
    {
        $i = (int) filter_input(INPUT_GET, 'i', FILTER_SANITIZE_NUMBER_INT);
        $this->cartModel->remove($i);
        $this->redirect('/cart');
    }

    /** GET /cart/clear – kosongkan keranjang */
    public function clear(): void
    {
        $this->cartModel->clear();
        $this->redirect('/cart');
    }
}
