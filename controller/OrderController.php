<?php
declare(strict_types=1);
class OrderController {
    public function __construct(private MenuModel $menu,
    private OrderModel $orders,
    private RewardService $reward) {
    }
    private function customerId(): int {
        if (empty($_SESSION['customer_id'])) redirect(APP_URL.'/index.php?r=auth/login');
        $id=(int)$_SESSION['customer_id'];
        $customer=(new AuthModel())->findCustomer($id);
        if (!$customer || $customer['status']!=='AKTIF') { unset($_SESSION['customer_id']); redirect(APP_URL.'/index.php?r=auth/login'); }
        return $id;
    }
    private function currentCart(int $cid): array {
        return (new CartModel())->checkoutItems($cid);
    }
    private function currentQrisFile(): ?array {
        $dir = BASE_PATH.'/public/assets/images/payment';
        foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
            $path = $dir.'/qris-warung.'.$ext;
            if (is_file($path) && is_readable($path)) {
                $mime = function_exists('mime_content_type') ? (string)mime_content_type($path) : '';
                if (in_array($mime, ['image/png', 'image/jpeg', 'image/webp'], true)) return ['path' => $path, 'mime' => $mime];
            }
        }
        return null;
    }
    public function menu(): void {
        $cid = $this->customerId();
        $menus = $this->menu->allActive();
        $toppings = $this->menu->toppings();
        $menuToppings = $this->menu->toppingsGrouped();
        $cart = new CartModel();
        $cartItems = $cart->items($cid);
        $cartCount = $cart->count($cid);
        $cartSubtotal = 0.0;
        foreach ($cartItems as $i) $cartSubtotal += (float)$i['subtotal'];
        $promo = (new VoucherModel())->activePromo();
        $settings = (new ShippingModel())->settings();
        $title = 'Menu';
        require BASE_PATH.'/view/order/menu.php';
    }
    public function create(): void {
        $cid = $this->customerId();
        verify_csrf();
        try { $checkout = $this->currentCart($cid); }
        catch (RuntimeException $e) { flash('error', $e->getMessage()); redirect(APP_URL.'/index.php?r=customer/cart'); }
        if (!$checkout['items']) {
            flash('error', 'Keranjang masih kosong. Silakan pilih menu lagi.');
            redirect(APP_URL.'/index.php?r=order/menu');
        }
        if (!is_string($_POST['cart_version'] ?? null) || !hash_equals(hash('sha256', serialize($checkout['items'])), $_POST['cart_version'])) {
            flash('error', 'Isi atau harga keranjang berubah. Periksa kembali sebelum memesan.');
            redirect(APP_URL.'/index.php?r=order/checkout');
        }
        $orderType = in_array($_POST['jenis_pesanan'] ?? '', ['DINE_IN', 'TAKEAWAY', 'DELIVERY'], true) ? $_POST['jenis_pesanan'] : 'DINE_IN';
        if ($orderType === 'DELIVERY') $this->rememberDeliveryDraft();
        // Delivery selalu QRIS; pilihan tunai/COD tidak diterima dari browser maupun request manual.
        $method = $orderType === 'DELIVERY'
            ? 'QRIS'
            : (($_POST['metode_bayar'] ?? '') === 'QRIS' ? 'QRIS' : 'TUNAI');
        if ($method === 'QRIS' && !$this->currentQrisFile()) {
            flash('error', $orderType === 'DELIVERY'
                ? 'Delivery belum dapat dipesan karena QRIS toko belum tersedia. Hubungi admin.'
                : 'QRIS toko belum tersedia. Silakan pilih pembayaran tunai atau hubungi admin.');
            redirect(APP_URL.'/index.php?r=order/checkout');
        }
        $tableId = null;
        if ($orderType === 'DINE_IN') {
            $tableId = (int)($_POST['meja_id'] ?? 0);
            $table = $tableId ? $this->orders->findActiveTable($tableId) : null;
            if (!$table) {
                flash('error', 'Meja tidak valid. Silakan pilih meja yang tersedia.');
                redirect(APP_URL.'/index.php?r=order/checkout');
            }
        }
        $items = $checkout['items'];
        $subtotal = (float)$checkout['total'];
        $extra = ['sumber_pesanan' => 'WEBSITE', 'ongkir' => 0.0, 'potongan_voucher' => 0.0];
        $selectedTicket = (int)($_POST['reward_ticket_id'] ?? ($_SESSION['checkout_reward_ticket_id'] ?? 0));
        if ($selectedTicket > 0) $extra['reward_ticket_id'] = $selectedTicket;
        if ($orderType === 'DELIVERY') {
            try {
                $addressId = filter_var($_POST['alamat_id'] ?? 0, FILTER_VALIDATE_INT);
                $address = $addressId && $addressId > 0 ? (new AddressModel())->find((int)$addressId, $cid) : null;
                if (!$address) throw new RuntimeException('Pilih alamat pengiriman yang tersimpan pada akunmu.');

                $requiredAddressFields = ['jalan', 'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos'];
                foreach ($requiredAddressFields as $field) {
                    if (trim((string)($address[$field] ?? '')) === '') {
                        throw new RuntimeException('Alamat yang dipilih belum lengkap. Silakan lengkapi melalui menu Alamat Saya.');
                    }
                }
                $addressText = AddressModel::formatAddress($address);
                if ($addressText === '') throw new RuntimeException('Detail alamat belum lengkap. Periksa kembali Alamat Saya.');
                $mapsUrl = StoreLocationRules::maps((string)($address['alamat'] ?? ''));
                $name = AdminFormRules::text($address['nama_penerima'] ?? '', 120, true);
                $phone = AdminFormRules::text($address['no_hp'] ?? '', 30, true);
                $quote = (new ShippingModel())->quoteLink($mapsUrl);
            } catch (RuntimeException $e) {
                flash('error', $e->getMessage());
                redirect(APP_URL.'/index.php?r=order/checkout');
            }
            $extra['alamat_id'] = (int)$address['id'];
            $extra['ongkir'] = $quote['ongkir'];
            $extra['shipping'] = [
                'nama_penerima' => $name,
                'no_hp' => $phone,
                'alamat' => $addressText,
                'maps_url' => $mapsUrl,
                'patokan' => (string)($address['patokan'] ?? ''),
            ];
            // Ongkir final dikonfirmasi admin dahulu; QRIS menampilkan total final sesudahnya.
            $extra['status'] = 'MENUNGGU_KONFIRMASI';
        }
        $voucher = $_SESSION['checkout_voucher'] ?? null;
        if ($voucher) {
            $check = (new VoucherModel())->validate((string)$voucher['kode'], $cid, $subtotal, (float)$extra['ongkir'], $orderType === 'DELIVERY');
            if ($check['ok']) {
                $extra['voucher_id'] = (int)$check['voucher']['id'];
                $extra['potongan_voucher'] = (float)$check['potongan'];
            } else {
                unset($_SESSION['checkout_voucher']);
                flash('error', 'Voucher tidak lagi berlaku. Periksa ulang total pesanan.');
                redirect(APP_URL.'/index.php?r=order/checkout');
            }
        }
        $total = max(0, $subtotal + (float)$extra['ongkir'] - (float)$extra['potongan_voucher']);
        try {
            $tx = $this->orders->createOrder($cid, $tableId, $orderType, $method, $items, $total, $extra);
        } catch (RuntimeException $e) {
            flash('error', $e instanceof PDOException ? 'Pesanan gagal dibuat. Silakan coba kembali.' : $e->getMessage());
            redirect(APP_URL.'/index.php?r=customer/cart');
        }
        unset($_SESSION['checkout'], $_SESSION['checkout_voucher'], $_SESSION['delivery_draft'], $_SESSION['checkout_reward_ticket_id']);
        $_SESSION['last_order_id'] = $tx;
        flash('order_created', 'Periksa status dan informasi pembayaran pada halaman ini.');
        redirect(APP_URL.'/index.php?r=order/detail&id='.$tx);
    }

    public function checkout(): void {
        $cid = $this->customerId();
        // Satu halaman transaksi saja: URL checkout lama diarahkan ke detail pesanan.
        if (!empty($_GET['id'])) {
            redirect(APP_URL.'/index.php?r=order/detail&id='.(int)$_GET['id']);
        }
        try { $checkout = $this->currentCart($cid); }
        catch (RuntimeException $e) { flash('error', $e->getMessage()); redirect(APP_URL.'/index.php?r=customer/cart'); }
        if (!$checkout['items']) redirect(APP_URL.'/index.php?r=order/menu');

        $tables = $this->orders->activeTables();
        $addresses = (new AddressModel())->all($cid);
        $checkoutAddresses = [];
        foreach ($addresses as $address) {
            $formatted = AddressModel::formatAddress($address);
            $maps = StoreLocationRules::safeMaps($address['alamat'] ?? '');
            $required = ['jalan', 'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos'];
            $complete = $formatted !== '' && $maps !== ''
                && trim((string)($address['nama_penerima'] ?? '')) !== ''
                && trim((string)($address['no_hp'] ?? '')) !== '';
            foreach ($required as $field) $complete = $complete && trim((string)($address[$field] ?? '')) !== '';
            $address['formatted_address'] = $formatted;
            $address['maps_link'] = $maps;
            $address['is_complete'] = $complete;
            $checkoutAddresses[] = $address;
        }

        $draft = $_SESSION['delivery_draft'] ?? [];
        $deliveryType = in_array($draft['jenis_pesanan'] ?? '', ['DELIVERY', 'DINE_IN', 'TAKEAWAY'], true)
            ? $draft['jenis_pesanan'] : 'DINE_IN';
        $selectedAddressId = (int)($draft['alamat_id'] ?? 0);
        $usableAddressIds = array_map(static fn($a) => (int)$a['id'], array_filter($checkoutAddresses, static fn($a) => !empty($a['is_complete'])));
        if (!in_array($selectedAddressId, $usableAddressIds, true)) {
            $primary = null;
            foreach ($checkoutAddresses as $address) {
                if (!empty($address['is_complete']) && !empty($address['is_utama'])) { $primary = (int)$address['id']; break; }
            }
            $selectedAddressId = $primary ?? ($usableAddressIds[0] ?? 0);
        }

        $qrisAvailable = $this->currentQrisFile() !== null;
        // Ongkir Delivery belum ditambahkan sampai admin menetapkan jarak dan tarif.
        $ongkir = 0.0;
        $voucher = $_SESSION['checkout_voucher'] ?? null;
        $potongan = 0.0;
        $pendingShippingVoucher = false;
        if ($voucher) {
            $check = (new VoucherModel())->validate((string)$voucher['kode'], $cid, (float)$checkout['total'], $ongkir, $deliveryType === 'DELIVERY');
            if ($check['ok']) {
                $potongan = (float)$check['potongan'];
                $voucher['potongan'] = $potongan;
                $voucher['tipe'] = (string)($check['voucher']['tipe'] ?? '');
                $pendingShippingVoucher = !empty($check['pending_shipping']);
            } else {
                unset($_SESSION['checkout_voucher']);
                $voucher = null;
            }
        }
        $grandTotal = max(0, (float)$checkout['total'] - $potongan);
        $rewardTickets = (new RewardModel())->availableTickets($cid);
        $selectedRewardTicketId = (int)($_SESSION['checkout_reward_ticket_id'] ?? 0);
        $selectedRewardTicket = null;
        foreach ($rewardTickets as $ticket) {
            if ((int)$ticket['id'] !== $selectedRewardTicketId) continue;
            if ((int)$ticket['stok'] > 0 && (int)$ticket['status_aktif'] === 1) $selectedRewardTicket = $ticket;
            break;
        }
        if (!$selectedRewardTicket) {
            $selectedRewardTicketId = 0;
            unset($_SESSION['checkout_reward_ticket_id']);
        }
        $checkoutMode = true;
        require BASE_PATH.'/view/order/checkout.php';
    }
    private function rememberRewardTicket(): void {
        $id = filter_var($_POST['reward_ticket_id'] ?? 0, FILTER_VALIDATE_INT);
        if ($id && $id > 0) $_SESSION['checkout_reward_ticket_id'] = (int)$id;
        else unset($_SESSION['checkout_reward_ticket_id']);
    }

    public function applyVoucher(): void {
        $cid = $this->customerId();
        verify_csrf();
        $this->rememberRewardTicket();
        $code = trim((string)($_POST['kode'] ?? ''));
        try { $data = $this->currentCart($cid); } catch (RuntimeException $e) { flash('error',$e->getMessage()); redirect(APP_URL.'/index.php?r=customer/cart'); }
        $this->rememberDeliveryDraft();
        $pendingDeliveryFee = ($_POST['jenis_pesanan'] ?? '') === 'DELIVERY';
        $ongkir = 0.0;
        $check = (new VoucherModel())->validate($code,
        $cid,
        (float)$data['total'],
        $ongkir,
        $pendingDeliveryFee);
        if ($check['ok']) {
            $_SESSION['checkout_voucher'] = ['kode' => $check['voucher']['kode'],
            'potongan' => $check['potongan'],
            'tipe' => $check['voucher']['tipe']];
            flash('success',
            $check['message']);
        }  else {
            unset($_SESSION['checkout_voucher']);
            flash('error',
            $check['message']);
        }
        redirect(APP_URL.'/index.php?r=order/checkout');
    }
    private function rememberDeliveryDraft(): void {
        $draft = [];
        $type = $_POST['jenis_pesanan'] ?? '';
        if (is_string($type) && in_array($type, ['DELIVERY', 'DINE_IN', 'TAKEAWAY'], true)) $draft['jenis_pesanan'] = $type;
        $addressId = filter_var($_POST['alamat_id'] ?? 0, FILTER_VALIDATE_INT);
        if ($addressId && $addressId > 0) $draft['alamat_id'] = (int)$addressId;
        $_SESSION['delivery_draft'] = $draft;
    }
    public function removeVoucher(): void {
        $this->customerId();
        verify_csrf();
        $this->rememberDeliveryDraft();
        $this->rememberRewardTicket();
        unset($_SESSION['checkout_voucher']);
        flash('success',
        'Voucher dilepas.');
        redirect(APP_URL.'/index.php?r=order/checkout');
    }
    public function status(): void {
        $cid = $this->customerId();
        $tx = $this->orders->customerOrder((int)($_GET['id'] ?? 0),
        $cid);
        header('Content-Type: application/json');
        if (!$tx) {
            echo json_encode(['error' => 'not_found']);
            return;
        }
        $tx['status_label'] = order_status_label((string)$tx['status_pesanan']);
        if ($tx['jenis_pesanan'] === 'DELIVERY' && in_array($tx['status_pesanan'], ['MENUNGGU_PEMBAYARAN','MENUNGGU_KONFIRMASI'], true)) {
            $tx['status_label'] = ($tx['ongkir_status'] ?? '') === 'DIKONFIRMASI' ? 'Menunggu Pembayaran QRIS' : 'Menunggu Pemeriksaan Lokasi';
        }
        $tx['chat_unread'] = (new ChatModel())->unreadForCustomer($cid);
        echo json_encode($tx,
        JSON_UNESCAPED_UNICODE);
    }
    public function qrisImage(): void {
        $cid = $this->customerId();
        $tx = $this->orders->customerOrder((int)($_GET['id'] ?? 0), $cid);
        if (!$tx || $tx['metode_bayar'] !== 'QRIS' || $tx['status_pesanan'] === 'DIBATALKAN'
            || $tx['status_pembayaran'] !== 'MENUNGGU'
            || ($tx['jenis_pesanan'] === 'DELIVERY' && ($tx['ongkir_status'] ?? '') !== 'DIKONFIRMASI')) {
            http_response_code(404);
            exit;
        }
        $file = $this->currentQrisFile();
        if (!$file) { http_response_code(404); exit; }
        header('Content-Type: '.$file['mime']);
        $disposition = isset($_GET['dl']) ? 'attachment' : 'inline';
        header('Content-Disposition: '.$disposition.'; filename="QRIS-Warung-Maem-Jadoel.'.pathinfo($file['path'], PATHINFO_EXTENSION).'"');
        header('Cache-Control: private, no-store, max-age=0');
        header('X-Content-Type-Options: nosniff');
        readfile($file['path']);
        exit;
    }

    public function cancel(): void {
        $cid = $this->customerId();
        verify_csrf();
        $txId = (int)($_POST['id'] ?? 0);
        $before = $this->orders->customerOrder($txId, $cid);
        if (!$before) {
            flash('error', 'Pesanan tidak ditemukan.');
            redirect(APP_URL.'/index.php?r=order/history');
        }
        $paidQris = $before['metode_bayar'] === 'QRIS' && $before['status_pembayaran'] === 'TERVERIFIKASI';
        $reason = trim((string)($_POST['alasan'] ?? ''));
        if ($reason === 'Alasan lainnya') {
            $otherReason = trim((string)($_POST['alasan_lainnya'] ?? ''));
            if ($otherReason === '') {
                flash('error', 'Tuliskan alasan pembatalan terlebih dahulu.');
                redirect(APP_URL.'/index.php?r=order/detail&id='.$txId);
            }
            $reason .= ': '.$otherReason;
        }
        try {
            $this->orders->cancelByCustomer($txId, $cid, $reason);
            flash('success', $paidQris
                ? 'Pesanan dibatalkan. Pengajuan refund QRIS sudah masuk ke admin.'
                : 'Pesanan berhasil dibatalkan. Tidak ada refund yang perlu diproses.');
        } catch (Throwable $e) {
            flash('error', $e instanceof PDOException ? 'Pembatalan gagal diproses. Coba lagi.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=order/detail&id='.$txId);
    }

    public function history(): void {
        $cid = $this->customerId();
        $orders = $this->orders->customerOrders($cid);
        foreach ($orders as &$o) {
            $o['grouped_items'] = $this->orders->groupItems($this->orders->items((int)$o['id']));
            $o['progress'] = order_progress((string)$o['status_pesanan'],
            (string)$o['jenis_pesanan']);
        }
        unset($o);
        $reviewsByTransaction = [];
        $reviewIds = array_map(static fn($o) => (int)$o['id'],
        $orders);
        if ($reviewIds) {
            $placeholders = implode(',',
            array_fill(0,
            count($reviewIds),
            '?'));
            $stmt = Database::connection()->prepare("SELECT * FROM ulasan_pelanggan WHERE pelanggan_id=? AND transaksi_id IN ($placeholders)");
            $stmt->execute(array_merge([$cid],
            $reviewIds));
            foreach ($stmt->fetchAll() as $review) $reviewsByTransaction[(int)$review['transaksi_id']] = $review;
        }
        $openReviewId = (int)($_GET['review'] ?? 0);
        $rewards = (new RewardModel())->rewardsForCustomer($cid);
        $chatUnread = (new ChatModel())->unreadForCustomer($cid);
        $title = 'Pesanan Saya';
        require BASE_PATH.'/view/order/history.php';
    }
    public function detail(): void {
        $cid = $this->customerId();
        $txId = (int)($_GET['id'] ?? 0);
        $order = $this->orders->customerOrder($txId,
        $cid);
        if (!$order) {
            flash('error',
            'Pesanan tidak ditemukan atau bukan milik akunmu.');
            redirect(APP_URL.'/index.php?r=order/history');
        }
        $items = $this->orders->items($txId);
        $groupedItems = $this->orders->groupItems($items);
        $chatThread = (new ChatModel())->threadByOrder($txId);
        $canCancel = $this->orders->canCustomerCancel($order);
        $createdMessage = flash('order_created');
        $paymentError = flash('payment_error');
        $ongkirPending = $order['jenis_pesanan'] === 'DELIVERY' && ($order['ongkir_status'] ?? '') !== 'DIKONFIRMASI';
        $qrisImageUrl = ($order['status_pesanan'] !== 'DIBATALKAN' && $this->currentQrisFile())
            ? APP_URL.'/index.php?r=order/qris-image&id='.(int)$order['id'] : null;
        $title = 'Detail Pesanan';
        require BASE_PATH.'/view/order/detail.php';
    }
}
