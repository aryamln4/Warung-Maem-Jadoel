"""HTTP router/auth regression using isolated fixture PDO; no real credentials or SMTP."""
from pathlib import Path
import re, shutil, subprocess, tempfile, time, socket
import requests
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

ROOT=Path(__file__).resolve().parents[1]
fixture=FIXTURE.replace("require __DIR__.'/config.php';", "require __DIR__.'/config.php';\nrequire BASE_PATH.'/model/StoreLocationRules.php';")
fixture=fixture.replace('    function toppingsGrouped(){', '    function allActive(){return $this->featured();}\n    function toppingsGrouped(){')
fixture=fixture.replace("        if (str_starts_with($this->sql,'SELECT')) {", """        if (str_contains($this->sql,'FROM password_resets')) {
            if (($params[0]??'')===hash('sha256',str_repeat('a',64)) && !is_file(BASE_PATH.'/reset-used')) $this->rows=[['id'=>1,'pelanggan_id'=>20]];
            return true;
        }
        if (str_contains($this->sql,'WHERE id=? AND pelanggan_id=? AND used_at IS NULL')) {
            if (!is_file(BASE_PATH.'/reset-used')) {file_put_contents(BASE_PATH.'/reset-used','1');$this->affected=1;}
            return true;
        }
        if (str_starts_with($this->sql,'SELECT')) {""")
fixture=fixture.replace('    private array $rows=[];', '    private array $rows=[]; private int $affected=0;\n    public function rowCount(): int {return $this->affected;}')
fixture += "\nclass MailerService {function sendReset($to,$name,$link){file_put_contents(BASE_PATH.'/mail-log',$link);}}\n"
with tempfile.TemporaryDirectory(prefix='wmj-public-http-') as d:
    t=Path(d)
    for f in ['index.php','config/config.php','model/BaseModel.php','model/AuthModel.php','model/StoreLocationRules.php','controller/AuthController.php']:
        (t/f).parent.mkdir(parents=True,exist_ok=True);shutil.copy2(ROOT/f,t/f)
    (t/'config/app.php').write_text(fixture);shutil.copytree(ROOT/'view',t/'view');(t/'.env').write_text('APP_ENV=development\nAPP_DEBUG=1\n')
    with socket.socket() as sock:sock.bind(('127.0.0.1',0));port=sock.getsockname()[1]
    url=f'http://127.0.0.1:{port}/index.php';log=(t/'server.log').open('w+');server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(t)],stdout=log,stderr=log)
    try:
        for _ in range(50):
            try:requests.get(url,timeout=2);break
            except requests.ConnectionError:time.sleep(.1)
        def get(s,r,**params):return s.get(url,params={'r':r,**params})
        def csrf(s,r='landing',**params):
            res=get(s,r,**params);assert res.status_code==200,res.text[:300];return re.search(r'name="_csrf" value="([^"]+)"',res.text).group(1)
        def post(s,r,**data):return s.post(url,params={'r':r},data=data,allow_redirects=False)
        def location(res,suffix):assert res.status_code==302 and res.headers['Location'].endswith(suffix),(res.status_code,res.headers.get('Location'),res.text[:300])
        s=requests.Session();r=get(s,'public/menu');assert r.status_code==200 and 'Mie Uji' in r.text and 'id="loginModal"' in r.text
        print('PASS public route accessible without login')
        location(post(s,'auth/login',_csrf=csrf(s,'public/menu'),email='customer@example.test',password='wrong',menu_return=1),'r=public/menu&product=1&login=1')
        location(post(s,'auth/login',_csrf=csrf(s,'public/menu'),email='customer@example.test',password='customer-pass',menu_return=1),'r=public/menu&product=1')
        assert 'form method="post" action=' in get(s,'public/menu',product=1).text
        print('PASS customer login returns to selected public product; invalid login keeps selection')
        s=requests.Session();location(post(s,'auth/login',_csrf=csrf(s),email='admin@example.test',password='admin-pass',menu_return=1),'r=admin/dashboard')
        print('PASS admin role redirect unchanged')
        s=requests.Session();location(post(s,'auth/register',_csrf=csrf(s),email='new@example.test',username='new',nama='New',password='test-pass',password_confirmation='test-pass',menu_return=1),'r=public/menu&product=1')
        print('PASS registration returns to selected product')
        s=requests.Session();location(post(s,'auth/forgot',_csrf=csrf(s),email='unknown@example.test'),'r=auth/reset&requested=1');assert not (t/'mail-log').exists()
        r=get(s,'auth/reset',requested=1);assert r.status_code==200 and 'Reset Sandi' in r.text and 'name="password"' not in r.text
        s=requests.Session();location(post(s,'auth/forgot',_csrf=csrf(s),email='customer@example.test'),'r=auth/reset&requested=1');assert 'token=' in (t/'mail-log').read_text()
        assert 'token=' not in get(s,'auth/reset',requested=1).text
        print('PASS reset email request leads to same waiting page, no token exposed')
        assert post(s,'auth/reset',_csrf=csrf(s),token='',password='test-pass',password_confirmation='test-pass').headers['Location'].endswith('r=auth/forgot')
        token='a'*64
        r=get(s,'auth/reset',token=token);assert r.status_code==200 and 'name="password"' in r.text
        reset_csrf=re.search(r'name="_csrf" value="([^"]+)"',r.text).group(1)
        location(post(s,'auth/reset',_csrf=reset_csrf,token=token,password='test-pass',password_confirmation='test-pass'),'r=auth/login');assert (t/'reset-used').exists()
        assert get(s,'auth/reset',token=token).url.endswith('r=landing&forgot=1')
        print('PASS valid reset token can update once; missing/reused token rejected (fixture PDO)')
    finally:server.terminate();server.wait(timeout=5);log.close()
