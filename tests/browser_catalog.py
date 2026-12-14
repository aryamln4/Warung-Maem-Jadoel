from pathlib import Path
from playwright.sync_api import sync_playwright
import subprocess,re,json
root=Path(__file__).resolve().parents[1]
html=subprocess.check_output(['php','-r',f'$_SERVER["HTTP_HOST"]="wmj.test"; $_SERVER["SCRIPT_NAME"]="/index.php";require "{root}/tests/catalog_fixture.php";']).decode()
# Render the real PHP view and real CSS/JS, mock only the HTTP API response.
html=re.sub(r'<link rel="stylesheet" href="http://wmj.test/([^?]+)\?[^"]+">',lambda m:'<style>'+ (root/'public'/m[1]).read_text()+'</style>',html)
html=re.sub(r'<script(?: defer)? src="http://wmj.test/([^?]+)\?[^"]+"></script>',lambda m:'<script>'+ (root/'public'/m[1]).read_text()+'</script>',html)
html=re.sub(r'<link[^>]+>','',html)
html=html.replace('<head>',"<head><script>window.fetch=async(url,opts)=>{if(!String(url).includes('r=cart/add')||opts.method!=='POST'||!opts.body.get('_csrf'))throw new Error('Bad request');return {json:async()=>({ok:true,items:[{id:1,menu_id:1,nama_produk:'Mie Test',foto:'',qty:1,unit_price:10000,subtotal:10000,topping_id:null,topping_name:null,level_pedas:0}]})};};</script>")
with sync_playwright() as p:
 b=p.chromium.launch(executable_path='/usr/bin/chromium',headless=True,args=['--no-sandbox'])
 for width in [1280,390]:
  pg=b.new_page(viewport={'width':width,'height':900});pg.set_default_timeout(4000);errors=[];pg.on('pageerror',lambda e:errors.append(str(e)))
  pg.set_content(html,wait_until='domcontentloaded');pg.locator('#menuSearch').fill('Teh'); assert pg.locator('.customer-product-card:visible').count()==1
  pg.locator('#menuSearch').fill('');assert pg.locator('.customer-product-card:visible').count()==2
  assert pg.evaluate('window.injection===undefined');assert pg.locator('#catalog-data').count()==1
  pg.locator('[data-product-id="1"]').click();assert pg.locator('#productModal').is_visible();assert pg.locator('#modalTopping').count()==1;assert pg.locator('#modalLevel').count()==1
  pg.locator('#modalAddBtn').click();pg.locator('#productModal').wait_for(state='hidden');pg.wait_for_function("document.getElementById('cartBadge').textContent.includes('1')");assert not errors, errors
  assert pg.evaluate('document.documentElement.scrollWidth<=window.innerWidth+2')
  print(f'PASS catalog search, XSS-safe config, options, cart fetch mock, viewport {width}px')
  pg.close()
 b.close()
