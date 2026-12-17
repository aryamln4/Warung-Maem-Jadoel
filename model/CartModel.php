<?php
declare(strict_types=1);
/** Keranjang permanen per akun pelanggan. */
class CartModel extends BaseModel {
    public function cartId(int $customerId,
    bool $create = true): ?int {
        $s = $this->db->prepare("SELECT id FROM keranjang WHERE pelanggan_id=? LIMIT 1");
        $s->execute([$customerId]);
        $id = $s->fetchColumn();
        if ($id) return (int)$id;
        if (!$create) return null;
        $this->db->prepare("INSERT INTO keranjang(pelanggan_id) VALUES(?)")->execute([$customerId]);
        return (int)$this->db->lastInsertId();
    }
    public function items(int $customerId): array {
        $s = $this->db->prepare("SELECT ki.*,m.nama_produk,m.harga,m.foto,m.status_aktif,km.nama kategori,
                t.nama topping_name,t.harga_tambahan,t.status_aktif topping_active,m.punya_topping,m.punya_level_pedas, EXISTS(SELECT 1 FROM menu_topping mt WHERE mt.menu_id=m.id AND mt.topping_id=ki.topping_id) topping_allowed,COALESCE(sp.stok_acuan,sp.jumlah_stok,0) stok
            FROM keranjang_item ki
            JOIN keranjang k ON k.id=ki.keranjang_id
            JOIN menu m ON m.id=ki.menu_id
            JOIN kategori_menu km ON km.id=m.kategori_id
            LEFT JOIN topping t ON t.id=ki.topping_id
            LEFT JOIN stok_produk sp ON sp.menu_id=m.id
            WHERE k.pelanggan_id=?
            ORDER BY ki.id ASC");
        $s->execute([$customerId]);
        $rows = $s->fetchAll();
        $limits=$rows?(new RecipeModel())->portionLimits():[];
        foreach ($rows as &$r) {
            $r['stok_produk']=(int)$r['stok'];
            $r['stok']=max(0,$limits[(int)$r['menu_id']]??0);
            $r['unit_price'] = (float)$r['harga'] + (float)($r['harga_tambahan'] ?? 0);
            $r['subtotal'] = $r['unit_price'] * (int)$r['qty'];
        }
        unset($r);
        return $rows;
    }
    public function count(int $customerId): int {
        $s = $this->db->prepare("SELECT COALESCE(SUM(ki.qty),0) FROM keranjang_item ki JOIN keranjang k ON k.id=ki.keranjang_id WHERE k.pelanggan_id=?");
        $s->execute([$customerId]);
        return (int)$s->fetchColumn();
    }
    public function subtotal(int $customerId): float {
        $t = 0.0;
        foreach ($this->items($customerId) as $i) $t += (float)$i['subtotal'];
        return $t;
    }
    public function lockCustomerCart(int $customerId): void {
        $q=$this->db->prepare('SELECT id FROM pelanggan WHERE id=? FOR UPDATE'); $q->execute([$customerId]);
        if (!$q->fetchColumn()) throw new RuntimeException('Pelanggan tidak ditemukan.');
        $id=$this->cartId($customerId);
        $q=$this->db->prepare('SELECT id FROM keranjang WHERE id=? FOR UPDATE'); $q->execute([$id]); $q->fetchColumn();
    }
    private function change(int $customerId, callable $operation): void {
        $this->db->beginTransaction();
        try { $this->lockCustomerCart($customerId); $operation(); $this->db->commit(); }
        catch (Throwable $e) { if ($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
    public function add(int $customerId,int $menuId,int $qty,?int $toppingId,?int $level): void {
        $this->change($customerId,fn()=>$this->addUnlocked($customerId,$menuId,$qty,$toppingId,$level));
    }
    public function update(int $itemId,int $customerId,int $qty): void {
        $this->change($customerId,fn()=>$this->updateUnlocked($itemId,$customerId,$qty));
    }
    public function remove(int $itemId,int $customerId): void {
        $this->change($customerId,fn()=>$this->removeUnlocked($itemId,$customerId));
    }
    private function addUnlocked(int $customerId,
    int $menuId,
    int $qty,
    ?int $toppingId,
    ?int $level): void {
        if ($qty < 1 || $qty > 1000) throw new RuntimeException('Jumlah produk tidak valid.');
        $m = $this->db->prepare("SELECT m.*,COALESCE(sp.stok_acuan,sp.jumlah_stok,0) stok FROM menu m LEFT JOIN stok_produk sp ON sp.menu_id=m.id WHERE m.id=? AND m.status_aktif=1 LIMIT 1");
        $m->execute([$menuId]);
        $menu = $m->fetch();
        if (!$menu) throw new RuntimeException('Produk tidak tersedia.');
        $limits=(new RecipeModel())->portionLimits();
        $menu['stok']=max(0,$limits[$menuId]??0);
        if ((int)$menu['stok'] < $qty) throw new RuntimeException('Stok siap dipesan untuk '.$menu['nama_produk'].' hanya '.$menu['stok'].' porsi.');
        if (!(int)$menu['punya_topping']) $toppingId = null;
        if ($toppingId) {
            $t = $this->db->prepare("SELECT 1 FROM menu_topping mt JOIN topping t ON t.id=mt.topping_id WHERE mt.menu_id=? AND mt.topping_id=? AND t.status_aktif=1");
            $t->execute([$menuId,
            $toppingId]);
            if (!$t->fetchColumn()) throw new RuntimeException('Topping tidak valid untuk produk ini.');
        }
        if (!(int)$menu['punya_level_pedas']) $level = null;
        elseif ($level === null) throw new RuntimeException('Pilih level pedas.');
        if ($level !== null && ($level < 0 || $level > 5)) throw new RuntimeException('Level pedas tidak valid.');
        $cartId = $this->cartId($customerId);
        $sum=$this->db->prepare('SELECT COALESCE(SUM(qty),0) FROM keranjang_item WHERE keranjang_id=? AND menu_id=?');
        $sum->execute([$cartId,$menuId]);
        if ((int)$sum->fetchColumn()+$qty > (int)$menu['stok']) throw new RuntimeException('Total semua variasi melebihi stok tersedia.');
        $existing = $this->db->prepare("SELECT id,qty FROM keranjang_item WHERE keranjang_id=? AND menu_id=? AND topping_id <=> ? AND level_pedas <=> ? LIMIT 1");
        $existing->execute([$cartId,
        $menuId,
        $toppingId,
        $level]);
        $row = $existing->fetch();
        if ($row) {
            $newQty = (int)$row['qty'] + $qty;
            if ((int)$menu['stok'] < $newQty) throw new RuntimeException('Jumlah melebihi stok tersedia.');
            $this->db->prepare("UPDATE keranjang_item SET qty=? WHERE id=?")->execute([$newQty,
            (int)$row['id']]);
        }  else {
            $this->db->prepare("INSERT INTO keranjang_item(keranjang_id,menu_id,topping_id,level_pedas,qty) VALUES(?,?,?,?,?)")
            ->execute([$cartId,
            $menuId,
            $toppingId,
            $level,
            $qty]);
        }
    }
    private function updateUnlocked(int $itemId,
    int $customerId,
    int $qty): void {
        $qty = max(0,
        $qty);
        $s = $this->db->prepare("SELECT ki.id,ki.qty,ki.menu_id,ki.keranjang_id,m.status_aktif,COALESCE(sp.stok_acuan,sp.jumlah_stok,0) stok FROM keranjang_item ki JOIN keranjang k ON k.id=ki.keranjang_id JOIN menu m ON m.id=ki.menu_id LEFT JOIN stok_produk sp ON sp.menu_id=m.id WHERE ki.id=? AND k.pelanggan_id=?");
        $s->execute([$itemId,
        $customerId]);
        $row = $s->fetch();
        if (!$row) throw new RuntimeException('Item keranjang tidak ditemukan.');
        if ($qty === 0) {
            $this->removeUnlocked($itemId,
            $customerId);
            return;
        }
        $sum=$this->db->prepare('SELECT COALESCE(SUM(qty),0) FROM keranjang_item WHERE keranjang_id=? AND menu_id=? AND id<>?');
        $sum->execute([$row['keranjang_id'],$row['menu_id'],$itemId]);
        $other=(int)$sum->fetchColumn();
        $limits=(new RecipeModel())->portionLimits();
        $available=max(0,$limits[(int)$row['menu_id']]??0);
        // Pengurangan tetap dibolehkan walaupun stok baru turun drastis.
        if ($qty>(int)$row['qty'] && (!(int)$row['status_aktif'] || $other+$qty>$available)) throw new RuntimeException('Jumlah melebihi stok siap dipesan ('.$available.' porsi).');
        $this->db->prepare("UPDATE keranjang_item SET qty=? WHERE id=?")->execute([$qty,
        $itemId]);
    }
    private function removeUnlocked(int $itemId,
    int $customerId): void {
        $this->db->prepare("DELETE ki FROM keranjang_item ki JOIN keranjang k ON k.id=ki.keranjang_id WHERE ki.id=? AND k.pelanggan_id=?")
        ->execute([$itemId,
        $customerId]);
    }
    public function clear(int $customerId): void {
        $this->db->prepare("DELETE ki FROM keranjang_item ki JOIN keranjang k ON k.id=ki.keranjang_id WHERE k.pelanggan_id=?")
        ->execute([$customerId]);
    }
    protected function assertRecipeAvailability(array $items): void { (new RecipeModel())->assertIngredientsAvailable($items); }
    /** Bentuk data yang dipakai OrderModel::createOrder(). */
    public function checkoutItems(int $customerId): array {
        $items = [];
        $total = 0.0;
        $qty = 0;
        $perMenu=[]; $available=[];
        foreach ($this->items($customerId) as $i) {
            if (!(int)$i['status_aktif']) throw new RuntimeException('Produk tidak aktif. Hapus item dari keranjang.');
            if ($i['topping_id'] !== null && (!(int)$i['punya_topping'] || !(int)$i['topping_active'] || !(int)$i['topping_allowed'])) throw new RuntimeException('Topping berubah. Hapus dan pilih ulang produk.');
            if ((int)$i['punya_level_pedas'] && ($i['level_pedas']===null || $i['level_pedas']<0 || $i['level_pedas']>5)) throw new RuntimeException('Level pedas tidak valid.');
            if (!(int)$i['punya_level_pedas'] && $i['level_pedas']!==null) throw new RuntimeException('Variasi berubah. Pilih ulang produk.');
            if ((int)$i['qty']<1) throw new RuntimeException('Jumlah produk tidak valid.');
            $id=(int)$i['menu_id'];
            $perMenu[$id]=($perMenu[$id]??0)+(int)$i['qty'];
            $available[$id]=(int)$i['stok'];
            $items[] = [
            'menu_id' => (int)$i['menu_id'],
            'nama_produk' => $i['nama_produk'],
            'foto' => $i['foto'] ?? '',
            'qty' => (int)$i['qty'],
            'unit_price' => (float)$i['unit_price'],
            'subtotal' => (float)$i['subtotal'],
            'topping_id' => $i['topping_id'] !== null ? (int)$i['topping_id'] : null,
            'topping_name' => $i['topping_name'] ?? null,
            'level_pedas' => $i['level_pedas'] !== null ? (int)$i['level_pedas'] : null,
            'is_gratis' => 0,
            ];
            $total += (float)$i['subtotal'];
            $qty += (int)$i['qty'];
        }
        if ($items) $this->assertRecipeAvailability($items);
        foreach ($perMenu as $id=>$n) if($n>$available[$id]) throw new RuntimeException('Jumlah melebihi stok siap dipesan. Kurangi jumlah di keranjang.');
        return ['items' => $items,
        'total' => $total,
        'qty' => $qty];
    }
}
