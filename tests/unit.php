<?php
declare(strict_types=1);
if (PHP_SAPI!=='cli') exit;
require __DIR__.'/../model/OrderRules.php';
require __DIR__.'/../model/BaseModel.php';
require __DIR__.'/../model/ShippingModel.php';
require __DIR__.'/../model/CartModel.php';
require __DIR__.'/../model/LotModel.php';
function check(bool $ok,string $name): void { if (!$ok) throw new RuntimeException('FAIL '.$name); echo "PASS $name\n"; }
check(OrderRules::canMove('DELIVERY','DITERIMA','DIPROSES'),'delivery accepted order can start processing');
check(OrderRules::canMove('TAKEAWAY','DITERIMA','DIPROSES'),'takeaway accepted order can start processing');
check(OrderRules::canMove('DINE_IN','DITERIMA','DIPROSES'),'dine-in accepted order can start processing');
check(!OrderRules::canMove('DELIVERY','MENUNGGU_KONFIRMASI','DIPROSES'),'order cannot skip admin acceptance');
check(ShippingModel::isWithinDeliveryLimit(10.00),'delivery distance exactly 10 km accepted');
check(!ShippingModel::isWithinDeliveryLimit(10.01),'delivery distance above 10 km rejected');
check(!ShippingModel::isWithinDeliveryLimit(0.00),'zero distance rejected');
check(ShippingModel::quoteForDistance(1.00)['ongkir']===10000.0,'delivery tariff first 1 km is Rp10,000');
check(ShippingModel::quoteForDistance(1.50)['ongkir']===12000.0,'delivery tariff 1.5 km is Rp12,000');
check(ShippingModel::quoteForDistance(2.00)['ongkir']===14000.0,'delivery tariff 2 km is Rp14,000');
check(ShippingModel::quoteForDistance(10.00)['ongkir']===46000.0,'delivery tariff 10 km is Rp46,000');
check(ShippingModel::quoteForDistance(1.20)['ongkir']===12000.0,'distance between tariff bands rounds up to next 500 m');
try { ShippingModel::quoteForDistance(10.01); check(false,'delivery tariff rejects distance above 10 km'); } catch (RuntimeException $e) { check(true,'delivery tariff rejects distance above 10 km'); }
check(OrderRules::canMove('DELIVERY','DIPROSES','SIAP_DIANTAR'),'delivery ready step valid');
check(!OrderRules::canMove('DELIVERY','DIPROSES','DIKIRIM'),'delivery cannot skip ready-to-send step');
check(OrderRules::canMove('DELIVERY','SIAP_DIANTAR','DIKIRIM'),'delivery sent step valid');
check(OrderRules::canMove('TAKEAWAY','DIPROSES','SIAP_DIAMBIL'),'takeaway ready step valid');
check(OrderRules::canMove('TAKEAWAY','SIAP_DIAMBIL','SELESAI'),'takeaway completion valid');
check(OrderRules::canMove('DINE_IN','SIAP_DISAJIKAN','SELESAI'),'dine-in final confirmation valid');
check(OrderRules::canMove('DELIVERY','DIKIRIM','SELESAI'),'delivery final confirmation valid');
check(!OrderRules::canMove('DELIVERY','SIAP_DIANTAR','SELESAI'),'delivery cannot be completed before dispatch');
check(OrderRules::canMove('DELIVERY','DIKEMAS','DIKIRIM'),'legacy delivery packed status can be dispatched');
check(OrderRules::canMove('DINE_IN','DIKEMAS','SELESAI'),'legacy dine-in packed status can be finalized');
check(OrderRules::boardStage('DIPROSES')==='proses','processing orders stay in processing column');
check(OrderRules::boardStage('SIAP_DIANTAR')==='selesai','ready delivery moves to final board column');
check(OrderRules::boardStage('SIAP_DIAMBIL')==='selesai','ready takeaway moves to final board column');
check(OrderRules::boardStage('SIAP_DISAJIKAN')==='selesai','ready dine-in moves to final board column');
check(OrderRules::boardStage('SELESAI')==='arsip','completed orders leave the active board');
check(OrderRules::boardStage('DIBATALKAN')==='arsip','cancelled orders leave the active board');
check(OrderRules::canMove('DINE_IN','DIPROSES','SIAP_DISAJIKAN'),'dine-in ready step valid');
check(!OrderRules::canMove('DINE_IN','DIPROSES','SELESAI'),'dine-in cannot skip the ready confirmation step');
check(OrderRules::canMove('DINE_IN','SIAP_DISAJIKAN','SELESAI'),'legacy dine-in ready order can still complete');
check(OrderRules::canMove('DINE_IN','DISAJIKAN','SELESAI'),'legacy dine-in served order can still complete');
check(!OrderRules::canMove('DINE_IN','SELESAI','DIPROSES'),'terminal status cannot reopen');
check(!OrderRules::canMove('INVALID','DIPROSES','SELESAI'),'unknown type rejected');
check(OrderRules::canCancel(['status_pesanan'=>'DIPROSES','metode_bayar'=>'QRIS','status_pembayaran'=>'TERVERIFIKASI']),'paid QRIS can be cancelled while processing');
check(OrderRules::canCancel(['status_pesanan'=>'DITERIMA','metode_bayar'=>'QRIS','status_pembayaran'=>'TERVERIFIKASI']),'paid QRIS can be cancelled before processing starts');
check(!OrderRules::canCancel(['status_pesanan'=>'DIPROSES','metode_bayar'=>'TUNAI','status_pembayaran'=>'TERVERIFIKASI']),'confirmed cash is not refundable in this flow');
check(OrderRules::canCancel(['status_pesanan'=>'MENUNGGU_PEMBAYARAN','metode_bayar'=>'QRIS','status_pembayaran'=>'MENUNGGU']),'unpaid QRIS can be cancelled');
check(!OrderRules::canCancel(['status_pesanan'=>'SIAP_DIANTAR','metode_bayar'=>'QRIS','status_pembayaran'=>'TERVERIFIKASI']),'ready delivery cannot be cancelled by customer');
check(!OrderRules::canCancel(['status_pesanan'=>'SELESAI','metode_bayar'=>'QRIS','status_pembayaran'=>'TERVERIFIKASI']),'completed order cannot be cancelled');
class FixtureCart extends CartModel {
    public array $rows=[];
    public function __construct() {}
    public function items(int $customerId): array { return $this->rows; }
    protected function assertRecipeAvailability(array $items): void { /* Test fixture isolates product validation. */ }
}
$c=new FixtureCart();
$sample=['id'=>1,'menu_id'=>1,'nama_produk'=>'Mie','foto'=>'','qty'=>7,'unit_price'=>10000,'subtotal'=>70000,'topping_id'=>null,'topping_name'=>null,'level_pedas'=>1,'status_aktif'=>1,'punya_topping'=>1,'topping_active'=>null,'topping_allowed'=>0,'punya_level_pedas'=>1,'stok'=>10];
$c->rows=[$sample,array_replace($sample,['id'=>2,'qty'=>3,'subtotal'=>30000,'level_pedas'=>3])];
check($c->checkoutItems(1)['qty']===10,'aggregate exact stock allowed');
check($c->checkoutItems(1)['total']===100000.0,'server price subtotal');
$c->rows[1]['qty']=6;
try { $c->checkoutItems(1); check(false,'aggregate overstock'); } catch(RuntimeException $e){check(str_contains($e->getMessage(),'melebihi stok'),'aggregate overstock rejected');}
$c->rows= [array_replace($sample,['topping_id'=>99])];
try { $c->checkoutItems(1); check(false,'invalid topping'); } catch(RuntimeException $e){check(str_contains($e->getMessage(),'Topping'),'invalid topping rejected');}
$c->rows=[array_replace($sample,['level_pedas'=>6])];
try { $c->checkoutItems(1); check(false,'invalid level'); } catch(RuntimeException $e){check(str_contains($e->getMessage(),'Level'),'invalid level rejected');}
$c->rows=[array_replace($sample,['status_aktif'=>0])];
try { $c->checkoutItems(1); check(false,'inactive'); } catch(RuntimeException $e){check(str_contains($e->getMessage(),'tidak aktif'),'inactive product rejected');}
// Test actual lot allocation method using a scripted PDO double. SQL/locking still needs MySQL.
class FakeStatement extends PDOStatement {
    public function __construct(private FakePDO $db,private string $sql) {}
    public function execute(?array $params=null): bool { if(str_starts_with($this->sql,'UPDATE')) $this->db->updates[]=$params; return true; }
    public function fetchAll(int $mode=PDO::FETCH_DEFAULT,mixed ...$args): array {return [['id'=>1,'sisa'=>2.5],['id'=>2,'sisa'=>5.0]];}
    public function rowCount(): int{return 1;}
}
class FakePDO extends PDO {
    public array $updates=[]; public array $queries=[];
    public function __construct(){}
    public function inTransaction(): bool{return true;}
    public function prepare(string $query,array $options=[]): PDOStatement|false {$this->queries[]=$query;return new FakeStatement($this,$query);}
}
class FixtureLot extends LotModel { public function __construct(PDO $db){$this->db=$db;} }
$db=new FakePDO(); $lot=new FixtureLot($db); $lot->consume(1,4,true);
check($db->updates===[[2.5,1,2.5],[1.5,2,1.5]],'lot consume first expiring then next (fixture)');
check(str_contains($db->queries[0],'kedaluwarsa>=?') && str_contains($db->queries[0],'FOR UPDATE'),'lot production query excludes expired and locks rows');
try {$lot->consume(1,8,true);check(false,'insufficient lot');}catch(RuntimeException $e){check(str_contains($e->getMessage(),'tidak cukup'),'insufficient lot throws for transaction rollback');}
