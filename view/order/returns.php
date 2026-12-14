<?php $title='Pembatalan & Refund'; require BASE_PATH.'/view/partials/header.php'; ?>
<main class="customer-simple-page"><div class="customer-simple-shell">
  <h1>Pembatalan &amp; Refund</h1>
  <p>Lihat riwayat pesanan yang dibatalkan dan status pengembalian dana QRIS.</p>
  <?php foreach (['error','success'] as $key): if ($msg = flash($key)): ?><p role="status" class="alert alert-<?=$key === 'error' ? 'danger' : 'success'?>"><?=e($msg)?></p><?php endif; endforeach; ?>
  <?php if (!$orders): ?><div class="panel-card"><p>Belum ada pesanan yang dibatalkan.</p><a class="btn btn-primary" href="<?=APP_URL?>/index.php?r=order/history">Lihat pesanan saya</a></div><?php endif; ?>
  <div class="phase2-grid">
    <?php foreach ($orders as $o): ?>
      <article class="panel-card phase2-card">
        <h2><?=e($o['nomor_pesanan'])?></h2>
        <p><?=rupiah($o['total_bayar'])?> · <?=e(order_type_label((string)$o['jenis_pesanan']))?></p>
        <p>Alasan: <?=e($o['alasan'])?></p>
        <?php if ($o['jenis'] === 'REFUND'): ?>
          <p><strong>Status refund:</strong> <?=e($o['status'])?></p>
          <?php if ($o['status'] === 'SELESAI'): ?><p>Pengembalian dana: <?=rupiah($o['jumlah_refund'])?><?php if (!empty($o['referensi_refund'])): ?> · Referensi <?=e($o['referensi_refund'])?><?php endif; ?></p><?php else: ?><p>Refund QRIS menunggu diproses admin. Pengembalian dana dilakukan secara manual.</p><?php endif; ?>
        <?php else: ?>
          <p>Pesanan dibatalkan sebelum pembayaran dikonfirmasi. Tidak ada refund yang diperlukan.</p>
        <?php endif; ?>
        <?php if (!empty($o['catatan_admin'])): ?><p>Catatan admin: <?=e($o['catatan_admin'])?></p><?php endif; ?>
        <a class="btn btn-secondary-soft" href="<?=APP_URL?>/index.php?r=order/detail&id=<?=(int)$o['id']?>">Lihat detail pesanan</a>
      </article>
    <?php endforeach; ?>
  </div>
</div></main>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
