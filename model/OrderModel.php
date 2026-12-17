<?php
declare(strict_types=1);
class OrderModel extends BaseModel {
    public function activeTables(): array {
        return $this->db->query("SELECT m.* FROM meja m WHERE m.status_aktif=1 AND NOT EXISTS (
            SELECT 1 FROM transaksi_penjualan t WHERE t.meja_id=m.id AND t.status_pesanan NOT IN('SELESAI','DIBATALKAN')
        ) ORDER BY m.nomor_meja+0,m.nomor_meja")->fetchAll();
    }
    public function findActiveTable(int $id): ?array {
        $s=$this->db->prepare("SELECT m.* FROM meja m WHERE m.id=? AND m.status_aktif=1 AND NOT EXISTS (
            SELECT 1 FROM transaksi_penjualan t WHERE t.meja_id=m.id AND t.status_pesanan NOT IN('SELESAI','DIBATALKAN')
        ) LIMIT 1");
        $s->execute([$id]);
        return $s->fetch()?:null;
    }
    /**
     * Membuat transaksi + detail + (bila delivery) snapshot pengiriman + thread chat.
     * $extra: sumber_pesanan, alamat_id, ongkir, voucher_id, potongan_voucher,
     *         status (override), shipping (array data alamat), jarak_km.
     */
    public function createOrder(int $customerId,
    ?int $tableId,
    string $orderType,
    string $method,
    array $items,
    float $total,
    array $extra = []): int {
        if (!in_array($orderType,
        ['DINE_IN',
        'TAKEAWAY',
        'DELIVERY'],
        true)) throw new InvalidArgumentException('Jenis pesanan tidak valid.');
        if (!in_array($method, ['QRIS', 'TUNAI'], true)) throw new InvalidArgumentException('Metode pembayaran tidak valid.');
        if ($orderType === 'DELIVERY' && $method !== 'QRIS') {
            throw new RuntimeException('Pesanan Delivery wajib dibayar lunas melalui QRIS. Tunai/COD tidak tersedia.');
        }
        $this->db->exec('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
        $this->db->beginTransaction();
        try {
            // Serialisasi checkout untuk keranjang yang sama; cek ulang data/harga di server.
            $cart = new CartModel();
            $cart->lockCustomerCart($customerId);
            $ids = array_values(array_unique(array_map(fn($i)=>(int)$i['menu_id'],$items)));
            sort($ids);
            $lock = $this->db->prepare('SELECT id FROM menu WHERE id=? AND status_aktif=1 FOR UPDATE');
            foreach ($ids as $id) { $lock->execute([$id]); if (!$lock->fetchColumn()) throw new RuntimeException('Produk sudah tidak tersedia.'); }
            $fresh = $cart->checkoutItems($customerId);
            if (!$fresh['items'] || $fresh['items'] !== $items) throw new RuntimeException('Keranjang atau harga berubah. Periksa ulang checkout.');
            if ($orderType === 'DINE_IN') {
                if (!$tableId) throw new RuntimeException('Pilih meja dine-in yang tersedia.');
                $tableLock = $this->db->prepare('SELECT id FROM meja WHERE id=? AND status_aktif=1 FOR UPDATE');
                $tableLock->execute([$tableId]);
                if (!$tableLock->fetchColumn()) throw new RuntimeException('Meja sudah tidak tersedia. Pilih meja lain.');
                $occupied = $this->db->prepare("SELECT id FROM transaksi_penjualan WHERE meja_id=? AND status_pesanan NOT IN('SELESAI','DIBATALKAN') LIMIT 1 FOR UPDATE");
                $occupied->execute([$tableId]);
                if ($occupied->fetchColumn()) throw new RuntimeException('Meja baru saja digunakan pelanggan lain. Pilih meja lain.');
            }
            if (!empty($extra['voucher_id'])) {
                $v=$this->db->prepare('SELECT kode FROM voucher WHERE id=? FOR UPDATE');
                $v->execute([(int)$extra['voucher_id']]);
                $code=$v->fetchColumn();
                $check=(new VoucherModel())->validate((string)$code,$customerId,(float)$fresh['total'],(float)($extra['ongkir']??0),$orderType==='DELIVERY');
                if (!$check['ok'] || abs((float)$check['potongan']-(float)$extra['potongan_voucher'])>0.005) throw new RuntimeException('Voucher berubah. Periksa ulang checkout.');
            }
            if (abs($total-max(0,(float)$fresh['total']+(float)($extra['ongkir']??0)-(float)($extra['potongan_voucher']??0)))>0.005) throw new RuntimeException('Total pesanan berubah.');
            // Nomor pesanan permanen: MJ-YYYYMMDD-NNN (antrean harian).
            $status = $extra['status'] ?? ($method === 'QRIS' ? 'MENUNGGU_PEMBAYARAN' : 'MENUNGGU_KONFIRMASI');
            $sumber = in_array($extra['sumber_pesanan'] ?? 'WEBSITE',
            ['WEBSITE',
            'KASIR'],
            true) ? $extra['sumber_pesanan'] : 'WEBSITE';
            $ongkir = max(0,
            (float)($extra['ongkir'] ?? 0));
            $potongan = max(0,
            (float)($extra['potongan_voucher'] ?? 0));
            $alamatId = !empty($extra['alamat_id']) ? (int)$extra['alamat_id'] : null;
            $voucherId = !empty($extra['voucher_id']) ? (int)$extra['voucher_id'] : null;
            $rewardTicketId = !empty($extra['reward_ticket_id']) ? (int)$extra['reward_ticket_id'] : null;
            $rewardTicket = null;
            if ($rewardTicketId) {
                $rewardTicket = (new RewardModel())->ticketForUpdate($rewardTicketId, $customerId);
                if (!$rewardTicket) throw new RuntimeException('Tiket bonus tidak tersedia atau sudah pernah digunakan.');
            }
            $s = $this->db->prepare("INSERT INTO transaksi_penjualan(nomor_pesanan,pelanggan_id,meja_id,alamat_id,voucher_id,reward_ticket_id,jenis_pesanan,sumber_pesanan,status_pesanan,metode_bayar,status_pembayaran,total_bayar,ongkir,potongan_voucher,stock_reference_only) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)");
            $s->execute(['TEMP-'.bin2hex(random_bytes(8)),
            $customerId,
            $tableId,
            $alamatId,
            $voucherId,
            $rewardTicketId,
            $orderType,
            $sumber,
            $status,
            $method,
            'MENUNGGU',
            $total,
            $ongkir,
            $potongan]);
            $tx = (int)$this->db->lastInsertId();
            $dateStmt = $this->db->prepare("SELECT DATE(tanggal) FROM transaksi_penjualan WHERE id=? FOR UPDATE");
            $dateStmt->execute([$tx]);
            $orderDate = (string)$dateStmt->fetchColumn();
            if ($orderDate === '') throw new RuntimeException('Tanggal transaksi tidak tersedia.');
            $this->db->prepare("INSERT IGNORE INTO nomor_pesanan_harian(tanggal,nomor_terakhir) VALUES(?,0)")->execute([$orderDate]);
            $seqStmt = $this->db->prepare("SELECT nomor_terakhir FROM nomor_pesanan_harian WHERE tanggal=? FOR UPDATE");
            $seqStmt->execute([$orderDate]);
            $sequence = (int)$seqStmt->fetchColumn() + 1;
            if ($sequence > 999) throw new RuntimeException('Nomor antrean transaksi hari ini sudah mencapai batas 999.');
            $this->db->prepare("UPDATE nomor_pesanan_harian SET nomor_terakhir=? WHERE tanggal=?")->execute([$sequence,
            $orderDate]);
            $nomor = 'MJ-'.str_replace('-',
            '',
            $orderDate).'-'.str_pad((string)$sequence,
            3,
            '0',
            STR_PAD_LEFT);
            $this->db->prepare("UPDATE transaksi_penjualan SET nomor_pesanan=? WHERE id=?")->execute([$nomor,
            $tx]);
            $d = $this->db->prepare("INSERT INTO detail_transaksi(transaksi_id,menu_id,qty,harga_satuan,subtotal,topping_id,level_pedas,is_gratis) VALUES(?,?,?,?,?,?,?,?)");
            foreach ($items as $i) $d->execute([$tx,
            $i['menu_id'],
            $i['qty'],
            $i['unit_price'],
            $i['subtotal'],
            $i['topping_id'] ?: null,
            $i['level_pedas'] !== null ? $i['level_pedas'] : null,
            $i['is_gratis'] ? 1 : 0]);
            if ($rewardTicket) {
                $this->db->prepare('INSERT INTO detail_transaksi(transaksi_id,menu_id,qty,harga_satuan,subtotal,is_gratis) VALUES(?,?,1,?,0,1)')
                    ->execute([$tx, (int)$rewardTicket['menu_hadiah_id'], (float)$rewardTicket['harga']]);
                (new RewardModel())->reserveTicket($rewardTicketId, $tx);
            }
            $ingredientItems=$items;
            if ($rewardTicket) $ingredientItems[]=['menu_id'=>(int)$rewardTicket['menu_hadiah_id'],'qty'=>1];
            (new RecipeModel())->assertIngredientsAvailable($ingredientItems);
            $this->stockOutForOrder($tx);
            (new RecipeModel())->consumeForOrder($tx);
            $this->db->prepare('INSERT INTO reservasi_stok(transaksi_id) VALUES(?)')->execute([$tx]);
            $cart->clear($customerId);
            if ($orderType === 'DELIVERY' && !empty($extra['shipping'])) {
                (new ShippingModel())->create($tx,
                $alamatId,
                $extra['shipping'],
                (float)($extra['jarak_km'] ?? 0),
                $ongkir);
            }
            if ($voucherId) {
                if ($orderType==='DELIVERY' && ($check['voucher']['tipe']??'')==='ONGKIR') {
                    $this->db->prepare('INSERT INTO voucher_ongkir_snapshot(transaksi_id,batas_potongan) VALUES(?,?)')->execute([$tx,(float)$check['voucher']['nilai']]);
                }
                (new VoucherModel())->record($voucherId,
                $customerId,
                $tx,
                $potongan);
            }
            // Setiap pesanan punya ruang chat (dibuat kosong; pesan pertama membuatnya aktif).
            $this->db->prepare("INSERT IGNORE INTO chat_thread(transaksi_id,pelanggan_id) VALUES(?,?)")->execute([$tx,
            $customerId]);
            $this->db->commit();
            return $tx;
        }  catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
    private function orderSelect(): string {
        return "SELECT t.*,COALESCE(NULLIF(TRIM(pel.nama),''),NULLIF(TRIM(pel.username),''),'Pelanggan') AS pelanggan,pel.nama AS nama_pelanggan,pel.username AS username_pelanggan,pel.no_hp AS hp_pelanggan,
            m.nomor_meja,v.kode voucher_kode,v.tipe voucher_tipe,
            s.id pengiriman_id,s.ongkir_status,s.biaya_ongkir,s.jarak_km,s.ekspedisi,s.link_lacak,
            s.status pengiriman_status,s.alamat_teks,s.maps_url,s.nama_penerima,s.no_hp_penerima,s.patokan,
            s.latitude pengiriman_lat,s.longitude pengiriman_lng,s.dikirim_at,s.selesai_at,
            r.id cancellation_id,r.jenis cancellation_type,r.alasan cancellation_reason,r.status refund_status,
            r.catatan_admin refund_note,r.jumlah_refund,r.referensi_refund,r.selesai_at refund_completed_at
            FROM transaksi_penjualan t
            JOIN pelanggan pel ON pel.id=t.pelanggan_id
            LEFT JOIN meja m ON m.id=t.meja_id
            LEFT JOIN voucher v ON v.id=t.voucher_id
            LEFT JOIN pengiriman s ON s.transaksi_id=t.id
            LEFT JOIN pengembalian_pesanan r ON r.transaksi_id=t.id";
    }
    public function customerOrder(int $id,
    int $customerId): ?array {
        $s = $this->db->prepare($this->orderSelect()." WHERE t.id=? AND t.pelanggan_id=? LIMIT 1");
        $s->execute([$id,
        $customerId]);
        return $s->fetch() ?: null;
    }
    public function items(int $tx): array {
        $s = $this->db->prepare("SELECT d.*,m.nama_produk,m.foto,t.nama topping FROM detail_transaksi d JOIN menu m ON m.id=d.menu_id LEFT JOIN topping t ON t.id=d.topping_id WHERE d.transaksi_id=? ORDER BY d.id");
        $s->execute([$tx]);
        return $s->fetchAll();
    }
    public function customerOrders(int $customerId): array {
        $s = $this->db->prepare($this->orderSelect()." WHERE t.pelanggan_id=? ORDER BY t.id DESC");
        $s->execute([$customerId]);
        return $s->fetchAll();
    }
    public function canCustomerCancel(array $order): bool {
        return OrderRules::canCancel($order);
    }

    public function cancelByCustomer(int $tx, int $customerId, string $reason): void {
        $reason = trim($reason);
        if ($reason === '' || strlen($reason) > 500) throw new RuntimeException('Pilih alasan pembatalan terlebih dahulu.');
        $this->db->beginTransaction();
        try {
            $q = $this->db->prepare('SELECT * FROM transaksi_penjualan WHERE id=? AND pelanggan_id=? FOR UPDATE');
            $q->execute([$tx, $customerId]);
            $row = $q->fetch();
            if (!$row) throw new RuntimeException('Pesanan tidak ditemukan.');
            if (!$this->canCustomerCancel($row)) throw new RuntimeException('Pesanan sudah masuk tahap yang tidak dapat dibatalkan. Hubungi warung melalui chat jika membutuhkan bantuan.');

            $paidQris = $row['metode_bayar'] === 'QRIS' && $row['status_pembayaran'] === 'TERVERIFIKASI';
            $recordType = $paidQris ? 'REFUND' : 'PEMBATALAN';
            $existing = $this->db->prepare('SELECT id FROM pengembalian_pesanan WHERE transaksi_id=? FOR UPDATE');
            $existing->execute([$tx]);
            if ($existing->fetchColumn()) throw new RuntimeException('Pembatalan pesanan ini sudah tercatat.');

            $rewardService = new RewardService($this->db, new RewardModel());
            if ($paidQris && !empty($row['reward_processed_at'])) {
                $rewardService->reverse($customerId, $tx);
            } else {
                $rewardService->releaseTicketForCancelledOrder($tx);
            }
            $this->restoreStockForCancelledOrder($row);
            (new RecipeModel())->restoreForCancelledOrder($tx);
            $paymentStatus = $paidQris ? 'TERVERIFIKASI' : 'DITOLAK';
            $this->db->prepare("UPDATE transaksi_penjualan SET status_pesanan='DIBATALKAN',status_pembayaran=?,stock_reversed_at=COALESCE(stock_reversed_at,NOW()) WHERE id=?")
                ->execute([$paymentStatus, $tx]);
            $this->db->prepare("UPDATE reservasi_stok SET status='DILEPAS' WHERE transaksi_id=? AND status<>'DILEPAS'")->execute([$tx]);
            // Voucher tetap dianggap telah dipakai setelah pembayaran terverifikasi, meskipun pesanan kemudian direfund.
            if ($row['status_pembayaran'] !== 'TERVERIFIKASI') {
                $this->db->prepare('DELETE FROM voucher_redemption WHERE transaksi_id=?')->execute([$tx]);
            }
            if ($row['jenis_pesanan'] === 'DELIVERY') (new ShippingModel())->setStatus($tx, 'DIBATALKAN');

            $this->db->prepare('INSERT INTO pengembalian_pesanan(transaksi_id,jenis,alasan,status) VALUES(?,?,?,?)')
                ->execute([$tx, $recordType, $reason, $paidQris ? 'DIAJUKAN' : 'SELESAI']);
            $this->db->commit();
            $row['nomor_pesanan'] = $row['nomor_pesanan'] ?? '#'.$tx;
            $this->notifyStatusChange($row, 'DIBATALKAN');
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    private function restoreStockForCancelledOrder(array $row): void {
        $tx = (int)$row['id'];
        if (!empty($row['stock_reversed_at'])) return;
        if (!empty($row['stock_processed_at']) && empty($row['stock_reference_only'])) {
            $q = $this->db->prepare('SELECT menu_id,SUM(qty) qty FROM detail_transaksi WHERE transaksi_id=? AND is_gratis=0 GROUP BY menu_id ORDER BY menu_id');
            $q->execute([$tx]);
            foreach ($q->fetchAll() as $item) {
                $qty = (int)$item['qty'];
                $menuId = (int)$item['menu_id'];
                $u = $this->db->prepare('UPDATE stok_produk SET jumlah_stok=jumlah_stok+? WHERE menu_id=?');
                $u->execute([$qty, $menuId]);
                if ($u->rowCount() !== 1) throw new RuntimeException('Stok produk tidak ditemukan saat membatalkan pesanan.');
                $this->db->prepare("INSERT INTO kartu_stok(stok_produk_id,jenis,jumlah,keterangan) SELECT id,'MASUK',?,? FROM stok_produk WHERE menu_id=?")
                    ->execute([$qty, 'Pengembalian stok pembatalan #'.$tx, $menuId]);
            }
        }
        $this->db->prepare('UPDATE transaksi_penjualan SET stock_reversed_at=NOW() WHERE id=? AND stock_reversed_at IS NULL')->execute([$tx]);
    }
    private function applyRewardOnce(array $row): void {
        if (!empty($row['reward_processed_at'])) return;
        (new RewardService($this->db,new RewardModel()))->apply((int)$row['pelanggan_id'],(int)$row['id']);
        $this->db->prepare('UPDATE transaksi_penjualan SET reward_processed_at=NOW() WHERE id=?')->execute([$row['id']]);
    }
    public function cancelUnpaid(int $tx, bool $providerRejected = false, ?string $reason = null, ?float $distanceKm = null): void {
        $this->db->beginTransaction();
        try {
            $q = $this->db->prepare('SELECT * FROM transaksi_penjualan WHERE id=? FOR UPDATE');
            $q->execute([$tx]);
            $row = $q->fetch();
            if (!$row) throw new RuntimeException('Pesanan tidak ditemukan.');
            if ($row['status_pesanan'] === 'DIBATALKAN') { $this->db->commit(); return; }
            if ($row['status_pembayaran'] === 'TERVERIFIKASI' || !in_array($row['status_pesanan'], ['MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI'], true)) {
                throw new RuntimeException('Pesanan terbayar/diproses tidak dapat dibatalkan melalui tindakan ini.');
            }
            if ($distanceKm !== null) {
                if ($row['jenis_pesanan'] !== 'DELIVERY' || ShippingModel::isWithinDeliveryLimit($distanceKm)) {
                    throw new RuntimeException('Penolakan jarak hanya berlaku untuk Delivery yang melebihi 10 km.');
                }
                $shippingLock = $this->db->prepare('SELECT id FROM pengiriman WHERE transaksi_id=? FOR UPDATE');
                $shippingLock->execute([$tx]);
                if (!$shippingLock->fetchColumn()) throw new RuntimeException('Data pengiriman tidak ditemukan untuk mencatat jarak penolakan.');
                $this->db->prepare('UPDATE pengiriman SET jarak_km=? WHERE transaksi_id=?')->execute([$distanceKm, $tx]);
            }
            $cancelReason = trim((string)$reason);
            if ($cancelReason === '') $cancelReason = $providerRejected ? 'Pesanan ditolak oleh admin.' : 'Dibatalkan oleh admin';
            $existing = $this->db->prepare('SELECT id FROM pengembalian_pesanan WHERE transaksi_id=? FOR UPDATE');
            $existing->execute([$tx]);
            if (!$existing->fetchColumn()) {
                $this->db->prepare("INSERT INTO pengembalian_pesanan(transaksi_id,jenis,alasan,status) VALUES(?,'PEMBATALAN',?,'SELESAI')")->execute([$tx, $cancelReason]);
            }
            (new RewardService($this->db, new RewardModel()))->releaseTicketForCancelledOrder($tx);
            $this->restoreStockForCancelledOrder($row);
            (new RecipeModel())->restoreForCancelledOrder($tx);
            $this->db->prepare("UPDATE transaksi_penjualan SET status_pembayaran='DITOLAK',status_pesanan='DIBATALKAN',stock_reversed_at=COALESCE(stock_reversed_at,NOW()) WHERE id=?")->execute([$tx]);
            $this->db->prepare("UPDATE reservasi_stok SET status='DILEPAS' WHERE transaksi_id=? AND status<>'DILEPAS'")->execute([$tx]);
            $this->db->prepare('DELETE FROM voucher_redemption WHERE transaksi_id=?')->execute([$tx]);
            if ($row['jenis_pesanan'] === 'DELIVERY') (new ShippingModel())->setStatus($tx, 'DIBATALKAN');
            $this->db->commit();
            $this->notifyStatusChange($row, 'DIBATALKAN', $cancelReason);
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
    public function allRunning(): array {
        return $this->db->query($this->orderSelect()."
            WHERE t.status_pesanan IN (
                'MENUNGGU_PEMBAYARAN','MENUNGGU_KONFIRMASI','DITERIMA','DIPROSES',
                'SIAP_DIANTAR','DIKIRIM','SIAP_DIAMBIL','SIAP_DISAJIKAN','DISAJIKAN',
                'DIKEMAS','SEDANG_DIANTAR'
            )
            ORDER BY t.id ASC")->fetchAll();
    }

    /** Pesanan selesai terbaru untuk kolom riwayat operasional admin. */
    public function recentCompleted(int $limit = 20): array {
        $limit = max(1, min(50, $limit));
        return $this->db->query($this->orderSelect()." WHERE t.status_pesanan='SELESAI' ORDER BY t.id DESC LIMIT ".$limit)->fetchAll();
    }

    public function adminOrderDetail(int $tx): ?array {
        $s = $this->db->prepare($this->orderSelect()." WHERE t.id=? LIMIT 1");
        $s->execute([$tx]);
        $order = $s->fetch();
        if (!$order) return null;
        $order['items'] = $this->items($tx);
        $order['grouped_items'] = $this->groupItems($order['items']);
        $order['chat_thread'] = (new ChatModel())->threadByOrder($tx);
        return $order;
    }
    public function groupItems(array $items): array {
        $groups = [];
        foreach ($items as $item) {
            $menuId = (int)$item['menu_id'];
            $isGratis = (int)($item['is_gratis'] ?? 0) === 1;
            $groupKey = $menuId.'|'.($isGratis ? 'gratis' : 'normal');
            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = ['menu_id' => $menuId,
                'nama_produk' => $item['nama_produk'],
                'foto' => $item['foto'] ?? '',
                'is_gratis' => $isGratis,
                'qty' => 0,
                'subtotal' => 0,
                'variants' => []];
            }
            $groups[$groupKey]['qty'] += (int)$item['qty'];
            $groups[$groupKey]['subtotal'] += (float)$item['subtotal'];
            $toppingId = $item['topping_id'] !== null ? (string)$item['topping_id'] : '0';
            $level = $item['level_pedas'] !== null ? (string)$item['level_pedas'] : '-';
            $key = $toppingId.'|'.$level;
            if (!isset($groups[$groupKey]['variants'][$key])) {
                $groups[$groupKey]['variants'][$key] = ['topping' => $item['topping'] ?? ($item['topping_name'] ?? null),
                'level_pedas' => $item['level_pedas'],
                'qty' => 0,
                'subtotal' => 0];
            }
            $groups[$groupKey]['variants'][$key]['qty'] += (int)$item['qty'];
            $groups[$groupKey]['variants'][$key]['subtotal'] += (float)$item['subtotal'];
        }
        foreach ($groups as &$g) $g['variants'] = array_values($g['variants']);
        unset($g);
        return array_values($groups);
    }
    public function adminSetStatus(int $tx, string $status, ?array $courier = null): void {
        if ($status === 'DIBATALKAN') { $this->cancelUnpaid($tx); return; }
        $this->db->beginTransaction();
        try {
            $q = $this->db->prepare('SELECT * FROM transaksi_penjualan WHERE id=? FOR UPDATE');
            $q->execute([$tx]);
            $row = $q->fetch();
            if (!$row) throw new RuntimeException('Pesanan tidak ditemukan.');
            if ($row['status_pesanan'] === $status) { $this->db->commit(); return; }
            if ($row['status_pembayaran'] !== 'TERVERIFIKASI' || !OrderRules::canMove((string)$row['jenis_pesanan'], (string)$row['status_pesanan'], $status)) {
                throw new RuntimeException('Urutan status pesanan tidak valid atau pembayaran belum dikonfirmasi.');
            }
            if ($row['jenis_pesanan'] === 'DELIVERY' && $status === 'DIKIRIM' && $courier !== null) {
                (new ShippingModel())->setCourier($tx, (string)($courier['ekspedisi'] ?? ''), (string)($courier['link'] ?? ''));
            }
            $this->db->prepare('UPDATE transaksi_penjualan SET status_pesanan=? WHERE id=?')->execute([$status, $tx]);
            if ($row['jenis_pesanan'] === 'DELIVERY') {
                $shippingStatus = match ($status) {
                    'SIAP_DIANTAR' => 'DIKEMAS',
                    'DIKIRIM' => 'DIKIRIM',
                    'SELESAI' => 'TIBA',
                    default => null,
                };
                if ($shippingStatus !== null) (new ShippingModel())->setStatus($tx, $shippingStatus);
            }
            if ($status === 'SELESAI') {
                // Gunakan tanggal saat pembayaran diterima (zona waktu aplikasi, Asia/Jakarta),
                // bukan tanggal ketika pelanggan pertama kali membuat pesanan.
                $paymentDate = date('Y-m-d');
                $this->db->prepare('INSERT INTO jurnal_penjualan(transaksi_id,tanggal,jumlah) SELECT id,?,total_bayar FROM transaksi_penjualan WHERE id=? ON DUPLICATE KEY UPDATE jumlah=VALUES(jumlah)')->execute([$paymentDate, $tx]);
                // Poin baru diberikan setelah transaksi benar-benar selesai, bukan saat baru dibayar.
                $this->applyRewardOnce($row);
            }
            $this->db->commit();
            $this->notifyStatusChange($row, $status);
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
    private function notifyStatusChange(array $row, string $status, ?string $detail = null): void {
        $labels = [
            'DITERIMA' => 'pembayaran telah dikonfirmasi. Pesanan diterima dan menunggu untuk mulai diproses.',
            'DIPROSES' => 'pesanan mulai diproses oleh warung.',
            'SIAP_DIANTAR' => 'pesanan sudah siap diantar.',
            'DIKIRIM' => 'pesanan sudah dikirim.',
            'SIAP_DIAMBIL' => 'pesanan sudah siap diambil di Warung Maem Jadoel.',
            'SIAP_DISAJIKAN' => 'pesanan sudah siap disajikan.',
            'DISAJIKAN' => 'pesanan sudah disajikan ke meja.',
            'DIKEMAS' => 'pesanan sedang dikemas.',
            'SEDANG_DIANTAR' => 'pesanan sedang diantar.',
            'SELESAI' => 'sudah selesai. Terima kasih sudah memesan di Warung Maem Jadoel.',
            'DIBATALKAN' => 'telah dibatalkan. Silakan lihat informasi refund jika pembayaran QRIS sudah terverifikasi.',
        ];
        $label = $labels[$status] ?? null;
        if ($label === null) return;
        if ($status === 'DIBATALKAN' && trim((string)$detail) !== '') $label .= ' Alasan: '.trim((string)$detail).'.';
        $tx = (int)($row['id'] ?? 0);
        $customerId = (int)($row['pelanggan_id'] ?? 0);
        if ($tx < 1 || $customerId < 1) return;
        if ($status === 'DIKIRIM') {
            try {
                $q = $this->db->prepare('SELECT ekspedisi,link_lacak FROM pengiriman WHERE transaksi_id=? LIMIT 1');
                $q->execute([$tx]);
                $shipping = $q->fetch() ?: [];
                $provider = trim((string)($shipping['ekspedisi'] ?? ''));
                $link = trim((string)($shipping['link_lacak'] ?? ''));
                if ($provider !== '') $label .= ' Penyedia pengiriman: '.$provider.'.';
                if ($link !== '' && filter_var($link, FILTER_VALIDATE_URL) && in_array(strtolower((string)parse_url($link, PHP_URL_SCHEME)), ['http','https'], true)) $label .= ' Lacak pesanan: '.$link;
            } catch (Throwable $e) { error_log('[Chat link lacak #'.$tx.'] '.$e->getMessage()); }
        }
        try {
            $this->db->prepare("INSERT IGNORE INTO chat_thread(transaksi_id,pelanggan_id) VALUES(?,?)")->execute([$tx, $customerId]);
            $thread = $this->db->prepare('SELECT id FROM chat_thread WHERE transaksi_id=? LIMIT 1');
            $thread->execute([$tx]);
            $threadId = (int)$thread->fetchColumn();
            if ($threadId < 1) return;
            $nomor = trim((string)($row['nomor_pesanan'] ?? ''));
            $nomor = $nomor !== '' ? $nomor : '#'.$tx;
            $message = 'Pesanan '.$nomor.' '.$label;
            (new ChatModel())->send($threadId,'ADMIN',$message);
        } catch (Throwable $e) {
            error_log('[Chat status pesanan #'.$tx.'] '.$e->getMessage());
        }
    }
    public function confirmPayment(int $tx): void {
        $this->db->beginTransaction();
        try {
            $q = $this->db->prepare('SELECT * FROM transaksi_penjualan WHERE id=? FOR UPDATE');
            $q->execute([$tx]);
            $row = $q->fetch();
            if (!$row || !in_array($row['status_pesanan'], ['MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI'], true)) {
                throw new RuntimeException('Pesanan tidak berada pada antrean konfirmasi pembayaran.');
            }
            if ($row['status_pembayaran'] !== 'MENUNGGU') throw new RuntimeException('Pembayaran sudah dikonfirmasi atau ditolak.');
            if ($row['jenis_pesanan'] === 'DELIVERY') {
                if ($row['metode_bayar'] !== 'QRIS') throw new RuntimeException('Delivery wajib menggunakan pembayaran QRIS.');
                $ship = $this->db->prepare('SELECT ongkir_status FROM pengiriman WHERE transaksi_id=? LIMIT 1');
                $ship->execute([$tx]);
                if ((string)$ship->fetchColumn() !== 'DIKONFIRMASI') throw new RuntimeException('Konfirmasi ongkir delivery terlebih dahulu.');
            }
            $this->db->prepare("UPDATE transaksi_penjualan SET status_pembayaran='TERVERIFIKASI',status_pesanan='DITERIMA' WHERE id=? AND status_pembayaran='MENUNGGU'")->execute([$tx]);
            $this->stockOutForOrder($tx);
            (new RecipeModel())->consumeForOrder($tx);
            $this->db->prepare("UPDATE reservasi_stok SET status='TERPAKAI' WHERE transaksi_id=? AND status='AKTIF'")->execute([$tx]);
            // Catat penerimaan pembayaran sekali agar refund dapat mengimbangi pendapatan.
            // Catat pemasukan pada tanggal pembayaran benar-benar diverifikasi,
            // mengikuti zona waktu aplikasi (APP_TIMEZONE), bukan tanggal order dibuat.
            $paymentDate = date('Y-m-d');
            $this->db->prepare('INSERT INTO jurnal_penjualan(transaksi_id,tanggal,jumlah) SELECT id,?,total_bayar FROM transaksi_penjualan WHERE id=? ON DUPLICATE KEY UPDATE jumlah=VALUES(jumlah)')->execute([$paymentDate, $tx]);
            $this->db->commit();
            $this->notifyStatusChange($row, 'DITERIMA');
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Alias kompatibilitas untuk route lama; sekarang dipakai QRIS dan tunai. */
    public function confirmCash(int $tx): void {
        $this->confirmPayment($tx);
    }

    public function lowStock(): array {
        $rows=$this->db->query("SELECT s.*,m.nama_produk FROM stok_produk s JOIN menu m ON m.id=s.menu_id WHERE m.status_aktif=1")->fetchAll();
        $targets=[];foreach($rows as $row)$targets[(int)$row['menu_id']]=(int)($row['stok_acuan']??$row['jumlah_stok']);
        $profiles=(new RecipeModel())->diagnostics($targets);
        $alerts=[];
        foreach($rows as $row){
            $p=$profiles[(int)$row['menu_id']]??null;
            $row['orderable']=$p['capacity']??0;
            $row['stock_reason']=$p?implode(', ',array_map(static fn($b)=>$b['nama_bahan'].' ('.$b['status'].')',array_filter($p['ingredients'],static fn($b)=>$b['warning']))):'Resep belum tersedia';
            if($row['orderable']<=(int)$row['stok_minimum']||($p['warning']??true)) $alerts[]=$row;
        }
        usort($alerts,static fn($a,$b)=>($a['orderable']<=>$b['orderable'])?:strcasecmp($a['nama_produk'],$b['nama_produk']));
        return $alerts;
    }
    public function stockOutForOrder(int $tx): void {
        $own = !$this->db->inTransaction();
        if ($own) $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare("SELECT stock_processed_at,stock_reference_only FROM transaksi_penjualan WHERE id=? FOR UPDATE");
            $lock->execute([$tx]);
            $order = $lock->fetch();
            if (!$order) throw new RuntimeException('Pesanan tidak ditemukan.');
            if ($order['stock_processed_at'] !== null) {
                if ($own) $this->db->commit();
                return;
            }
            if (!empty($order['stock_reference_only'])) {
                $this->db->prepare("UPDATE transaksi_penjualan SET stock_processed_at=NOW() WHERE id=?")->execute([$tx]);
                if ($own) $this->db->commit();
                return;
            }
            $s = $this->db->prepare("SELECT menu_id,SUM(qty) qty FROM detail_transaksi WHERE transaksi_id=? GROUP BY menu_id ORDER BY menu_id");
            $s->execute([$tx]);
            foreach ($s->fetchAll() as $r) {
                $u = $this->db->prepare("UPDATE stok_produk SET jumlah_stok=jumlah_stok-? WHERE menu_id=? AND jumlah_stok>=?");
                $u->execute([(int)$r['qty'],
                (int)$r['menu_id'],
                (int)$r['qty']]);
                if ($u->rowCount() !== 1) throw new RuntimeException('Stok tidak mencukupi.');
                $this->db->prepare("INSERT INTO kartu_stok(stok_produk_id,jenis,jumlah,keterangan) SELECT id,'KELUAR',?,? FROM stok_produk WHERE menu_id=?")->execute([(int)$r['qty'],
                'Penjualan #'.$tx,
                (int)$r['menu_id']]);
            }
            $this->db->prepare('UPDATE transaksi_penjualan SET stock_processed_at=NOW() WHERE id=?')->execute([$tx]);
            if ($own) $this->db->commit();
        }  catch (Throwable $e) {
            if ($own && $this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
