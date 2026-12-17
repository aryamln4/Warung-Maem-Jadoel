<?php
declare(strict_types=1);
class MenuModel extends BaseModel {
    public function allForAdmin(): array {
        return $this->db->query("SELECT m.*, k.nama kategori FROM menu m JOIN kategori_menu k ON k.id=m.kategori_id ORDER BY m.status_aktif DESC, k.nama, m.nama_produk, m.id")->fetchAll();
    }
    public function setActive(int $id,
    int $active): void {
        $this->db->prepare("UPDATE menu SET status_aktif=? WHERE id=?")->execute([$active,
        $id]);
    }
    public function deletePermanently(int $id): void {
        $check=$this->db->prepare("SELECT (SELECT COUNT(*) FROM detail_transaksi WHERE menu_id=?) AS transaksi_ref, (SELECT COUNT(*) FROM bonus_produk WHERE menu_id=?) AS bonus_ref FROM menu WHERE id=?");
        $check->execute([$id,
        $id,
        $id]);
        $row=$check->fetch();
        if(!$row) throw new RuntimeException('Produk tidak ditemukan.');
        if((int)$row['transaksi_ref']>0) throw new RuntimeException('Produk sudah dipakai pada transaksi sehingga tidak dapat dihapus permanen. Gunakan Arsip.');
        if((int)$row['bonus_ref']>0) throw new RuntimeException('Produk masih dipakai sebagai produk bonus. Hapus konfigurasi bonus terlebih dahulu atau gunakan Arsip.');
        $this->db->beginTransaction();
        try {
            $this->db->prepare("DELETE FROM menu WHERE id=?")->execute([$id]);
            $this->db->commit();
        }  catch(Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    public function saveCategory(string $name,
    ?int $id=null): void {
        if($id){
            $exists=$this->db->prepare('SELECT id FROM kategori_menu WHERE id=? LIMIT 1');
            $exists->execute([$id]);
            if(!$exists->fetchColumn()) throw new RuntimeException('Kategori tidak ditemukan.');
            $this->db->prepare("UPDATE kategori_menu SET nama=? WHERE id=?")->execute([$name,
            $id]);
        } else{
            $this->db->prepare("INSERT INTO kategori_menu(nama) VALUES(?)")->execute([$name]);
        }
    }
    public function deleteCategory(int $id): void {
        $this->db->prepare("DELETE FROM kategori_menu WHERE id=?")->execute([$id]);
    }
    public function saveTopping(string $name,
    float $price,
    ?int $id=null): void {
        if($id){
            $exists=$this->db->prepare('SELECT id FROM topping WHERE id=? LIMIT 1');
            $exists->execute([$id]);
            if(!$exists->fetchColumn()) throw new RuntimeException('Topping tidak ditemukan.');
            $this->db->prepare("UPDATE topping SET nama=?,harga_tambahan=? WHERE id=?")->execute([$name,
            $price,
            $id]);
        } else{
            $this->db->prepare("INSERT INTO topping(nama,harga_tambahan,status_aktif) VALUES(?,?,1)")->execute([$name,
            $price]);
        }
    }
    public function deleteTopping(int $id): void {
        $this->db->beginTransaction();
        try {
            $q=$this->db->prepare('SELECT id FROM topping WHERE id=? FOR UPDATE');$q->execute([$id]);
            if (!$q->fetchColumn()) throw new RuntimeException('Topping tidak ditemukan.');
            $q=$this->db->prepare('SELECT COUNT(*) FROM menu_topping WHERE topping_id=?');$q->execute([$id]);
            if ((int)$q->fetchColumn()>0) throw new RuntimeException('Topping masih dipakai produk.');
            $this->db->prepare("DELETE FROM topping WHERE id=?")->execute([$id]);$this->db->commit();
        } catch(Throwable $e) { if($this->db->inTransaction())$this->db->rollBack();throw $e; }
    }
    public function allActive(): array {
        $rows=$this->db->query("SELECT m.*, k.nama kategori, COALESCE(s.stok_acuan,s.jumlah_stok,0) stok
            FROM menu m
            JOIN kategori_menu k ON k.id=m.kategori_id
            LEFT JOIN stok_produk s ON s.menu_id=m.id
            WHERE m.status_aktif=1
            ORDER BY k.nama,m.nama_produk,m.id")->fetchAll();
        return $this->applyIngredientLimits($rows);

    }
    public function byId(int $id): ?array {
        $s=$this->db->prepare("SELECT m.*,k.nama kategori FROM menu m JOIN kategori_menu k ON k.id=m.kategori_id WHERE m.id=?");
        $s->execute([$id]);
        return $s->fetch()?:null;
    }
    public function toppingsFor(int $menuId): array {
        $s=$this->db->prepare("SELECT t.* FROM topping t JOIN menu_topping mt ON mt.topping_id=t.id WHERE mt.menu_id=? AND t.status_aktif=1 ORDER BY t.nama");
        $s->execute([$menuId]);
        return $s->fetchAll();
    }
    public function toppingsGrouped(): array {
        $rows = $this->db->query("SELECT mt.menu_id,t.* FROM menu_topping mt JOIN topping t ON t.id=mt.topping_id WHERE t.status_aktif=1 ORDER BY t.nama")->fetchAll();
        $result = [];
        foreach ($rows as $row) $result[(int)$row['menu_id']][] = $row;
        return $result;
    }
    public function categories(): array {
        return $this->db->query("SELECT * FROM kategori_menu ORDER BY nama")->fetchAll();
    }
    public function save(array $d,
    ?int $id=null): int {
        if ($id) {
            $s=$this->db->prepare("UPDATE menu SET kategori_id=?,nama_produk=?,deskripsi=?,satuan=?,harga=?,punya_topping=?,punya_level_pedas=?,foto=? WHERE id=?");
            $s->execute([$d['kategori_id'],
            $d['nama_produk'],
            $d['deskripsi']?:null,
            ($d['satuan']??'')?:null,
            $d['harga'],
            $d['punya_topping'],
            $d['punya_level_pedas'],
            $d['foto']?:null,
            $id]);
            return $id;
        }
        $s=$this->db->prepare("INSERT INTO menu(kategori_id,nama_produk,deskripsi,satuan,harga,punya_topping,punya_level_pedas,foto) VALUES(?,?,?,?,?,?,?,?)");
        $s->execute([$d['kategori_id'],
        $d['nama_produk'],
        $d['deskripsi']?:null,
        ($d['satuan']??'')?:null,
        $d['harga'],
        $d['punya_topping'],
        $d['punya_level_pedas'],
        $d['foto']?:null]);
        $id=(int)$this->db->lastInsertId();
        $this->db->prepare("INSERT INTO stok_produk(menu_id,jumlah_stok,stok_minimum,stok_acuan) VALUES(?,0,5,?)")->execute([$id,
        (int)$d['stok_awal']]);
        return $id;
    }
    public function syncToppings(int $menuId,
    array $ids): void {
        $this->db->prepare("DELETE FROM menu_topping WHERE menu_id=?")->execute([$menuId]);
        $s=$this->db->prepare("INSERT INTO menu_topping(menu_id,topping_id) VALUES(?,?)");
        foreach(array_unique(array_map('intval',
        $ids)) as $id) $s->execute([$menuId,
        $id]);
    }
    public function toppings(): array {
        return $this->db->query("SELECT * FROM topping WHERE status_aktif=1 ORDER BY nama")->fetchAll();
    }
    /**
     * Tiga menu terlaris untuk ditampilkan pada landing page.
     * Peringkat dihitung dari jumlah unit pada transaksi yang sudah selesai
     * dan pembayarannya terverifikasi. Item bonus/gratis tidak dihitung sebagai
     * pembelian. Produk yang sudah dinonaktifkan tidak ditampilkan.
     */
    public function featured(): array {
        $sql = "SELECT
                    m.*,
                    k.nama AS kategori,
<<<<<<< HEAD
                    COALESCE(s.stok_acuan,s.jumlah_stok,0) AS stok,
=======
                    COALESCE(s.jumlah_stok, 0) AS stok,
>>>>>>> 01e450680330031312bf446accb83fecf92c944b
                    sales.total_terjual,
                    sales.jumlah_transaksi
                FROM (
                    SELECT
                        dt.menu_id,
                        SUM(dt.qty) AS total_terjual,
                        COUNT(DISTINCT t.id) AS jumlah_transaksi
                    FROM detail_transaksi dt
                    INNER JOIN transaksi_penjualan t ON t.id = dt.transaksi_id
                    WHERE t.status_pesanan = 'SELESAI'
                      AND t.status_pembayaran = 'TERVERIFIKASI'
                      AND COALESCE(dt.is_gratis, 0) = 0
                    GROUP BY dt.menu_id
                ) sales
                INNER JOIN menu m ON m.id = sales.menu_id
                INNER JOIN kategori_menu k ON k.id = m.kategori_id
                LEFT JOIN stok_produk s ON s.menu_id = m.id
                WHERE m.status_aktif = 1
                ORDER BY sales.total_terjual DESC,
                         sales.jumlah_transaksi DESC,
                         m.nama_produk ASC,
                         m.id ASC
                LIMIT 3";

<<<<<<< HEAD
        return $this->applyIngredientLimits($this->db->query($sql)->fetchAll());
    }

    protected function ingredientLimits(): array { return (new RecipeModel())->portionLimits(); }

    private function applyIngredientLimits(array $rows): array {
        $limits=$this->ingredientLimits();
        foreach ($rows as &$row) {
            $row['stok_produk']=(int)($row['stok']??0);
            $row['stok']=max(0,$limits[(int)$row['id']]??0);
        }
        unset($row);
        return $rows;
=======
        return $this->db->query($sql)->fetchAll();
>>>>>>> 01e450680330031312bf446accb83fecf92c944b
    }
}
