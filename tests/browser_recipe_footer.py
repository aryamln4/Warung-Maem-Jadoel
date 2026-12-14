from pathlib import Path
import re, subprocess
from playwright.sync_api import sync_playwright
root=Path(__file__).resolve().parents[1]
assets=root/'public'
def render(f,q):
    html=subprocess.check_output(['php','-r','parse_str($argv[1],$_GET);require $argv[2];',q,str(root/'tests'/f)]).decode()
    assert 'Warning:' not in html and 'Fatal error:' not in html, html[:300]
    html=re.sub(r'<link rel="stylesheet" href="http://127.0.0.1:8765/([^?]+)\?[^"]+">',lambda m:'<style>'+ (assets/m[1]).read_text()+'</style>',html)
    html=re.sub(r'<script(?: defer)? src="http://127.0.0.1:8765/([^?]+)\?[^"]+"></script>',lambda m:'<script>'+ (assets/m[1]).read_text()+'</script>',html)
    html=re.sub(r'<link[^>]+>', '',html)
    return html.replace('<head>','<head><script>history.replaceState=function(){};</script>')
with sync_playwright() as p:
    browser=p.chromium.launch(executable_path='/usr/bin/chromium',headless=True,args=['--no-sandbox'])
    page=browser.new_page(viewport={'width':1280,'height':720});page.set_default_timeout(5000)
    page.set_content(render('admin_navigation_fixture.php','r=admin/menu&tab=produk&edit=1'),wait_until='domcontentloaded')
    assert page.locator('#productModal [name=satuan],#productModal-edit [name=satuan]').count()==0
    print('PASS no sale unit on add/edit product')
    page.set_content(render('admin_navigation_fixture.php','r=admin/menu&tab=resep&resep=1'),wait_until='domcontentloaded')
    modal=page.locator('#recipeModal');modal.wait_for(state='visible');rows=modal.locator('.recipe-row')
    assert rows.first.locator('[data-recipe-unit]').input_value()=='kg'
    assert rows.first.locator('[name="jumlah[]"]').input_value()=='0.125'
    for i,u in enumerate(['gram','kg','ml','liter','butir','pcs'],1):
        rows.last.locator('select').select_option(str(i));assert rows.last.locator('[data-recipe-unit]').input_value()==u
    modal.locator('#addRecipeRow').click();assert rows.count()==3 and rows.last.locator('[data-recipe-unit]').input_value()==''
    rows.last.locator('select').select_option('3');assert rows.last.locator('[data-recipe-unit]').input_value()=='ml'
    rows.last.locator('[data-remove-recipe]').click();assert rows.count()==2
    print('PASS recipe existing unit, six units, add/remove row')
    for width in [1280,390]:
        page.set_viewport_size({'width':width,'height':720});reference=None
        for q in ['r=landing','r=info/faq','r=info/blog','r=info/article&slug=jajanan-jadoel','r=info/terms','r=info/privacy']:
            page.set_content(render('public_footer_fixture.php',q),wait_until='domcontentloaded')
            footer=page.locator('footer.wmj-reference-footer');assert footer.count()==1 and page.locator('footer.public-footer').count()==1
            assert 'Alamat Toko Uji' in footer.inner_text() and '09.00 - 17.00' in footer.inner_text()
            links=footer.locator('a').evaluate_all('(xs)=>xs.map(a=>a.getAttribute("href"))');assert all(x.startswith('http://127.0.0.1:8765/') for x in links)
            data=(footer.inner_html(),footer.evaluate('(e)=>{let c=getComputedStyle(e);return [c.backgroundColor,c.color,c.fontFamily,getComputedStyle(e.querySelector(".public-footer-inner")).gridTemplateColumns]}'))
            if reference is None:reference=data
            else:assert data==reference,(q,data[1],reference[1])
        print(f'PASS same footer markup, style, store data and links on six public pages at {width}px')
    browser.close()
