<?php
declare(strict_types=1);

class AdminOrderController extends AdminBaseController {
    public function orders(): void {
        $this->guard();
        $orderModel = new OrderModel();
        // Hanya ambil pesanan yang masih aktif. Pesanan selesai tidak ditampilkan sebagai arsip.
        $rows = $orderModel->allRunning();
        foreach ($rows as &$row) $row['grouped_items'] = $orderModel->groupItems($orderModel->items((int)$row['id']));
        unset($row);

        $ordersIn = array_values(array_filter($rows, static fn($o) => OrderRules::boardStage((string)$o['status_pesanan']) === 'masuk'));
        $ordersAccepted = array_values(array_filter($rows, static fn($o) => OrderRules::boardStage((string)$o['status_pesanan']) === 'diterima'));
        $ordersProcess = array_values(array_filter($rows, static fn($o) => OrderRules::boardStage((string)$o['status_pesanan']) === 'proses'));
        $ordersDone = array_values(array_filter($rows, static fn($o) => OrderRules::boardStage((string)$o['status_pesanan']) === 'selesai'));
        $shippingModel = new ShippingModel();
        $storeSettings = $shippingModel->settings();
        $maxDeliveryKm = ShippingModel::MAX_DELIVERY_DISTANCE_KM;
        $chatUnread = (new ChatModel())->unreadForAdmin();
        $title = 'Pesanan';
        require BASE_PATH.'/view/admin/orders.php';
    }

    public function runningJson(): void {
        $this->guard();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $orderModel = new OrderModel();
            $orders = $orderModel->allRunning();
            $statusCounts = ['masuk' => 0, 'diterima' => 0, 'proses' => 0, 'siap' => 0];
            $ordersWithItems = [];
            foreach ($orders as $order) {
                $status = (string)($order['status_pesanan'] ?? '');
                if (in_array($status, ['MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI'], true)) $statusCounts['masuk']++;
                elseif ($status === 'DITERIMA') $statusCounts['diterima']++;
                elseif ($status === 'DIPROSES') $statusCounts['proses']++;
                else $statusCounts['siap']++;
                $order['grouped_items'] = $orderModel->groupItems($orderModel->items((int)$order['id']));
                $ordersWithItems[] = $order;
            }
            $orders = $ordersWithItems ?? [];
            ob_start();
            require BASE_PATH.'/view/admin/_dashboard_running.php';
            $html = ob_get_clean();
            echo json_encode([
                'ok' => true,
                'count' => count($orders),
                'html' => $html,
                'orders' => $orders,
                'statusCounts' => $statusCounts,
            ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $e) {
            error_log('[AdminOrderController::runningJson] '.$e->getMessage());
            http_response_code(503);
            echo json_encode([
                'ok' => false,
                'message' => 'Pemantauan pesanan belum dapat diperbarui. Periksa koneksi database.',
            ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        }
    }

    public function orderDetail(): void {
        $this->guard();
        $order = (new OrderModel())->adminOrderDetail((int)($_GET['id'] ?? 0));
        header('Content-Type: application/json; charset=utf-8');
        if (!$order) {
            http_response_code(404);
            echo json_encode(['error' => 'Pesanan tidak ditemukan'], JSON_UNESCAPED_UNICODE);
            return;
        }
        echo json_encode($order, JSON_UNESCAPED_UNICODE);
    }

    public function confirmPayment(): void {
        $this->guard();
        verify_csrf();
        $id = (int)($_POST['id'] ?? 0);
        try {
            (new OrderModel())->confirmPayment($id);
            flash('success', 'Pembayaran dikonfirmasi. Pesanan masuk ke tahap Pesanan Diterima.');
        } catch (Throwable $e) {
            flash('error', $e instanceof PDOException ? 'Konfirmasi pembayaran gagal. Coba lagi.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/orders');
    }

    /** Kompatibilitas route lama; konfirmasi sekarang berlaku untuk QRIS dan tunai. */
    public function confirmCash(): void { $this->confirmPayment(); }

    public function status(): void {
        $this->guard();
        verify_csrf();
        try {
            (new OrderModel())->adminSetStatus((int)($_POST['id'] ?? 0), (string)($_POST['status'] ?? ''));
            flash('success', 'Status pesanan berhasil diperbarui.');
        } catch (Throwable $e) {
            flash('error', $e instanceof PDOException ? 'Perubahan status gagal. Coba lagi.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/orders');
    }

    public function confirmOngkir(): void {
        $this->guard();
        verify_csrf();
        try {
            $id = AdminFormRules::integer($_POST['id'] ?? 0, 1);
            $distance = AdminFormRules::decimal($_POST['jarak_km'] ?? '', 3, 2, true);
            $action = (string)($_POST['aksi'] ?? '');
            if (!in_array($action, ['terima', 'tolak'], true)) throw new RuntimeException('Pilih tindakan pemeriksaan lokasi yang valid.');
            if ($action === 'tolak') {
                if (ShippingModel::isWithinDeliveryLimit($distance)) {
                    throw new RuntimeException('Jarak masih dalam batas 10 km. Gunakan tombol Terima Lokasi.');
                }
                (new OrderModel())->cancelUnpaid(
                    $id,
                    true,
                    'Delivery ditolak karena jarak rute melebihi batas maksimal 10 km.',
                    $distance
                );
                flash('success', 'Delivery ditolak. Pelanggan akan melihat alasan penolakan dan stok reservasi sudah dilepaskan.');
            } else {
                if (!ShippingModel::isWithinDeliveryLimit($distance)) {
                    throw new RuntimeException('Jarak melebihi 10 km. Pesanan tidak dapat diterima; gunakan tombol Tolak Delivery.');
                }
                $quote = ShippingModel::quoteForDistance($distance);
                (new ShippingModel())->confirmOngkir($id, $distance);
                flash('success', 'Lokasi diterima. Jarak '.number_format($distance, 2, ',', '.').' km, ongkir '.rupiah($quote['ongkir']).'. QRIS sekarang tersedia untuk pelanggan.');
            }
        } catch (Throwable $e) {
            flash('error', $e instanceof PDOException ? 'Pemeriksaan lokasi atau ongkir gagal disimpan.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/orders');
    }

    public function setCourier(): void {
        $this->guard();
        verify_csrf();
        $id = (int)($_POST['id'] ?? 0);
        try {
            $order = (new OrderModel())->adminOrderDetail($id);
            if (!$order || $order['jenis_pesanan'] !== 'DELIVERY' || !in_array($order['status_pesanan'], ['SIAP_DIANTAR', 'DIKEMAS'], true) || $order['status_pembayaran'] !== 'TERVERIFIKASI') {
                throw new RuntimeException('Pesanan Delivery harus sudah siap diantar terlebih dahulu.');
            }
            (new OrderModel())->adminSetStatus($id, 'DIKIRIM', [
                'ekspedisi' => (string)($_POST['ekspedisi'] ?? ''),
                'link' => (string)($_POST['link_lacak'] ?? ''),
            ]);
            flash('success', 'Pesanan ditandai sedang dikirim. Informasi kurir tersimpan jika diisi.');
        } catch (Throwable $e) {
            flash('error', $e instanceof PDOException ? 'Informasi pengiriman gagal disimpan.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/orders');
    }
}
