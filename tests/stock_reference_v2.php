<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli')exit;
require __DIR__.'/../model/BaseModel.php';
require __DIR__.'/../model/RecipeModel.php';
require __DIR__.'/../model/CartModel.php';
require __DIR__.'/../model/OrderModel.php';
function checkV2(bool $ok,string $test):void{if(!$ok)throw new RuntimeException('FAIL '.$test);echo "PASS $test\n";}
class PolicyPDO extends PDO {
    public array $rows=[],$queries=[];public array $order=['stock_processed_at'=>null,'stock_reference_only'=>1];public bool $tx=false;
    public function __construct(){}
    public function prepare(string $query,array $options=[]):PDOStatement|false{$this->queries[]=$query;return new PolicyStmt($this,$query);}
    public function inTransaction():bool{return $this->tx;}
    public function beginTransaction():bool{$this->tx=true;return true;}
    public function commit():bool{$this->tx=false;return true;}
    public function rollBack():bool{$this->tx=false;return true;}
}
class PolicyStmt extends PDOStatement {
    public function __construct(private PolicyPDO $db,private string $sql){}
    public function execute(?array $params=null):bool{return true;}
    public function fetch(int $mode=PDO::FETCH_DEFAULT,int $cursorOrientation=PDO::FETCH_ORI_NEXT,int $cursorOffset=0):mixed{return $this->db->order;}
    public function fetchAll(int $mode=PDO::FETCH_DEFAULT,mixed ...$args):array{return $this->db->rows;}
}
class RecipeV2 extends RecipeModel{public function __construct(PDO $db){$this->db=$db;}}
class OrderV2 extends OrderModel{public function __construct(PDO $db){$this->db=$db;}}
class CartV2 extends CartModel{
    public array $rows=[];
    public function __construct(){}
    public function items(int $customerId):array{return $this->rows;}
    protected function assertRecipeAvailability(array $items):void{}
}
$db=new PolicyPDO();$recipe=new RecipeV2($db);
$base=['menu_id'=>1,'bahan_baku_id'=>2,'jumlah'=>100,'satuan_resep'=>'gram','nama_bahan'=>'Tepung','satuan'=>'kg','stok'=>1,'stok_minimum'=>0.4,'archived_at'=>null,'lot_total'=>1,'usable'=>0.3];
$db->rows=[$base,array_replace($base,['bahan_baku_id'=>3,'nama_bahan'=>'Gula','stok'=>3,'usable'=>3,'lot_total'=>3])];
$p=$recipe->diagnostics([1=>10])[1];
checkV2($p['capacity']===3,'usable lots and conversion determine 3 portions');
checkV2($p['ingredients'][0]['nama_bahan']==='Tepung'&&$p['ingredients'][0]['status']==='Menipis','ingredient warnings first');
checkV2(abs($p['ingredients'][0]['deficit']-0.7)<0.0001,'need 0.7 kg to reach target');
checkV2($p['ingredients'][0]['bottleneck']&&abs($p['ingredients'][0]['expired']-0.7)<0.0001,'bottleneck and EXP shown');
checkV2($recipe->diagnostics([1=>0])[1]['capacity']===3,'reference zero does not limit capacity');
$db->rows=[array_replace($base,['usable'=>0])];checkV2($recipe->portionLimits()[1]===0,'all unusable stops sale');
$db->rows=[array_replace($base,['lot_total'=>2])];checkV2($recipe->portionLimits()[1]===0,'balance mismatch fails closed');
$cart=new CartV2();$cart->rows=[['id'=>1,'menu_id'=>1,'nama_produk'=>'Mie','foto'=>'','qty'=>3,'unit_price'=>10000,'subtotal'=>30000,'topping_id'=>null,'topping_name'=>null,'level_pedas'=>null,'status_aktif'=>1,'punya_topping'=>0,'topping_active'=>null,'topping_allowed'=>0,'punya_level_pedas'=>0,'stok'=>3,'stok_produk'=>0]];
checkV2($cart->checkoutItems(1)['qty']===3,'checkout ignores reference zero');
$db->queries=[];(new OrderV2($db))->stockOutForOrder(123);
checkV2(count($db->queries)===2&&str_contains($db->queries[1],'stock_processed_at=NOW()')&&!str_contains(implode(' ',$db->queries),'UPDATE stok_produk'),'new order marks processed without deducting legacy or reference stock');
$db->order['stock_processed_at']='2026-12-17 12:00:00';$db->queries=[];(new OrderV2($db))->stockOutForOrder(123);checkV2(count($db->queries)===1,'repeat processing is idempotent');
