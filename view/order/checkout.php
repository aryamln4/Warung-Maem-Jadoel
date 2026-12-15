<?php
$title = 'Checkout Pesanan';
require BASE_PATH.'/view/partials/header.php';
$checkoutAddresses = $checkoutAddresses ?? [];
$selectedAddressId = (int)($selectedAddressId ?? 0);
?>
<div class="ec-page wmj-checkout-page">
  <div class="ec-page-head">
    <div>
      <span class="ec-eyebrow">LANGKAH TERAKHIR</span>
      <h1>Checkout Pesanan</h1>
      <p>Pilih cara menerima pesanan dan periksa kembali rincian sebelum dibuat.</p>
    </div>
    <a class="ec-btn ec-btn-light" href="<?=APP_URL?>/index.php?r=customer/cart"><?=icon('shopping-bag')?> Kembali ke keranjang</a>
  </div>

  <form method="post" action="<?=APP_URL?>/index.php?r=order/create" id="checkoutForm">
    <?=csrf_field()?>
    <input type="hidden" name="cart_version" value="<?=e(hash('sha256',serialize($checkout['items'])))?>">
    <div class="ec-checkout-layout">
      <div class="wmj-checkout-main">
        <section class="ec-step">
          <div class="ec-step-head">
            <span class="ec-step-num">1</span>
            <div><strong>Metode pesanan</strong><small>Pilih cara menerima pesananmu.</small></div>
          </div>
          <div class="ec-option-grid">
            <label class="ec-option">
              <input type="radio" name="jenis_pesanan" value="DELIVERY" <?=$deliveryType==='DELIVERY'?'checked':''?>>
              <?=icon('truck')?><strong>Delivery</strong><small>Diantar ke alamat</small>
            </label>
            <label class="ec-option">
              <input type="radio" name="jenis_pesanan" value="DINE_IN" <?=$deliveryType==='DINE_IN'?'checked':''?>>
              <?=icon('store')?><strong>Dine-in</strong><small>Makan di warung</small>
            </label>
            <label class="ec-option">
              <input type="radio" name="jenis_pesanan" value="TAKEAWAY" <?=$deliveryType==='TAKEAWAY'?'checked':''?>>
              <?=icon('shopping-bag')?><strong>Takeaway</strong><small>Ambil sendiri</small>
            </label>
          </div>
        </section>

        <section class="ec-step wmj-checkout-delivery" id="deliveryBox" hidden>
          <div class="ec-step-head">
            <span class="ec-step-num">2</span>
            <div><strong>Alamat pengantaran</strong><small>Pilih salah satu alamat yang sudah kamu simpan.</small></div>
          </div>
          <?php if (!empty($checkoutAddresses)): ?>
            <div class="wmj-checkout-address-list">
              <?php foreach ($checkoutAddresses as $address): ?>
                <?php if (!empty($address['is_complete'])): ?>
                  <div class="wmj-checkout-address-card<?=((int)$address['id']===$selectedAddressId?' is-selected':'')?>">
                    <label class="wmj-checkout-address-select">
                      <input type="radio" name="alamat_id" value="<?=(int)$address['id']?>" <?=((int)$address['id']===$selectedAddressId?'checked':'')?> disabled required>
                      <span class="wmj-checkout-address-radio" aria-hidden="true"></span>
                      <span class="wmj-checkout-address-content">
                        <span class="wmj-checkout-address-title">
                          <strong><?=e($address['label'] ?: 'Alamat')?></strong>
                          <?php if (!empty($address['is_utama'])): ?><em>Utama</em><?php endif; ?>
                        </span>
                        <strong class="wmj-checkout-recipient"><?=e($address['nama_penerima'])?> · <?=e($address['no_hp'])?></strong>
                        <span class="wmj-checkout-address-text"><?=e($address['formatted_address'])?></span>
                      </span>
                    </label>
                    <?php if (!empty($address['maps_link'])): ?><a class="wmj-checkout-map" href="<?=e($address['maps_link'])?>" target="_blank" rel="noopener noreferrer"><?=icon('map-pin')?> Lihat titik Google Maps</a><?php endif; ?>
                  </div>
                <?php else: ?>
                  <article class="wmj-checkout-address-card is-incomplete">
                    <span class="wmj-checkout-address-radio" aria-hidden="true"></span>
                    <span class="wmj-checkout-address-content">
                      <span class="wmj-checkout-address-title"><strong><?=e($address['label'] ?: 'Alamat')?></strong><em>Belum lengkap</em></span>
                      <span class="wmj-checkout-address-text">Lengkapi detail alamat dan link Google Maps sebelum digunakan untuk Delivery.</span>
                      <a class="wmj-checkout-map" href="<?=APP_URL?>/index.php?r=customer/address&amp;edit=<?=(int)$address['id']?>"><?=icon('edit')?> Lengkapi alamat</a>
                    </span>
                  </article>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
            <a class="wmj-checkout-manage-address" href="<?=APP_URL?>/index.php?r=customer/address"><?=icon('map-pin')?> Kelola alamat tersimpan</a>
          <?php else: ?>
            <div class="wmj-checkout-no-address">
              <span><?=icon('map-pin')?></span>
              <div><strong>Belum ada alamat yang bisa digunakan</strong><small>Tambahkan alamat lengkap terlebih dahulu agar pesanan dapat diantar.</small></div>
              <a class="ec-btn ec-btn-dark ec-btn-sm" href="<?=APP_URL?>/index.php?r=customer/address">Tambah alamat</a>
            </div>
          <?php endif; ?>
          <div class="ec-warning wmj-checkout-shipping-note">
            <?=icon('info-circle')?>
            <span>Admin akan memeriksa titik lokasi dan mengonfirmasi ongkir final. Setelah itu QRIS menampilkan total akhir yang harus dibayar.</span>
          </div>
        </section>

        <section class="ec-step" id="tableBox">
          <div class="ec-step-head">
            <span class="ec-step-num">2</span>
            <div><strong>Meja dine-in</strong><small>Pilih meja yang sedang kamu tempati.</small></div>
          </div>
          <div class="ec-field">
            <label for="meja_id">Nomor meja</label>
            <select id="meja_id" name="meja_id" <?=$tables?'':'disabled'?> required>
              <option value="">— Pilih meja —</option>
              <?php foreach ($tables as $table): ?><option value="<?=(int)$table['id']?>">Meja <?=e($table['nomor_meja'])?></option><?php endforeach; ?>
            </select>
            <small>Tersedia <?=count($tables)?> meja aktif.</small>
          </div>
        </section>

        <section class="ec-step">
          <div class="ec-step-head"><span class="ec-step-num">3</span><div><strong>Voucher</strong><small>Masukkan kode voucher jika ada.</small></div></div>
          <div class="ec-voucher-row">
            <input class="form-control" type="text" name="kode" id="voucherCode" placeholder="Contoh: MAEM10" value="<?=e($voucher['kode'] ?? '')?>" autocomplete="off">
            <button class="ec-btn ec-btn-dark" type="submit" formaction="<?=APP_URL?>/index.php?r=order/apply-voucher" formnovalidate>Gunakan</button>
          </div>
          <?php if ($voucher): ?>
            <div class="ec-voucher-chip"><?=icon('check-circle')?> <?=e($voucher['kode'])?> · <?=!empty($pendingShippingVoucher) ? 'potongan ongkir dihitung setelah admin konfirmasi' : 'hemat '.rupiah($potongan)?><button type="submit" formaction="<?=APP_URL?>/index.php?r=order/remove-voucher" formnovalidate>Lepas</button></div>
          <?php else: ?><small class="wmj-checkout-hint">Voucher berlaku sesuai minimum belanja, kuota, dan masa berlaku.</small><?php endif; ?>
        </section>

        <section class="ec-step">
          <div class="ec-step-head"><span class="ec-step-num">4</span><div><strong>Tiket bonus gratis</strong><small>Gunakan satu tiket untuk mendapatkan produk bonus.</small></div></div>
          <?php if (!empty($rewardTickets)): ?>
            <div class="ec-field">
              <label for="reward_ticket_id">Pilih tiket bonus (opsional)</label>
              <select class="form-select" id="reward_ticket_id" name="reward_ticket_id">
                <option value="0">Tidak menggunakan tiket bonus</option>
                <?php foreach ($rewardTickets as $ticket): ?>
                  <option value="<?=(int)$ticket['id']?>" <?=((int)$ticket['id']===(int)$selectedRewardTicketId?'selected':'')?> <?=((int)$ticket['stok']<1 || !(int)$ticket['status_aktif']?'disabled':'')?>><?=e($ticket['nama_produk'])?> — gratis<?=((int)$ticket['stok']<1?' (stok habis)':'')?><?=(!(int)$ticket['status_aktif']?' (produk tidak aktif)':'')?></option>
                <?php endforeach; ?>
              </select>
              <small>Tiket digunakan satu kali setelah pembayaran terverifikasi.</small>
            </div>
          <?php else: ?><p class="text-muted-custom mb-0">Belum ada tiket bonus yang tersedia.</p><?php endif; ?>
        </section>
      </div>

      <aside class="ec-summary wmj-checkout-summary">
        <h2>Ringkasan pesanan</h2>
        <div class="ec-cart-list wmj-checkout-summary-items">
          <?php $displayItems = $this->orders->groupItems($checkout['items']); ?>
          <?php foreach ($displayItems as $item): ?>
            <div class="wmj-checkout-summary-item">
              <span class="ec-chat-item-thumb"><?php if ($itemPhotoUrl=StoreLocationRules::imageUrl($item['foto']??'')): ?><img src="<?=e($itemPhotoUrl)?>" alt=""><?php else: ?><?=icon('utensils')?><?php endif; ?></span>
              <span><strong><?=e($item['nama_produk'])?></strong><small><?=$item['qty']?> × <?=rupiah($item['subtotal']/max(1,(int)$item['qty']))?></small></span>
              <b><?=rupiah($item['subtotal'])?></b>
            </div>
          <?php endforeach; ?>
          <?php if (!empty($selectedRewardTicket)): ?>
            <div class="wmj-checkout-summary-item is-bonus"><span class="ec-chat-item-thumb"><?=($ticketPhotoUrl=StoreLocationRules::imageUrl($selectedRewardTicket['foto']??''))?'<img src="'.e($ticketPhotoUrl).'" alt="">':icon('gift')?></span><span><strong><?=e($selectedRewardTicket['nama_produk'])?></strong><small>Tiket bonus</small></span><b>Gratis</b></div>
          <?php endif; ?>
        </div>
        <div class="ec-summary-row"><span>Subtotal</span><strong><?=rupiah($checkout['total'])?></strong></div>
        <div class="ec-summary-row"><span>Ongkir</span><strong id="summaryOngkir"><?=$deliveryType==='DELIVERY'?'Menunggu konfirmasi admin':'Rp 0'?></strong></div>
        <?php if ($potongan>0): ?><div class="ec-summary-row is-discount"><span>Potongan voucher</span><strong>− <?=rupiah($potongan)?></strong></div><?php endif; ?>
        <div class="ec-summary-total"><span id="summaryTotalLabel"><?=$deliveryType==='DELIVERY'?'Subtotal sementara':'Total'?></span><strong id="summaryTotal"><?=rupiah($grandTotal)?></strong></div>
        <small class="wmj-checkout-shipping-summary" id="summaryShippingNote" <?=$deliveryType==='DELIVERY'?'':'hidden'?>>Ongkir dan total akhir ditampilkan setelah admin memeriksa jarak pengiriman.</small>

        <div class="wmj-delivery-payment" id="deliveryPayment" hidden>
          <div class="wmj-delivery-payment-head"><span><?=icon('qr-code')?></span><div><strong>QRIS wajib untuk Delivery</strong><small>Tidak tersedia Tunai atau COD.</small></div></div>
          <p>Bayar lunas setelah admin mengonfirmasi ongkir final. QRIS dan total akhir akan tampil pada detail pesanan.</p>
          <input type="hidden" name="metode_bayar" id="deliveryQrisMethod" value="QRIS" disabled>
          <?php if (!$qrisAvailable): ?><div class="ec-warning">QRIS toko belum diunggah admin. Delivery sementara belum dapat dipesan.</div><?php endif; ?>
        </div>
        <div class="ec-field wmj-standard-payment" id="standardPayment">
          <label for="metode_bayar">Metode pembayaran</label>
          <select id="metode_bayar" name="metode_bayar">
            <option value="QRIS" <?=$qrisAvailable?'':'disabled'?>>QRIS</option>
            <option value="TUNAI" <?=$qrisAvailable?'':'selected'?>>Tunai</option>
          </select>
          <?php if (!$qrisAvailable): ?><small class="text-muted-custom">QRIS belum tersedia. Silakan pilih tunai.</small><?php endif; ?>
        </div>

        <button class="ec-btn ec-btn-dark ec-btn-block" type="submit" id="createOrderBtn">Buat Pesanan <?=icon('arrow-right')?></button>
        <div class="ec-summary-note">Periksa kembali jenis pesanan dan total sebelum melanjutkan.</div>
      </aside>
    </div>
  </form>
</div>
<script>
(function () {
  const form = document.getElementById('checkoutForm');
  if (!form) return;
  const deliveryBox = document.getElementById('deliveryBox');
  const tableBox = document.getElementById('tableBox');
  const tableSelect = document.getElementById('meja_id');
  const addressRadios = Array.from(form.querySelectorAll('input[name="alamat_id"]'));
  const deliveryPayment = document.getElementById('deliveryPayment');
  const deliveryQris = document.getElementById('deliveryQrisMethod');
  const standardPayment = document.getElementById('standardPayment');
  const standardMethod = document.getElementById('metode_bayar');
  const submit = document.getElementById('createOrderBtn');
  const hasTables = <?=count($tables)>0?'true':'false'?>;
  const hasUsableAddress = <?=count(array_filter($checkoutAddresses, static fn($a)=>!empty($a['is_complete'])))>0?'true':'false'?>;
  const qrisAvailable = <?=$qrisAvailable?'true':'false'?>;
  const initialType = <?=json_encode($deliveryType)?>;
  const hasVoucher = <?=!empty($voucher)?'true':'false'?>;
  const subtotal = <?=json_encode((float)$checkout['total'])?>;
  const discount = <?=json_encode((float)$potongan)?>;
  const money = value => 'Rp ' + Math.round(value).toLocaleString('id-ID');

  function sync() {
    const type = form.querySelector('input[name="jenis_pesanan"]:checked')?.value || 'DINE_IN';
    const isDelivery = type === 'DELIVERY';
    const isDineIn = type === 'DINE_IN';
    deliveryBox.hidden = !isDelivery;
    tableBox.hidden = !isDineIn;
    tableSelect.disabled = !isDineIn || !hasTables;
    tableSelect.required = isDineIn;
    addressRadios.forEach(input => { input.disabled = !isDelivery; input.required = isDelivery; });
    deliveryPayment.hidden = !isDelivery;
    deliveryQris.disabled = !isDelivery;
    standardPayment.hidden = isDelivery;
    standardMethod.disabled = isDelivery;
    document.getElementById('summaryOngkir').textContent = isDelivery ? 'Menunggu konfirmasi admin' : 'Rp 0';
    document.getElementById('summaryTotalLabel').textContent = isDelivery ? 'Subtotal sementara' : 'Total';
    document.getElementById('summaryShippingNote').hidden = !isDelivery;
    const voucherChanged = hasVoucher && ((isDelivery) !== (initialType === 'DELIVERY'));
    document.getElementById('summaryTotal').textContent = voucherChanged ? 'Terapkan ulang voucher' : money(Math.max(0, subtotal - discount));
    const missingAddress = isDelivery && (!hasUsableAddress || !addressRadios.some(input => input.checked));
    submit.disabled = (isDineIn && !hasTables) || (isDelivery && (!qrisAvailable || missingAddress)) || voucherChanged;
    submit.innerHTML = isDelivery ? 'Buat Pesanan & Tunggu Konfirmasi Ongkir' : 'Buat Pesanan →';
  }
  form.querySelectorAll('input[name="jenis_pesanan"]').forEach(input => input.addEventListener('change', sync));
  addressRadios.forEach(input => input.addEventListener('change', sync));
  const voucherCode = document.getElementById('voucherCode');
  if (voucherCode) voucherCode.addEventListener('keydown', event => {
    if (event.key === 'Enter') { event.preventDefault(); form.querySelector('[formaction*="apply-voucher"]').click(); }
  });
  sync();
})();
</script>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
