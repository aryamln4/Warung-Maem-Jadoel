from pathlib import Path
import re,subprocess
from playwright.sync_api import sync_playwright
root=Path(__file__).resolve().parents[1]; assets=root/'public'
def render(query):
    html=subprocess.check_output(['php','-r','parse_str($argv[1],$_GET);require $argv[2];',query,str(root/'tests/store_location_fixture.php')]).decode()
    assert 'Warning:' not in html and 'Fatal error:' not in html,html[:200]
    html=re.sub(r'<link rel="stylesheet" href="http://127.0.0.1:8765/([^?]+)\?[^\"]+">',lambda m:'<style>'+ (assets/m[1]).read_text()+'</style>',html)
    html=re.sub(r'<script(?: defer)? src="http://127.0.0.1:8765/([^?]+)\?[^\"]+"></script>',lambda m:'<script>'+ (assets/m[1]).read_text()+'</script>',html)
    return re.sub(r'<link[^>]+>','',html).replace('<head>','<head><script>history.replaceState=function(){};</script>')
with sync_playwright() as p:
    browser=p.chromium.launch(executable_path='/usr/bin/chromium',args=['--no-sandbox']);page=browser.new_page(viewport={'width':1280,'height':720});page.set_default_timeout(3500)
    page.set_content(render('r=admin/store-settings'),wait_until='domcontentloaded')
    assert page.locator('.admin-nav a[href$="r=admin/store-settings"]').count()==1
    assert page.locator('.admin-nav a[href$="tab=toko"]').count()==0
    assert page.locator('[data-store-day]').count()==7
    assert page.locator('[name="schedule[7][open]"]').is_disabled()
    page.locator('[name="schedule[7][status]"]').select_option('open');assert page.locator('[name="schedule[7][open]"]').is_enabled()
    assert page.locator('[name=latitude],[name=longitude],[name=ongkir_dasar]').count()==0
    assert page.locator('[name=foto_toko]').count()==1
    print('PASS standalone settings navigation, seven days, conditional time fields, no coordinates')
    for width in [1280,390]:
        page.set_viewport_size({'width':width,'height':720});ref=None
        for route in ['landing','info/faq','info/blog','info/article&slug=jajanan-jadoel','info/terms','info/privacy']:
            page.set_content(render('r='+route),wait_until='domcontentloaded');footer=page.locator('footer.wmj-reference-footer');assert 'Toko Uji Baru' in footer.inner_text() and 'Alamat Uji Baru' in footer.inner_text() and 'Minggu' in footer.inner_text() and 'Tutup' in footer.inner_text();assert footer.locator('a[href="https://maps.app.goo.gl/test123"]').count()==1
            if ref is None:ref=footer.inner_html();location=page.locator('#lokasi');assert 'Toko Uji Baru' in location.inner_text() and 'Alamat Uji Baru' in location.inner_text();assert location.locator('img').get_attribute('src').endswith('a'*32+'.jpg');assert location.locator('a[href="https://maps.app.goo.gl/test123"]').count()==1;assert location.locator('.store-location-card').evaluate('(e)=>getComputedStyle(e).gridTemplateColumns.split(" ").length')==1
            else: assert ref==footer.inner_html()
        print('PASS same dynamic footer and centered location photo at',width)
    page.set_content(render('r=customer/address'),wait_until='domcontentloaded');assert page.locator('[name=maps_url]').count()==1 and page.locator('[name=alamat],[name=latitude],[name=longitude]').count()==0
    print('PASS customer maps form without address/coordinates')
    page.set_content(render('r=order/checkout'),wait_until='domcontentloaded');assert page.locator('#checkoutMaps').is_disabled();page.locator('label.ec-option').filter(has_text='Delivery').click();assert page.locator('#checkoutMaps').is_visible() and page.locator('#checkoutMaps').evaluate('(e)=>e.required');assert '10.000' in page.locator('#summaryOngkir').inner_text();assert '25.000' in page.locator('#summaryTotal').inner_text();page.locator('label.ec-option').filter(has_text='Takeaway').click();assert page.locator('#checkoutMaps').is_disabled() and '15.000' in page.locator('#summaryTotal').inner_text()
    print('PASS delivery accepts direct current Maps link, takeaway hides it, summary recalculates')
    browser.close()
