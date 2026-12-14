<section id="voucher" class="admin-section-anchor">
    <section class="panel-card">
      <div class="panel-header">
        <div><span class="eyebrow">Daftar voucher</span><h2 class="section-title mb-0">Voucher aktif &amp; arsip</h2><p class="text-muted-custom mb-0">Atur kode, potongan, kuota, dan masa berlaku voucher.</p></div>
        <div class="d-flex gap-2 flex-wrap">
          
          <button type="button" class="btn btn-primary" data-modal-open="#voucherModal"><?= icon('plus') ?> Buat Voucher</button>
        </div>
      </div>
      <div class="table-responsive admin-table-wrap">
        <table class="table admin-table align-middle mb-0">
          <thead><tr><th>Kode</th><th>Tipe</th><th>Nilai</th><th>Min. belanja</th><th>Kuota</th><th>Periode</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
          <?php if(!$vouchers): ?><tr><td colspan="8"><div class="empty-state"><strong>Belum ada voucher.</strong><span>Klik tombol Buat Voucher untuk menambahkan voucher pertama.</span></div></td></tr><?php endif;
?>
          <?php foreach($vouchers as $v): $active=(int)$v['status_aktif']===1;
?>
            <tr>
              <td><strong><?=e($v['kode'])?></strong><?php if($v['deskripsi']): ?><br><small><?=e($v['deskripsi'])?></small><?php endif;
?></td>
              <td><span class="badge text-bg-light"><?=e($v['tipe'])?></span></td>
              <td><?= $v['tipe']==='PERSEN' ? (float)$v['nilai'].'%' : ($v['tipe']==='ONGKIR' && (float)$v['nilai']===0.0 ? 'Gratis ongkir penuh' : rupiah($v['nilai'])) ?><?php if($v['maks_potongan']): ?><br><small>maks <?=rupiah($v['maks_potongan'])?></small><?php endif;
?></td>
              <td><?=rupiah($v['min_belanja'])?></td>
              <td><?= (int)$v['kuota_total'] > 0 ? (int)$v['terpakai'].' / '.(int)$v['kuota_total'] : (int)$v['terpakai'].' / ∞' ?><br><small>1× per pelanggan (sekali pakai)</small></td>
              <td><small><?=e($v['tanggal_mulai'] ?: '—')?><br><?=e($v['tanggal_selesai'] ?: '—')?></small></td>
              <td><span class="status-chip <?=$active?'status-selesai':'status-dibatalkan'?>"><?=$active?'Aktif':'Nonaktif'?></span></td>
              <td class="text-end">
                <div class="table-actions">
                  <a class="btn btn-sm btn-secondary-soft" href="<?=APP_URL?>/index.php?r=admin/menu&tab=voucher&edit_voucher=<?=$v['id']?>">Edit</a>
                  <form method="post" action="<?=APP_URL?>/index.php?r=admin/delete-voucher" data-confirm="Nonaktifkan voucher ini? Riwayat pemakaian tetap tersimpan."><?=csrf_field()?><input type="hidden" name="id" value="<?=$v['id']?>"><button class="btn btn-sm btn-outline-danger">Nonaktifkan</button></form>
                </div>
              </td>
            </tr>
          <?php endforeach;
?>
          </tbody>
        </table>
      </div>
    </section>

    <?php $selectedVoucher=$editVoucher; foreach($selectedVoucher ? [null,$selectedVoucher] : [null] as $formVoucher): $editVoucher=$formVoucher; ?>
    <div class="modal fade admin-crud-modal" id="voucherModal<?= $editVoucher ? '-edit' : '' ?>" tabindex="-1" aria-labelledby="voucherModalLabel<?= $editVoucher ? '-edit' : '' ?>" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
        <div class="admin-modal-head">
          <div><span class="admin-modal-kicker">Promo pelanggan</span><h2 id="voucherModalLabel<?= $editVoucher ? '-edit' : '' ?>"><?= $editVoucher ? 'Edit voucher' : 'Buat voucher' ?></h2></div>
          <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup formulir voucher"><?= icon('x') ?></button>
        </div>
        <div class="modal-body">
          <form method="post" action="<?=APP_URL?>/index.php?r=admin/save-voucher">
            <?=csrf_field()?>
            <?php if($editVoucher): ?><input type="hidden" name="id" value="<?=(int)$editVoucher['id']?>"><?php endif;
?>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label">Kode</label><input class="form-control" name="kode" required maxlength="40" style="text-transform:uppercase" value="<?=e($editVoucher['kode'] ?? '')?>" placeholder="MAEM10"></div>
              <div class="col-md-6"><label class="form-label">Tipe</label><select class="form-select" name="tipe"><?php foreach(['NOMINAL'=>'Nominal',
'PERSEN'=>'Persen',
'ONGKIR'=>'Gratis ongkir'] as $val=>$label): ?><option value="<?=$val?>" <?=($editVoucher['tipe'] ?? '')===$val?'selected':''?>><?=$label?></option><?php endforeach;
?></select></div>
              <div class="col-12"><label class="form-label">Deskripsi</label><input class="form-control" name="deskripsi" maxlength="180" value="<?=e($editVoucher['deskripsi'] ?? '')?>" placeholder="Contoh: Potongan Rp10.000 untuk pesanan pertama"></div>
              <div class="col-md-6"><label class="form-label">Nilai</label><input class="form-control" type="number" name="nilai" min="0" max="9999999999.99" step="0.01" required value="<?=e((string)($editVoucher['nilai'] ?? ''))?>"><div class="form-help">Nominal Rp atau persen (0,01–100). Untuk gratis ongkir, 0 = potong seluruh ongkir.</div></div>
              <div class="col-md-6"><label class="form-label">Min. belanja (Rp)</label><input class="form-control" type="number" name="min_belanja" min="0" step="0.01" max="9999999999.99" value="<?=e((string)($editVoucher['min_belanja'] ?? 0))?>"></div>
              <div class="col-md-6"><label class="form-label">Maks. potongan persen (Rp)</label><input class="form-control" type="number" name="maks_potongan" min="0" step="0.01" max="9999999999.99" value="<?=e((string)($editVoucher['maks_potongan'] ?? ''))?>" placeholder="opsional"></div>
              <div class="col-md-3"><label class="form-label">Kuota total</label><input class="form-control" type="number" name="kuota_total" min="0" max="4294967295" step="1" value="<?=e((string)($editVoucher['kuota_total'] ?? 0))?>"><div class="form-help">0 = tanpa batas</div></div>
              <div class="col-md-3"><label class="form-label">Batas per pelanggan</label><input class="form-control" value="1 kali" disabled><small class="form-help">Setiap pelanggan hanya dapat memakai kode ini satu kali.</small></div>
              <div class="col-md-6"><label class="form-label">Mulai</label><input class="form-control" type="date" name="tanggal_mulai" value="<?=e($editVoucher['tanggal_mulai'] ?? '')?>"></div>
              <div class="col-md-6"><label class="form-label">Selesai</label><input class="form-control" type="date" name="tanggal_selesai" value="<?=e($editVoucher['tanggal_selesai'] ?? '')?>"></div>
              <div class="col-12"><label class="check-card"><input type="checkbox" name="status_aktif" value="1" <?=(!$editVoucher || (int)$editVoucher['status_aktif'])?'checked':''?>><span><strong>Aktifkan voucher</strong><small>Voucher nonaktif tidak dapat dipakai saat checkout.</small></span></label></div>
            </div>
            <div class="form-actions"><button class="btn btn-primary" type="submit"><?= $editVoucher ? 'Simpan Perubahan' : 'Simpan Voucher' ?></button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div>
          </form>
        </div>
      </div></div>
    </div>
    <?php endforeach; $editVoucher=$selectedVoucher; ?>
  </section>
