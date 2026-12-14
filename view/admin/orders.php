<?php
$title = 'Pesanan';
require BASE_PATH.'/view/partials/header.php';
$waitingStatuses = ['MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI'];
$columns = [
    ['Pesanan Masuk', $ordersIn, 'order-in'],
    ['Pesanan Diterima', $ordersAccepted, 'order-accepted'],
    ['Sedang Diproses', $ordersProcess, 'order-process'],
    // Kolom tahap selesai sengaja tidak memuat riwayat. Pesanan yang selesai langsung keluar dari papan.
    ['Pesanan Selesai', [], 'order-done'],
];
$storeAddress = trim((string)($storeSettings['alamat'] ?? ''));
?>
<div class="admin-content orders-board">
  <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?=e($msg)?></div><?php endif; ?>
  <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?=e($msg)?></div><?php endif; ?>

  <div class="orders-board-intro">
    <div class="orders-board-note"><strong>Delivery</strong><span>Cek rute → tetapkan ongkir → verifikasi QRIS.</span></div>
  </div>


  <div class="orders-columns orders-columns-four">
    <?php foreach ($columns as [$heading, $list, $tone]): ?>
      <section class="orders-column <?=$tone?>">
        <header><h2><?=e($heading)?></h2><b><?=count($list)?></b></header>
        <?php if (!$list): ?>
          <div class="orders-empty <?=$tone === 'order-done' ? 'orders-done-empty' : ''?>">
            <?php if ($tone === 'order-done'): ?>Pesanan yang ditandai selesai langsung keluar dari papan. Riwayat status tersimpan di chat pelanggan.<?php else: ?>Belum ada pesanan.<?php endif; ?>
          </div>
        <?php endif; ?>

        <?php foreach ($list as $o):
          $isDelivery = $o['jenis_pesanan'] === 'DELIVERY';
          $isTakeaway = $o['jenis_pesanan'] === 'TAKEAWAY';
          $isWaiting = in_array($o['status_pesanan'], $waitingStatuses, true);
          $locationPending = $isDelivery && ($o['ongkir_status'] ?? '') !== 'DIKONFIRMASI';
          $customerMap = StoreLocationRules::safeMaps($o['maps_url'] ?? '');
          $adminStatusLabel = order_status_label((string)$o['status_pesanan']);
          if ($isDelivery && $isWaiting) $adminStatusLabel = $locationPending ? 'Menunggu Pemeriksaan Lokasi' : 'Menunggu Pembayaran QRIS';
          $routeUrl = '';
          if ($isDelivery && $storeAddress !== '' && trim((string)($o['alamat_teks'] ?? '')) !== '') {
              $routeUrl = 'https://www.google.com/maps/dir/?api=1&origin='.rawurlencode($storeAddress).'&destination='.rawurlencode((string)$o['alamat_teks']).'&travelmode=driving';
          }
        ?>
          <article class="order-board-card">
            <div class="order-board-top">
              <strong>#<?=e($o['nomor_pesanan'])?></strong>
              <span class="order-board-customer"><?=e($o['pelanggan'])?></span>
              <small><?=e(order_type_label((string)$o['jenis_pesanan']))?><?php if ($o['jenis_pesanan'] === 'DINE_IN' && !empty($o['nomor_meja'])): ?> · Meja <?=e($o['nomor_meja'])?><?php endif; ?></small>
              <span class="order-board-status"><?=e($adminStatusLabel)?></span>
            </div>

            <div class="order-board-items">
              <?php foreach ($o['grouped_items'] as $g): ?>
                <div class="order-board-item"><strong><?=e($g['nama_produk'])?> ×<?= (int)$g['qty']?><?=!empty($g['is_gratis'])?' · BONUS GRATIS':''?></strong>
                  <?php foreach ($g['variants'] as $v): ?><small><?= (int)$v['qty']?> pcs<?=!empty($v['topping'])?' · '.e($v['topping']):''?><?=$v['level_pedas'] !== null ? ' · Level '.(int)$v['level_pedas'] : ''?></small><?php endforeach; ?>
                </div>
              <?php endforeach; ?>
            </div>

            <?php if ($isDelivery): ?>
              <div class="order-board-delivery">
                <strong><?=icon('map-pin')?> <?=e($o['nama_penerima'] ?? 'Penerima')?> · <?=e($o['no_hp_penerima'] ?? '')?></strong>
                <small><?=e($o['alamat_teks'] ?? '')?></small>
                <div class="order-board-maplinks">
                  <?php if ($routeUrl): ?><a href="<?=e($routeUrl)?>" target="_blank" rel="noopener noreferrer">Cek rute dari toko ↗</a><?php endif; ?>
                  <?php if ($customerMap): ?><a href="<?=e($customerMap)?>" target="_blank" rel="noopener noreferrer">Titik pelanggan ↗</a><?php endif; ?>
                </div>
                <?php if (!$locationPending && (float)($o['jarak_km'] ?? 0) > 0): ?>
                  <div class="order-board-distance-result"><span>Estimasi jarak</span><strong><?=number_format((float)$o['jarak_km'], 2, ',', '.')?> km</strong></div>
                <?php endif; ?>
                <?php if (!$locationPending): ?>
                  <div class="order-board-distance-result"><span>Ongkir</span><strong><?=rupiah($o['biaya_ongkir'] ?? 0)?></strong></div>
                <?php endif; ?>
                <?php if (!empty($o['ekspedisi']) || !empty($o['link_lacak'])): ?><small><?=e($o['ekspedisi'] ?: 'Kurir')?><?php if (!empty($o['link_lacak'])): ?> · <a href="<?=e($o['link_lacak'])?>" target="_blank" rel="noopener noreferrer">Lacak pesanan</a><?php endif; ?></small><?php endif; ?>
              </div>
            <?php endif; ?>

            <div class="order-board-total"><span><?=$locationPending ? 'Subtotal sementara' : 'Total'?></span><strong><?=rupiah($o['total_bayar'])?></strong></div>
            <small class="order-board-payment"><?=e($o['metode_bayar'])?> · <?=e($o['status_pembayaran'])?><?php if (!empty($o['voucher_kode'])): ?> · Voucher <?=e($o['voucher_kode'])?><?php endif; ?></small>

            <?php if ($tone === 'order-in' && $isDelivery && $isWaiting && $locationPending && $o['status_pembayaran'] === 'MENUNGGU'): ?>
              <div class="order-distance-check">
                <strong>1. Periksa jarak pengiriman</strong>
                <p>Periksa rute berkendara di Google Maps, lalu pilih kelompok jarak. Tarif dihitung otomatis: 1 km pertama Rp10.000, setiap tambahan 500 m Rp2.000.</p>
                <form method="post" action="<?=APP_URL?>/index.php?r=admin/confirm-ongkir" class="order-distance-form" data-distance-form>
                  <?=csrf_field()?>
                  <input type="hidden" name="id" value="<?=(int)$o['id']?>">
                  <label>Estimasi jarak dari Google Maps
                    <select class="form-select" name="jarak_km" required data-distance-select>
                      <option value="">Pilih jarak dan tarif</option>
                      <?php for ($step=0; $step<=18; $step++): $bandKm=1+($step*0.5); $fee=10000+($step*2000); $lower=$step===0?0:($bandKm-0.5); $range=$step===0?'0–1 km':'>'.number_format($lower,1,',','.').'–'.number_format($bandKm,1,',','.').' km'; ?>
                        <option value="<?=number_format($bandKm,2,'.','')?>" data-fee="<?=$fee?>"><?=e($range)?> · <?=rupiah($fee)?></option>
                      <?php endfor; ?>
                      <option value="10.01" data-reject="1">Lebih dari 10 km · Tolak Delivery</option>
                    </select>
                  </label>
                  <div class="order-distance-preview" data-distance-preview aria-live="polite">Pilih estimasi jarak untuk melihat ongkir.</div>
                  <button class="btn btn-sm btn-primary w-100" type="submit" name="aksi" value="terima" data-distance-accept>Terima Lokasi & Tetapkan Ongkir</button>
                  <button class="btn btn-sm btn-outline-danger w-100" type="submit" name="aksi" value="tolak" data-distance-reject>Tolak Delivery</button>
                </form>
              </div>
            <?php elseif ($tone === 'order-in' && $isWaiting && $o['status_pembayaran'] === 'MENUNGGU' && !$locationPending): ?>
              <form method="post" action="<?=APP_URL?>/index.php?r=admin/confirm-payment" class="mt-2" onsubmit="return confirm('Pastikan pembayaran <?=e($o['metode_bayar'])?> sudah benar-benar diterima. Terima pesanan ini?')">
                <?=csrf_field()?> <input type="hidden" name="id" value="<?=(int)$o['id']?>">
                <button class="btn btn-sm btn-primary w-100" type="submit">Konfirmasi <?=e($o['metode_bayar'])?> & Terima Pesanan</button>
              </form>
            <?php endif; ?>

            <?php if ($tone === 'order-in' && $isWaiting && $o['status_pembayaran'] !== 'TERVERIFIKASI'): ?>
              <form method="post" action="<?=APP_URL?>/index.php?r=admin/status" class="mt-2" onsubmit="return confirm('Batalkan pesanan ini? Stok reservasi dan tiket bonus akan dilepaskan.')">
                <?=csrf_field()?> <input type="hidden" name="id" value="<?=(int)$o['id']?>"><input type="hidden" name="status" value="DIBATALKAN">
                <button class="btn btn-sm btn-light border w-100" type="submit">Batalkan Pesanan</button>
              </form>
            <?php endif; ?>

            <?php if ($tone === 'order-accepted'): ?>
              <form method="post" action="<?=APP_URL?>/index.php?r=admin/status" class="mt-2" onsubmit="return confirm('Mulai proses pesanan ini?')">
                <?=csrf_field()?> <input type="hidden" name="id" value="<?=(int)$o['id']?>"><input type="hidden" name="status" value="DIPROSES">
                <button class="btn btn-sm btn-primary w-100" type="submit">Mulai Proses Pesanan</button>
              </form>
            <?php endif; ?>

            <?php if ($tone === 'order-process' && $o['status_pesanan'] === 'DIPROSES'):
              $nextStatus = $isDelivery ? 'SIAP_DIANTAR' : ($isTakeaway ? 'SIAP_DIAMBIL' : 'SELESAI');
              $buttonLabel = $isDelivery ? 'Pesanan Siap Diantar' : ($isTakeaway ? 'Pesanan Siap Diambil' : 'Pesanan Selesai');
              $confirmText = !$isDelivery && !$isTakeaway;
            ?>
              <form method="post" action="<?=APP_URL?>/index.php?r=admin/status" class="mt-2" <?=$confirmText ? "onsubmit=\"return confirm('Pesanan Dine-in siap disajikan dan langsung selesai?')\"" : ''?>>
                <?=csrf_field()?> <input type="hidden" name="id" value="<?=(int)$o['id']?>"><input type="hidden" name="status" value="<?=$nextStatus?>">
                <button class="btn btn-sm btn-secondary-soft w-100" type="submit"><?=$buttonLabel?></button>
              </form>
            <?php endif; ?>

            <?php if ($tone === 'order-process' && !$isDelivery && !$isTakeaway && in_array($o['status_pesanan'], ['SIAP_DISAJIKAN', 'DISAJIKAN'], true)): ?>
              <form method="post" action="<?=APP_URL?>/index.php?r=admin/status" class="mt-2" onsubmit="return confirm('Selesaikan pesanan Dine-in ini?')">
                <?=csrf_field()?> <input type="hidden" name="id" value="<?=(int)$o['id']?>"><input type="hidden" name="status" value="SELESAI">
                <button class="btn btn-sm btn-success w-100" type="submit">Pesanan Selesai</button>
              </form>
            <?php endif; ?>

            <?php if ($tone === 'order-process' && $isDelivery && $o['status_pesanan'] === 'SIAP_DIANTAR'): ?>
              <details class="order-board-courier">
                <summary><?=icon('truck')?> Tandai Dikirim</summary>
                <form method="post" action="<?=APP_URL?>/index.php?r=admin/set-courier">
                  <?=csrf_field()?> <input type="hidden" name="id" value="<?=(int)$o['id']?>">
                  <input class="form-control" name="ekspedisi" maxlength="80" placeholder="Penyedia pengiriman (opsional)" value="<?=e($o['ekspedisi'] ?? '')?>">
                  <input class="form-control" name="link_lacak" maxlength="500" placeholder="Link pelacakan (opsional)" value="<?=e($o['link_lacak'] ?? '')?>">
                  <button class="btn btn-sm btn-dark" type="submit">Tandai Dikirim</button>
                </form>
              </details>
            <?php endif; ?>

            <?php if ($tone === 'order-process' && in_array($o['status_pesanan'], ['SIAP_DIAMBIL', 'SIAP_DISAJIKAN', 'DISAJIKAN', 'DIKIRIM', 'SEDANG_DIANTAR'], true)): ?>
              <form method="post" action="<?=APP_URL?>/index.php?r=admin/status" class="mt-2" onsubmit="return confirm('Tandai pesanan ini selesai?')">
                <?=csrf_field()?> <input type="hidden" name="id" value="<?=(int)$o['id']?>"><input type="hidden" name="status" value="SELESAI">
                <button class="btn btn-sm btn-success w-100" type="submit">Pesanan Selesai</button>
              </form>
            <?php endif; ?>

            <a class="order-board-chat" href="<?=APP_URL?>/index.php?r=chat/thread&order=<?=(int)$o['id']?>"><?=icon('chat')?> Chat pesanan</a>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endforeach; ?>
  </div>
</div>
<script>
(function () {
  document.querySelectorAll('[data-distance-form]').forEach(form => {
    const select = form.querySelector('[data-distance-select]');
    const preview = form.querySelector('[data-distance-preview]');
    const accept = form.querySelector('[data-distance-accept]');
    const reject = form.querySelector('[data-distance-reject]');
    const money = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    function sync() {
      const option = select?.selectedOptions?.[0];
      if (!option || !option.value) {
        preview.textContent = 'Pilih estimasi jarak untuk melihat ongkir.';
        accept.disabled = true;
        reject.disabled = true;
        return;
      }
      const isReject = option.dataset.reject === '1';
      if (isReject) {
        preview.textContent = 'Jarak melebihi 10 km. Pesanan Delivery harus ditolak.';
      } else {
        preview.textContent = 'Ongkir yang akan ditetapkan: ' + money(Number(option.dataset.fee || 0));
      }
      accept.disabled = isReject;
      reject.disabled = !isReject;
    }
    select?.addEventListener('change', sync);
    form.addEventListener('submit', event => {
      const submitter = event.submitter;
      const option = select?.selectedOptions?.[0];
      if (!option || !option.value) { event.preventDefault(); select?.focus(); return; }
      const isReject = option.dataset.reject === '1';
      if (submitter?.value === 'terima' && isReject) { event.preventDefault(); alert('Jarak melebihi 10 km. Delivery harus ditolak.'); return; }
      if (submitter?.value === 'tolak' && !isReject) { event.preventDefault(); alert('Pilih opsi lebih dari 10 km jika ingin menolak Delivery.'); return; }
      const message = isReject ? 'Tolak pesanan Delivery karena jarak melebihi 10 km?' : 'Terima lokasi dan tetapkan ongkir ' + money(Number(option.dataset.fee || 0)) + '?';
      if (!confirm(message)) event.preventDefault();
    });
    sync();
  });
})();
</script>
<style>
.orders-board-intro{display:flex;justify-content:space-between;align-items:flex-end;gap:18px;margin-bottom:14px}.orders-board-note{max-width:360px;padding:12px 14px;border:1px solid #eadfcd;border-radius:12px;background:#fbf8f2;display:flex;flex-direction:column;gap:4px;font-size:.8rem;color:#65513b}.orders-board-note strong{font-size:.86rem;color:#3e3024}
.orders-columns-four{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;align-items:start}.orders-column{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:13px;min-width:0}.orders-column>header{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:12px}.orders-column h2{font-size:.95rem;margin:0;font-weight:750}.orders-column>header b{border-radius:30px;padding:4px 9px;background:#f3f4f6;font-size:.78rem}.order-in{border-top:4px solid #d97706}.order-accepted{border-top:4px solid #2563eb}.order-process{border-top:4px solid #d6a329}.order-done{border-top:4px solid #198754}.orders-empty{padding:22px 8px;text-align:center;color:#87909b;font-size:.82rem;background:#fafafa;border-radius:10px}
.order-board-card{border:1px solid #e7e9ed;border-radius:12px;padding:11px;margin-bottom:11px;color:#20242a;min-width:0}.order-board-top{display:flex;flex-direction:column;gap:3px}.order-board-top>strong{font-size:.88rem;overflow-wrap:anywhere}.order-board-customer{font-size:.82rem;font-weight:650}.order-board-top small,.order-board-payment{font-size:.73rem;color:#68717d}.order-board-status{font-size:.72rem;font-weight:700;color:#76512b}.order-board-items{margin-top:8px}.order-board-item{padding:7px 0;border-bottom:1px solid #f0f1f2;display:flex;flex-direction:column;gap:2px;font-size:.78rem}.order-board-item small{font-size:.7rem;color:#68717d}.order-board-delivery{margin-top:9px;padding:9px;border-radius:9px;background:#f8f5ef;display:flex;flex-direction:column;gap:6px;font-size:.74rem;overflow-wrap:anywhere}.order-board-maplinks{display:flex;flex-wrap:wrap;gap:8px}.order-board-maplinks a{font-weight:700;font-size:.73rem;color:#8a4f32}.order-board-distance-result{display:flex;justify-content:space-between;gap:8px;border-top:1px dashed #ded5c8;padding-top:6px}.order-board-distance-result strong{font-variant-numeric:tabular-nums}.order-board-total{display:flex;justify-content:space-between;gap:8px;margin:10px 0 3px;font-size:.8rem}.order-board-total strong{font-size:.92rem}.order-distance-check{margin-top:10px;padding:10px;border:1px solid #ead8b7;border-radius:10px;background:#fffbf3}.order-distance-check>strong{font-size:.8rem}.order-distance-check p{font-size:.72rem;color:#6c6255;margin:5px 0 8px}.order-distance-form{display:flex;flex-direction:column;gap:7px}.order-distance-form label{font-size:.72rem;font-weight:700;display:flex;flex-direction:column;gap:4px}.order-distance-form .form-control,.order-distance-form .form-select{font-size:.82rem;min-height:38px;padding:7px 9px}.order-distance-preview{padding:9px 10px;border-radius:8px;background:#fff;font-size:.76rem;font-weight:750;color:#5d4534;border:1px solid #eee2ce}.order-distance-form .btn{font-size:.72rem;white-space:normal}.order-distance-form .btn:disabled{opacity:.45;cursor:not-allowed}.order-board-courier{margin:8px 0;border:1px solid #e5e7eb;border-radius:9px;padding:8px}.order-board-courier summary{cursor:pointer;font-weight:700;font-size:.76rem;color:#5d4534}.order-board-courier form{display:flex;flex-direction:column;gap:6px;margin-top:8px}.order-board-chat{display:inline-flex;align-items:center;gap:6px;margin-top:9px;font-size:.74rem;font-weight:700;color:#8a4f32}.orders-done-empty{background:#f5faf7;border:1px dashed #b9d8c7;color:#527564;line-height:1.5}
@media(max-width:1450px){.orders-columns-four{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:767px){.orders-board-intro{align-items:stretch;flex-direction:column}.orders-board-note{max-width:none}.orders-columns-four{grid-template-columns:1fr}.orders-column{padding:12px}}
</style>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
