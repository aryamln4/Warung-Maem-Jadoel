<?php if($isAdminArea ?? false): ?>
    </main>
</div>
<?php elseif($hasPublicFooter ?? false): ?>
<?php require BASE_PATH.'/view/partials/landing-footer.php'; ?>
<?php endif; ?>
<?php if($isCustomerArea ?? false): ?>
<nav class="ec-bottom-nav" aria-label="Navigasi pelanggan">
  <a class="<?= ($route ?? '') === 'order/menu' ? 'active' : '' ?>" href="<?=APP_URL?>/index.php?r=order/menu"><?= icon('menu') ?><span>Menu</span></a>
  <a class="<?= in_array(($route ?? ''), ['order/history', 'order/detail'], true) ? 'active' : '' ?>" href="<?=APP_URL?>/index.php?r=order/history"><?= icon('receipt') ?><span>Pesanan</span></a>
  <a class="<?= in_array(($route ?? ''), ['review/mine', 'review/create'], true) ? 'active' : '' ?>" href="<?=APP_URL?>/index.php?r=review/mine"><?= icon('star') ?><span>Ulasan</span></a>
<<<<<<< HEAD
  <a class="<?= str_starts_with((string)($route ?? ''), 'chat') ? 'active' : '' ?>" href="<?=APP_URL?>/index.php?r=chat"><?= icon('chat') ?><span>Chat</span><span class="ec-badge" data-chat-badge <?=($chatUnread??0)>0?'':'hidden'?>><?= (int)($chatUnread??0) ?></span></a>
=======
  <a class="<?= str_starts_with((string)($route ?? ''), 'chat') ? 'active' : '' ?>" href="<?=APP_URL?>/index.php?r=chat"><?= icon('chat') ?><span>Chat</span><?php if(($chatUnread ?? 0) > 0): ?><span class="ec-badge"><?= (int)$chatUnread ?></span><?php endif; ?></a>
>>>>>>> 01e450680330031312bf446accb83fecf92c944b
  <a class="<?= ($route ?? '') === 'customer/address' ? 'active' : '' ?>" href="<?=APP_URL?>/index.php?r=customer/address"><?= icon('map-pin') ?><span>Lokasi</span></a>
</nav>
<?php endif; ?>
<?php if ($hasPublicFooter ?? false): ?>
<script>
// Modal produk dipindahkan keluar dari grid yang dianimasikan agar backdrop tidak menutup tombol.
(function(){
  var modals=document.querySelectorAll('.landing-product-modal');
  if(!modals.length)return;
  var host=document.createElement('div');host.className='landing-v10 wmj-product-modal-host';
  document.body.appendChild(host);
  modals.forEach(function(modal){host.appendChild(modal);});
})();
</script>
<?php endif; ?>
<script src="<?=APP_URL?>/assets/js/app.js?v=<?= asset_version('assets/js/app.js') ?>"></script>
<script>document.addEventListener('click',function(e){var minus=e.target.closest('[data-qty-minus]'),plus=e.target.closest('[data-qty-plus]');if(!minus&&!plus)return;var wrap=(minus||plus).closest('.landing-qty-control');if(!wrap)return;var input=wrap.querySelector('input[type="number"]');if(!input)return;var min=parseInt(input.min||'1',10),max=parseInt(input.max||'999',10),value=parseInt(input.value||'1',10);value=minus?value-1:value+1;input.value=Math.min(max,Math.max(min,value));});</script>
<?php if (empty($_SESSION['admin_id']) && empty($_SESSION['customer_id'])): ?>
<script>
/* Tombol "Tambah ke keranjang" di modal produk landing:
   modal produk ditutup, lalu modal login dibuka setelah animasi selesai. */
document.addEventListener('click',function(e){
  var b=e.target.closest('[data-landing-login-after]');
  if(!b||b.disabled)return;
  var productModal=b.closest('.modal');
  document.querySelectorAll('input[name="menu_return"]').forEach(function(input){input.value=b.getAttribute('data-menu-return')||'0';});
  var login=document.getElementById('loginModal');
  if(!login||!window.WMJ)return;
  if(productModal){
    productModal.addEventListener('wmj:hidden',function(){
      WMJ.modal.open(login);
    },{once:true});
    WMJ.modal.close(productModal);
  }else{
    WMJ.modal.open(login);
  }
});
</script>
<?php endif; ?>
<script>document.addEventListener('click',function(e){var b=e.target.closest('.auth-password-toggle');if(!b)return;var input=document.getElementById(b.getAttribute('data-target'));if(!input)return;var visible=input.type==='text';input.type=visible?'password':'text';b.classList.toggle('is-visible',!visible);b.setAttribute('aria-label',visible?'Tampilkan kata sandi':'Sembunyikan kata sandi');});</script>
<?php if (in_array(($route ?? ''), ['landing','public/menu'], true) && ($_GET['login'] ?? '') === '1'): ?>
<script>document.addEventListener('DOMContentLoaded',function(){var modal=document.getElementById('loginModal');if(modal&&window.WMJ){WMJ.modal.open(modal);}});</script>
<?php endif;
?>
<?php if (in_array(($route ?? ''), ['landing','public/menu'], true) && ($_GET['forgot'] ?? '') === '1'): ?>
<script>document.addEventListener('DOMContentLoaded',function(){var modal=document.getElementById('forgotModal');if(modal&&window.WMJ){WMJ.modal.open(modal);var input=document.getElementById('modalForgotEmail');if(input){input.focus();}}});</script>
<?php endif;
?>
<?php if (in_array(($route ?? ''), ['landing','public/menu'], true) && ($_GET['register'] ?? '') === '1'): ?>
<script>document.addEventListener('DOMContentLoaded',function(){var modal=document.getElementById('registerModal');if(modal&&window.WMJ){WMJ.modal.open(modal);var input=document.getElementById('modalRegUsername');if(input){input.focus();}}});</script>
<?php endif;
?>
<style>
/* Navigasi pelanggan mobile hanya muncul satu kali: pada bottom navigation.
   Hilangkan drawer header yang mengulang Menu, Pesanan, Chat, dan Lokasi. */
@media (max-width: 980px) {
  .customer-layout-body .ec-header .ec-nav,
  .customer-layout-body .ec-header .ec-menu-toggle,
  .customer-layout-body .ec-header .customer-mobile-nav {
    display: none !important;
  }
  .customer-layout-body .ec-header .ec-logout {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    min-height: 36px;
    padding: 7px 11px;
    border: 1px solid var(--c-line);
    border-radius: 10px;
    background: #fff;
    color: var(--c-ink);
    font-size: .74rem;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
  }
  .customer-layout-body .ec-header .ec-logout:hover {
    border-color: var(--c-danger);
    color: var(--c-danger);
  }
}
</style>
</body></html>
