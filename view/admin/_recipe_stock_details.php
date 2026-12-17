<?php
// Ringkasan diagnostik resep ditampilkan ringkas; detail dibuka hanya saat dibutuhkan.
$qtyFmt=static fn($v)=>rtrim(rtrim(number_format((float)$v,3,'.',''),'0'),'.');
$renderIngredient=static function(array $b) use($qtyFmt): void { ?>
  <div class="wmj-ingredient-row">
    <div class="wmj-ingredient-copy">
      <div class="wmj-ingredient-title">
        <strong><?=e($b['nama_bahan'])?></strong>
        <span class="badge <?=$b['warning']?($b['portions']===0?'text-bg-danger':'text-bg-warning'):'text-bg-success'?>"><?=e($b['status'])?></span>
        <?php if($b['bottleneck']): ?><span class="wmj-stock-tag">Pembatas porsi</span><?php endif; ?>
      </div>
      <small class="d-block">Layak <?=$qtyFmt($b['usable'])?> <?=e($b['satuan'])?> · Minimum <?=$b['minimum']===null?'belum diatur':$qtyFmt($b['minimum']).' '.e($b['satuan'])?></small>
      <small class="d-block">Per porsi <?=$qtyFmt($b['per'])?> <?=e($b['satuan'])?> · mampu <?=$b['portions']?> porsi</small>
      <?php if($b['deficit']>0 && !$b['problem']): ?><small class="d-block text-danger">Kurang <?=$qtyFmt($b['deficit'])?> <?=e($b['satuan'])?> untuk mencapai acuan produk.</small><?php endif; ?>
      <?php if($b['expired']>0): ?><small class="d-block text-danger">EXP <?=$qtyFmt($b['expired'])?> <?=e($b['satuan'])?> (tidak dihitung)</small><?php endif; ?>
    </div>
    <?php if(empty($b['archived_at'])): ?><div class="wmj-ingredient-actions">
      <button type="button" class="btn btn-sm btn-secondary-soft" data-bahan-buy="<?=(int)$b['bahan_baku_id']?>">Atur Stok</button>
      <button type="button" class="btn btn-sm btn-outline-secondary" data-bahan-minimum="<?=(int)$b['bahan_baku_id']?>">Minimum</button>
    </div><?php endif; ?>
  </div>
<?php };
if(!$profile): ?>
  <span class="badge text-bg-danger">Resep belum tersedia</span><small class="d-block">Lengkapi resep agar produk dapat dipesan.</small>
<?php else:
  $ingredients=$profile['ingredients']??[];
  $warnings=array_filter($ingredients,static fn($b)=>!empty($b['warning'])||!empty($b['bottleneck']));
  $warningCount=count($warnings);
  $totalCount=count($ingredients);
  $summary=$warningCount>0 ? $warningCount.' bahan perlu perhatian' : 'Semua bahan dalam kondisi aman';
  ?>
  <details class="wmj-stock-details wmj-stock-details-panel">
    <summary>
      <span class="wmj-stock-details-label">Detail bahan <span class="wmj-stock-count"><?=$totalCount?></span></span>
      <span class="wmj-stock-details-summary <?=$warningCount?'has-warning':'is-safe'?>"><?=e($summary)?></span>
    </summary>
    <div class="wmj-stock-details-body">
      <?php if(!$ingredients): ?><small class="text-muted-custom">Belum ada bahan pada resep ini.</small><?php endif; ?>
      <?php foreach($ingredients as $b) $renderIngredient($b); ?>
    </div>
  </details>
<?php endif; ?>
