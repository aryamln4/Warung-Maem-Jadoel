<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/../model/BaseModel.php';
require __DIR__.'/../model/LotModel.php';
require __DIR__.'/../model/InventoryModel.php';
class PurchasePDO extends PDO {
    public array $calls=[];
    public bool $tx=false;
    public bool $committed=false;
    public function __construct(){}
    public function beginTransaction():bool{$this->tx=true;return true;}
    public function inTransaction():bool{return $this->tx;}
    public function commit():bool{$this->tx=false;$this->committed=true;return true;}
    public function rollBack():bool{$this->tx=false;return true;}
    public function prepare(string $query,array $options=[]):PDOStatement|false{return new PurchaseStmt($this,$query);}
    public function lastInsertId(?string $name=null):string|false{return '42';}
}
class PurchaseStmt extends PDOStatement {
    public function __construct(private PurchasePDO $db,private string $sql){}
    public function execute(?array $params=null):bool{$this->db->calls[]=[$this->sql,$params];return true;}
    public function fetch(int $mode=PDO::FETCH_DEFAULT,int $cursorOrientation=PDO::FETCH_ORI_NEXT,int $cursorOffset=0):mixed{return ['id'=>42,'nama_bahan'=>'Tepung','satuan'=>'kg','stok'=>0,'harga'=>0,'tanggal_kadaluarsa'=>null];}
    public function fetchAll(int $mode=PDO::FETCH_DEFAULT,mixed ...$args):array{return [];}
}
class Database {
    public static PurchasePDO $db;
    public static function connection():PDO{return self::$db;}
}
function check(bool $b,string $msg):void{if(!$b)throw new RuntimeException('FAIL '.$msg);echo 'PASS '.$msg.PHP_EOL;}
function params(string $prefix):array{foreach(Database::$db->calls as [$sql,$args])if(str_starts_with($sql,$prefix))return $args;throw new RuntimeException('Missing SQL: '.$prefix);}
Database::$db=new PurchasePDO();
$m=new InventoryModel();
$m->createBahan(['nama_bahan'=>'Tepung','satuan'=>'kg','stok'=>5,'initial_mode'=>'purchase','harga_total'=>40000,'tanggal_kadaluarsa'=>null]);
$p=params('INSERT INTO bahan_baku');check(preg_match('/^BB-[A-F0-9]{24}$/D',$p[0])===1,'automatic internal ingredient code');
$p=params('INSERT INTO pembelian_bahan');check($p[1]===5.0 && $p[2]===8000.0 && $p[3]===40000.0,'5 kg and total 40000 mapped to purchase');
$p=params('INSERT INTO keuangan');check($p[1]===40000.0 && Database::$db->committed,'exact total written to finance, transaction committed (PDO fixture)');
Database::$db=new PurchasePDO();$m=new InventoryModel();$m->recordPurchase(42,3,date('Y-m-d'),'','admin',10000.0);
$p=params('INSERT INTO pembelian_bahan');check($p[2]===3333.33 && $p[3]===10000.0,'rounded unit cost does not change invoice total');
check(params('INSERT INTO keuangan')[1]===10000.0,'finance retains exact invoice total (PDO fixture)');
Database::$db=new PurchasePDO();$m=new InventoryModel();$m->createBahan(['nama_bahan'=>'Tepung','satuan'=>'kg','stok'=>5,'initial_mode'=>'opening','harga_total'=>0]);
check(!array_filter(Database::$db->calls,fn($c)=>str_starts_with($c[0],'INSERT INTO keuangan')||str_starts_with($c[0],'INSERT INTO pembelian_bahan')),'opening stock has no purchase or expense');
Database::$db=new PurchasePDO();$m=new InventoryModel();$m->updateBahan(42,['nama_bahan'=>'Tepung baru','satuan'=>'kg']);
check(params('UPDATE bahan_baku SET nama_bahan')===['Tepung baru','kg',42],'edit changes only name/unit, preserves code and cost');
foreach([[1,-1],[0,40000],[1,10000000000],[0.001,9999999999.99]] as [$q,$t]){try{InventoryModel::purchaseAmounts($q,$t);throw new LogicException('invalid purchase accepted');}catch(RuntimeException $e){}}
check(true,'negative, zero quantity, and SQL overflow rejected');
