<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Model.php';
require_once __DIR__ . '/../../core/Database.php';

class MenuModel extends Model
{
    private ?PDO $db = null;

    public function __construct()
    {
        try {
            $this->db = Database::getInstance();
        } catch (\Throwable $e) {
            $this->db = null;
        }
    }

    /** @return array<int, array{id:int, nama:string, harga:int, img:string, stok:int}> */
    public function getAll(): array
    {
        if ($this->db === null) {
            return [
                ['id' => 1, 'nama' => 'Salmon Volcano Roll', 'harga' => 30000, 'img' => 'img/salmon.jpg', 'stok' => 50],
                ['id' => 2, 'nama' => 'Sushi Tuna Mayo', 'harga' => 25000, 'img' => 'img/tuna.jpg', 'stok' => 50],
                ['id' => 3, 'nama' => 'Unagi', 'harga' => 22000, 'img' => 'img/unagi.jpg', 'stok' => 30],
            ];
        }

        $stmt = $this->db->query(
            'SELECT id, nama, harga, img, stok FROM produk WHERE aktif = 1 ORDER BY id'
        );
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false
    {
        if ($this->db === null) {
            foreach ($this->getAll() as $item) {
                if ((int) $item['id'] === $id) {
                    return $item;
                }
            }

            return false;
        }

        $stmt = $this->db->prepare('SELECT * FROM produk WHERE id = ? AND aktif = 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
