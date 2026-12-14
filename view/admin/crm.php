<?php
$title = 'CRM Pelanggan';
$money = static fn($value): string => 'Rp '.number_format((float)$value, 0, ',', '.');
$summary = $summary ?? [];
$rows = $rows ?? [];
$topCustomers = $topCustomers ?? [];
$filters = $filters ?? ['q'=>'','segment'=>'','activity'=>'','sort'=>'omzet'];
$totalCustomers = (int)($summary['total_pelanggan'] ?? 0);
$loyalCount = (int)($summary['loyal'] ?? 0);
$regularCount = (int)($summary['reguler'] ?? 0);
$newCount = (int)($summary['belum_transaksi'] ?? 0);
$activeCount = (int)($summary['aktif'] ?? 0);
$attentionCount = (int)($summary['perhatian'] ?? 0);
$inactiveCount = (int)($summary['tidak_aktif'] ?? 0);
$segmentPercent = static fn(int $value): float => $totalCustomers > 0 ? round(($value / $totalCustomers) * 100, 1) : 0.0;
$loyalPercent = $segmentPercent($loyalCount);
$regularPercent = $segmentPercent($regularCount);
$newPercent = $segmentPercent($newCount);
$regularEnd = $loyalPercent + $regularPercent;
$activityPercent = static fn(int $value): float => $totalCustomers > 0 ? round(($value / $totalCustomers) * 100, 1) : 0.0;
$donutStyle = $totalCustomers > 0
    ? 'background:conic-gradient(#4c6250 0 '.$loyalPercent.'%,#b07a47 '.$loyalPercent.'% '.$regularEnd.'%,#d8c7a8 '.$regularEnd.'% 100%)'
    : 'background:#e9e3da';
$segmentMeta = [
    'LOYAL' => ['label'=>'Loyal','class'=>'loyal'],
    'REGULER' => ['label'=>'Reguler','class'=>'regular'],
    'BARU' => ['label'=>'Belum transaksi','class'=>'new'],
];
$activityMeta = [
    'AKTIF' => ['label'=>'Aktif','class'=>'active','note'=>'Transaksi terakhir ≤ 30 hari'],
    'PERLU_PERHATIAN' => ['label'=>'Perlu perhatian','class'=>'attention','note'=>'Transaksi terakhir 31–90 hari'],
    'TIDAK_AKTIF' => ['label'=>'Tidak aktif','class'=>'inactive','note'=>'Transaksi terakhir > 90 hari'],
    'BELUM' => ['label'=>'Belum bertransaksi','class'=>'never','note'=>'Belum ada pesanan selesai'],
];
$formatLastOrder = static function (?string $date): array {
    if (!$date) return ['Belum pernah','Belum ada transaksi selesai'];
    try {
        $last = new DateTimeImmutable($date);
        $today = new DateTimeImmutable('today');
        $days = (int)$last->setTime(0,0)->diff($today)->format('%r%a');
        if ($days <= 0) $relative = 'Hari ini';
        elseif ($days === 1) $relative = 'Kemarin';
        else $relative = $days.' hari lalu';
        return [$relative, $last->format('d M Y')];
    } catch (Throwable $e) {
        return [$date,$date];
    }
};
require BASE_PATH.'/view/partials/header.php';
?>
<style>
.crm-page,.crm-page *{font-family:var(--font-sans,"Inter",system-ui,sans-serif)}
.crm-page{display:grid;gap:15px;min-width:0;max-width:100%;color:var(--c-ink,#2f2a26)}
.crm-page h1,.crm-page h2,.crm-page h3,.crm-page strong,.crm-page button,.crm-page input,.crm-page select{font-family:var(--font-sans,"Inter",system-ui,sans-serif)}
.crm-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap}
.crm-heading .page-title{margin:3px 0 4px;font-size:clamp(1.45rem,2.2vw,1.9rem);font-weight:800;letter-spacing:-.035em}
.crm-heading .page-subtitle{margin:0;max-width:680px;color:var(--c-muted,#756d66);font-size:.84rem;line-height:1.5}
.crm-heading-note{display:inline-flex;align-items:center;gap:7px;padding:7px 10px;border:1px solid var(--c-line,#e5ddd3);border-radius:999px;background:#fff;color:#756d66;font-size:.72rem;font-weight:650;white-space:nowrap}
.crm-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
.crm-kpi{min-width:0;padding:14px 15px;background:#fff;border:1px solid var(--c-line,#e5ddd3);border-radius:14px;box-shadow:0 3px 12px rgba(55,38,25,.035)}
.crm-kpi-head{display:flex;align-items:center;gap:8px;color:var(--c-muted,#756d66);font-size:.76rem;font-weight:650;line-height:1.3}
.crm-kpi-icon{width:30px;height:30px;display:inline-flex;align-items:center;justify-content:center;flex:none;border-radius:9px;background:#f3efe8;color:var(--c-accent,#8a4f32)}
.crm-kpi-value{display:block;margin-top:9px;font-size:clamp(1.2rem,2vw,1.65rem);font-weight:800;line-height:1.15;letter-spacing:-.035em;overflow-wrap:anywhere}
.crm-kpi-note{display:block;margin-top:4px;color:var(--c-muted,#756d66);font-size:.7rem;line-height:1.35}
.crm-insights{display:grid;grid-template-columns:1.05fr 1fr 1fr;gap:11px;align-items:stretch}
.crm-card{min-width:0;background:#fff;border:1px solid var(--c-line,#e5ddd3);border-radius:14px;box-shadow:0 3px 12px rgba(55,38,25,.035);overflow:hidden}
.crm-card-head{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;padding:13px 15px 10px;border-bottom:1px solid #eee8df}
.crm-card-head h2{margin:0;font-size:.94rem;font-weight:780;letter-spacing:-.015em}
.crm-card-head p{margin:3px 0 0;color:var(--c-muted,#756d66);font-size:.7rem;line-height:1.4}
.crm-segment-content{display:flex;align-items:center;gap:15px;padding:15px;min-height:174px}
.crm-donut{position:relative;width:132px;height:132px;flex:none;border-radius:50%;display:grid;place-items:center}
.crm-donut:after{content:"";position:absolute;inset:17px;border-radius:50%;background:#fff}
.crm-donut-center{position:relative;z-index:1;text-align:center;display:grid;gap:1px}
.crm-donut-center strong{font-size:1.35rem;line-height:1.1;font-weight:800;letter-spacing:-.04em}
.crm-donut-center span{font-size:.64rem;color:var(--c-muted,#756d66)}
.crm-legend{display:grid;gap:9px;min-width:0;flex:1}
.crm-legend-item{display:grid;grid-template-columns:9px minmax(0,1fr) auto;gap:7px;align-items:center;font-size:.73rem}
.crm-legend-dot{width:9px;height:9px;border-radius:50%}
.crm-legend-dot.loyal{background:#4c6250}.crm-legend-dot.regular{background:#b07a47}.crm-legend-dot.new{background:#d8c7a8}
.crm-legend-label{min-width:0;color:#51483f;line-height:1.25}
.crm-legend-value{font-weight:750;white-space:nowrap}
.crm-legend-value small{display:block;color:var(--c-muted,#756d66);font-size:.64rem;font-weight:500;text-align:right}
.crm-activity-list{display:grid;gap:11px;padding:14px 15px}
.crm-activity-row{display:grid;gap:5px}
.crm-activity-top{display:flex;justify-content:space-between;gap:8px;align-items:center;font-size:.72rem}
.crm-activity-name{display:flex;align-items:center;gap:7px;font-weight:650;min-width:0}
.crm-activity-count{font-weight:750;white-space:nowrap}
.crm-activity-track{height:7px;border-radius:99px;background:#f0ece6;overflow:hidden}
.crm-activity-fill{height:100%;border-radius:99px;min-width:0}
.crm-activity-fill.active{background:#4c8b68}.crm-activity-fill.attention{background:#d29a43}.crm-activity-fill.inactive{background:#b56b5d}.crm-activity-fill.never{background:#b8b0a5}
.crm-activity-foot{padding:0 15px 13px;color:var(--c-muted,#756d66);font-size:.66rem;line-height:1.4}
.crm-top-list{display:grid;padding:5px 14px 10px}
.crm-top-item{display:grid;grid-template-columns:25px minmax(0,1fr) auto;gap:8px;align-items:center;padding:9px 0;border-bottom:1px solid #f0ece6}
.crm-top-item:last-child{border-bottom:0}
.crm-top-rank{width:24px;height:24px;border-radius:8px;background:#f3efe8;display:grid;place-items:center;font-size:.68rem;font-weight:800;color:#76543e}
.crm-top-name{min-width:0;display:grid;gap:2px}
.crm-top-name strong{font-size:.73rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.crm-top-name small{font-size:.64rem;color:var(--c-muted,#756d66)}
.crm-top-amount{text-align:right;font-size:.72rem;font-weight:750;white-space:nowrap}
.crm-empty-small{padding:18px 14px;color:var(--c-muted,#756d66);font-size:.75rem;text-align:center}
.crm-customer-panel{min-width:0}
.crm-list-head{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:14px 15px;border-bottom:1px solid #eee8df}
.crm-list-head h2{margin:0;font-size:.98rem;font-weight:780}
.crm-list-head p{margin:3px 0 0;color:var(--c-muted,#756d66);font-size:.7rem}
.crm-list-summary{color:var(--c-muted,#756d66);font-size:.7rem;white-space:nowrap}
.crm-filter-form{display:grid;grid-template-columns:minmax(190px,1.5fr) repeat(3,minmax(135px,.8fr)) auto;gap:8px;align-items:end;padding:12px 15px;border-bottom:1px solid #eee8df;background:#fdfcf9}
.crm-filter-field{display:grid;gap:4px;min-width:0}
.crm-filter-field label{font-size:.66rem;font-weight:700;color:#756d66}
.crm-filter-field input,.crm-filter-field select{width:100%;min-width:0;height:37px;padding:7px 9px;border:1px solid #ded6cc;border-radius:8px;background:#fff;color:#2f2a26;font:inherit;font-size:.73rem;outline:none}
.crm-filter-field input:focus,.crm-filter-field select:focus{border-color:#8a4f32;box-shadow:0 0 0 3px rgba(138,79,50,.1)}
.crm-filter-actions{display:flex;gap:6px}
.crm-filter-actions .btn{min-height:37px;padding:7px 10px;font-size:.72rem;white-space:nowrap}
.crm-table-wrap{width:100%;overflow-x:auto}
.crm-table{width:100%;min-width:930px;border-collapse:collapse}
.crm-table th{padding:9px 11px;background:#f8f6f2;color:#756d66;text-align:left;font-size:.64rem;font-weight:750;letter-spacing:.035em;text-transform:uppercase;white-space:nowrap;border-bottom:1px solid #e9e2d9}
.crm-table td{padding:10px 11px;border-bottom:1px solid #f0ece6;font-size:.73rem;vertical-align:middle;line-height:1.35}
.crm-table tbody tr:last-child td{border-bottom:0}
.crm-customer-name{display:grid;gap:3px;min-width:150px}
.crm-customer-name strong{font-size:.75rem;font-weight:750;color:#342d27}
.crm-customer-name small{font-size:.66rem;color:#81776e;overflow-wrap:anywhere}
.crm-badge{display:inline-flex;align-items:center;justify-content:center;padding:4px 7px;border-radius:999px;font-size:.62rem;font-weight:750;white-space:nowrap;line-height:1.2}
.crm-badge.loyal{background:#e9f0ea;color:#4c6250}.crm-badge.regular{background:#f7eee4;color:#98663d}.crm-badge.new{background:#f2eee8;color:#756d66}
.crm-badge.active{background:#e9f0ea;color:#4c6250}.crm-badge.attention{background:#faf3e2;color:#94680e}.crm-badge.inactive{background:#f9e9e6;color:#a33a2e}.crm-badge.never{background:#f2eee8;color:#756d66}
.crm-badge.account-blocked{background:#f9e9e6;color:#a33a2e}
.crm-number{font-weight:750;white-space:nowrap}
.crm-money{font-weight:750;white-space:nowrap}
.crm-last-order{display:grid;gap:2px;white-space:nowrap}
.crm-last-order strong{font-size:.7rem;font-weight:700}.crm-last-order small{font-size:.64rem;color:#81776e}
.crm-points{font-weight:750;color:#8a653d;white-space:nowrap}
.crm-chat-count{color:#756d66;white-space:nowrap}
.crm-pagination{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:10px 15px;border-top:1px solid #eee8df}
.crm-pagination-info{font-size:.69rem;color:#756d66}
.crm-pagination-controls{display:flex;align-items:center;gap:6px}
.crm-pagination-controls a,.crm-pagination-controls span{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:30px;padding:0 8px;border:1px solid #e5ddd3;border-radius:8px;color:#51483f;text-decoration:none;font-size:.7rem;font-weight:650}
.crm-pagination-controls .current{background:#8a4f32;border-color:#8a4f32;color:#fff}
.crm-pagination-controls .disabled{opacity:.4;pointer-events:none}
.crm-mobile-list{display:none}
.crm-no-results{padding:26px 15px;text-align:center;color:#756d66;font-size:.78rem}
.crm-note{display:flex;align-items:flex-start;gap:7px;padding:10px 12px;border:1px solid #e8dfd4;border-radius:10px;background:#faf8f4;color:#756d66;font-size:.7rem;line-height:1.45}
.crm-note .ico{margin-top:1px;color:#8a4f32}
@media(max-width:1180px){.crm-insights{grid-template-columns:repeat(2,minmax(0,1fr))}.crm-top-card{grid-column:1/-1}.crm-top-list{grid-template-columns:repeat(2,minmax(0,1fr));column-gap:18px}}
@media(max-width:900px){.crm-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.crm-filter-form{grid-template-columns:repeat(2,minmax(0,1fr))}.crm-filter-field.search-field{grid-column:1/-1}.crm-filter-actions{grid-column:1/-1}.crm-filter-actions .btn{flex:1}}
@media(max-width:640px){.crm-page{gap:11px}.crm-heading{gap:8px}.crm-heading-note{font-size:.65rem}.crm-kpis{gap:7px}.crm-kpi{padding:11px;border-radius:12px}.crm-kpi-head{font-size:.68rem;gap:6px}.crm-kpi-icon{width:26px;height:26px}.crm-kpi-value{font-size:1.18rem;margin-top:7px}.crm-kpi-note{font-size:.63rem}.crm-insights{grid-template-columns:1fr;gap:9px}.crm-top-card{grid-column:auto}.crm-segment-content{min-height:0;padding:13px;gap:13px}.crm-donut{width:112px;height:112px}.crm-donut:after{inset:15px}.crm-donut-center strong{font-size:1.2rem}.crm-top-list{grid-template-columns:1fr;padding:4px 13px 8px}.crm-list-head{padding:12px}.crm-list-head h2{font-size:.9rem}.crm-list-summary{font-size:.64rem}.crm-filter-form{grid-template-columns:1fr 1fr;padding:10px;gap:7px}.crm-filter-field.search-field{grid-column:1/-1}.crm-filter-field label{font-size:.63rem}.crm-filter-field input,.crm-filter-field select{height:36px;font-size:.7rem}.crm-filter-actions{grid-column:1/-1}.crm-table-wrap{display:none}.crm-mobile-list{display:grid;gap:8px;padding:9px}.crm-mobile-customer{padding:11px;border:1px solid #eee8df;border-radius:11px;background:#fff;display:grid;gap:9px}.crm-mobile-customer-head{display:flex;justify-content:space-between;gap:8px;align-items:flex-start}.crm-mobile-customer-name{min-width:0;display:grid;gap:3px}.crm-mobile-customer-name strong{font-size:.76rem;overflow-wrap:anywhere}.crm-mobile-customer-name small{font-size:.64rem;color:#81776e;overflow-wrap:anywhere}.crm-mobile-badges{display:flex;gap:5px;flex-wrap:wrap;justify-content:flex-end}.crm-mobile-metrics{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;padding:8px 0;border-top:1px solid #f0ece6;border-bottom:1px solid #f0ece6}.crm-mobile-metric{display:grid;gap:3px;min-width:0}.crm-mobile-metric span{font-size:.61rem;color:#81776e}.crm-mobile-metric strong{font-size:.72rem;overflow-wrap:anywhere}.crm-mobile-footer{display:flex;justify-content:space-between;gap:8px;align-items:center;font-size:.64rem;color:#756d66}.crm-pagination{padding:10px 12px}.crm-pagination-info{font-size:.64rem}}
</style>

<div class="admin-content crm-page">
  <header class="crm-heading">
    <div>
      <span class="eyebrow">HUBUNGAN & LOYALITAS PELANGGAN</span>
      <h1 class="page-title">CRM Pelanggan</h1>
      <p class="page-subtitle">Kenali pelanggan yang paling sering berbelanja, pantau aktivitas terakhir, dan lihat kontribusi belanja mereka untuk Warung Maem Jadoel.</p>
    </div>
    <span class="crm-heading-note"><?=icon('users')?> Data pelanggan & transaksi terverifikasi</span>
  </header>

  <section class="crm-kpis" aria-label="Ringkasan CRM">
    <article class="crm-kpi">
      <div class="crm-kpi-head"><span class="crm-kpi-icon"><?=icon('users')?></span> Total pelanggan</div>
      <strong class="crm-kpi-value"><?=number_format($totalCustomers,0,',','.')?></strong>
      <small class="crm-kpi-note">Seluruh akun pelanggan terdaftar</small>
    </article>
    <article class="crm-kpi">
      <div class="crm-kpi-head"><span class="crm-kpi-icon"><?=icon('star')?></span> Pelanggan loyal</div>
      <strong class="crm-kpi-value"><?=number_format($loyalCount,0,',','.')?></strong>
      <small class="crm-kpi-note">Lebih dari 5 pesanan selesai</small>
    </article>
    <article class="crm-kpi">
      <div class="crm-kpi-head"><span class="crm-kpi-icon"><?=icon('clock')?></span> Aktif 30 hari</div>
      <strong class="crm-kpi-value"><?=number_format($activeCount,0,',','.')?></strong>
      <small class="crm-kpi-note">Pernah menyelesaikan pesanan dalam 30 hari</small>
    </article>
    <article class="crm-kpi">
      <div class="crm-kpi-head"><span class="crm-kpi-icon"><?=icon('wallet')?></span> Total belanja</div>
      <strong class="crm-kpi-value"><?=$money($summary['total_omzet']??0)?></strong>
      <small class="crm-kpi-note"><?=number_format((int)($summary['total_pesanan']??0),0,',','.')?> pesanan selesai & terverifikasi</small>
    </article>
  </section>

  <section class="crm-insights" aria-label="Analisis pelanggan">
    <article class="crm-card">
      <div class="crm-card-head"><div><h2>Segmentasi pelanggan</h2><p>Berdasarkan jumlah pesanan selesai</p></div></div>
      <div class="crm-segment-content">
        <div class="crm-donut" style="<?=$donutStyle?>" role="img" aria-label="Segmentasi: <?=$loyalCount?> loyal, <?=$regularCount?> reguler, <?=$newCount?> belum bertransaksi">
          <div class="crm-donut-center"><strong><?=number_format($totalCustomers,0,',','.')?></strong><span>Pelanggan</span></div>
        </div>
        <div class="crm-legend">
          <div class="crm-legend-item"><span class="crm-legend-dot loyal"></span><span class="crm-legend-label">Loyal <small>(6+ pesanan)</small></span><span class="crm-legend-value"><?=number_format($loyalCount,0,',','.')?><small><?=$loyalPercent?>%</small></span></div>
          <div class="crm-legend-item"><span class="crm-legend-dot regular"></span><span class="crm-legend-label">Reguler <small>(1–5 pesanan)</small></span><span class="crm-legend-value"><?=number_format($regularCount,0,',','.')?><small><?=$regularPercent?>%</small></span></div>
          <div class="crm-legend-item"><span class="crm-legend-dot new"></span><span class="crm-legend-label">Belum transaksi</span><span class="crm-legend-value"><?=number_format($newCount,0,',','.')?><small><?=$newPercent?>%</small></span></div>
        </div>
      </div>
    </article>

    <article class="crm-card">
      <div class="crm-card-head"><div><h2>Aktivitas pelanggan</h2><p>Dihitung dari transaksi selesai terakhir</p></div></div>
      <div class="crm-activity-list">
        <?php foreach ([['key'=>'AKTIF','count'=>$activeCount],['key'=>'PERLU_PERHATIAN','count'=>$attentionCount],['key'=>'TIDAK_AKTIF','count'=>$inactiveCount],['key'=>'BELUM','count'=>$newCount]] as $activityRow): $meta=$activityMeta[$activityRow['key']]; $pct=$activityPercent((int)$activityRow['count']); ?>
          <div class="crm-activity-row">
            <div class="crm-activity-top"><span class="crm-activity-name"><span class="crm-badge <?=$meta['class']?>"><?=$meta['label']?></span></span><span class="crm-activity-count"><?=number_format((int)$activityRow['count'],0,',','.')?> · <?=$pct?>%</span></div>
            <div class="crm-activity-track"><div class="crm-activity-fill <?=$meta['class']?>" style="width:<?=$pct?>%"></div></div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="crm-activity-foot">Aktif ≤30 hari · Perlu perhatian 31–90 hari · Tidak aktif lebih dari 90 hari.</div>
    </article>

    <article class="crm-card crm-top-card">
      <div class="crm-card-head"><div><h2>Pelanggan dengan belanja tertinggi</h2><p>Diurutkan dari total transaksi terverifikasi</p></div></div>
      <?php if (!$topCustomers): ?><div class="crm-empty-small">Belum ada transaksi selesai dan terverifikasi.</div>
      <?php else: ?><div class="crm-top-list">
        <?php foreach ($topCustomers as $index=>$top): ?><div class="crm-top-item">
          <span class="crm-top-rank"><?=$index+1?></span>
          <span class="crm-top-name"><strong><?=e($top['nama'])?></strong><small><?=(int)$top['pesanan']?> pesanan selesai · <?=$segmentMeta[$top['segmen']]['label']??'Pelanggan'?></small></span>
          <span class="crm-top-amount"><?=$money($top['omzet'])?></span>
        </div><?php endforeach; ?>
      </div><?php endif; ?>
    </article>
  </section>

  <section class="crm-card crm-customer-panel">
    <div class="crm-list-head">
      <div><h2>Daftar pelanggan</h2><p>Saldo poin menampilkan poin yang belum ditukar menjadi tiket bonus.</p></div>
      <span class="crm-list-summary"><?=number_format($totalRows,0,',','.')?> pelanggan ditemukan</span>
    </div>
    <form class="crm-filter-form" method="get" action="<?=APP_URL?>/index.php">
      <input type="hidden" name="r" value="admin/crm">
      <div class="crm-filter-field search-field"><label for="crmSearch">Cari pelanggan</label><input id="crmSearch" type="search" name="q" value="<?=e($filters['q'])?>" placeholder="Nama, email, atau nomor HP"></div>
      <div class="crm-filter-field"><label for="crmSegment">Segmen</label><select id="crmSegment" name="segment"><option value="">Semua segmen</option><option value="LOYAL" <?=$filters['segment']==='LOYAL'?'selected':''?>>Loyal</option><option value="REGULER" <?=$filters['segment']==='REGULER'?'selected':''?>>Reguler</option><option value="BARU" <?=$filters['segment']==='BARU'?'selected':''?>>Belum transaksi</option></select></div>
      <div class="crm-filter-field"><label for="crmActivity">Aktivitas</label><select id="crmActivity" name="activity"><option value="">Semua aktivitas</option><option value="AKTIF" <?=$filters['activity']==='AKTIF'?'selected':''?>>Aktif</option><option value="PERLU_PERHATIAN" <?=$filters['activity']==='PERLU_PERHATIAN'?'selected':''?>>Perlu perhatian</option><option value="TIDAK_AKTIF" <?=$filters['activity']==='TIDAK_AKTIF'?'selected':''?>>Tidak aktif</option><option value="BELUM" <?=$filters['activity']==='BELUM'?'selected':''?>>Belum transaksi</option></select></div>
      <div class="crm-filter-field"><label for="crmSort">Urutkan</label><select id="crmSort" name="sort"><option value="omzet" <?=$filters['sort']==='omzet'?'selected':''?>>Belanja tertinggi</option><option value="pesanan" <?=$filters['sort']==='pesanan'?'selected':''?>>Pesanan terbanyak</option><option value="terakhir" <?=$filters['sort']==='terakhir'?'selected':''?>>Terakhir pesan</option><option value="nama" <?=$filters['sort']==='nama'?'selected':''?>>Nama A–Z</option></select></div>
      <div class="crm-filter-actions"><button type="submit" class="btn btn-primary"><?=icon('filter')?> Terapkan</button><a class="btn btn-secondary-soft" href="<?=APP_URL?>/index.php?r=admin/crm">Reset</a></div>
    </form>

    <?php if (!$rows): ?><div class="crm-no-results">Tidak ada pelanggan yang sesuai dengan pencarian atau filter.</div>
    <?php else: ?>
      <div class="crm-table-wrap">
        <table class="crm-table">
          <thead><tr><th>Pelanggan</th><th>Segmen</th><th>Pesanan</th><th>Total belanja</th><th>Terakhir pesan</th><th>Aktivitas</th><th>Saldo poin</th><th>Chat</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $customer): $segment=$segmentMeta[$customer['segmen']]??$segmentMeta['BARU']; $activity=$activityMeta[$customer['aktivitas']]??$activityMeta['BELUM']; [$relativeDate,$absoluteDate]=$formatLastOrder($customer['terakhir']); ?>
            <tr>
              <td><div class="crm-customer-name"><strong><?=e($customer['nama'])?></strong><small><?=e($customer['email'])?><?=!empty($customer['no_hp'])?' · '.e($customer['no_hp']):''?></small><span class="crm-badge <?=$customer['status']==='AKTIF'?'active':'account-blocked'?>"><?=$customer['status']==='AKTIF'?'Akun aktif':'Diblokir'?></span></div></td>
              <td><span class="crm-badge <?=$segment['class']?>"><?=$segment['label']?></span></td>
              <td class="crm-number"><?=number_format((int)$customer['pesanan'],0,',','.')?></td>
              <td class="crm-money"><?=$money($customer['omzet'])?></td>
              <td><span class="crm-last-order"><strong><?=$relativeDate?></strong><small><?=$absoluteDate?></small></span></td>
              <td><span class="crm-badge <?=$activity['class']?>"><?=$activity['label']?></span></td>
              <td class="crm-points"><?=number_format((int)$customer['poin_reward'],0,',','.')?> poin</td>
              <td class="crm-chat-count"><?=number_format((int)$customer['percakapan'],0,',','.')?> percakapan</td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="crm-mobile-list">
        <?php foreach ($rows as $customer): $segment=$segmentMeta[$customer['segmen']]??$segmentMeta['BARU']; $activity=$activityMeta[$customer['aktivitas']]??$activityMeta['BELUM']; [$relativeDate,$absoluteDate]=$formatLastOrder($customer['terakhir']); ?>
          <article class="crm-mobile-customer">
            <div class="crm-mobile-customer-head"><div class="crm-mobile-customer-name"><strong><?=e($customer['nama'])?></strong><small><?=e($customer['email'])?></small></div><div class="crm-mobile-badges"><span class="crm-badge <?=$segment['class']?>"><?=$segment['label']?></span><span class="crm-badge <?=$activity['class']?>"><?=$activity['label']?></span></div></div>
            <div class="crm-mobile-metrics">
              <div class="crm-mobile-metric"><span>Pesanan selesai</span><strong><?=(int)$customer['pesanan']?></strong></div>
              <div class="crm-mobile-metric"><span>Total belanja</span><strong><?=$money($customer['omzet'])?></strong></div>
              <div class="crm-mobile-metric"><span>Saldo poin</span><strong><?=(int)$customer['poin_reward']?> poin</strong></div>
            </div>
            <div class="crm-mobile-footer"><span>Terakhir: <?=$relativeDate?> (<?=$absoluteDate?>)</span><span><?=(int)$customer['percakapan']?> chat</span></div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="crm-pagination">
      <span class="crm-pagination-info">Menampilkan <?=number_format($rangeStart,0,',','.')?>–<?=number_format($rangeEnd,0,',','.')?> dari <?=number_format($totalRows,0,',','.')?> pelanggan · 10 per halaman</span>
      <div class="crm-pagination-controls">
        <a class="<?=$page<=1?'disabled':''?>" href="<?=e($paginationUrl(max(1,$page-1)))?>" aria-label="Halaman sebelumnya"><?=icon('arrow-left')?></a>
        <span class="current"><?=$page?> / <?=$totalPages?></span>
        <a class="<?=$page>=$totalPages?'disabled':''?>" href="<?=e($paginationUrl(min($totalPages,$page+1)))?>" aria-label="Halaman berikutnya"><?=icon('chevron-right')?></a>
      </div>
    </div>
  </section>

  <div class="crm-note"><?=icon('info-circle')?> <span>Perhitungan loyalitas menggunakan pesanan yang berstatus selesai dan pembayarannya terverifikasi. Loyal berarti 6 pesanan atau lebih; reguler 1–5 pesanan. Aktivitas dihitung dari tanggal pesanan selesai terakhir. Saldo poin adalah poin yang masih tersedia setelah penukaran tiket bonus.</span></div>
</div>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
