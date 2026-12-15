from pathlib import Path
import re,subprocess
from playwright.sync_api import sync_playwright
root=Path(__file__).resolve().parents[1]; assets=root/'public'
def render(query):
    html=subprocess.check_output(['php','-r','parse_str($argv[1],$_GET);require $argv[2];',query,str(root/'tests/store_schedule_summary_fixture.php')]).decode()
    assert 'Warning:' not in html and 'Fatal error:' not in html,html[:200]
    html=re.sub(r'<link rel="stylesheet" href="http://127.0.0.1:8765/([^?]+)\?[^\"]+">',lambda m:'<style>'+ (assets/m[1]).read_text()+'</style>',html)
    html=re.sub(r'<script(?: defer)? src="http://127.0.0.1:8765/([^?]+)\?[^\"]+"></script>',lambda m:'<script>'+ (assets/m[1]).read_text()+'</script>',html)
    return re.sub(r'<link[^>]+>','',html).replace('<head>','<head><script>history.replaceState=function(){};</script>')
with sync_playwright() as p:
    browser=p.chromium.launch(executable_path='/usr/bin/chromium',args=['--no-sandbox']);page=browser.new_page(viewport={'width':1280,'height':720});page.set_default_timeout(3500)
    for width in [1280,390]:
        page.set_viewport_size({'width':width,'height':720});ref=None
        for route in ['landing','info/faq','info/blog','info/article&slug=artikel-publik-uji','info/terms','info/privacy']:
            page.set_content(render('r='+route),wait_until='domcontentloaded');footer=page.locator('footer.wmj-reference-footer');assert footer.locator('.footer-store-day').count()==2; assert footer.locator('.footer-store-day').nth(0).inner_text().splitlines()==['Senin – Jumat','Buka · 09:00 – 17:00']; assert footer.locator('.footer-store-day').nth(1).inner_text().splitlines()==['Sabtu – Minggu','Tutup']; assert 'Toko Uji Baru' in footer.inner_text() and 'Alamat Uji Baru' in footer.inner_text() and 'Minggu' in footer.inner_text() and 'Tutup' in footer.inner_text();assert footer.locator('a[href="https://maps.app.goo.gl/test123"]').count()==1
            if route=='landing':
                assert page.locator('#blog .landing-blog-card').count()==1 and 'Artikel Publik Uji' in page.locator('#blog').inner_text()
                logo=page.locator('.ec-brand-logo img, .public-brand-logo img, .brand-logo img').first
                assert 'Logo-bulat.png' in logo.get_attribute('src')
                assert logo.evaluate('(e)=>getComputedStyle(e.parentElement).borderRadius')=='50%'
            if route=='info/blog': assert page.locator('.info-blog-card').count()==1 and 'Artikel Publik Uji' in page.locator('.info-blog-list').inner_text()
            if route=='info/article&slug=artikel-publik-uji': assert 'Artikel Publik Uji' in page.locator('h1').inner_text() and 'Isi artikel publik' in page.locator('.blog-article-body').inner_text()
            if ref is None:ref=footer.inner_html();location=page.locator('#lokasi');assert location.locator('.wmj-store-schedule').count()==0;assert location.locator('.wmj-store-today').count()==1;assert 'Hari ini:' in location.locator('.wmj-store-today').inner_text();assert page.locator('body').evaluate('(e)=>e.scrollWidth <= innerWidth+1');assert 'Toko Uji Baru' in location.inner_text() and 'Alamat Uji Baru' not in location.inner_text();assert location.locator('img').get_attribute('src').endswith('a'*32+'.jpg');assert location.locator('a[href="https://maps.app.goo.gl/test123"]').count()==1;assert location.locator('.store-location-card').evaluate('(e)=>getComputedStyle(e).gridTemplateColumns.split(" ").length')==1
            else: assert ref==footer.inner_html()
        print('PASS same dynamic footer and centered location photo at',width)
    browser.close()
