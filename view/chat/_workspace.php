<?php
$title='Chat Pesanan';
$activeId=(int)($thread['id']??0);
$inboxHref=APP_URL.'/index.php?r='.($admin?'admin/chat':'chat');
require BASE_PATH.'/view/partials/header.php';
?>
<div class="<?=$admin?'admin-content':'ec-page'?> wmj-chat-page">
  <div class="wmj-chat-workspace <?=$activeId?'has-conversation':''?>" data-chat-workspace data-chat-layout="split-v3" data-active-id="<?=$activeId?>" data-inbox-href="<?=e($inboxHref)?>">
    <aside class="ec-chat-inbox wmj-chat-inbox" aria-label="Daftar percakapan">
      <div class="ec-chat-inbox-head wmj-chat-inbox-head">
        <div><h2>Inbox pesanan</h2><small data-chat-count><?=count($threads)?> percakapan</small></div>
        <a class="ec-btn ec-btn-sm ec-btn-light" href="<?=APP_URL?>/index.php?r=<?=$admin?'admin/orders':'order/history'?>"><?=icon('receipt')?> Pesanan</a>
      </div>
      <div class="ec-chat-search"><?=icon('search')?> <input type="search" data-chat-search-input placeholder="Cari nomor pesanan atau pesan…" autocomplete="off" aria-label="Cari percakapan"></div>
      <div class="ec-chat-list wmj-chat-list" data-chat-inbox>
        <?php require BASE_PATH.'/view/chat/_inbox_items.php'; ?>
      </div>
      <div class="ec-chat-sync" data-chat-inbox-status role="status" aria-live="polite"></div>
    </aside>
    <div class="wmj-chat-conversation-host" data-chat-host aria-live="polite">
      <?php if($activeId): ?>
        <?php require BASE_PATH.($admin?'/view/chat/_conversation_admin.php':'/view/chat/_conversation_customer.php'); ?>
      <?php else: ?>
        <div class="wmj-chat-empty-state" data-chat-empty-state>
          <span class="wmj-chat-empty-icon"><?=icon('chat')?></span>
          <strong>Pilih percakapan</strong>
          <p>Pilih salah satu riwayat chat untuk melihat pesan dan membalasnya di sini.</p>
        </div>
      <?php endif; ?>
    </div>
    <template data-chat-empty-template>
      <div class="wmj-chat-empty-state" data-chat-empty-state>
        <span class="wmj-chat-empty-icon"><?=icon('chat')?></span>
        <strong>Pilih percakapan</strong>
        <p>Pilih salah satu riwayat chat untuk melihat pesan dan membalasnya di sini.</p>
      </div>
    </template>
  </div>
</div>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
