<?php
$title = 'Dashboard';
require BASE_PATH.'/view/partials/header.php';
$money = static fn($value) => 'Rp '.number_format((float)$value, 0, ',', '.');
$todayFinance = $todayFinance ?? [];
$financialSummary = $financialSummary ?? [];
$statusCounts = $statusCounts ?? ['masuk'=>0,'diterima'=>0,'proses'=>0,'siap'=>0];
$lowStockProducts = $lowStockProducts ?? [];
$outOfStockMaterials = $outOfStockMaterials ?? [];
$expiredIngredients = $expiredIngredients ?? [];
$lowIngredients = $lowIngredients ?? [];
$lowIngredientCount = (int)($lowIngredientCount ?? 0);
$topProducts = $topProducts ?? [];
$openNotif = $openNotif ?? [];
$dashboardDataWarnings = $dashboardDataWarnings ?? [];
$chartRows = $chartRows ?? [];
$chartMax = max(1.0, (float)($chartMax ?? 1));
$rangeDays = (int)($rangeDays ?? 7);
$pendingDeliveryCount = (int)($pendingDeliveryCount ?? 0);
$todayTransactionCount = (int)($todayTransactionCount ?? 0);
$rangeTransactionCount = (int)($rangeTransactionCount ?? 0);
$period = $period ?? '7hari';
$periodLabel = $periodLabel ?? '7 hari terakhir';
$from = $from ?? date('Y-m-d');
$to = $to ?? date('Y-m-d');
$attentionCount = (int)($attentionCount ?? 0);
$lowStockCount = (int)($lowStockCount ?? 0);
$outOfStockIngredientCount = (int)($outOfStockIngredientCount ?? 0);
$expiredIngredientCount = (int)($expiredIngredientCount ?? 0);
$runningCount = (int)$statusCounts['diterima'] + (int)$statusCounts['proses'] + (int)$statusCounts['siap'];
?>
<div class="admin-content wmj-dashboard">

  <?php if ($dashboardDataWarnings): ?>
    <div class="wmj-dashboard-data-warning" role="status">
      <?=icon('info-circle')?>
      <span>Beberapa ringkasan belum dapat dimuat (<?=e(implode(', ', array_unique($dashboardDataWarnings)))?>). Periksa koneksi database dan pastikan migrasi terkait sudah diterapkan.</span>
    </div>
  <?php endif; ?>

  <section class="wmj-dashboard-kpis" aria-label="Ringkasan utama">
    <article class="wmj-dashboard-kpi kpi-sales">
      <div class="wmj-dashboard-kpi-head"><span class="wmj-dashboard-kpi-icon"><?=icon('wallet')?></span><span>Pendapatan Hari Ini</span></div>
      <strong><?=$money($todayFinance['PENJUALAN'] ?? 0)?></strong>
      <small><?=$todayTransactionCount?> transaksi terverifikasi</small>
    </article>
    <article class="wmj-dashboard-kpi kpi-incoming">
      <div class="wmj-dashboard-kpi-head"><span class="wmj-dashboard-kpi-icon"><?=icon('receipt')?></span><span>Pesanan Masuk</span></div>
      <strong><?=number_format((int)$statusCounts['masuk'])?></strong>
      <small><?=$pendingDeliveryCount?> Delivery menunggu pemeriksaan lokasi</small>
    </article>
    <article class="wmj-dashboard-kpi kpi-running">
      <div class="wmj-dashboard-kpi-head"><span class="wmj-dashboard-kpi-icon"><?=icon('truck')?></span><span>Pesanan Berjalan</span></div>
      <strong><?=number_format($runningCount)?></strong>
      <small><?=$statusCounts['diterima']?> diterima · <?=$statusCounts['proses']?> diproses · <?=$statusCounts['siap']?> siap/dikirim</small>
    </article>
    <article class="wmj-dashboard-kpi kpi-stock<?= $attentionCount > 0 ? ' is-alert' : '' ?>">
      <div class="wmj-dashboard-kpi-head"><span class="wmj-dashboard-kpi-icon"><?=icon('alert-circle')?></span><span>Stok Perlu Perhatian</span></div>
      <strong><?=number_format($attentionCount)?></strong>
      <small><?=$lowStockCount?> produk menipis · <?=$lowIngredientCount?> bahan menipis · <?=$outOfStockIngredientCount?> bahan habis · <?=$expiredIngredientCount?> bahan EXP</small>
    </article>
  </section>

  <section class="wmj-dashboard-panel wmj-dashboard-quick">
    <div class="wmj-dashboard-section-head">
      <div><span class="eyebrow">AKSES CEPAT</span><h2>Aksi Admin</h2></div>
    </div>
    <div class="wmj-dashboard-quick-grid">
      <a href="<?=APP_URL?>/index.php?r=admin/orders"><span><?=icon('receipt')?></span><strong>Kelola Pesanan</strong><small>Lihat dan proses pesanan</small></a>
      <a href="<?=APP_URL?>/index.php?r=admin/menu&amp;tab=produk"><span><?=icon('package-plus')?></span><strong>Produk</strong><small>Tambah atau ubah produk</small></a>
      <a href="<?=APP_URL?>/index.php?r=admin/menu&amp;tab=bahan"><span><?=icon('boxes')?></span><strong>Stok Bahan</strong><small>Periksa persediaan bahan</small></a>
      <a href="<?=APP_URL?>/index.php?r=admin/menu&amp;tab=resep"><span><?=icon('book-open')?></span><strong>Resep Produk</strong><small>Atur pemakaian bahan</small></a>
      <a href="<?=APP_URL?>/index.php?r=admin/operations"><span><?=icon('notebook-pen')?></span><strong>Catat Pengeluaran</strong><small>Biaya operasional toko</small></a>
      <a href="<?=APP_URL?>/index.php?r=admin/finance"><span><?=icon('chart-no-axes-combined')?></span><strong>Laporan Keuangan</strong><small>Lihat pemasukan dan biaya</small></a>
    </div>
  </section>

  <section class="wmj-dashboard-panel wmj-dashboard-finance">
    <div class="wmj-dashboard-section-head wmj-dashboard-finance-head">
      <div>
        <span class="eyebrow">REKAP PENJUALAN & KEUANGAN</span>
        <h2>Ringkasan Pendapatan</h2>
        <small><?=$periodLabel?> · <?=date('d M Y', strtotime($from))?> – <?=date('d M Y', strtotime($to))?></small>
      </div>
      <form method="get" action="<?=APP_URL?>/index.php" class="wmj-dashboard-filter" id="dashboardPeriodForm">
        <input type="hidden" name="r" value="admin/dashboard">
        <select name="periode" id="dashboardPeriod" aria-label="Periode laporan">
          <option value="7hari" <?=$period==='7hari'?'selected':''?>>7 hari</option>
          <option value="30hari" <?=$period==='30hari'?'selected':''?>>30 hari</option>
          <option value="bulan_ini" <?=$period==='bulan_ini'?'selected':''?>>Bulan ini</option>
          <option value="khusus" <?=$period==='khusus'?'selected':''?>>Rentang khusus</option>
        </select>
        <div class="wmj-dashboard-custom-range" id="dashboardCustomRange" <?=$period==='khusus'?'':'hidden'?>>
          <input type="date" name="mulai" value="<?=e($from)?>" aria-label="Tanggal mulai">
          <input type="date" name="selesai" value="<?=e($to)?>" aria-label="Tanggal selesai">
        </div>
        <button type="submit">Terapkan</button>
      </form>
    </div>
    <div class="wmj-dashboard-finance-kpis">
      <article><span>Penjualan</span><strong><?=$money($financialSummary['PENJUALAN'] ?? 0)?></strong><small><?=$rangeTransactionCount?> transaksi terverifikasi</small></article>
      <article><span>Pengeluaran</span><strong><?=$money($financialSummary['PENGELUARAN'] ?? 0)?></strong><small>Operasional, pembelian, dan refund</small></article>
      <article class="<?=((float)($financialSummary['LABA_RUGI'] ?? 0)) < 0 ? 'is-negative' : ''?>"><span>Selisih Pemasukan − Pengeluaran</span><strong><?=$money($financialSummary['LABA_RUGI'] ?? 0)?></strong><small>Ringkasan arus pemasukan dan pengeluaran</small></article>
    </div>
    <div class="wmj-dashboard-chart-wrap">
      <div class="wmj-dashboard-chart-title"><strong>Grafik penjualan</strong><small><?=$rangeDays <= 31 ? 'Per hari' : 'Per bulan'?></small></div>
      <?php if (array_sum(array_column($chartRows, 'total')) > 0): ?>
        <div class="wmj-dashboard-chart-scroll">
          <div class="wmj-dashboard-chart" style="--bar-count:<?=count($chartRows)?>">
            <?php foreach ($chartRows as $bar): $height = (float)$bar['total'] > 0 ? max(5, round(((float)$bar['total'] / $chartMax) * 100)) : 2; ?>
              <div class="wmj-dashboard-chart-col" title="<?=e($bar['title'])?> · <?=$money($bar['total'])?>">
                <div class="wmj-dashboard-chart-track"><span style="height:<?=$height?>%"></span></div>
                <small><?=e($bar['label'])?></small>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php else: ?>
        <div class="wmj-dashboard-chart-empty"><?=icon('chart-no-axes-combined')?> Belum ada penjualan terverifikasi pada periode ini.</div>
      <?php endif; ?>
    </div>
  </section>

  <?php if ($openNotif): ?>
    <section class="wmj-dashboard-notifications">
      <div class="wmj-dashboard-notification-title"><?=icon('info-circle')?> <strong>Perlu diperhatikan</strong></div>
      <?php foreach ($openNotif as $notification): ?><p><?=e($notification['pesan'] ?? '')?></p><?php endforeach; ?>
    </section>
  <?php endif; ?>

  <div class="wmj-dashboard-lower-grid">
    <section class="wmj-dashboard-panel wmj-dashboard-stock">
      <div class="wmj-dashboard-section-head"><div><span class="eyebrow">PERSEDIAAN</span><h2>Stok Perlu Perhatian</h2></div><a href="<?=APP_URL?>/index.php?r=admin/menu&amp;tab=bahan">Lihat stok</a></div>
      <?php if (!$lowStockProducts && !$outOfStockMaterials && !$expiredIngredients && !$lowIngredients): ?><div class="wmj-dashboard-empty"><?=icon('check-circle')?> Tidak ada peringatan stok saat ini.</div><?php endif; ?>
      <?php if ($lowStockProducts): ?>
        <div class="wmj-dashboard-alert-group"><strong>Stok produk menipis</strong>
          <?php foreach (array_slice($lowStockProducts, 0, 5) as $product): ?><div><span><?=e($product['nama_produk'] ?? 'Produk')?><?php if(!empty($product['stock_reason'])): ?><small class="d-block"><?=e($product['stock_reason'])?></small><?php endif; ?></span><b><?=number_format((float)($product['orderable'] ?? $product['jumlah_stok'] ?? 0), 0, ',', '.')?> porsi siap dipesan</b></div><?php endforeach; ?>
        </div>
      <?php endif; ?>
      <?php if ($lowIngredients): ?>
        <div class="wmj-dashboard-alert-group"><strong>Bahan baku menipis</strong>
          <?php foreach($lowIngredients as $material): ?><div><span><?=e($material['nama_bahan'])?></span><b><?=e(rtrim(rtrim(number_format((float)$material['usable'],3,',','.'),'0'),','))?> <?=e($material['satuan'])?></b></div><?php endforeach; ?>
        </div>
      <?php endif; ?>
      <?php if ($outOfStockMaterials): ?>
        <div class="wmj-dashboard-alert-group is-danger"><strong>Bahan baku habis</strong>
          <?php foreach ($outOfStockMaterials as $material): ?><div><span><?=e($material['nama_bahan'] ?? 'Bahan')?></span><b>0 <?=e($material['satuan'] ?? '')?></b></div><?php endforeach; ?>
        </div>
      <?php endif; ?>
      <?php if ($expiredIngredients): ?>
        <div class="wmj-dashboard-alert-group is-danger"><strong>Bahan kedaluwarsa (EXP)</strong>
          <?php foreach ($expiredIngredients as $material): ?><div><span><?=e($material['nama_bahan'] ?? 'Bahan')?></span><b><?=e(rtrim(rtrim(number_format((float)($material['jumlah_exp'] ?? 0), 3, ',', '.'), '0'), ','))?> <?=e($material['satuan'] ?? '')?></b></div><?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="wmj-dashboard-panel wmj-dashboard-top-products">
      <div class="wmj-dashboard-section-head"><div><span class="eyebrow">PRODUK TERLARIS</span><h2>Produk Paling Banyak Terjual</h2></div></div>
      <?php if ($topProducts): $maxTop = max(1, (int)max(array_map(static fn($p) => (int)($p['qty'] ?? 0), $topProducts))); ?>
        <div class="wmj-dashboard-top-list">
          <?php foreach ($topProducts as $product): $qty = (int)($product['qty'] ?? 0); ?>
            <div><span><?=e($product['nama_produk'] ?? 'Produk')?></span><div><i style="width:<?=round($qty / $maxTop * 100)?>%"></i></div><b><?=$qty?></b></div>
          <?php endforeach; ?>
        </div>
      <?php else: ?><div class="wmj-dashboard-empty">Belum ada produk terjual pada periode ini.</div><?php endif; ?>
    </section>
  </div>

  <section class="wmj-dashboard-panel wmj-dashboard-live">
    <div class="wmj-dashboard-section-head">
      <div><span class="eyebrow">PEMANTAUAN LANGSUNG</span><h2>Pesanan Sedang Berlangsung</h2><small>Status diperbarui otomatis setiap 10 detik.</small></div>
      <a href="<?=APP_URL?>/index.php?r=admin/orders" class="wmj-dashboard-view-all">Lihat semua pesanan <?=icon('arrow-up-right')?></a>
    </div>
    <div id="liveOrdersStatus" class="wmj-live-fetch-status" role="status" hidden></div>
    <div class="wmj-live-orders-grid" id="liveOrdersList" aria-live="polite">
      <div class="wmj-live-loading"><span class="wmj-live-loading-dot"></span> Memuat pesanan...</div>
    </div>
  </section>
</div>
<script>
(function () {
  const period = document.getElementById('dashboardPeriod');
  const range = document.getElementById('dashboardCustomRange');
  const body = document.getElementById('liveOrdersList');
  const fetchStatus = document.getElementById('liveOrdersStatus');
  function syncRange() {
    if (range && period) range.hidden = period.value !== 'khusus';
  }
  if (period) period.addEventListener('change', syncRange);
  syncRange();

  let previousHtml = '';
  let polling = false;
  async function pollOrders() {
    if (polling || document.hidden || !body) return;
    polling = true;
    try {
      const response = await fetch('<?=APP_URL?>/index.php?r=admin/running', {
        cache: 'no-store',
        headers: {'Accept': 'application/json'}
      });
      if (!response.ok) throw new Error('HTTP ' + response.status);
      const data = await response.json();
      if (!data || data.ok === false || typeof data.html !== 'string') throw new Error(data?.message || 'Respons pemantauan tidak valid.');
      if (data.html !== previousHtml) {
        body.innerHTML = data.html;
        previousHtml = data.html;
      }
      if (fetchStatus) {
        fetchStatus.hidden = true;
        fetchStatus.textContent = '';
      }
    } catch (error) {
      if (fetchStatus) {
        fetchStatus.hidden = false;
        fetchStatus.textContent = 'Pemantauan pesanan belum dapat diperbarui. Periksa koneksi dan database.';
      }
    } finally {
      polling = false;
    }
  }
  pollOrders();
  window.setInterval(pollOrders, 10000);
})();
</script>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
