from pathlib import Path
root=Path(__file__).resolve().parents[1]
import subprocess, urllib.parse, mimetypes
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
 b=p.chromium.launch(executable_path='/usr/bin/chromium',headless=True,args=['--no-sandbox']);pg=b.new_page(viewport={'width':1280,'height':900});pg.set_default_timeout(3000);errors=[];pg.on('pageerror',lambda e:errors.append(str(e)))
 def render(url):
  global pg
  width=pg.viewport_size;pg.close();pg=b.new_page(viewport=width);pg.set_default_timeout(3000);pg.on("pageerror",lambda e:errors.append(str(e)))
  import re
  query=urllib.parse.urlparse(url).query
  html=subprocess.check_output(['php','-r',f"parse_str('{query}',$_GET);require '{root}/tests/admin_fixture.php';"]).decode()
  assets=root/'public'
  html=re.sub(r'<link rel="stylesheet" href="https://wmj.test/([^?]+)\?[^"]+">',lambda m:'<style>'+ (assets/m[1]).read_text()+'</style>',html)
  html=re.sub(r'<script src="https://wmj.test/([^?]+)\?[^"]+"></script>',lambda m:'<script>'+ (assets/m[1]).read_text()+'</script>',html)
  html=re.sub(r'<link[^>]+>', '',html)
  html=html.replace('<head>','<head><script>history.replaceState=function(a,b,u){window.lastReplacedURL=String(u)};</script>')
  pg.set_content(html,wait_until='domcontentloaded')
 render('https://wmj.test/index.php?r=admin/menu&edit=1#produk');pg.locator('#productModal-edit.show').wait_for();assert pg.locator('#productModal-edit [name=nama_produk]').input_value()=='Mie Test';pg.locator('#productModal-edit [name=nama_produk]').fill('CHANGED');pg.locator('#productModal-edit [data-modal-close]').first.click();assert 'edit=' not in pg.evaluate('window.lastReplacedURL');pg.locator('[data-modal-open="#productModal"]').click();assert pg.locator('#productModal [name=nama_produk]').input_value()=='';assert pg.locator('#productModal [name=id]').count()==0;pg.keyboard.press('Escape');assert not pg.locator('#productModal').is_visible();print('PASS edit -> close -> add (no ID, blank), Escape')
 pg.locator('[data-modal-open="#productModal"]').click();pg.wait_for_timeout(300);print(pg.evaluate('document.elementFromPoint(5,5).outerHTML.slice(0,200)'));pg.mouse.click(5,5);assert not pg.locator('#productModal').is_visible();print('PASS outside click')
 pg.locator('[data-admin-panel-link=stok]').click();pg.locator('[data-adjust-product]').click();f=pg.locator('#productStockAdjust');assert f.locator('[name=stock_id]').input_value()=='1';f.locator('[name=mode]').select_option('KELUAR');f.locator('[name=amount]').fill('21');assert not f.locator('[name=amount]').evaluate('(x)=>x.checkValidity()');f.locator('[name=amount]').fill('5');assert '15' in pg.locator('#stockProductPreview').inner_text();pg.keyboard.press('Escape');print('PASS product adjustment, negative protection, sidebar')
 pg.locator('[data-admin-panel-link=bahan]').click();pg.locator('[data-modal-open="#crudModal-bahanCreate"]').click();assert f.count()==1;assert pg.locator('#bahanCreate [name=satuan] option').all_text_contents()[1:]==['gram','kg','ml','liter','butir','pcs'];assert not pg.locator('#bahanCreate [name=tanggal_kadaluarsa]').get_attribute('required');pg.keyboard.press('Escape');pg.locator('[data-bahan-buy="1"]').click();assert pg.locator('#purchaseBahan').input_value()=='1';pg.locator('#purchaseMode').select_option('subtract');assert not pg.locator('#purchasePrice').is_visible();assert not pg.locator('#purchaseExpiryWrap input').is_visible();pg.keyboard.press('Escape');pg.locator('[data-bahan-buy="2"]').click();assert pg.locator('#purchaseMode').input_value()=='purchase';assert pg.locator('#purchaseExpiryWrap input').is_visible();pg.keyboard.press('Escape');print('PASS materials, six units, correction, lot expiry input')
 render('https://wmj.test/index.php?r=admin/menu&edit_voucher=1#voucher');pg.locator('#voucherModal-edit.show').wait_for();pg.keyboard.press('Escape');pg.locator('[data-modal-open="#voucherModal"]').click();assert pg.locator('#voucherModal [name=kode]').input_value()=='';assert pg.locator('#voucherModal [name=id]').count()==0;pg.keyboard.press('Escape');print('PASS voucher create/edit separated')
 pg.set_viewport_size({'width':390,'height':844});render('https://wmj.test/index.php?r=admin/menu&edit=1#produk');pg.locator('#productModal-edit.show').wait_for();pg.locator('#productModal-edit [data-modal-close]').first.click();assert not pg.locator('#productModal-edit').is_visible();print('PASS mobile edit close');assert not errors, errors;print('PASS no uncaught browser JavaScript exceptions');b.close()
