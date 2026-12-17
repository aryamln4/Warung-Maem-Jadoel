<?php
// Shared by initial display and inbox polling; HTML escaped at source.
$activeId=(int)($activeId??0);
?>
<?php if (!$threads): ?>
  <div class="ec-chat-empty"><?=icon('chat')?><div>Belum ada percakapan pesanan.</div><?php if(!$admin): ?><a class="ec-btn ec-btn-dark ec-btn-sm" href="<?=APP_URL?>/index.php?r=order/menu">Mulai pesan</a><?php endif; ?></div>
<?php endif; ?>
<?php foreach ($threads as $t): $name=$admin?($t['pelanggan']??'Pelanggan'):'Pesanan'; $unread=(int)$t['unread']; ?>
  <a class="ec-chat-item <?=((int)$t['id']===$activeId)?'active':''?>" href="<?=APP_URL?>/index.php?r=<?=$admin?'admin/chat-thread':'chat/thread'?>&amp;id=<?=(int)$t['id']?>" data-chat-thread="<?=(int)$t['id']?>" <?=((int)$t['id']===$activeId)?'aria-current="page"':''?> data-chat-search="<?=e(mb_strtolower($name.' '.$t['nomor_pesanan'].' '.($t['last_message']??'')))?>">
    <span class="ec-chat-item-thumb"><?php if($photoUrl=StoreLocationRules::imageUrl($t['foto']??'')): ?><img src="<?=e($photoUrl)?>" alt=""><?php else: ?><?=icon('receipt')?><?php endif; ?></span>
    <span class="ec-chat-item-copy"><strong><?=e($name)?> · #<?=e($t['nomor_pesanan'])?></strong><small><?=e($t['last_message']?:'Belum ada pesan.')?></small></span>
    <span class="ec-chat-item-meta">
      <span class="ec-status-chip st-<?=strtolower(e($t['status_pesanan']))?>"><?=e(order_status_label((string)$t['status_pesanan']))?></span>
      <small><?=e(time_ago(date(DATE_ATOM,(int)($t['last_epoch']?:$t['thread_epoch']))))?></small>
      <?php if($unread>0): ?><span class="ec-chat-unread"><?=$unread?></span><?php endif; ?>
    </span>
  </a>
<?php endforeach; ?>
