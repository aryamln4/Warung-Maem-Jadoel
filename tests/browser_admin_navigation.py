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
    goto('admin/menu&tab=produk')
    assert page.locator('.admin-master-switch,.admin-tabs').count()==0
    nav=page.locator('#adminSidebar .admin-nav')
    assert nav.evaluate('(n)=>n.scrollHeight>n.clientHeight')
    page.locator('#adminSidebar .admin-nav').hover();page.mouse.wheel(0,900);page.wait_for_timeout(350)
    assert nav.evaluate('(n)=>n.scrollTop')>0
    assert nav.evaluate('(n)=>n.scrollTop>0')
    print('PASS independent desktop sidebar wheel scroll')
    group=page.locator('.admin-nav-group').first
    group.locator('summary').click();assert group.get_attribute('open') is None;assert not group.locator('a').first.is_visible()
    group.locator('summary').click();assert group.get_attribute('open') is not None;assert group.locator('a').first.is_visible()
    print('PASS collapse / expand')
    keys=['produk','stok','bahan','resep','master','voucher']
    for key in keys:
        select(key)
        assert page.locator('.admin-content > section').count()==1
        assert page.locator('.admin-content > section').get_attribute('id')==key
        assert page.locator('.admin-nav a[aria-current="page"]').get_attribute('href').endswith('tab='+key)
        assert page.locator('.admin-tabs').count()==0
    print('PASS six isolated server-rendered submenu pages')
    goto('admin/menu&tab=produk&edit=1')
    page.locator('#productModal-edit.show').wait_for();page.keyboard.press('Escape');assert not page.locator('#productModal-edit').is_visible();assert 'edit=' not in page.evaluate('window.lastReplacedURL')
    page.locator('[data-modal-open="#productModal"]').click();assert page.locator('#productModal [name=nama_produk]').input_value()=='';page.keyboard.press('Escape')
    print('PASS edit modal close and clean add form')
    goto('admin/menu&tab=stok');page.locator('[data-adjust-product]').click();assert page.locator('#productStockAdjust [name=stock_id]').input_value()=='1';page.keyboard.press('Escape')
    goto('admin/menu&tab=bahan');page.locator('[data-modal-open="#crudModal-bahanCreate"]').click();assert page.locator('#bahanCreate [name=satuan] option').all_text_contents()[1:]==['gram','kg','ml','liter','butir','pcs'];page.keyboard.press('Escape')
    print('PASS stock modal and six units')
    for key in ['pelanggan','ulasan']:
        goto('admin/customers&tab='+key);assert page.locator('.admin-content > section').count()==1;assert page.locator('.admin-content > section').get_attribute('id')==key;assert page.locator('.admin-tabs').count()==0
    for key in ['pengeluaran','meja']:
        goto('admin/operations&tab='+key);assert page.locator('.admin-tabs').count()==0;assert page.locator('.admin-nav a[aria-current="page"]').get_attribute('href').endswith('tab='+key)
    print('PASS customer/review and operations submenus')
    page.set_viewport_size({'width':390,'height':640});goto('admin/menu&tab=produk');nav=page.locator('#adminSidebar .admin-nav');page.locator('.admin-menu-toggle').click();assert page.locator('#adminSidebar').evaluate('(n)=>n.classList.contains("open")');assert nav.evaluate('(n)=>n.scrollHeight>n.clientHeight');nav.evaluate('(n)=>n.scrollTop=n.scrollHeight');assert nav.evaluate('(n)=>n.scrollTop')>0;page.locator('.admin-sidebar-close').click();page.locator('#adminSidebar').wait_for(state='hidden');page.locator('.admin-menu-toggle').click();page.locator('.admin-sidebar-overlay').click(position={'x':350,'y':200});page.locator('#adminSidebar').wait_for(state='hidden')
    print('PASS mobile scroll, close button, outside click')
    assert not errors,errors
    print('PASS no browser JavaScript exceptions')
    browser.close()
