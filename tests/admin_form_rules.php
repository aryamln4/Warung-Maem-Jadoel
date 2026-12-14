<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/../model/AdminFormRules.php';
require __DIR__.'/../model/BaseModel.php';
require __DIR__.'/../model/LotModel.php';
require __DIR__.'/../model/VoucherModel.php';
require __DIR__.'/../model/MenuModel.php';
function ok(bool $condition,string $label): void {if(!$condition)throw new RuntimeException('FAIL '.$label);echo 'PASS '.$label.PHP_EOL;}
function reject(callable $run,string $label): void {try{$run();}catch(RuntimeException $e){ok(true,$label);return;}ok(false,$label);}
ok(AdminFormRules::decimal('0.125',9,3,true)===0.125,'fractional ingredient accepted');
reject(fn()=>AdminFormRules::decimal('0.0001',9,3,true),'precision beyond DECIMAL(12,3) rejected');
reject(fn()=>AdminFormRules::decimal('1000000000',9,3),'stock overflow rejected');
reject(fn()=>AdminFormRules::decimal('-1',9,3),'negative rejected');
reject(fn()=>AdminFormRules::integer('1.5'),'fractional product count rejected');
reject(fn()=>AdminFormRules::integer('2147483648'),'integer overflow rejected');
reject(fn()=>AdminFormRules::unit('kilo'),'old unit rejected');
ok(AdminFormRules::unit('butir')==='butir','new unit accepted');
reject(fn()=>AdminFormRules::date('2026-02-30'),'invalid date rejected');
ok(AdminFormRules::date('2028-02-29')==='2028-02-29','leap day accepted');
reject(fn()=>AdminFormRules::text(str_repeat('a',151),150),'text overflow rejected');
reject(fn()=>AdminFormRules::recipeRows(['1','1'],['1','2'],['','']),'duplicate ingredient rejected');
reject(fn()=>AdminFormRules::recipeRows(['1'],[''],['']),'partial recipe row rejected');
reject(fn()=>AdminFormRules::recipeRows(['1'],['1'],[]),'mismatched recipe arrays rejected');
ok(AdminFormRules::recipeRows(['1',''],['0.125',''],['',''])===[['bahan_baku_id'=>1,'jumlah'=>0.125,'keterangan'=>'']],'blank row ignored, valid recipe kept');
class FormPDO extends PDO {
    public array $calls=[];public array $rows=[];
    public function __construct(){}
    public function inTransaction(): bool{return true;}
    public function lastInsertId(?string $name=null): string|false{return '42';}
    public function prepare(string $query,array $options=[]): PDOStatement|false{return new FormStmt($this,$query);}
}
class FormStmt extends PDOStatement {
    public function __construct(private FormPDO $db,private string $sql){}
    public function execute(?array $params=null): bool{$this->db->calls[]=[$this->sql,$params];return true;}
    public function fetchAll(int $mode=PDO::FETCH_DEFAULT,mixed ...$args): array{return $this->db->rows;}
    public function rowCount():int{return 1;}
}
class TestLot extends LotModel{public function __construct(PDO $db){$this->db=$db;}}
class TestVoucher extends VoucherModel{public function __construct(PDO $db){$this->db=$db;}}
class TestMenu extends MenuModel{public function __construct(PDO $db){$this->db=$db;}}
$db=new FormPDO();$lot=new TestLot($db);$db->rows=[['id'=>1,'sisa'=>2.5],['id'=>2,'sisa'=>1.5]];
$lot->assertBalance(1,4);ok(true,'matching lot balance accepted (PDO fixture)');
reject(fn()=> $lot->assertBalance(1,5),'inconsistent lot balance rejected (PDO fixture)');
$db->calls=[];$lot->consume(1,1,false,true);ok(str_contains($db->calls[0][0],'kedaluwarsa<CURDATE()'),'discard selects expired lots only (PDO fixture)');
$db->calls=[];$lot->consume(1,1,true);ok(str_contains($db->calls[0][0],'kedaluwarsa>=CURDATE()'),'normal correction selects usable lots only (PDO fixture)');
$v=new TestVoucher($db);$input=['kode'=>'MAEM','tipe'=>'PERSEN','nilai'=>'101'];
reject(fn()=> $v->save($input),'voucher percentage above 100 rejected');
reject(fn()=> $v->save(array_replace($input,['nilai'=>'10','tanggal_mulai'=>'2026-12-20','tanggal_selesai'=>'2026-12-19'])),'inverted voucher dates rejected');
$db->calls=[];$v->delete(1);ok(str_starts_with($db->calls[0][0],'UPDATE voucher SET status_aktif=0'),'deactivate voucher instead of delete (PDO fixture)');
$db->calls=[];$v->save(['kode'=>'ONGKIR','tipe'=>'ONGKIR','nilai'=>'0']);ok($db->calls[0][1][3]===0.0,'full free shipping saved (PDO fixture)');
$m=new TestMenu($db);$db->calls=[];$m->save(['kategori_id'=>1,'nama_produk'=>'Mie','deskripsi'=>'','satuan'=>'porsi','harga'=>10000.25,'punya_topping'=>0,'punya_level_pedas'=>0,'foto'=>null,'stok_awal'=>0]);
ok(str_contains($db->calls[0][0],'deskripsi,satuan,harga') && $db->calls[0][1][3]==='porsi' && $db->calls[0][1][4]===10000.25,'product unit and decimal price persisted (PDO fixture)');
