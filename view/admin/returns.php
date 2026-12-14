<?php $title='Pembatalan & Refund'; require BASE_PATH.'/view/partials/header.php'; ?>
<div class="admin-content returns-page">
  <?php foreach (['error','success'] as $key): if ($msg = flash($key)): ?><div class="alert alert-<?=$key === 'error' ? 'danger' : 'success'?>"><?=e($msg)?></div><?php endif; endforeach; ?>
  <?php if (!$rows): ?><div class="panel-card"><div class="empty-state"><strong>Belum ada pembatalan atau refund.</strong><span>Pengajuan dari pelanggan akan muncul di sini.</span></div></div><?php endif; ?>
  <div class="phase2-grid returns-grid">
    <?php foreach ($rows as $r):
      $isRefund = ($r['jenis'] ?? '') === 'REFUND';
      $isPending = $isRefund && ($r['status'] ?? '') === 'DIAJUKAN';
      $isComplete = ($r['status'] ?? '') === 'SELESAI';
      $statusClass = $isPending ? 'is-pending' : ($isRefund && $isComplete ? 'is-refunded' : 'is-cancelled');
      $statusLabel = $isPending ? 'Menunggu refund' : ($isRefund && $isComplete ? 'Refund selesai' : 'Pembatalan tercatat');
    ?>
      <article class="panel-card phase2-card return-card <?=e($statusClass)?>">
        <header class="return-card-head">
          <div class="return-card-heading">
            <span class="return-card-kicker">NOMOR PESANAN</span>
            <h2><?=e($r['nomor_pesanan'])?></h2>
          </div>
          <span class="return-status-chip <?=e($statusClass)?>"><?=e($statusLabel)?></span>
        </header>
        <div class="return-card-tags">
          <span class="return-type-chip <?= $isRefund ? 'is-refund' : 'is-cancellation' ?>"><?= $isRefund ? 'Refund QRIS' : 'Pembatalan' ?></span>
          <span class="return-method-chip"><?=e($r['metode_bayar'])?></span>
        </div>
        <div class="return-card-customer">
          <span class="return-muted-label">Pelanggan</span>
          <strong><?=e($r['nama'])?></strong>
        </div>
        <div class="return-card-amount">
          <span class="return-muted-label">Nominal transaksi</span>
          <strong><?=rupiah($r['total_bayar'])?></strong>
        </div>
        <div class="return-card-reason">
          <span class="return-muted-label">Alasan pelanggan</span>
          <p><?=e($r['alasan'] ?: 'Tidak ada keterangan.')?></p>
        </div>
        <?php if ($isPending): ?>
          <div class="return-action-note"><strong>Perlu tindakan admin</strong><span>Pastikan transfer pengembalian dana sebesar <?=rupiah($r['total_bayar'])?> sudah dilakukan melalui aplikasi bank.</span></div>
          <form class="return-card-form" method="post" action="<?=APP_URL?>/index.php?r=admin/update-return">
            <?=csrf_field()?>
            <input type="hidden" name="id" value="<?=(int)$r['id']?>">
            <label class="form-label">Referensi transfer <span class="label-optional">(opsional)</span></label>
            <input class="form-control" name="referensi_refund" maxlength="150" placeholder="Nomor referensi transfer">
            <label class="form-label">Catatan admin <span class="label-optional">(opsional)</span></label>
            <textarea class="form-control" name="catatan" maxlength="500" rows="2" placeholder="Catatan pengembalian dana"></textarea>
            <button class="btn btn-primary" type="submit" onclick="return confirm('Pastikan dana sudah dikirim ke pelanggan. Tandai refund selesai?')">Tandai Refund Selesai</button>
          </form>
        <?php elseif ($isRefund && $isComplete): ?>
          <div class="return-completion-note"><strong>Pengembalian dana selesai</strong><span><?=rupiah($r['jumlah_refund'] ?? $r['total_bayar'])?></span></div>
          <?php if (!empty($r['referensi_refund'])): ?><div class="return-detail-line"><span>Referensi transfer</span><strong><?=e($r['referensi_refund'])?></strong></div><?php endif; ?>
          <?php if (!empty($r['catatan_admin'])): ?><div class="return-detail-line"><span>Catatan admin</span><p><?=e($r['catatan_admin'])?></p></div><?php endif; ?>
        <?php else: ?>
          <div class="return-cancel-note"><strong>Pesanan dibatalkan</strong><span>Pesanan dibatalkan sebelum pembayaran dikonfirmasi. Pengembalian dana tidak diperlukan.</span></div>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</div>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
