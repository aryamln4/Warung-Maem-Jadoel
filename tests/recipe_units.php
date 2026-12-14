<?php
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/../model/AdminFormRules.php';
require __DIR__.'/../model/BaseModel.php';
require __DIR__.'/../model/LotModel.php';
require __DIR__.'/../model/RecipeModel.php';
function check($b,$m){if(!$b)throw new RuntimeException($m);echo "PASS $m\n";}

check(RecipeModel::toStockUnit(5,'ml','liter')===0.005,'5 ml converts to 0.005 liter stock');
check(RecipeModel::toStockUnit(150,'gram','kg')===0.15,'150 gram converts to 0.15 kg stock');
check(RecipeModel::toStockUnit(1.5,'kg','gram')===1500.0,'1.5 kg converts to 1500 gram stock');
check(RecipeModel::toStockUnit(2,'liter','ml')===2000.0,'2 liter converts to 2000 ml stock');
check(RecipeModel::isCompatibleUnit('butir','butir')&&!RecipeModel::isCompatibleUnit('butir','pcs'),'butir and pcs remain separate count units');
try{RecipeModel::toStockUnit(1,'liter','kg');throw new LogicException('cross-family unit accepted');}catch(RuntimeException $e){check(true,'volume cannot be converted into mass');}

class RecipePDO extends PDO {
    public bool $tx=false,$committed=false; public array $calls=[];
    function __construct(){}
    public function beginTransaction():bool{$this->tx=true;return true;}
    public function inTransaction():bool{return $this->tx;}
    public function commit():bool{$this->tx=false;$this->committed=true;return true;}
    public function rollBack():bool{$this->tx=false;return true;}
    public function prepare(string $query,array $options=[]):PDOStatement|false{return new RecipeStmt($this,$query);}
}
class RecipeStmt extends PDOStatement {
    function __construct(private RecipePDO $db,private string $sql){}
    public function execute(?array $params=null):bool{$this->db->calls[]=[$this->sql,$params];return true;}
    public function fetch(int $mode=PDO::FETCH_DEFAULT,int $cursorOrientation=PDO::FETCH_ORI_NEXT,int $cursorOffset=0):mixed {
        if(str_contains($this->sql,'SELECT satuan,archived_at'))return ['satuan'=>'kg','archived_at'=>null];
        return ['id'=>1];
    }
    public function fetchColumn(int $column=0):mixed{return 1;}
}
class TestRecipe extends RecipeModel {function __construct(PDO $db){$this->db=$db;}}
$rows=AdminFormRules::recipeRows(['1'],['5'],[''],['gram']);
check($rows[0]['jumlah']===5.0&&$rows[0]['satuan']==='gram','recipe form accepts quantity in selected recipe unit');
$db=new RecipePDO();(new TestRecipe($db))->save(1,$rows);
$insert=array_values(array_filter($db->calls,fn($call)=>str_starts_with($call[0],'INSERT INTO resep_produk')));
check($db->committed&&$insert[0][1]===[1,1,5.0,'gram',null],'recipe quantity and selected unit saved together');
$db=new RecipePDO();$rows[0]['satuan']='liter';
try{(new TestRecipe($db))->save(1,$rows);throw new LogicException('incompatible unit accepted');}catch(RuntimeException $e){check(!$db->committed&&!$db->tx,'incompatible unit rejected before recipe replacement');}
