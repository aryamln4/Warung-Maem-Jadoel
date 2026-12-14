<?php
$title = 'Keuangan';
require BASE_PATH . '/view/partials/header.php';
$moneyText = static fn($value): string => 'Rp ' . number_format((float)$value, 0, ',', '.');
$paginationUrl = static function (int $page) use ($from, $to): string {
    return APP_URL . '/index.php?' . http_build_query(['r' => 'admin/finance', 'from' => $from, 'to' => $to, 'ledger_page' => $page]);
};
?>
<style>
.finance-page,.finance-page *{font-family:inherit}
.finance-page{display:grid;gap:14px;max-width:100%;min-width:0}
.finance-page>#financeManual{display:none}
.finance-page .finance-heading{display:flex;align-items:flex-start;justify-content:flex-end;gap:12px;flex-wrap:wrap;margin-bottom:0}
.finance-page .finance-heading .page-subtitle{max-width:560px;font-size:.82rem;line-height:1.45}
.finance-page .finance-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.finance-period{padding:12px 14px}
.finance-period-head{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:10px}
.finance-period-head .section-title{font-size:1.05rem}
.finance-period-form{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr) auto;gap:8px;align-items:end}
.finance-period-form>*{min-width:0}
.finance-period-form .form-control{width:100%;min-width:0;box-sizing:border-box;min-height:40px;font:inherit}
.finance-filter-submit .btn{width:100%;white-space:nowrap;min-height:40px}
.finance-kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.finance-kpi{min-width:0;padding:13px 14px;border:1px solid var(--border-color,#e5e7eb);border-radius:14px;background:var(--surface,#fff);box-shadow:none}
.finance-kpi-label{display:flex;align-items:center;gap:7px;color:var(--muted,#64748b);font-size:.76rem;font-weight:700;line-height:1.2}
.finance-kpi-value{display:block;margin-top:6px;font-size:1.45rem;line-height:1.15;font-weight:800;letter-spacing:-.03em;overflow-wrap:anywhere}
.finance-kpi-note{display:block;margin-top:4px;color:var(--muted,#64748b);font-size:.72rem;line-height:1.35}
.finance-kpi.income .ico{color:#16845b}.finance-kpi.expense .ico{color:#d97706}.finance-kpi.net .ico{color:#4169a1}
.finance-section-head{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;padding:12px 14px;border-bottom:1px solid var(--border-color,#e5e7eb)}
.finance-section-head h2{font-size:.96rem;font-weight:800;margin:0;line-height:1.2}
.finance-section-head p{margin:3px 0 0;color:var(--muted,#64748b);font-size:.75rem;line-height:1.35}
.finance-breakdown{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;padding:12px 14px}
.finance-breakdown-item{min-width:0;padding:10px 11px;border-radius:11px;background:var(--surface-muted,#f8fafc);border:1px solid var(--border-color,#e5e7eb)}
.finance-breakdown-item span{display:block;color:var(--muted,#64748b);font-size:.7rem;overflow-wrap:anywhere;line-height:1.25}
.finance-breakdown-item strong{display:block;margin-top:4px;font-size:.88rem;overflow-wrap:anywhere;line-height:1.25}
.finance-table-wrap{overflow-x:auto;max-width:100%}
.finance-ledger{width:100%;min-width:740px;border-collapse:separate;border-spacing:0}
.finance-ledger th{padding:9px 12px;background:#f8fafc;color:#64748b;font-size:.68rem;text-transform:uppercase;letter-spacing:.03em;white-space:nowrap;border-bottom:1px solid #e2e8f0}
.finance-ledger td{padding:10px 12px;font-size:.78rem;vertical-align:middle;border-bottom:1px solid #edf0f4;line-height:1.4}
.finance-ledger tbody tr:last-child td{border-bottom:0}
.finance-ledger .ledger-ref{font-weight:750;white-space:nowrap}
.finance-ledger .ledger-description{max-width:250px;white-space:normal;color:#475569;line-height:1.4;font-size:.76rem}
.finance-flow{display:inline-flex;align-items:center;gap:5px;padding:4px 8px;border-radius:999px;font-size:.66rem;font-weight:750;white-space:nowrap}
.finance-flow.in{background:#e8f6ef;color:#14764e}.finance-flow.out{background:#fff3e5;color:#a85c0b}
.finance-amount{font-weight:750;white-space:nowrap;text-align:right;font-size:.78rem}
.finance-amount.in{color:#14764e}.finance-amount.out{color:#b45309}
.finance-pagination{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:10px 14px;border-top:1px solid #edf0f4}
.finance-pagination-links{display:flex;gap:6px;align-items:center}
.finance-pagination a,.finance-pagination span{display:inline-flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 8px;border:1px solid #e2e8f0;border-radius:8px;color:#334155;text-decoration:none;font-size:.78rem}
.finance-pagination .active{background:#334155;border-color:#334155;color:#fff}
.finance-lower-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:12px}
.finance-compact-table{width:100%;border-collapse:collapse;table-layout:fixed}
.finance-compact-table th,.finance-compact-table td{padding:9px 10px;border-bottom:1px solid #edf0f4;font-size:.78rem;line-height:1.4;vertical-align:middle}
.finance-compact-table th{color:#64748b;text-align:left;font-size:.68rem;text-transform:uppercase;letter-spacing:.03em;white-space:nowrap}
.finance-compact-table tr:last-child td{border-bottom:0}
.finance-ledger{table-layout:fixed;min-width:900px}
.finance-ledger th,.finance-ledger td{padding:9px 10px;line-height:1.4}
.finance-ledger th{vertical-align:middle}
.finance-ledger td{overflow-wrap:anywhere}
.finance-ledger .ledger-date,.finance-ledger .ledger-ref,.finance-ledger .ledger-type,.finance-ledger .ledger-amount{white-space:nowrap;overflow-wrap:normal}
.finance-ledger .ledger-ref{overflow:hidden;text-overflow:ellipsis}
.finance-ledger .ledger-details{min-width:0}
.finance-ledger .ledger-details strong{display:block;overflow-wrap:anywhere;line-height:1.3}
.finance-ledger .ledger-description{max-width:none;margin-top:3px;overflow-wrap:anywhere;line-height:1.35;font-size:.74rem}
.finance-ledger .ledger-amount{font-variant-numeric:tabular-nums;text-align:right}
.finance-daily-table{min-width:390px}
.finance-daily-table th:nth-child(2),.finance-daily-table td:nth-child(2){text-align:center}
.finance-daily-table th:last-child,.finance-daily-table td:last-child{text-align:right}
.finance-daily-table td:last-child strong{display:inline-block;white-space:nowrap;font-variant-numeric:tabular-nums}
.finance-top-table{min-width:300px}
.finance-top-table th:last-child,.finance-top-table td:last-child{text-align:right;width:28%;white-space:nowrap}
.finance-top-table td:last-child strong{display:inline-block;min-width:2ch;text-align:right;font-variant-numeric:tabular-nums}
.finance-top-table td:first-child{overflow-wrap:anywhere}
.finance-empty{padding:20px 14px;text-align:center;color:#64748b;font-size:.8rem}
.finance-page .btn,.finance-page .form-control,.finance-page .form-select,.finance-page input,.finance-page select,.finance-page textarea,.finance-page button{font-family:inherit}
@media(max-width:1024px){.finance-breakdown{grid-template-columns:repeat(2,minmax(0,1fr))}.finance-lower-grid{grid-template-columns:1fr}.finance-period-form{grid-template-columns:minmax(0,1fr) minmax(0,1fr) minmax(160px,180px)}}
@media(max-width:640px){.finance-ledger{min-width:900px}.finance-daily-table{min-width:390px}.finance-top-table{min-width:300px}.finance-page{gap:11px}.finance-page .finance-heading{align-items:stretch}.finance-page .finance-actions{width:100%}.finance-page .finance-actions .btn{flex:1 1 auto}.finance-period{padding:10px 12px}.finance-period-form{grid-template-columns:1fr;gap:7px}.finance-period-form .finance-filter-submit{grid-column:auto}.finance-kpis{grid-template-columns:1fr;gap:8px}.finance-kpi{padding:12px}.finance-kpi-value{font-size:1.28rem}.finance-breakdown{grid-template-columns:1fr 1fr;gap:7px;padding:10px 12px}.finance-breakdown-item{padding:9px 10px}.finance-section-head{padding:10px 12px}.finance-pagination{padding:10px 12px}.finance-lower-grid{gap:10px}.finance-ledger td,.finance-ledger th,.finance-compact-table th,.finance-compact-table td{padding:8px 10px}.finance-page .finance-heading .page-subtitle{font-size:.78rem}}
</style>

<div class="admin-content finance-page">
  <div class="finance-heading finance-toolbar">
    <div class="finance-actions"><a class="btn btn-secondary-soft" href="<?=e($exportUrl)?>"><?=icon('download')?> Ekspor Excel</a><button type="button" class="btn btn-primary" data-modal-open="#crudModal-financeManual"><?=icon('plus')?> Catat Kas Manual</button></div>
  </div>

  <section class="panel-card finance-period">
    <div class="finance-period-head">
      <div>
        <span class="eyebrow">PERIODE LAPORAN</span>
        <h2 class="section-title mb-0">Rentang tanggal</h2>
      </div>
    </div>
    <form class="finance-period-form" method="get" action="<?=APP_URL?>/index.php">
      <input type="hidden" name="r" value="admin/finance">
      <div class="form-group">
        <label class="form-label" for="financeFrom">Dari tanggal</label>
        <input class="form-control" id="financeFrom" type="date" name="from" value="<?=e($from)?>" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="financeTo">Sampai tanggal</label>
        <input class="form-control" id="financeTo" type="date" name="to" value="<?=e($to)?>" required>
      </div>
      <div class="finance-filter-submit"><button class="btn btn-dark" type="submit"><?=icon('filter')?> Terapkan Periode</button></div>
    </form>
  </section>

  <section class="finance-kpis" aria-label="Ringkasan keuangan">
    <article class="finance-kpi income">
      <span class="finance-kpi-label"><?=icon('trending-up')?> Pemasukan</span>
      <strong class="finance-kpi-value"><?=$moneyText($summary['PEMASUKAN_TOTAL'] ?? 0)?></strong>
      <span class="finance-kpi-note">Penjualan <?=$moneyText($summary['PENJUALAN'] ?? 0)?> · Manual <?=$moneyText($summary['PEMASUKAN'] ?? 0)?></span>
    </article>
    <article class="finance-kpi expense">
      <span class="finance-kpi-label"><?=icon('trending-down')?> Pengeluaran</span>
      <strong class="finance-kpi-value"><?=$moneyText($summary['PENGELUARAN'] ?? 0)?></strong>
      <span class="finance-kpi-note">Operasional, bahan baku, kas manual, dan refund selesai</span>
    </article>
    <article class="finance-kpi net">
      <span class="finance-kpi-label"><?=icon('wallet')?> Bersih</span>
      <strong class="finance-kpi-value" style="color:<?=($summary['LABA_RUGI'] ?? 0) < 0 ? '#b45309' : '#14764e'?>"><?=$moneyText($summary['LABA_RUGI'] ?? 0)?></strong>
      <span class="finance-kpi-note">Total pemasukan dikurangi total pengeluaran pada periode terpilih</span>
    </article>
  </section>

  <section class="panel-card">
    <div class="finance-section-head">
      <div><h2>Rincian Pengeluaran</h2><p>Pengeluaran otomatis dari pembelian bahan dan operasional, ditambah pencatatan manual serta refund selesai.</p></div>
      <strong><?=$moneyText($summary['PENGELUARAN'] ?? 0)?></strong>
    </div>
    <?php if (empty($expenseBreakdown)): ?>
      <div class="finance-empty">Belum ada pengeluaran pada periode ini.</div>
    <?php else: ?>
      <div class="finance-breakdown">
        <?php foreach ($expenseBreakdown as $expense): ?>
          <div class="finance-breakdown-item"><span><?=e($expense['kategori'])?></span><strong><?=$moneyText($expense['total'])?></strong></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="panel-card">
    <div class="finance-section-head">
      <div><h2>Riwayat Keuangan</h2><p>Seluruh pemasukan dan pengeluaran sesuai periode yang dipilih.</p></div>
      <span class="text-muted-custom" style="font-size:.78rem"><?=$ledgerTotal?> transaksi</span>
    </div>
    <div class="finance-table-wrap">
      <table class="finance-ledger">
        <colgroup>
          <col style="width:12%"><col style="width:17%"><col style="width:17%"><col style="width:36%"><col style="width:18%">
        </colgroup>
        <thead><tr><th scope="col">Tanggal</th><th scope="col">Referensi</th><th scope="col">Jenis</th><th scope="col">Kategori & keterangan</th><th scope="col" class="text-end">Nominal</th></tr></thead>
        <tbody>
        <?php if (empty($ledgerRows)): ?>
          <tr><td colspan="5"><div class="finance-empty">Belum ada riwayat keuangan pada periode ini.</div></td></tr>
        <?php else: foreach ($ledgerRows as $entry): $isIncome = ($entry['jenis'] ?? '') === 'PEMASUKAN'; ?>
          <tr>
            <td class="ledger-date"><?=e($entry['tanggal'])?></td>
            <td class="ledger-ref" title="<?=e($entry['referensi'])?>"><?=e($entry['referensi'])?></td>
            <td class="ledger-type"><span class="finance-flow <?=$isIncome ? 'in' : 'out'?>"><?= $isIncome ? icon('trending-up') : icon('trending-down') ?> <?=$isIncome ? 'Pemasukan' : 'Pengeluaran'?></span></td>
            <td class="ledger-details"><strong><?=e($entry['kategori'])?></strong><div class="ledger-description"><?=e($entry['keterangan'])?></div></td>
            <td class="finance-amount ledger-amount <?=$isIncome ? 'in' : 'out'?>"><?=$isIncome ? '+' : '−'?> <?=$moneyText($entry['jumlah'])?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
    <?php if ($ledgerPages > 1): ?>
      <div class="finance-pagination">
        <span class="text-muted-custom" style="font-size:.78rem">Halaman <?=$ledgerPage?> dari <?=$ledgerPages?> · Maksimal 10 transaksi per halaman</span>
        <div class="finance-pagination-links">
          <?php if ($ledgerPage > 1): ?><a href="<?=e($paginationUrl($ledgerPage - 1))?>" aria-label="Halaman sebelumnya">‹</a><?php endif; ?>
          <?php for ($p = max(1, $ledgerPage - 2); $p <= min($ledgerPages, $ledgerPage + 2); $p++): ?>
            <?php if ($p === $ledgerPage): ?><span class="active" aria-current="page"><?=$p?></span><?php else: ?><a href="<?=e($paginationUrl($p))?>"><?=$p?></a><?php endif; ?>
          <?php endfor; ?>
          <?php if ($ledgerPage < $ledgerPages): ?><a href="<?=e($paginationUrl($ledgerPage + 1))?>" aria-label="Halaman berikutnya">›</a><?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>

  <div class="finance-lower-grid">
    <section class="panel-card">
      <div class="finance-section-head"><div><h2>Penjualan Harian</h2><p>Rekap penjualan yang tercatat pada jurnal pembayaran.</p></div></div>
      <div class="finance-table-wrap">
        <table class="finance-compact-table finance-daily-table">
          <colgroup><col style="width:34%"><col style="width:22%"><col style="width:44%"></colgroup>
          <thead><tr><th scope="col">Tanggal</th><th scope="col">Transaksi</th><th scope="col">Total</th></tr></thead>
          <tbody><?php if (empty($sales)): ?><tr><td colspan="3" class="finance-empty">Belum ada penjualan.</td></tr><?php else: foreach ($sales as $row): ?><tr><td><?=e($row['tanggal'])?></td><td><?=number_format((int)$row['transaksi'])?></td><td><strong><?=$moneyText($row['total'])?></strong></td></tr><?php endforeach; endif; ?></tbody>
        </table>
      </div>
    </section>
    <section class="panel-card">
      <div class="finance-section-head"><div><h2>Produk Terlaris</h2><p>Diurutkan berdasarkan jumlah produk terjual.</p></div></div>
      <div class="finance-table-wrap">
        <table class="finance-compact-table finance-top-table">
          <colgroup><col style="width:72%"><col style="width:28%"></colgroup>
          <thead><tr><th scope="col">Produk</th><th scope="col">Terjual</th></tr></thead>
          <tbody><?php if (empty($top)): ?><tr><td colspan="2" class="finance-empty">Belum ada produk terjual.</td></tr><?php else: foreach ($top as $product): ?><tr><td><?=e($product['nama_produk'])?></td><td><strong><?=number_format((int)$product['qty'])?></strong></td></tr><?php endforeach; endif; ?></tbody>
        </table>
      </div>
    </section>
  </div>

  <form id="financeManual" method="post" action="<?=APP_URL?>/index.php?r=admin/add-finance" class="row g-3" data-crud-toggle data-crud-no-trigger data-crud-label="Pencatatan Kas Manual">
    <?=csrf_field()?>
    <div class="col-md-4"><label class="form-label">Tanggal</label><input class="form-control" type="date" name="tanggal" value="<?=date('Y-m-d')?>" required></div>
    <div class="col-md-4"><label class="form-label">Jenis transaksi</label><select class="form-select" name="jenis" required><option value="PEMASUKAN">Pemasukan</option><option value="PENGELUARAN">Pengeluaran</option></select></div>
    <div class="col-md-4"><label class="form-label">Kategori</label><input class="form-control" name="kategori" maxlength="100" placeholder="Contoh: Gaji, listrik, lainnya" required></div>
    <div class="col-md-4"><label class="form-label">Nominal (Rp)</label><input class="form-control" type="number" name="jumlah" min="1" step="1" required></div>
    <div class="col-md-8"><label class="form-label">Keterangan</label><input class="form-control" name="keterangan" maxlength="255" placeholder="Keterangan transaksi"></div>
    <div class="col-12 d-flex justify-content-end gap-2"><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button><button class="btn btn-primary" type="submit"><?=icon('check')?> Simpan Catatan</button></div>
  </form>
</div>
<?php require BASE_PATH . '/view/partials/footer.php'; ?>
