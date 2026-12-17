<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit;

require_once __DIR__ . '/../model/BaseModel.php';
require_once __DIR__ . '/../model/MenuModel.php';

function top_seller_check(bool $ok, string $message): void {
    if (!$ok) throw new RuntimeException('FAIL ' . $message);
    echo 'PASS ' . $message . PHP_EOL;
}

class TopSellerStatement extends PDOStatement {
    public function __construct(private array $rows) {}
    public function fetchAll(int $mode = PDO::FETCH_DEFAULT, mixed ...$args): array {
        return $this->rows;
    }
}

class TopSellerPDO extends PDO {
    public string $capturedSql = '';
    public function __construct() {}
    public function query(string $query, ?int $fetchMode = null, mixed ...$fetchModeArgs): PDOStatement|false {
        $this->capturedSql = $query;
        return new TopSellerStatement([
            ['id' => 7, 'nama_produk' => 'Menu A', 'total_terjual' => 31, 'jumlah_transaksi' => 18],
            ['id' => 3, 'nama_produk' => 'Menu B', 'total_terjual' => 24, 'jumlah_transaksi' => 15],
            ['id' => 9, 'nama_produk' => 'Menu C', 'total_terjual' => 12, 'jumlah_transaksi' => 8],
        ]);
    }
}

class TopSellerMenuModel extends MenuModel {
    public function __construct(PDO $db) { $this->db = $db; }
<<<<<<< HEAD
    protected function ingredientLimits(): array { return [7=>8,3=>8,9=>8]; }
=======
>>>>>>> 01e450680330031312bf446accb83fecf92c944b
}

$db = new TopSellerPDO();
$rows = (new TopSellerMenuModel($db))->featured();
$sql = preg_replace('/\\s+/', ' ', strtoupper($db->capturedSql));

top_seller_check(count($rows) === 3, 'landing receives a maximum of three ranked products');
top_seller_check((int)$rows[0]['total_terjual'] > (int)$rows[1]['total_terjual'], 'products carry quantity-sold ranking values');
top_seller_check(str_contains($sql, 'SUM(DT.QTY) AS TOTAL_TERJUAL'), 'ranking sums purchased quantities, not transaction row count');
top_seller_check(str_contains($sql, "T.STATUS_PESANAN = 'SELESAI'"), 'only completed orders are included');
top_seller_check(str_contains($sql, "T.STATUS_PEMBAYARAN = 'TERVERIFIKASI'"), 'only verified payments are included');
top_seller_check(str_contains($sql, 'COALESCE(DT.IS_GRATIS, 0) = 0'), 'free bonus items are excluded from paid sales ranking');
top_seller_check(str_contains($sql, 'WHERE M.STATUS_AKTIF = 1'), 'inactive products are excluded');
top_seller_check(str_contains($sql, 'ORDER BY SALES.TOTAL_TERJUAL DESC'), 'ranking is sorted by total units sold');
top_seller_check(str_contains($sql, 'LIMIT 3'), 'query is limited to three top-selling products');
