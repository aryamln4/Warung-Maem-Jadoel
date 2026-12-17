<?php
declare(strict_types=1);

class AdminController extends AdminBaseController {
    public function dashboard(): void {
        $this->guard();
        $db = Database::connection();
        $today = new DateTimeImmutable(date('Y-m-d'));
        $period = (string)($_GET['periode'] ?? '7hari');
        $start = $today->modify('-6 days');
        $end = $today;
        $periodLabel = '7 hari terakhir';
        $dashboardDataWarnings = [];

        if ($period === '30hari') {
            $start = $today->modify('-29 days');
            $periodLabel = '30 hari terakhir';
        } elseif ($period === 'bulan_ini') {
            $start = $today->modify('first day of this month');
            $periodLabel = 'Bulan ini';
        } elseif ($period === 'khusus') {
            $fromRaw = (string)($_GET['mulai'] ?? '');
            $toRaw = (string)($_GET['selesai'] ?? '');
            $fromDate = DateTimeImmutable::createFromFormat('!Y-m-d', $fromRaw);
            $toDate = DateTimeImmutable::createFromFormat('!Y-m-d', $toRaw);
            $validFrom = $fromDate && $fromDate->format('Y-m-d') === $fromRaw;
            $validTo = $toDate && $toDate->format('Y-m-d') === $toRaw;
            if ($validFrom && $validTo && $fromDate <= $toDate && $toDate <= $today && $fromDate->diff($toDate)->days <= 365) {
                $start = $fromDate;
                $end = $toDate;
                $periodLabel = 'Periode khusus';
            } else {
                $period = '7hari';
            }
        } else {
            $period = '7hari';
        }

        $from = $start->format('Y-m-d');
        $to = $end->format('Y-m-d');
        $rangeDays = (int)$start->diff($end)->days + 1;
        $moneyDefaults = [
            'PEMASUKAN' => 0.0, 'PENGELUARAN' => 0.0, 'PENJUALAN' => 0.0,
            'PEMASUKAN_TOTAL' => 0.0, 'REFUND' => 0.0, 'LABA_RUGI' => 0.0,
        ];
        $safeLoad = static function (string $key, callable $callback, mixed $fallback) use (&$dashboardDataWarnings): mixed {
            try {
                return $callback();
            } catch (Throwable $e) {
                error_log('[Dashboard]['.$key.'] '.$e->getMessage());
                $dashboardDataWarnings[] = $key;
                return $fallback;
            }
        };

        $finance = new FinanceModel();
        $financialSummary = $safeLoad('ringkasan keuangan', fn() => $finance->summary($from, $to), $moneyDefaults);
        $salesRows = $safeLoad('grafik penjualan', fn() => $finance->salesSummary($from, $to), []);
        $salesByDate = [];
        foreach ($salesRows as $row) {
            if (!empty($row['tanggal'])) $salesByDate[(string)$row['tanggal']] = (float)($row['total'] ?? 0);
        }

        $chartRows = [];
        if ($rangeDays <= 31) {
            for ($day = $start; $day <= $end; $day = $day->modify('+1 day')) {
                $key = $day->format('Y-m-d');
                $chartRows[] = ['label' => $day->format('d/m'), 'title' => $day->format('d M Y'), 'total' => (float)($salesByDate[$key] ?? 0)];
            }
        } else {
            $monthly = [];
            foreach ($salesByDate as $date => $value) {
                $key = substr($date, 0, 7);
                $monthly[$key] = ($monthly[$key] ?? 0) + $value;
            }
            $month = $start->modify('first day of this month');
            $lastMonth = $end->modify('first day of this month');
            while ($month <= $lastMonth) {
                $key = $month->format('Y-m');
                $chartRows[] = ['label' => $month->format('M y'), 'title' => $month->format('F Y'), 'total' => (float)($monthly[$key] ?? 0)];
                $month = $month->modify('+1 month');
            }
        }
        $chartMax = max(1.0, ...array_map(static fn($row) => (float)$row['total'], $chartRows ?: [['total' => 0]]));
        $rangeTransactionCount = (int)array_sum(array_map(static fn($row) => (int)($row['transaksi'] ?? 0), $salesRows));

        $todayText = $today->format('Y-m-d');
        $todayFinance = $safeLoad('pendapatan hari ini', fn() => $finance->summary($todayText, $todayText), $moneyDefaults);
        $todaySalesRows = $safeLoad('jumlah transaksi hari ini', fn() => $finance->salesSummary($todayText, $todayText), []);
        $todayTransactionCount = (int)array_sum(array_map(static fn($row) => (int)($row['transaksi'] ?? 0), $todaySalesRows));

        $orderModel = new OrderModel();
        $orders = $safeLoad('pesanan berjalan', fn() => $orderModel->allRunning(), []);
        $statusCounts = ['masuk' => 0, 'diterima' => 0, 'proses' => 0, 'siap' => 0];
        foreach ($orders as $order) {
            $status = (string)($order['status_pesanan'] ?? '');
            if (in_array($status, ['MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI'], true)) $statusCounts['masuk']++;
            elseif ($status === 'DITERIMA') $statusCounts['diterima']++;
            elseif ($status === 'DIPROSES') $statusCounts['proses']++;
            else $statusCounts['siap']++;
        }

        $lowStockProducts = $safeLoad('stok produk', fn() => $orderModel->lowStock(), []);
        $hasArchivedColumn = $safeLoad('struktur arsip bahan', function () use ($db): bool {
            $q = $db->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='bahan_baku' AND COLUMN_NAME='archived_at'");
            $q->execute();
            return (int)$q->fetchColumn() > 0;
        }, false);
        $hasLotTable = $safeLoad('struktur lot bahan', function () use ($db): bool {
            $q = $db->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='lot_bahan'");
            $q->execute();
            return (int)$q->fetchColumn() > 0;
        }, false);
        if (!$hasArchivedColumn) $dashboardDataWarnings[] = 'migrasi arsip bahan belum diterapkan';
        if (!$hasLotTable) $dashboardDataWarnings[] = 'migrasi lot bahan belum diterapkan';
        $outOfStockMaterials=[]; $outOfStockIngredientCount=0;
        $expiredIngredients=[]; $expiredIngredientCount=0; $lowIngredients=[]; $lowIngredientCount=0;
        if ($hasLotTable && $hasArchivedColumn) {
            $materialRows=$safeLoad('saldo lot bahan',function() use ($db) {
                $q=$db->prepare("SELECT b.id,b.nama_bahan,b.satuan,b.stok_minimum,
                    COALESCE(SUM(CASE WHEN l.kedaluwarsa IS NULL OR l.kedaluwarsa>=? THEN l.sisa ELSE 0 END),0) usable,
                    COALESCE(SUM(CASE WHEN l.kedaluwarsa<? THEN l.sisa ELSE 0 END),0) jumlah_exp
                    FROM bahan_baku b LEFT JOIN lot_bahan l ON l.bahan_baku_id=b.id
                    WHERE b.archived_at IS NULL GROUP BY b.id,b.nama_bahan,b.satuan,b.stok_minimum ORDER BY b.nama_bahan");
                $q->execute([date('Y-m-d'),date('Y-m-d')]);
                return $q->fetchAll(PDO::FETCH_ASSOC);
            },[]);
            foreach($materialRows as $material){
                $usable=(float)$material['usable'];
                if($usable<=0) $outOfStockMaterials[]=$material;
                elseif($material['stok_minimum']!==null && $usable<=(float)$material['stok_minimum']) $lowIngredients[]=$material;
                if((float)$material['jumlah_exp']>0) $expiredIngredients[]=$material;
            }
            $outOfStockIngredientCount=count($outOfStockMaterials);
            $expiredIngredientCount=count($expiredIngredients);
            $lowIngredientCount=count($lowIngredients);
            $outOfStockMaterials=array_slice($outOfStockMaterials,0,5);
            $expiredIngredients=array_slice($expiredIngredients,0,5);
            $lowIngredients=array_slice($lowIngredients,0,5);
        }
        $lowStockCount = count($lowStockProducts);
        $attentionCount = $lowStockCount + $outOfStockIngredientCount + $expiredIngredientCount + $lowIngredientCount;
        $topProducts = $safeLoad('produk terlaris', fn() => $finance->topProducts($from, $to), []);
        $openNotif = $safeLoad('notifikasi sistem', fn() => $db->query("SELECT * FROM system_notifications WHERE status='OPEN' ORDER BY id DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC), []);
        $pendingDeliveryCount = count($safeLoad('delivery menunggu pemeriksaan', fn() => (new ShippingModel())->pending(), []));

        require BASE_PATH.'/view/admin/dashboard.php';
    }
}
