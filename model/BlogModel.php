<?php
declare(strict_types=1);

final class BlogModel extends BaseModel {
    public function all(): array {
        return $this->db->query("SELECT b.*, u.username AS nama_admin FROM blog_posts b LEFT JOIN users u ON u.id=b.created_by ORDER BY b.tanggal_publikasi DESC,b.id DESC")->fetchAll();
    }

    public function published(int $limit = 30): array {
        $limit = max(1, min(100, $limit));
        // Gunakan tanggal aplikasi (APP_TIMEZONE, default Asia/Jakarta), bukan
        // CURDATE() milik server MySQL yang zona waktunya dapat berbeda pada hosting.
        $today = date('Y-m-d');
        $q = $this->db->prepare(
            "SELECT * FROM blog_posts
             WHERE tanggal_publikasi <= ?
             ORDER BY tanggal_publikasi DESC, id DESC
             LIMIT {$limit}"
        );
        $q->execute([$today]);
        return $q->fetchAll();
    }

    public function find(int $id): ?array {
        $q = $this->db->prepare('SELECT * FROM blog_posts WHERE id=? LIMIT 1');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function findBySlug(string $slug): ?array {
        $q = $this->db->prepare(
            'SELECT * FROM blog_posts WHERE slug=? AND tanggal_publikasi<=? LIMIT 1'
        );
        $q->execute([$slug, date('Y-m-d')]);
        return $q->fetch() ?: null;
    }

    public function save(array $data, ?int $id = null): int {
        $title = AdminFormRules::text($data['judul'] ?? '', 180, true);
        $content = AdminFormRules::text($data['isi'] ?? '', 12000, true);
        $date = AdminFormRules::date($data['tanggal_publikasi'] ?? null);
        if (!$date) throw new RuntimeException('Tanggal publikasi wajib diisi.');
        $slug = trim((string)($data['slug'] ?? ''));
        if ($slug === '') throw new RuntimeException('Slug artikel tidak valid.');
        if ($id) {
            $this->db->prepare('UPDATE blog_posts SET judul=?,slug=?,isi=?,tanggal_publikasi=?,gambar=? WHERE id=?')
                ->execute([$title, $slug, $content, $date, $data['gambar'] ?: null, $id]);
            return $id;
        }
        $this->db->prepare('INSERT INTO blog_posts(judul,slug,isi,tanggal_publikasi,gambar,created_by) VALUES(?,?,?,?,?,?)')
            ->execute([$title, $slug, $content, $date, $data['gambar'] ?: null, !empty($_SESSION['admin_id']) ? (int)$_SESSION['admin_id'] : null]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): ?string {
        $row = $this->find($id);
        if (!$row) return null;
        $this->db->prepare('DELETE FROM blog_posts WHERE id=?')->execute([$id]);
        return $row['gambar'] ?: null;
    }

    public static function slug(string $title): string {
        $ascii = function_exists('iconv') ? iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $title) : $title;
        $slug = strtolower((string)($ascii === false ? $title : $ascii));
        $slug = trim((string)preg_replace('/[^a-z0-9]+/', '-', $slug), '-');
        return $slug !== '' ? substr($slug, 0, 150) : 'artikel';
    }
}
