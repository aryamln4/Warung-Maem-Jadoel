    <section class="ec-chat-panel" data-chat-conversation aria-label="Percakapan pesanan">
      <div class="ec-chat-top">
        <div class="ec-chat-top-copy">
          <a class="ec-chat-back" data-chat-back href="<?=APP_URL?>/index.php?r=chat" aria-label="Kembali ke inbox">←</a>
          <span class="ec-avatar"><?= icon('store') ?></span>
          <div>
            <strong>Pesanan #<?=e($thread['nomor_pesanan'])?></strong>
            <small>Warung Maem Jadoel</small>
          </div>
        </div>
        <span class="ec-status-chip st-<?=strtolower(e($thread['status_pesanan']))?>"><?=e(order_status_label((string)$thread['status_pesanan']))?></span>
      </div>

      <div class="ec-chat-context">
        <span class="ec-chat-item-thumb">
          <?php if($photoUrl=StoreLocationRules::imageUrl($thread['foto']??'')): ?><img src="<?=e($photoUrl)?>" alt=""><?php else: ?><?= icon('receipt') ?><?php endif;
?>
        </span>
        <div class="ec-chat-context-copy">
          <strong>Konteks percakapan</strong>
          <span><?=e($thread['ringkasan'] ?: 'Pesanan #'.$thread['nomor_pesanan'])?></span>
          <span>#<?=e($thread['nomor_pesanan'])?> · <?=rupiah($thread['total_bayar'])?></span>
        </div>
        <a class="ec-btn ec-btn-sm ec-btn-light" href="<?=APP_URL?>/index.php?r=order/detail&id=<?=(int)$thread['transaksi_id']?>">Detail</a>
      </div>

      <div class="ec-chat-scroll" id="chatScroll" data-thread="<?=(int)$thread['id']?>" data-role="PELANGGAN" data-fetch="<?=e(APP_URL)?>/index.php?r=chat/fetch" data-after="<?= $messages ? (int)end($messages)['id'] : 0 ?>">
        <?php if(!$messages): ?>
          <div class="ec-chat-empty" id="chatEmpty">
            <?= icon('chat') ?>
            <div>Belum ada pesan. Mulai dengan menanyakan status pesanan atau minta tautan pelacakan kurir.</div>
          </div>
        <?php endif;
?>
        <?php foreach($messages as $m): $me=$m['pengirim']==='PELANGGAN';
?>
          <div class="ec-msg <?=$me?'me':''?>" data-message-id="<?=(int)$m['id']?>">
            <div class="ec-msg-bubble"><?=chat_message_html((string)$m['isi'])?></div>
            <small><?=date('d M H:i',
(int)$m['created_epoch'])?><?= $me && !empty($m['dibaca_admin_at']) ? ' · Dibaca' : '' ?></small>
          </div>
        <?php endforeach;
?>
      </div>

      <div class="ec-chat-quick">
        <button type="button" data-quick="Pesanan saya sudah sampai mana?">Pesanan saya sudah sampai mana?</button>
        <button type="button" data-quick="Tolong pisahkan sambal.">Tolong pisahkan sambal.</button>
        <button type="button" data-quick="Minta link pelacakan kurir.">Minta link pelacakan kurir</button>
      </div>

      <div class="ec-chat-sync" id="chatStatus" role="status" aria-live="polite"></div>
      <form class="ec-chat-form" method="post" action="<?=APP_URL?>/index.php?r=chat/send" id="chatForm">
        <?=csrf_field()?>
        <input type="hidden" name="thread_id" value="<?=(int)$thread['id']?>">
        
        <input aria-label="Pesan" type="text" name="isi" id="chatInput" maxlength="2000" placeholder="Ketik pesan untuk #<?=e($thread['nomor_pesanan'])?>…" autocomplete="off" required>
        <button class="ec-chat-send" type="submit" aria-label="Kirim pesan"><?= icon('send') ?></button>
      </form>
      <div class="ec-chat-note">Chat ini langsung ke warung, bukan ke kurir. Balasan tersedia selama jam operasional.</div>
    </section>
