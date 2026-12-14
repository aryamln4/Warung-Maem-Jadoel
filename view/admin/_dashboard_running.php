<?php if (empty($orders)): ?>
  <div class="wmj-live-empty">
    <span class="wmj-live-empty-icon"><?=icon('receipt')?></span>
    <strong>Belum ada pesanan berjalan</strong>
    <small>Pesanan baru dan pesanan yang sedang diproses akan muncul di sini.</small>
  </div>
<?php else: ?>
  <?php foreach ($orders as $o):
    $qty = 0;
    $products = [];
    foreach (($o['grouped_items'] ?? []) as $g) {
        $qty += (int)($g['qty'] ?? 0);
        $products[] = trim((string)($g['nama_produk'] ?? 'Produk')).' × '.(int)($g['qty'] ?? 0);
    }
    $status = (string)($o['status_pesanan'] ?? '');
    if (in_array($status, ['MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI'], true)) {
        $step = 1; $stage = 'incoming'; $statusLabel = 'Pesanan Masuk';
    } elseif ($status === 'DITERIMA') {
        $step = 2; $stage = 'accepted'; $statusLabel = 'Pesanan Diterima';
    } elseif ($status === 'DIPROSES') {
        $step = 3; $stage = 'processing'; $statusLabel = 'Sedang Diproses';
    } else {
        $step = 4; $stage = 'ready'; $statusLabel = 'Siap / Dalam Pengiriman';
    }
    $paymentVerified = (string)($o['status_pembayaran'] ?? '') === 'TERVERIFIKASI';
    $typeLabels = ['DINE_IN' => 'Dine-in', 'TAKEAWAY' => 'Takeaway', 'DELIVERY' => 'Delivery'];
    $typeLabel = $typeLabels[(string)($o['jenis_pesanan'] ?? '')] ?? 'Pesanan';
  ?>
    <article class="wmj-live-order-card">
      <div class="wmj-live-order-head">
        <div class="wmj-live-order-number">
          <strong><?=e($o['nomor_pesanan'] ?? '—')?></strong>
          <span><?=e($o['pelanggan'] ?? 'Pelanggan')?></span>
        </div>
        <span class="wmj-live-status-pill stage-<?=$stage?>"><?=e($statusLabel)?></span>
      </div>
      <div class="wmj-live-order-meta">
        <span class="wmj-live-type"><?=icon(($o['jenis_pesanan'] ?? '') === 'DELIVERY' ? 'truck' : 'utensils')?> <?=e($typeLabel)?></span>
        <span class="wmj-live-payment <?=$paymentVerified ? 'is-paid' : 'is-pending'?>"><?=icon($paymentVerified ? 'check-circle' : 'clock')?> <?=$paymentVerified ? 'Pembayaran terverifikasi' : 'Menunggu pembayaran'?></span>
      </div>
      <div class="wmj-live-order-products">
        <span class="wmj-live-products-label">Produk</span>
        <strong><?=e($products ? implode(' · ', $products) : 'Detail produk belum tersedia')?></strong>
      </div>
      <div class="wmj-live-order-summary">
        <span><?=number_format($qty, 0, ',', '.')?> item</span>
        <strong>Rp <?=number_format((float)($o['total_bayar'] ?? 0), 0, ',', '.')?></strong>
      </div>
      <div class="wmj-live-progress" aria-label="Tahap pesanan: <?=e($statusLabel)?>">
        <?php foreach (['Masuk', 'Diterima', 'Diproses', 'Siap'] as $index => $label): $position = $index + 1; ?>
          <div class="wmj-live-progress-step <?=$position < $step ? 'is-complete' : ($position === $step ? 'is-current stage-'.$stage : '')?>">
            <span class="wmj-live-progress-dot"></span>
            <span class="wmj-live-progress-label"><?=e($label)?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
