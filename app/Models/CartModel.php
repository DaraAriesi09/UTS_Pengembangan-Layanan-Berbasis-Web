<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Model.php';

/**
 * CartModel – mengelola keranjang belanja di dalam $_SESSION['cart'].
 */
class CartModel extends Model
{
    private const SESSION_KEY = 'cart';

    public function __construct()
    {
        if (!isset($_SESSION[self::SESSION_KEY]) || !is_array($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
    }

    /** @return array<int, array{nama: string, harga: int, qty: int}> */
    public function getAll(): array
    {
        return $_SESSION[self::SESSION_KEY];
    }

    public function add(string $nama, int $harga): void
    {
        foreach ($_SESSION[self::SESSION_KEY] as &$item) {
            if ($item['nama'] === $nama) {
                $item['qty']++;
                return;
            }
        }
        unset($item);

        $_SESSION[self::SESSION_KEY][] = [
            'nama'  => $nama,
            'harga' => $harga,
            'qty'   => 1,
        ];
    }

    public function update(array $quantities): void
    {
        foreach ($quantities as $i => $qty) {
            $index = (int) $i;
            if (isset($_SESSION[self::SESSION_KEY][$index])) {
                $_SESSION[self::SESSION_KEY][$index]['qty'] = max(1, (int) $qty);
            }
        }
    }

    public function remove(int $index): void
    {
        if (isset($_SESSION[self::SESSION_KEY][$index])) {
            unset($_SESSION[self::SESSION_KEY][$index]);
            $_SESSION[self::SESSION_KEY] = array_values($_SESSION[self::SESSION_KEY]);
        }
    }

    public function clear(): void
    {
        $_SESSION[self::SESSION_KEY] = [];
    }

    public function total(): int
    {
        return (int) array_sum(
            array_map(fn(array $item): int => $item['harga'] * $item['qty'], $this->getAll())
        );
    }

    public function isEmpty(): bool
    {
        return empty($_SESSION[self::SESSION_KEY]);
    }
}
