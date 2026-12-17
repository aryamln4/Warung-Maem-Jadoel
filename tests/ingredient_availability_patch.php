<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/../model/BaseModel.php';
require __DIR__.'/../model/RecipeModel.php';
function verify(bool $ok,string $name): void {
    if(!$ok) throw new RuntimeException('FAIL '.$name);
    echo 'PASS '.$name.PHP_EOL;
}
class AvailabilityPDO extends PDO {
    public array $rows=[];
    public array $params=[];
    public function __construct(){}
    public function prepare(string $query,array $options=[]): PDOStatement|false {
        return new AvailabilityStatement($this);
    }
}
class AvailabilityStatement extends PDOStatement {
    public function __construct(private AvailabilityPDO $db){}
    public function execute(?array $params=null): bool {$this->db->params=$params??[];return true;}
    public function fetchAll(int $mode=PDO::FETCH_DEFAULT,mixed ...$args): array {return $this->db->rows;}
}
class AvailabilityRecipe extends RecipeModel {
    public function __construct(PDO $db){$this->db=$db;}
}
$db=new AvailabilityPDO();
$base=['menu_id'=>1,'bahan_baku_id'=>7,'jumlah'=>2,'satuan_resep'=>'pcs','nama_bahan'=>'Bakso','satuan'=>'pcs','stok'=>10,'archived_at'=>null,'lot_total'=>10,'usable'=>4];
$db->rows=[$base,array_replace($base,['menu_id'=>2])];
$r=new AvailabilityRecipe($db);
verify($r->portionLimits()===[1=>2,2=>2],'EXP ignored, capacity capped by usable lots');
verify($db->params===[date('Y-m-d')],'business date bound');
$r->assertIngredientsAvailable([['menu_id'=>1,'qty'=>1],['menu_id'=>2,'qty'=>1]]);
try{$r->assertIngredientsAvailable([['menu_id'=>1,'qty'=>2],['menu_id'=>2,'qty'=>1]]);throw new LogicException('Missing shortage');}catch(RuntimeException $e){verify(str_contains($e->getMessage(),'Bakso')&&str_contains($e->getMessage(),'6 pcs'),'shared stock aggregate shortage');}
$db->rows=[array_replace($base,['satuan'=>'kg','satuan_resep'=>'gram','jumlah'=>100,'usable'=>0.3,'stok'=>0.3,'lot_total'=>0.3])];
verify($r->portionLimits()===[1=>3],'fractional stock conversion without float off-by-one');
$db->rows=[array_replace($base,['lot_total'=>5])];
verify($r->portionLimits()===[1=>0],'mismatched master and lots fail closed');
$db->rows=[array_replace($base,['archived_at'=>'2026-12-01'])];
verify($r->portionLimits()===[1=>0],'archived ingredients fail closed');
$db->rows=[];
try{$r->assertIngredientsAvailable([['menu_id'=>9,'qty'=>1]]);throw new LogicException('Missing recipe check');}catch(RuntimeException $e){verify(str_contains($e->getMessage(),'Resep'),'missing recipe fails closed');}
