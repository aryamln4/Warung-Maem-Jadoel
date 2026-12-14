from pathlib import Path
import re,subprocess
from playwright.sync_api import sync_playwright
root=Path(__file__).resolve().parents[1]; assets=root/'public'
def render(query):
    html=subprocess.check_output(['php','-r','parse_str($argv[1],$_GET);require $argv[2];',query,str(root/'tests/public_catalog_fixture.php')]).decode()
    assert 'Warning:' not in html and 'Fatal error:' not in html,html[:300]
    html=re.sub(r'<link rel="stylesheet" href="http://127.0.0.1:8765/([^?]+)\?[^\"]+">',lambda m:'<style>'+ (assets/m[1]).read_text()+'</style>',html)
    html=re.sub(r'<script(?: defer)? src="http://127.0.0.1:8765/([^?]+)\?[^\"]+"></script>',lambda m:'<script>'+ (assets/m[1]).read_text()+'</script>',html)
    return re.sub(r'<link[^>]+>','',html).replace('<head>','<head><script>history.replaceState=function(){};</script>')
with sync_playwright() as p:
    browser=p.chromium.launch(executable_path='/usr/bin/chromium',args=['--no-sandbox']);page=browser.new_page();page.set_default_timeout(4500);page.route('http**/*',lambda r:r.abort())
    for width in [1280,390]:
        page.set_viewport_size({'width':width,'height':800});page.goto('about:blank');page.set_content(render('r=landing'),wait_until='domcontentloaded')
        assert page.locator('a[href$="r=public/menu"]').count()>=2
        loc=page.locator('.store-location-card');copy=loc.locator('.store-location-copy');photo=loc.locator('.wmj-store-photo');a,b=copy.bounding_box(),photo.bounding_box();assert b['x']>a['x']+a['width']-1 if width==1280 else b['y']>=a['y']+a['height']-1
        assert loc.locator('.wmj-store-today').count()==1
        footer=page.locator('footer.wmj-reference-footer').inner_html()
        page.locator('[data-modal-open="#landingProductModal1"]').click();page.locator('#landingProductModal1 [data-landing-login-after]').click();page.locator('#loginModal').wait_for(state='visible');assert page.locator('#loginModal input[name=menu_return]').input_value()=='1';page.keyboard.press('Escape')
        page.goto('about:blank');page.set_content(render('r=public/menu'),wait_until='domcontentloaded');assert page.locator('footer.wmj-reference-footer').inner_html()==footer
        assert page.locator('[data-public-product]:visible').count()==2
        page.locator('#publicMenuSearch').fill('mie');assert page.locator('[data-public-product]:visible').count()==1
        page.locator('#publicMenuSearch').fill('xyz');assert page.locator('#publicMenuEmpty').is_visible()
        page.locator('#publicMenuSearch').fill('');page.locator('#publicMenuCategory').select_option('Minuman');assert page.locator('[data-public-product]:visible').count()==1
        page.locator('[data-modal-open="#landingProductModal2"]').click();assert page.locator('#landingProductModal2 [data-landing-login-after]').is_disabled();page.keyboard.press('Escape')
        page.locator('#publicMenuCategory').select_option('');page.locator('[data-modal-open="#landingProductModal1"]').click();page.locator('#landingProductModal1 [data-landing-login-after]').click();page.locator('#loginModal').wait_for(state='visible');page.locator('#loginModal [data-modal-open="#registerModal"]').click();page.locator('#registerModal').wait_for(state='visible');assert page.locator('#registerModal input[name=menu_return]').input_value()=='1';page.keyboard.press('Escape');assert page.locator('body').evaluate('(e)=>e.scrollWidth<=innerWidth+1')
        page.goto('about:blank');page.set_content(render('r=public/menu&role=customer'),wait_until='domcontentloaded');form=page.locator('#landingProductModal1 form');assert form.get_attribute('action').endswith('r=cart/add');assert form.locator('input[name=_csrf]').count()==1;assert form.locator('input[name=level_pedas]').count()==6;assert form.locator('select[name=topping_id]').count()==1;assert form.locator('input[name=qty]').count()==1
        page.goto('about:blank');page.set_content(render('r=public/menu&role=admin'),wait_until='domcontentloaded');assert page.locator('.public-product-form form, form.public-product-form, [data-landing-login-after]').count()==0;assert page.locator('#landingQty1').count()==0
        page.goto('about:blank');page.set_content(render('r=auth/reset'),wait_until='domcontentloaded');assert 'Reset Sandi' in page.locator('main').inner_text();assert page.locator('input[name=password]').count()==0
        print(f'PASS {width}px: location, landing detail/login, catalog filters, stock, footer, register, customer form, admin read-only, reset waiting screen',flush=True)
    browser.close()
