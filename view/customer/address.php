<?php
$title = 'Alamat Pengiriman';
require BASE_PATH.'/view/partials/header.php';
$edit = null;
foreach ($addresses as $addressRow) {
    if ((int)$addressRow['id'] === (int)($_GET['edit'] ?? 0)) {
        $edit = $addressRow;
        break;
    }
}
$addressFormValue = static fn(string $key, $fallback = '') => e($edit[$key] ?? $fallback);
?>
<main class="ec-page wmj-address-page">
  <div class="ec-page-head wmj-address-page-head">
    <div>
      <span class="ec-eyebrow">PENGIRIMAN</span>
      <h1>Alamat Saya</h1>
      <p>Simpan alamat agar proses pemesanan delivery lebih mudah.</p>
    </div>
    <button class="ec-btn ec-btn-dark" type="button" id="addressAddBtn">
      <?= icon('plus') ?> Tambah Alamat
    </button>
  </div>

  <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?=e($msg)?></div><?php endif; ?>
  <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?=e($msg)?></div><?php endif; ?>

  <?php if (!$addresses): ?>
    <section class="wmj-address-empty">
      <span><?=icon('map-pin')?></span>
      <strong>Belum ada alamat tersimpan</strong>
      <p>Tambahkan alamat rumah atau lokasi tujuan pengiriman.</p>
      <button class="ec-btn ec-btn-dark" type="button" data-open-address>Tambah Alamat</button>
    </section>
  <?php else: ?>
    <div class="wmj-address-grid">
      <?php foreach ($addresses as $a): ?>
        <?php
          $formattedAddress = AddressModel::formatAddress($a);
          $mapUrl = StoreLocationRules::safeMaps($a['alamat'] ?? '');
        ?>
        <article class="wmj-address-card<?=!empty($a['is_utama']) ? ' is-primary' : ''?>">
          <div class="wmj-address-card-head">
            <div class="wmj-address-card-icon"><?=icon('map-pin')?></div>
            <div class="wmj-address-card-title">
              <strong><?=e($a['label'] ?: 'Alamat')?></strong>
              <small><?=!empty($a['is_utama']) ? 'ALAMAT UTAMA' : 'ALAMAT TERSIMPAN'?></small>
            </div>
            <?php if (!empty($a['is_utama'])): ?><span class="wmj-address-primary">Utama</span><?php endif; ?>
          </div>
          <div class="wmj-address-recipient">
            <strong><?=e($a['nama_penerima'])?></strong>
            <span><?=e($a['no_hp'])?></span>
          </div>
          <?php if ($formattedAddress !== ''): ?>
            <p class="wmj-address-detail"><?=e($formattedAddress)?></p>
          <?php else: ?>
            <p class="wmj-address-detail is-incomplete">Detail alamat belum dilengkapi. Silakan edit alamat ini.</p>
          <?php endif; ?>
          <?php if ($mapUrl): ?>
            <a class="wmj-address-map-link" href="<?=e($mapUrl)?>" target="_blank" rel="noopener noreferrer">
              <?=icon('external-link')?> Lihat titik Google Maps
            </a>
          <?php endif; ?>
          <div class="wmj-address-actions">
            <a class="ec-btn ec-btn-light ec-btn-sm" href="<?=APP_URL?>/index.php?r=customer/address&amp;edit=<?=(int)$a['id']?>"><?=icon('edit')?> Edit</a>
            <?php if (empty($a['is_utama'])): ?>
              <form method="post" action="<?=APP_URL?>/index.php?r=customer/primary-address">
                <?=csrf_field()?>
                <input type="hidden" name="id" value="<?=(int)$a['id']?>">
                <button class="ec-btn ec-btn-light ec-btn-sm" type="submit">Jadikan utama</button>
              </form>
            <?php endif; ?>
            <form method="post" action="<?=APP_URL?>/index.php?r=customer/delete-address" onsubmit="return confirm('Hapus alamat ini?')">
              <?=csrf_field()?>
              <input type="hidden" name="id" value="<?=(int)$a['id']?>">
              <button class="ec-btn ec-btn-danger ec-btn-sm" type="submit"><?=icon('trash')?> Hapus</button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<div class="wmj-address-modal" id="addressModal" hidden>
  <button class="wmj-address-modal-backdrop" type="button" data-close-address aria-label="Tutup form alamat"></button>
  <section class="wmj-address-dialog" role="dialog" aria-modal="true" aria-labelledby="addressModalTitle" aria-describedby="addressModalDescription">
    <header class="wmj-address-dialog-head">
      <div>
        <span class="ec-eyebrow">BUKU ALAMAT</span>
        <h2 id="addressModalTitle"><?=$edit ? 'Ubah Alamat' : 'Tambah Alamat'?></h2>
        <p id="addressModalDescription">Isi detail alamat pengiriman dengan benar.</p>
      </div>
      <button class="wmj-address-modal-close" type="button" data-close-address aria-label="Tutup"><?=icon('x')?></button>
    </header>

    <form method="post" action="<?=APP_URL?>/index.php?r=customer/save-address" class="wmj-address-form" id="addressForm">
      <?=csrf_field()?>
      <input type="hidden" name="id" value="<?=(int)($edit['id'] ?? 0)?>">
      <div class="wmj-address-form-grid">
        <div class="wmj-address-field">
          <label for="addressRecipient">Nama penerima</label>
          <input id="addressRecipient" name="nama_penerima" maxlength="120" required value="<?=$addressFormValue('nama_penerima', $customerHeader['nama'] ?? '')?>" autocomplete="name">
        </div>
        <div class="wmj-address-field">
          <label for="addressPhone">Nomor HP</label>
          <input id="addressPhone" name="no_hp" type="tel" maxlength="30" required value="<?=$addressFormValue('no_hp', $customerHeader['no_hp'] ?? '')?>" autocomplete="tel">
        </div>
        <div class="wmj-address-field is-wide">
          <label for="addressStreet">Nama jalan, nomor rumah, dan detail lainnya</label>
          <input id="addressStreet" name="jalan" maxlength="180" required value="<?=$addressFormValue('jalan')?>" placeholder="Contoh: Jl. Melati No. 12, Blok B">
        </div>
        <div class="wmj-address-field">
          <label for="addressRt">RT</label>
          <input id="addressRt" name="rt" maxlength="3" inputmode="numeric" pattern="[0-9]{1,3}" value="<?=$addressFormValue('rt')?>" placeholder="001">
        </div>
        <div class="wmj-address-field">
          <label for="addressRw">RW</label>
          <input id="addressRw" name="rw" maxlength="3" inputmode="numeric" pattern="[0-9]{1,3}" value="<?=$addressFormValue('rw')?>" placeholder="002">
        </div>
        <div class="wmj-address-field">
          <label for="addressKelurahan">Kelurahan / Desa</label>
          <input id="addressKelurahan" name="kelurahan" maxlength="100" required value="<?=$addressFormValue('kelurahan')?>">
        </div>
        <div class="wmj-address-field">
          <label for="addressKecamatan">Kecamatan</label>
          <input id="addressKecamatan" name="kecamatan" maxlength="100" required value="<?=$addressFormValue('kecamatan')?>">
        </div>
        <div class="wmj-address-field">
          <label for="addressCity">Kota / Kabupaten</label>
          <input id="addressCity" name="kota" maxlength="100" required value="<?=$addressFormValue('kota')?>">
        </div>
        <div class="wmj-address-field">
          <label for="addressProvince">Provinsi</label>
          <input id="addressProvince" name="provinsi" maxlength="100" required value="<?=$addressFormValue('provinsi')?>">
        </div>
        <div class="wmj-address-field">
          <label for="addressPostal">Kode pos</label>
          <input id="addressPostal" name="kode_pos" maxlength="5" inputmode="numeric" pattern="[0-9]{5}" required value="<?=$addressFormValue('kode_pos')?>" placeholder="12345">
        </div>
        <div class="wmj-address-field">
          <label for="addressLabel">Jenis alamat</label>
          <select id="addressLabel" name="label" required>
            <?php foreach (['Rumah', 'Kantor', 'Lainnya'] as $label): ?>
              <option value="<?=$label?>" <?=($edit['label'] ?? 'Rumah') === $label ? 'selected' : ''?>><?=$label?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="wmj-address-field is-wide">
          <label for="addressMaps">Link Google Maps</label>
          <input id="addressMaps" type="url" name="maps_url" maxlength="255" required value="<?=e(StoreLocationRules::safeMaps($edit['alamat'] ?? ''))?>" placeholder="https://maps.app.goo.gl/...">
          <small>Salin link melalui Google Maps → Bagikan → Salin link. Link ini membantu admin memastikan titik pengantaran.</small>
        </div>
      </div>
      <footer class="wmj-address-form-actions">
        <a class="ec-btn ec-btn-light" href="<?=APP_URL?>/index.php?r=customer/address">Batal</a>
        <button class="ec-btn ec-btn-dark" type="submit"><?=icon('check')?> Simpan Alamat</button>
      </footer>
    </form>
  </section>
</div>

<script>
(function () {
  const modal = document.getElementById('addressModal');
  if (!modal) return;
  const openButtons = document.querySelectorAll('#addressAddBtn, [data-open-address]');
  const closeButtons = modal.querySelectorAll('[data-close-address]');
  const editMode = <?= $edit ? 'true' : 'false' ?>;

  function openModal() {
    modal.hidden = false;
    document.body.classList.add('wmj-address-modal-open');
    window.setTimeout(() => document.getElementById('addressLabel')?.focus(), 30);
  }
  function closeModal() {
    modal.hidden = true;
    document.body.classList.remove('wmj-address-modal-open');
    if (editMode) window.location.href = '<?=APP_URL?>/index.php?r=customer/address';
  }

  openButtons.forEach((button) => button.addEventListener('click', openModal));
  closeButtons.forEach((button) => button.addEventListener('click', closeModal));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !modal.hidden) closeModal();
  });
  if (editMode) openModal();
})();
</script>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
