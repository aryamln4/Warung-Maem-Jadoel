<?php
$title = 'Detail Pesanan';
require BASE_PATH.'/view/partials/header.php';
$mapsUrl = StoreLocationRules::safeMaps($order['maps_url'] ?? '') ?: StoreLocationRules::safeMaps($order['alamat_teks'] ?? '');
$isPaid = ($order['status_pembayaran'] ?? '') === 'TERVERIFIKASI';
$isQris = ($order['metode_bayar'] ?? '') === 'QRIS';
$deliveryAwaitingLocation = $order['jenis_pesanan'] === 'DELIVERY' && ($order['ongkir_status'] ?? '') !== 'DIKONFIRMASI' && $order['status_pesanan'] !== 'DIBATALKAN';
$displayStatusLabel = order_status_label((string)$order['status_pesanan']);
if ($order['jenis_pesanan'] === 'DELIVERY' && in_array($order['status_pesanan'], ['MENUNGGU_PEMBAYARAN','MENUNGGU_KONFIRMASI'], true)) {
    $displayStatusLabel = ($order['ongkir_status'] ?? '') === 'DIKONFIRMASI' ? 'Menunggu Pembayaran QRIS' : 'Menunggu Pemeriksaan Lokasi';
}
?>
<main class="customer-simple-page order-detail-page">
  <div class="customer-simple-shell order-detail-shell">
    <a class="order-detail-back" href="<?=APP_URL?>/index.php?r=order/history">← Kembali ke riwayat</a>

    <?php if ($createdMessage): ?>
      <div class="wmj-order-created" role="status">
        <span><?=icon('check-circle')?></span>
        <div><strong>Pesanan berhasil dibuat</strong><small><?=e($createdMessage)?></small></div>
      </div>
    <?php endif; ?>
    <?php if ($paymentError): ?><div class="alert alert-danger"><?=e($paymentError)?></div><?php endif; ?>
    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?=e($msg)?></div><?php endif; ?>
    <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?=e($msg)?></div><?php endif; ?>

    <div class="order-detail-heading">
      <div>
        <span class="customer-eyebrow">DETAIL TRANSAKSI</span>
        <h1><?=e($order['nomor_pesanan'])?></h1>
        <p class="customer-lead"><?=date('d M Y, H:i', strtotime($order['tanggal']))?> · <?=e(order_type_label((string)$order['jenis_pesanan']))?></p>
      </div>
      <span class="history-status detail-status" id="orderStatusPill"><?=e($displayStatusLabel)?></span>
    </div>

    <?php if ($order['status_pesanan'] !== 'DIBATALKAN'): ?>
      <section class="order-detail-card order-detail-payment order-detail-payment-priority">
        <div class="order-detail-card-head">
          <strong><?= $isQris ? icon('qr-code').' Pembayaran QRIS' : icon('wallet').' Pembayaran Tunai' ?></strong>
          <span class="order-detail-payment-state" id="paymentStatusPill"><?=$isPaid?'Sudah dibayar':($deliveryAwaitingLocation?'Menunggu pemeriksaan lokasi':'Menunggu pembayaran')?></span>
        </div>
        <?php if ($isQris && $isPaid): ?>
          <div class="wmj-payment-confirmed"><span><?=icon('check-circle')?></span><div><strong>Pembayaran telah dikonfirmasi</strong><small>Pesanan akan dilanjutkan sesuai antrean operasional warung.</small></div></div>
        <?php elseif ($isQris && $deliveryAwaitingLocation): ?>
          <div class="wmj-payment-waiting"><span><?=icon('clock')?></span><div><strong>Menunggu pemeriksaan lokasi dan ongkir</strong><small>Admin sedang memeriksa rute melalui Google Maps. Ongkir belum ditambahkan ke total. QRIS dan nominal akhir akan muncul setelah lokasi diterima.</small></div></div>
        <?php elseif ($isQris && $qrisImageUrl): ?>
          <div class="wmj-qris-payment-body wmj-qris-payment-priority-body">
            <img class="wmj-qris-image" src="<?=e($qrisImageUrl)?>" alt="QRIS pembayaran Warung Maem Jadoel">
            <div class="wmj-qris-amount"><span>Nominal yang harus dibayar</span><strong class="wmj-qris-total"><?=rupiah($order['total_bayar'])?></strong></div>
            <a class="ec-btn ec-btn-light" href="<?=e($qrisImageUrl)?>&amp;dl=1"><?=icon('download')?> Simpan QRIS</a>
            <small>Bayar sesuai nominal di atas. Admin akan memeriksa transaksi secara manual sebelum pesanan diterima.</small>
          </div>
        <?php elseif ($isQris): ?>
          <div class="ec-warning">QRIS toko belum tersedia. Hubungi warung melalui chat.</div>
        <?php else: ?>
          <div class="wmj-payment-waiting"><span><?=icon('wallet')?></span><div><strong>Pembayaran tunai</strong><small>Pembayaran diperiksa admin sebelum pesanan diterima. Delivery tidak menerima tunai atau COD.</small></div></div>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    <div class="order-detail-actions<?=!$canCancel ? ' is-single' : ''?>">
      <?php if ($canCancel): ?>
        <button class="order-detail-cancel" type="button" id="openCancelModal"><?=icon('x-circle')?> Batalkan Pesanan</button>
      <?php else: ?>
        <span class="order-detail-action-spacer" aria-hidden="true"></span>
      <?php endif; ?>
      <a class="order-detail-reorder" href="<?=APP_URL?>/index.php?r=order/menu"><?=icon('shopping-bag')?> Pesan Lagi</a>
    </div>

    <section class="order-detail-grid">
      <div class="order-detail-card">
        <div class="order-detail-card-head"><strong>Pesanan</strong><span><?=count($items)?> item</span></div>
        <div class="order-detail-items">
          <?php foreach ($groupedItems as $item): ?>
            <div class="order-detail-item">
              <div>
                <strong><?=e($item['nama_produk'])?></strong>
                <small><?=!empty($item['is_gratis']) ? 'Tiket bonus · Gratis' : ((int)$item['qty'].' produk')?></small>
                <?php foreach ($item['variants'] as $variant): ?>
                  <span><?=e($variant['topping'] ?? 'Tanpa topping')?><?=($variant['level_pedas'] !== null ? ' · Level '.(int)$variant['level_pedas'] : '')?> × <?= (int)$variant['qty']?></span>
                <?php endforeach; ?>
              </div>
              <strong><?=!empty($item['is_gratis']) ? 'Gratis' : rupiah($item['subtotal'])?></strong>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="order-detail-total"><span><?=$deliveryAwaitingLocation ? 'Subtotal sementara' : 'Total pembayaran'?></span><strong><?=rupiah($order['total_bayar'])?></strong></div><?php if ($deliveryAwaitingLocation): ?><small class="text-muted-custom">Belum termasuk ongkir. Total akhir ditampilkan setelah admin memeriksa jarak dan menetapkan tarif.</small><?php endif; ?>
      </div>

      <div class="order-detail-card order-detail-meta">
        <div class="order-detail-card-head"><strong>Informasi transaksi</strong></div>
        <dl>
          <div><dt>Jenis pesanan</dt><dd><?=e(order_type_label((string)$order['jenis_pesanan']))?></dd></div>
          <div><dt>Metode pembayaran</dt><dd><?=e($isQris ? 'QRIS' : 'Tunai')?></dd></div>
          <div><dt>Status pembayaran</dt><dd><span id="paymentStatusText"><?=$isPaid?'Sudah dibayar':($deliveryAwaitingLocation?'Menunggu pemeriksaan lokasi':'Menunggu pembayaran')?></span></dd></div>
          <?php if ($order['jenis_pesanan'] === 'DINE_IN'): ?><div><dt>Nomor meja</dt><dd><?=e($order['nomor_meja'] ?? '-')?></dd></div><?php endif; ?>
          <?php if ($order['jenis_pesanan'] === 'DELIVERY'): ?>
            <div><dt>Nama penerima</dt><dd><?=e($order['nama_penerima'] ?? '-')?></dd></div>
            <div><dt>Nomor HP</dt><dd><?=e($order['no_hp_penerima'] ?? '-')?></dd></div>
            <div><dt>Alamat pengantaran</dt><dd><?=e($order['alamat_teks'] ?? '-')?></dd></div>
            <?php if ($mapsUrl): ?><div><dt>Titik lokasi</dt><dd><a href="<?=e($mapsUrl)?>" target="_blank" rel="noopener noreferrer">Buka Google Maps ↗</a></dd></div><?php endif; ?>
            <div><dt>Status lokasi & ongkir</dt><dd><?=($order['ongkir_status'] ?? '') === 'DIKONFIRMASI' ? 'Lokasi diterima · estimasi '.number_format((float)($order['jarak_km'] ?? 0), 2, ',', '.').' km · Ongkir dikonfirmasi' : 'Menunggu pemeriksaan lokasi (maksimal 10 km)'?></dd></div>
            <?php if (!empty($order['ekspedisi']) || !empty($order['link_lacak'])): ?><div><dt>Pengiriman</dt><dd><?=e($order['ekspedisi'] ?: 'Kurir')?><?php if (!empty($order['link_lacak'])): ?> · <a href="<?=e($order['link_lacak'])?>" target="_blank" rel="noopener noreferrer">Lacak pesanan</a><?php endif; ?></dd></div><?php endif; ?>
          <?php endif; ?>
          <div><dt>Subtotal</dt><dd><?=rupiah(array_sum(array_column($items, 'subtotal')))?></dd></div>
          <?php if (!$deliveryAwaitingLocation): ?><div><dt>Ongkir</dt><dd><?=rupiah($order['ongkir'] ?? 0)?></dd></div><?php endif; ?>
          <?php if ((float)($order['potongan_voucher'] ?? 0) > 0): ?><div><dt>Potongan voucher</dt><dd>− <?=rupiah($order['potongan_voucher'])?></dd></div><?php endif; ?>
        </dl>
        <?php if ($chatThread): ?><a class="order-detail-chat-link" href="<?=APP_URL?>/index.php?r=chat/thread&id=<?=(int)$chatThread['id']?>"><?=icon('chat')?> <?=($isQris && !$isPaid && $order['status_pesanan'] !== 'DIBATALKAN') ? 'Buka chat untuk konfirmasi pembayaran' : 'Chat pesanan dengan warung'?></a><?php endif; ?>
      </div>
    </section>

    <?php if ($order['status_pesanan'] === 'DIBATALKAN'): ?>
      <section class="order-detail-card order-detail-cancelled">
        <h2>Informasi pembatalan</h2>
        <p><strong>Alasan:</strong> <?=e($order['cancellation_reason'] ?? 'Tidak dicatat')?></p>
        <?php if (($order['cancellation_type'] ?? '') === 'REFUND'): ?>
          <p><strong>Status refund:</strong> <?=e($order['refund_status'] ?? 'DIAJUKAN')?></p>
          <?php if (($order['refund_status'] ?? '') === 'SELESAI'): ?><p>Refund sebesar <?=rupiah($order['jumlah_refund'] ?? 0)?> telah dicatat selesai. <?=!empty($order['referensi_refund']) ? 'Referensi: '.e($order['referensi_refund']) : ''?></p><?php else: ?><p>Pengajuan refund QRIS sudah diterima admin. Pengembalian dana dilakukan manual dan statusnya akan diperbarui di sini.</p><?php endif; ?>
        <?php else: ?><p>Pesanan dibatalkan sebelum pembayaran dikonfirmasi. Refund tidak diperlukan.</p><?php endif; ?>
      </section>
    <?php endif; ?>
  </div>
</main>

<?php if ($canCancel): ?>
<div class="wmj-cancel-modal" id="cancelOrderModal" hidden>
  <button class="wmj-cancel-backdrop" type="button" data-close-cancel aria-label="Tutup"></button>
  <section class="wmj-cancel-dialog" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle" aria-describedby="cancelModalDescription">
    <button class="wmj-cancel-close" type="button" data-close-cancel aria-label="Tutup"><?=icon('x')?></button>
    <span class="wmj-cancel-icon"><?=icon('alert-circle')?></span>
    <h2 id="cancelModalTitle">Batalkan pesanan?</h2>
    <p id="cancelModalDescription">Pilih alasan pembatalan. <?=($isQris && $isPaid)?'Pembayaran QRIS yang sudah terverifikasi akan masuk antrean refund admin.':'Pesanan akan dibatalkan setelah kamu mengonfirmasi.'?></p>
    <form method="post" action="<?=APP_URL?>/index.php?r=order/cancel" id="cancelOrderForm">
      <?=csrf_field()?>
      <input type="hidden" name="id" value="<?=(int)$order['id']?>">
      <label for="cancelReasonChoice">Alasan pembatalan</label>
      <select class="form-select" id="cancelReasonChoice" name="alasan" required>
        <option value="">Pilih alasan</option>
        <option value="Salah memilih produk">Salah memilih produk</option>
        <option value="Berubah pikiran">Berubah pikiran</option>
        <option value="Waktu pemrosesan terlalu lama">Waktu pemrosesan terlalu lama</option>
        <option value="Salah memilih jenis pesanan">Salah memilih jenis pesanan</option>
        <option value="Alasan lainnya">Alasan lainnya</option>
      </select>
      <textarea id="cancelReasonOther" name="alasan_lainnya" rows="3" maxlength="350" placeholder="Tuliskan alasan singkat..." hidden></textarea>
      <div class="wmj-cancel-actions">
        <button class="ec-btn ec-btn-light" type="button" data-close-cancel>Kembali</button>
        <button class="ec-btn ec-btn-danger" type="submit" id="confirmCancelButton">Ya, Batalkan Pesanan</button>
      </div>
    </form>
  </section>
</div>
<script>
(function () {
  const modal = document.getElementById('cancelOrderModal');
  const open = document.getElementById('openCancelModal');
  const closeButtons = modal ? modal.querySelectorAll('[data-close-cancel]') : [];
  const choice = document.getElementById('cancelReasonChoice');
  const other = document.getElementById('cancelReasonOther');
  const form = document.getElementById('cancelOrderForm');
  const confirmButton = document.getElementById('confirmCancelButton');
  if (modal && open) {
    const close = () => { modal.hidden = true; document.body.classList.remove('wmj-cancel-open'); };
    open.addEventListener('click', () => { modal.hidden = false; document.body.classList.add('wmj-cancel-open'); choice.focus(); });
    closeButtons.forEach(button => button.addEventListener('click', close));
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.hidden) close(); });
    choice.addEventListener('change', () => { other.hidden = choice.value !== 'Alasan lainnya'; other.required = !other.hidden; if (other.hidden) other.value = ''; });
    form.addEventListener('submit', event => {
      if (!choice.value) { event.preventDefault(); choice.focus(); return; }
      let reason = choice.value;
      if (choice.value === 'Alasan lainnya') {
        const detail = other.value.trim();
        if (!detail) { event.preventDefault(); other.hidden = false; other.focus(); return; }
        reason += ': ' + detail;
      }
      confirmButton.disabled = true;
      confirmButton.textContent = 'Memproses...';
    });
  }

  let previousStatus = <?=json_encode($order['status_pesanan'])?>;
  let previousShipping = <?=json_encode($order['ongkir_status'] ?? '')?>;
  let previousRefund = <?=json_encode($order['refund_status'] ?? '')?>;
  async function refreshOrder() {
    try {
      const response = await fetch('<?=APP_URL?>/index.php?r=order/status&id=<?=(int)$order['id']?>', {cache:'no-store'});
      const data = await response.json();
      if (!data || data.error) return;
      if ((data.status_pesanan && data.status_pesanan !== previousStatus) || ((data.ongkir_status || '') !== previousShipping) || ((data.refund_status || '') !== previousRefund)) {
        location.reload();
        return;
      }
      const label = document.getElementById('orderStatusPill');
      if (label && data.status_label) label.textContent = data.status_label;
      const payment = document.getElementById('paymentStatusPill');
      const paymentText = document.getElementById('paymentStatusText');
      if (data.status_pembayaran) {
        const paid = data.status_pembayaran === 'TERVERIFIKASI';
        if (payment) payment.textContent = paid ? 'Sudah dibayar' : 'Menunggu pembayaran';
        if (paymentText) paymentText.textContent = paid ? 'Sudah dibayar' : 'Menunggu pembayaran';
      }
    } catch (error) {}
  }
  refreshOrder();
  window.setInterval(() => { if (!document.hidden) refreshOrder(); }, 12000);
})();
</script>
<?php endif; ?>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
