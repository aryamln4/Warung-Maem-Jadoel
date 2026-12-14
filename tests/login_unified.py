"""Isolated HTTP/browser tests: real router, auth model/controller and landing views;
fixture PDO supplies accounts and records instead of MySQL. Never loads real .env.
Requirements: Python requests; optional Playwright + Chromium for browser tests.
"""
from pathlib import Path
import os, re, shutil, subprocess, tempfile, time, socket
import requests
ROOT = Path(__file__).resolve().parents[1]
FIXTURE = r'''<?php
require __DIR__.'/config.php';
class FixturePDO extends PDO {
    public function __construct() {}
    public function prepare(string $query, array $options=[]): PDOStatement|false { return new FixtureStatement($query); }
    public function beginTransaction(): bool {return true;}
    public function commit(): bool {return true;}
    public function rollBack(): bool {return true;}
    public function lastInsertId(?string $name=null): string|false {return '99';}
}
class FixtureStatement extends PDOStatement {
    private array $rows=[];
    public function __construct(private string $sql) {}
    public function execute(?array $params=null): bool {
        $this->rows=[];
        $admin = ['id'=>10,'email'=>'admin@example.test','username'=>'Admin Uji','role'=>'ADMIN','password'=>'$2y$04$0TS8yYWpLo3/eua5CDdWdeCH1zFMbti7htcUYioOB.qpfjuOzEqBy'];
        $customer = ['id'=>20,'email'=>'customer@example.test','username'=>'pelanggan','nama'=>'Pelanggan Uji','status'=>'AKTIF','password'=>'$2y$04$srJYOF.16.GRK09ixC5xC./R0EdIA3tHd0qIsUk1sAVvz8sILPmlW'];
        $sharedAdmin = array_replace($admin,['id'=>11,'email'=>'shared@example.test','password'=>'$2y$04$MoCpqK22DJ7hHEEBf0a9VuglVjxf6G5W6PpapHeq.zSOcNDa.nRWS']);
        $sharedCustomer = array_replace($customer,['id'=>21,'email'=>'shared@example.test','password'=>'$2y$04$BVJ5QrnS6lyTeMqJI8oApuaXcWAVlUI.lFr..hSqLMZyy9GK8kwpS']);
        $ambAdmin = array_replace($admin,['id'=>12,'email'=>'ambiguous@example.test','password'=>'$2y$04$zfgCTuxkMaE5Hq2syXuQP.1HgUvPEoMw9yKpo2ZGo51dWTGuEV00i']);
        $ambCustomer = array_replace($customer,['id'=>22,'email'=>'ambiguous@example.test','password'=>'$2y$04$zfgCTuxkMaE5Hq2syXuQP.1HgUvPEoMw9yKpo2ZGo51dWTGuEV00i']);
        $blocked = array_replace($customer,['id'=>23,'email'=>'blocked@example.test','status'=>'DIBLOKIR']);
        $registered = array_replace($customer,['id'=>99,'email'=>'new@example.test']);
        if (str_starts_with($this->sql,'SELECT')) {
            $rows = str_contains($this->sql,'FROM users') ? [$admin,$sharedAdmin,$ambAdmin] : [$customer,$sharedCustomer,$ambCustomer,$blocked,$registered];
            $field = str_contains($this->sql,'WHERE email=') ? 'email' : 'id';
            $this->rows = array_values(array_filter($rows, fn($row)=>($field !== 'email' || $row['id'] !== 99) && (string)$row[$field]===(string)($params[0]??'')));
        }
        return true;
    }
    public function fetch(int $mode=PDO::FETCH_DEFAULT,int $cursorOrientation=PDO::FETCH_ORI_NEXT,int $cursorOffset=0): mixed {return array_shift($this->rows) ?: false;}
}
class Database {public static function connection(): PDO {return new FixturePDO();}}
require BASE_PATH.'/model/BaseModel.php';
require BASE_PATH.'/model/AuthModel.php';
require BASE_PATH.'/controller/AuthController.php';
class MenuModel {
    function featured(){return [['id'=>1,'nama_produk'=>'Mie Uji','kategori'=>'Makanan','harga'=>10000,'foto'=>'','deskripsi'=>'Menu uji','stok'=>10,'punya_level_pedas'=>1,'punya_topping'=>1]];}
    function toppingsGrouped(){return [1=>[['id'=>1,'nama'=>'Telur','harga_tambahan'=>2000]]];}
}
class ReviewController {function publicList(){return [];}}
class VoucherModel {function activeList($n){return [];}}
class ShippingModel {function settings(){return [];}}
class ChatModel {function unreadForCustomer($id){return 0;} function unreadForAdmin(){return 0;}}
class CartModel {function count($id){return 0;}}
class OrderModel {} class RewardModel {} class RewardService {function __construct(...$args){}}
class OrderController {function __construct(...$args){} function menu(){echo 'CUSTOMER '.($_SESSION['customer_id']??'none').' ADMIN '.($_SESSION['admin_id']??'none');}}
class AdminController {function dashboard(){echo 'ADMIN '.($_SESSION['admin_id']??'none').' CUSTOMER '.($_SESSION['customer_id']??'none').csrf_field();}}
'''

def main():
    with tempfile.TemporaryDirectory(prefix='wmj-login-') as td:
        t=Path(td)
        for f in ['index.php','config/config.php','model/BaseModel.php','model/AuthModel.php','controller/AuthController.php']:
            (t/f).parent.mkdir(parents=True,exist_ok=True);shutil.copy2(ROOT/f,t/f)
        (t/'config/app.php').write_text(FIXTURE)
        shutil.copytree(ROOT/'view',t/'view')
        shutil.copytree(ROOT/'public',t/'public')
        shutil.copytree(ROOT/'public/assets',t/'assets')
        (t/'.env').write_text('APP_ENV=development\nAPP_DEBUG=1\n')
        with socket.socket() as sock:
            sock.bind(('127.0.0.1',0));port=sock.getsockname()[1]
        url=f'http://127.0.0.1:{port}/index.php'
        log=(t/'server.log').open('w+')
        server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(t)],stdout=log,stderr=log)
        try:
            for _ in range(50):
                try: requests.get(url,timeout=2);break
                except requests.ConnectionError:time.sleep(.1)
            def token(s):
                res=s.get(url);assert res.status_code==200, res.text[:300];return re.search(r'name="_csrf" value="([^"]+)"',res.text).group(1)
            def post(s,email,password,route='auth/login',**extra):
                return s.post(url,params={'r':route},data={'_csrf':token(s),'email':email,'password':password,**extra},allow_redirects=False)
            def location(res,suffix):assert res.status_code==302 and res.headers['Location'].endswith(suffix),(res.status_code,res.headers.get('Location'),res.text[:300])
            def passed(name): print('PASS '+name,flush=True)
            a=requests.Session();res=post(a,'admin@example.test','admin-pass',role='CUSTOMER');location(res,'r=admin/dashboard');assert a.get(res.headers['Location']).text.startswith('ADMIN 10 CUSTOMER none');passed('Admin login: role determined on server, separate session')
            html=a.get(url).text;assert 'Dashboard Admin' in html and 'id="loginModal"' not in html and 'data-landing-login-after' not in html.replace("closest('[data-landing-login-after]')",'');assert 'id="landingQty1"' not in html;passed('Admin landing: no registration, login or purchase options')
            location(a.get(url,params={'r':'order/menu'},allow_redirects=False),'r=admin/dashboard');assert a.post(url,params={'r':'cart/add'},data={'_csrf':'invalid'}).status_code==419;csrf=re.search(r'name="_csrf" value="([^"]+)"',a.get(url,params={'r':'admin/dashboard'}).text).group(1);assert a.post(url,params={'r':'cart/add'},data={'_csrf':csrf}).status_code==403;passed('Admin cannot enter customer catalog or submit purchase; invalid CSRF rejected')
            c=requests.Session();res=post(c,'customer@example.test','customer-pass',role='ADMIN');location(res,'r=order/menu');assert c.get(res.headers['Location']).text=='CUSTOMER 20 ADMIN none';assert c.get(url,params={'r':'admin/dashboard'}).status_code==403;assert c.get(url,params={'r':'admin/chat'}).status_code==403;passed('Customer login: forged role ignored; admin routes denied')
            guest=requests.Session();location(guest.get(url,params={'r':'admin/dashboard'},allow_redirects=False),'r=landing&login=1');location(guest.get(url,params={'r':'auth/admin-login'},allow_redirects=False),'r=landing&login=1');passed('Guest and old admin URL reach same login popup')
            res=post(guest,'admin@example.test','admin-pass','auth/admin-login');location(res,'r=admin/dashboard');passed('Legacy POST uses same role login')
            for email,pw,expected in [('shared@example.test','shared-admin','r=admin/dashboard'),('shared@example.test','shared-customer','r=order/menu'),('ambiguous@example.test','same-pass','r=landing&login=1'),('blocked@example.test','customer-pass','r=landing&login=1')]:
                location(post(requests.Session(),email,pw),expected)
            passed('Shared email disambiguated by credentials; ambiguous and blocked accounts rejected')
            s=requests.Session();res=post(s,'unknown@example.test','wrong');location(res,'r=landing&login=1');assert 'Email atau kata sandi tidak sesuai' in s.get(res.headers['Location']).text;passed('Wrong password: generic error in modal')
            for i in range(4):location(post(s,'unknown@example.test','wrong','auth/admin-login' if i%2 else 'auth/login'),'r=landing&login=1')
            res=post(s,'admin@example.test','admin-pass');location(res,'r=landing&login=1');assert 'Terlalu banyak percobaan masuk' in s.get(res.headers['Location']).text;passed('Shared login attempt limiter across routes')
            s=requests.Session();csrf=token(s);location(s.get(url,params={'r':'auth/register'},allow_redirects=False),'r=landing&register=1');res=s.post(url,params={'r':'auth/register'},data={'_csrf':csrf,'email':'admin@example.test','username':'new','nama':'New','password':'test-pass','password_confirmation':'test-pass'},allow_redirects=False);location(res,'r=landing&register=1');assert 'Email sudah digunakan' in s.get(res.headers['Location']).text;passed('Registration cannot reuse admin email')
            res=s.post(url,params={'r':'auth/register'},data={'_csrf':csrf,'email':'new@example.test','username':'new','nama':'New','password':'test-pass','password_confirmation':'test-pass','role':'ADMIN'},allow_redirects=False);location(res,'r=order/menu');assert s.get(res.headers['Location']).text=='CUSTOMER 99 ADMIN none';passed('Registration remains customer-only (fixture insert)')
            res=a.get(url,params={'r':'auth/admin-logout'},allow_redirects=False);location(res,'r=landing');location(a.get(url,params={'r':'admin/dashboard'},allow_redirects=False),'r=landing&login=1');passed('Logout clears admin session')
            assert requests.post(url,params={'r':'auth/login'},data={'email':'admin@example.test','password':'admin-pass'}).status_code==419;passed('Login POST requires CSRF')
            # Browser uses actual PHP-rendered markup and inline copies of local assets.
            # HTTP redirect/session tests above are separate from browser tests.
            try: from playwright.sync_api import sync_playwright
            except ImportError: print('SKIP browser: Playwright not installed');return
            chromium=shutil.which('chromium') or shutil.which('chromium-browser')
            if not chromium: print('SKIP browser: Chromium not installed');return
            guest_html=requests.get(url).text
            guest_html=re.sub(r'<link rel="stylesheet" href="http://[^/]+/assets/([^?]+)\?[^"]+">',lambda m:'<style>'+ (ROOT/'public/assets'/m[1]).read_text()+'</style>',guest_html)
            guest_html=re.sub(r'<script src="http://[^/]+/assets/([^?]+)\?[^"]+"></script>',lambda m:'<script>'+ (ROOT/'public/assets'/m[1]).read_text()+'</script>',guest_html)
            guest_html=re.sub(r'<link[^>]+>','',guest_html)
            guest_html=guest_html.replace('</body>', "<script>document.addEventListener('submit',e=>{e.preventDefault();window.submitted={url:e.target.action,data:Object.fromEntries(new FormData(e.target))}});</script></body>")
            with sync_playwright() as p:
                b=p.chromium.launch(executable_path=chromium,headless=True,args=['--no-sandbox'])
                for w in [1280,390]:
                    page=b.new_page(viewport={'width':w,'height':900});page.set_default_timeout(7000)
                    page.route('http**/*',lambda route:route.abort())
                    page.set_content(guest_html,wait_until='domcontentloaded')
                    button=page.locator('.ec-header-actions [data-modal-open="#loginModal"]')
                    if not button.is_visible():
                        page.locator('.public-home-header .ec-menu-toggle').click();button=page.locator('#publicMobileNav [data-modal-open="#loginModal"]')
                    button.click();page.locator('#loginModal').wait_for(state='visible')
                    page.locator('#loginModal [data-modal-open="#registerModal"]').click();page.locator('#registerModal').wait_for(state='visible')
                    page.locator('#registerModal [data-modal-open="#loginModal"]').click();page.locator('#loginModal').wait_for(state='visible')
                    page.locator('#loginModal [data-modal-open="#forgotModal"]').click();page.locator('#forgotModal').wait_for(state='visible')
                    page.locator('#forgotModal [data-modal-open="#loginModal"]').click();page.locator('#loginModal').wait_for(state='visible')
                    page.locator('#modalLoginEmail').fill('admin@example.test');page.locator('#modalLoginPassword').fill('admin-pass');page.locator('#loginModal button[type=submit]').click();data=page.evaluate('window.submitted');assert data['url'].endswith('r=auth/login') and data['data']['email']=='admin@example.test' and data['data']['_csrf'] and 'role' not in data['data'];passed(f'Browser {w}px: login/register/forgot popup switching and single form submission');page.close()
                b.close()
        finally:
            server.terminate();server.wait(timeout=5);log.close()
if __name__=='__main__': main()
