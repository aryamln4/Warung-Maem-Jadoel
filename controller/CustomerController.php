<?php
declare(strict_types=1);
/** Area pelanggan: buku alamat, keranjang, dan pengaturan pengiriman. */
class CustomerController {
    private function customerId(): int {
        if (empty($_SESSION['customer_id'])) {
            if ($this->wantsJson()) {
                http_response_code(401);
                echo json_encode(['ok' => false,
                'message' => 'Silakan masuk terlebih dahulu.']);
                exit;
            }
            redirect(APP_URL.'/index.php?r=auth/login');
        }
        $id=(int)$_SESSION['customer_id'];
        $user=(new AuthModel())->findCustomer($id);
        if (!$user || $user['status']!=='AKTIF') {
            unset($_SESSION['customer_id']);
            if ($this->wantsJson()) { $this->json(['ok'=>false,'message'=>'Akun tidak aktif.'],401); exit; }
            redirect(APP_URL.'/index.php?r=auth/login');
        }
        return $id;
    }
    private function wantsJson(): bool {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
        && (str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''),
        'application/json') || ($_POST['ajax'] ?? '') === '1');
    }
    private function json(array $data,
    int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data,
        JSON_UNESCAPED_UNICODE);
        exit;
    }
    public function address(): void {
        $cid = $this->customerId();
        $addresses = (new AddressModel())->all($cid);
        $primary = $addresses[0] ?? null;
        $settings = (new ShippingModel())->settings();
        $title = 'Lokasi';
        require BASE_PATH.'/view/customer/address.php';
    }
    public function saveAddress(): void {
        $cid = $this->customerId();
        verify_csrf();
        $id = (int)($_POST['id'] ?? 0) ?: null;
        try {
            $label = AdminFormRules::text($_POST['label'] ?? 'Rumah', 50, true);
            if (!in_array($label, ['Rumah', 'Kantor', 'Lainnya'], true)) {
                throw new RuntimeException('Jenis alamat tidak valid.');
            }
            $nama = AdminFormRules::text($_POST['nama_penerima'] ?? '', 120, true);
            $hp = AdminFormRules::text($_POST['no_hp'] ?? '', 30, true);
            $jalan = AdminFormRules::text($_POST['jalan'] ?? '', 180, true);
            $rt = AdminFormRules::text($_POST['rt'] ?? '', 3);
            $rw = AdminFormRules::text($_POST['rw'] ?? '', 3);
            foreach (['RT' => $rt, 'RW' => $rw] as $labelRtRw => $valueRtRw) {
                if ($valueRtRw !== '' && !preg_match('/^\d{1,3}$/D', $valueRtRw)) {
                    throw new RuntimeException($labelRtRw.' harus berupa angka maksimal 3 digit.');
                }
            }
            $kelurahan = AdminFormRules::text($_POST['kelurahan'] ?? '', 100, true);
            $kecamatan = AdminFormRules::text($_POST['kecamatan'] ?? '', 100, true);
            $kota = AdminFormRules::text($_POST['kota'] ?? '', 100, true);
            $provinsi = AdminFormRules::text($_POST['provinsi'] ?? '', 100, true);
            $kodePos = AdminFormRules::text($_POST['kode_pos'] ?? '', 10, true);
            if (!preg_match('/^\d{5}$/D', $kodePos)) {
                throw new RuntimeException('Kode pos harus terdiri dari 5 angka.');
            }
            // Link Maps tetap dipertahankan karena dipakai admin untuk memeriksa lokasi delivery.
            $link = StoreLocationRules::maps($_POST['maps_url'] ?? '');
            (new AddressModel())->save($cid, [
                'label' => $label,
                'nama_penerima' => $nama,
                'no_hp' => $hp,
                'alamat' => $link,
                'jalan' => $jalan,
                'rt' => $rt,
                'rw' => $rw,
                'kelurahan' => $kelurahan,
                'kecamatan' => $kecamatan,
                'kota' => $kota,
                'provinsi' => $provinsi,
                'kode_pos' => $kodePos,
                'patokan' => '',
                'latitude' => null,
                'longitude' => null,
                'is_utama' => true,
            ], $id);
            flash('success', 'Alamat berhasil disimpan.');
        } catch (Throwable $e) {
            flash('error', $e instanceof PDOException ? 'Alamat gagal disimpan. Pastikan migrasi database sudah dijalankan.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=customer/address');
    }
    public function deleteAddress(): void {
        $cid = $this->customerId();
        verify_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) (new AddressModel())->deactivate($id,
        $cid);
        flash('success',
        'Alamat dihapus dari daftar.');
        redirect(APP_URL.'/index.php?r=customer/address');
    }
    public function setPrimaryAddress(): void {
        $cid = $this->customerId();
        verify_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) (new AddressModel())->setPrimary($id,
        $cid);
        redirect(APP_URL.'/index.php?r=customer/address');
    }
    public function cart(): void {
        $cid = $this->customerId();
        $cart = new CartModel();
        $items = $cart->items($cid);
        $subtotal = 0.0;
        foreach ($items as $i) $subtotal += (float)$i['subtotal'];
        $settings = (new ShippingModel())->settings();
        $promo = (new VoucherModel())->activePromo();
        $title = 'Keranjang';
        require BASE_PATH.'/view/order/cart.php';
    }
    public function cartAdd(): void {
        $cid = $this->customerId();
        verify_csrf();
        try {
            $topping = isset($_POST['topping_id']) && $_POST['topping_id'] !== '' ? (int)$_POST['topping_id'] : null;
            $level = isset($_POST['level_pedas']) && $_POST['level_pedas'] !== '' ? (int)$_POST['level_pedas'] : null;
            (new CartModel())->add($cid,
            (int)($_POST['menu_id'] ?? 0),
            (int)($_POST['qty'] ?? 1),
            $topping,
            $level);
            if (!$this->wantsJson()) {
                flash('success',
                'Menu ditambahkan ke keranjang.');
                redirect(APP_URL.'/index.php?r=order/menu');
            }
            $cart = new CartModel();
            $this->json(['ok' => true,
            'count' => $cart->count($cid),
            'subtotal' => $cart->subtotal($cid),
            'items' => $cart->items($cid)]);
        }  catch (Throwable $e) {
            if (!$this->wantsJson()) {
                flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Menu gagal ditambahkan. Coba kembali.');
                redirect(APP_URL.'/index.php?r='. (($_POST['source']??'')==='public-menu' ? 'public/menu' : 'order/menu'));
            }
            $this->json(['ok' => false,
            'message' => $e->getMessage()],
            422);
        }
    }
    public function cartUpdate(): void {
        $cid = $this->customerId();
        verify_csrf();
        try {
            (new CartModel())->update((int)($_POST['item_id'] ?? 0),
            $cid,
            (int)($_POST['qty'] ?? 1));
            if (!$this->wantsJson()) {
                flash('success',
                'Jumlah item diperbarui.');
                redirect(APP_URL.'/index.php?r=customer/cart');
            }
            $cart = new CartModel();
            $this->json(['ok' => true,
            'count' => $cart->count($cid),
            'subtotal' => $cart->subtotal($cid),
            'items' => $cart->items($cid)]);
        }  catch (Throwable $e) {
            if (!$this->wantsJson()) {
                flash('error',
                $e->getMessage());
                redirect(APP_URL.'/index.php?r=customer/cart');
            }
            $this->json(['ok' => false,
            'message' => $e->getMessage()],
            422);
        }
    }
    public function cartRemove(): void {
        $cid = $this->customerId();
        verify_csrf();
        try {
            (new CartModel())->remove((int)($_POST['item_id'] ?? 0),
            $cid);
            if (!$this->wantsJson()) {
                flash('success',
                'Item dihapus dari keranjang.');
                redirect(APP_URL.'/index.php?r=customer/cart');
            }
            $cart = new CartModel();
            $this->json(['ok' => true,
            'count' => $cart->count($cid),
            'subtotal' => $cart->subtotal($cid),
            'items' => $cart->items($cid)]);
        }  catch (Throwable $e) {
            if (!$this->wantsJson()) {
                flash('error',
                $e->getMessage());
                redirect(APP_URL.'/index.php?r=customer/cart');
            }
            $this->json(['ok' => false,
            'message' => $e->getMessage()],
            422);
        }
    }
}
