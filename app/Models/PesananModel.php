<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Model.php';
require_once __DIR__ . '/../../core/Database.php';

/**
 * PesananModel – menyimpan dan membaca data pesanan dari database.
 */
class PesananModel extends Model
{
    private ?PDO $db = null;

    public function __construct()
    {
        try {
            $this->db = Database::getInstance();
        } catch (\Throwable $e) {
            $this->db = null;
        }

        if (!isset($_SESSION['pesanan_fallback']) || !is_array($_SESSION['pesanan_fallback'])) {
            $_SESSION['pesanan_fallback'] = [];
        }
    }

    /**
     * Simpan pesanan + detail ke database dalam satu transaksi.
     *
     * @param array{nama_pembeli:string, alamat:string, user_id:int|null} $header
     * @param array<int, array{nama:string, harga:int, qty:int}>          $items
     */
    public function simpan(array $header, array $items): int
    {
        $total = array_sum(
            array_map(fn(array $i): int => $i['harga'] * $i['qty'], $items)
        );

        if ($this->db === null) {
            $nextId = count($_SESSION['pesanan_fallback']) + 1;
            $_SESSION['pesanan_fallback'][] = [
                'pesanan_id'    => $nextId,
                'nama_pembeli'  => $header['nama_pembeli'],
                'alamat'        => $header['alamat'],
                'user_id'       => $header['user_id'],
                'total'         => $total,
                'status'        => 'pending',
                'created_at'    => date('Y-m-d H:i:s'),
                'jumlah_item'   => count($items),
                'detail_pesanan'=> $items,
            ];

            return $nextId;
        }

        $this->db->beginTransaction();

        try {
            // Insert header pesanan
            $stmt = $this->db->prepare(
                'INSERT INTO pesanan (user_id, nama_pembeli, alamat, total)
                 VALUES (:user_id, :nama, :alamat, :total)'
            );
            $stmt->execute([
                ':user_id' => $header['user_id'],
                ':nama'    => $header['nama_pembeli'],
                ':alamat'  => $header['alamat'],
                ':total'   => $total,
            ]);
            $pesananId = (int) $this->db->lastInsertId();

            // Insert setiap item
            $stmtDetail = $this->db->prepare(
                'INSERT INTO detail_pesanan (pesanan_id, produk_id, nama, harga, qty, subtotal)
                 VALUES (:pesanan_id, :produk_id, :nama, :harga, :qty, :subtotal)'
            );

            foreach ($items as $item) {
                $stmtDetail->execute([
                    ':pesanan_id' => $pesananId,
                    ':produk_id'  => $item['produk_id'] ?? null,
                    ':nama'       => $item['nama'],
                    ':harga'      => $item['harga'],
                    ':qty'        => $item['qty'],
                    ':subtotal'   => $item['harga'] * $item['qty'],
                ]);
            }

            $this->db->commit();
            return $pesananId;

        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /** Ambil semua pesanan (untuk halaman admin) */
    public function getAll(): array
    {
        if ($this->db === null) {
            return array_reverse($_SESSION['pesanan_fallback']);
        }

        $stmt = $this->db->query(
            'SELECT * FROM ringkasan_pesanan ORDER BY created_at DESC'
        );
        return $stmt->fetchAll();
    }

    /** Ambil detail satu pesanan */
    public function getDetail(int $pesananId): array
    {
        if ($this->db === null) {
            foreach ($_SESSION['pesanan_fallback'] as $pesanan) {
                if ((int) $pesanan['pesanan_id'] === $pesananId) {
                    return $pesanan['detail_pesanan'] ?? [];
                }
            }

            return [];
        }

        $stmt = $this->db->prepare(
            'SELECT * FROM detail_pesanan WHERE pesanan_id = ?'
        );
        $stmt->execute([$pesananId]);
        return $stmt->fetchAll();
    }
}
