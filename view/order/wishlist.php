<?php $title='Wishlist'; require BASE_PATH.'/view/partials/header.php'; ?>
<main class="customer-simple-page"><div class="customer-simple-shell"><h1>Menu favorit</h1><p>Simpan menu yang ingin kamu pesan nanti.</p>
<?php if ($msg=flash('error')): ?><p role="alert"><?=e($msg)?></p><?php endif; ?><?php if ($msg=flash('success')): ?><p role="status"><?=e($msg)?></p><?php endif; ?>
<a class="ec-btn ec-btn-sm ec-btn-light" href="<?=APP_URL?>/index.php?r=order/menu">Kembali ke menu</a> <a href="<?=APP_URL?>/index.php?r=customer/cart">Lihat keranjang</a>
<?php if (!$items): ?><p>Belum ada menu favorit.</p><?php endif; ?>
<div class="phase2-grid"><?php foreach($items as $item): ?><article class="panel-card phase2-card">
<?php if($photoUrl=StoreLocationRules::imageUrl($item['foto']??'')): ?><img class="phase2-photo" loading="lazy" src="<?=e($photoUrl)?>" alt="<?=e($item['nama_produk'])?>"><?php endif; ?>
<h2><?=e($item['nama_produk'])?></h2><p><?=rupiah($item['harga'])?> · Stok <?=(int)$item['stok']?></p>
<?php if((int)$item['status_aktif'] && (int)$item['stok']>0): ?><form method="post" action="<?=APP_URL?>/index.php?r=customer/wishlist-cart"><?=csrf_field()?><input type="hidden" name="menu_id" value="<?=(int)$item['menu_id']?>">
<?php if($item['punya_level_pedas']): ?><label>Level pedas <select name="level_pedas" class="form-select"><?php for($i=0;$i<=5;$i++): ?><option value="<?=$i?>"><?=$i?></option><?php endfor; ?></select></label><?php endif; ?>
<?php if($item['punya_topping']): ?><label>Topping <select name="topping_id" class="form-select"><option value="">Tanpa topping</option><?php foreach($toppings[(int)$item['menu_id']]??[] as $t): ?><option value="<?=(int)$t['id']?>"><?=e($t['nama'])?> (+<?=rupiah($t['harga_tambahan'])?>)</option><?php endforeach; ?></select></label><?php endif; ?>
<button class="btn btn-primary">Pindahkan ke keranjang</button></form><?php else: ?><p>Produk tidak tersedia.</p><?php endif; ?>
<form method="post" action="<?=APP_URL?>/index.php?r=customer/wishlist-remove"><?=csrf_field()?><input type="hidden" name="menu_id" value="<?=(int)$item['menu_id']?>"><button class="btn btn-outline-danger">Hapus favorit</button></form></article><?php endforeach; ?></div></div></main>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
