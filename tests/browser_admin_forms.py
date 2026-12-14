from pathlib import Path
from urllib.parse import urlparse
import subprocess, mimetypes
from playwright.sync_api import sync_playwright
root=Path(__file__).resolve().parents[1]
base='http://127.0.0.1:8765/index.php?r='
errors=[]
with sync_playwright() as p:
    browser=p.chromium.launch(executable_path='/usr/bin/chromium',headless=True,args=['--no-sandbox'])
    page=browser.new_page(viewport={'width':1280,'height':640})
    page.set_default_timeout(4000)
    page.on('pageerror',lambda e:errors.append(str(e)))
    import re
    def goto(r):
        global page
        viewport=page.viewport_size;page.close();page=browser.new_page(viewport=viewport);page.set_default_timeout(4000);page.on("pageerror",lambda e:errors.append(str(e)))
        query=urlparse(base+r).query
        html=subprocess.check_output(['php','-r','parse_str($argv[1],$_GET);require $argv[2];',query,str(root/'tests/admin_navigation_fixture.php')]).decode()
        assert 'Warning:' not in html and 'Fatal error:' not in html
        assets=root/'public'
        html=re.sub(r'<link rel="stylesheet" href="http://127.0.0.1:8765/([^?]+)\?[^"]+">',lambda m:'<style>'+ (assets/m[1]).read_text()+'</style>',html)
        html=re.sub(r'<script(?: defer)? src="http://127.0.0.1:8765/([^?]+)\?[^"]+"></script>',lambda m:('<script>'+ (assets/m[1]).read_text()+'</script>') if 'admin-navigation' not in m[1] else '',html)
        html=re.sub(r'<link[^>]+>', '',html)
        html=html.replace('</body>','<script>'+ (assets/'assets/js/admin-navigation.js').read_text()+'</script></body>')
        html=html.replace('<head>','<head><script>history.replaceState=function(a,b,u){window.lastReplacedURL=String(u)};</script>')
        page.set_content(html,wait_until='domcontentloaded')
    def select(key):
        link=page.locator(f'.admin-nav a[href$="tab={key}"]')
        assert link.is_visible()
        goto(urlparse(link.get_attribute('href')).query.removeprefix('r='))
    goto('admin/menu&tab=bahan')
    page.locator('[data-modal-open="#crudModal-bahanCreate"]').click()
    assert page.locator('#bahanCreate [name=initial_mode]').input_value()=='purchase'
    assert page.locator('[name=kode_produk], [name=harga_satuan]').count()==0
    assert page.locator('#bahanCreate [name=harga_total]').is_visible()
    page.locator('#bahanCreate [name=initial_mode]').select_option('opening')
    assert not page.locator('#bahanCreate [name=harga_total]').is_visible()
    assert page.locator('#initialQty').get_attribute('min')=='0'
    page.locator('#bahanCreate [name=initial_mode]').select_option('purchase')
    page.locator('#initialQty').fill('5')
    page.locator('#bahanCreate [name=harga_total]').fill('40000')
    assert page.locator('#bahanCreate [name=harga_total]').evaluate('(e)=>e.checkValidity()')
    assert page.locator('#bahanCreate [name=satuan] option').all_text_contents()[1:]==['gram','kg','ml','liter','butir','pcs']
    page.keyboard.press('Escape')
    page.locator('[data-bahan-buy="2"][data-expired]').click()
    assert page.locator('#purchaseMode').input_value()=='discard'
    assert page.locator('#purchaseQty').get_attribute('max')=='2'
    assert not page.locator('#purchasePrice').is_visible()
    page.locator('#purchaseQty').fill('3')
    assert not page.locator('#purchaseQty').evaluate('(e)=>e.checkValidity()')
    page.keyboard.press('Escape')
    page.locator('[data-bahan-buy="1"]').click()
    assert page.locator('#purchaseMode').input_value()=='purchase'
    assert page.locator('#purchasePrice').is_visible()
    page.locator('#purchaseQty').fill('5')
    page.locator('#purchasePrice').fill('40000')
    assert 'Rp 40.000' in page.locator('#purchaseEstimate').inner_text()
    assert '200.000' not in page.locator('#purchaseEstimate').inner_text()
    page.locator('#purchaseMode').select_option('add')
    assert page.locator('#purchaseExpiryWrap input').is_visible()
    assert not page.locator('#purchasePrice').is_visible()
    page.keyboard.press('Escape')
    page.locator('[data-edit-bahan][data-id="1"]').click()
    assert page.locator('#bahanEditNama').input_value()=='Tepung'
    assert page.locator('#bahanEdit [name=harga_total], #bahanEdit [name=harga]').count()==0
    page.keyboard.press('Escape')
    print('PASS simple ingredient forms, no code or unit price, exact total, six units and expired quantity')
    goto('admin/menu&tab=voucher')
    page.locator('[data-modal-open="#voucherModal"]').click()
    page.locator('#voucherModal [name=tipe]').select_option('PERSEN')
    assert page.locator('#voucherModal [name=nilai]').get_attribute('max')=='100'
    page.locator('#voucherModal [name=nilai]').fill('101')
    assert not page.locator('#voucherModal [name=nilai]').evaluate('(e)=>e.checkValidity()')
    page.locator('#voucherModal [name=tanggal_mulai]').fill('2026-12-20')
    assert page.locator('#voucherModal [name=tanggal_selesai]').get_attribute('min')=='2026-12-20'
    print('PASS voucher form percentage and date constraints')
    goto('admin/menu&tab=produk')
    page.locator('[data-modal-open="#productModal"]').click()
    assert page.locator('#productModal [name=satuan]').count()==0
    page.locator('#productModal [name=harga]').fill('10000.25')
    assert page.locator('#productModal [name=harga]').evaluate('(e)=>e.checkValidity()')
    print('PASS product unit removed and decimal price field preserved')
    assert not errors,errors
    browser.close()
