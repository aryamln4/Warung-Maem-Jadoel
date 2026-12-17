<?php
if (PHP_SAPI !== 'cli') exit;
$root = dirname(__DIR__);
$order = file_get_contents($root.'/model/OrderModel.php');
$finance = file_get_contents($root.'/model/FinanceModel.php');
function finance_date_check(bool $ok, string $name): void {
    if (!$ok) throw new RuntimeException('FAIL '.$name);
    echo "PASS {$name}\n";
}
finance_date_check(substr_count($order, "INSERT INTO jurnal_penjualan(transaksi_id,tanggal,jumlah) SELECT id,?,total_bayar") === 2, 'payment verification and completion write explicit local journal date');
finance_date_check(!str_contains($order, 'SELECT id,DATE(tanggal),total_bayar FROM transaksi_penjualan'), 'journal no longer uses order creation date');
finance_date_check(str_contains($finance, 'j.tanggal AS tanggal'), 'finance transaction report displays payment date');
finance_date_check(str_contains($finance, 'j.tanggal BETWEEN ? AND ? GROUP BY d.menu_id'), 'top products report filters by payment date');
