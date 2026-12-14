<?php
declare(strict_types=1);

final class AdminBlogController extends AdminBaseController {
    public function index(): void {
        $this->guard();
        $model = new BlogModel();
        $posts = $model->all();
        $editPost = !empty($_GET['edit']) ? $model->find((int)$_GET['edit']) : null;
        $title = 'Blog & Berita';
        require BASE_PATH.'/view/admin/blog.php';
    }

    public function save(): void {
        $this->guard();
        verify_csrf();
        $model = new BlogModel();
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $existing = $id ? $model->find($id) : null;
        if ($id && !$existing) {
            flash('error', 'Artikel tidak ditemukan.');
            redirect(APP_URL.'/index.php?r=admin/blog');
        }
        $newPath = null;
        try {
            $judul = AdminFormRules::text($_POST['judul'] ?? '', 180, true);
            $isi = AdminFormRules::text($_POST['isi'] ?? '', 12000, true);
            $tanggal = AdminFormRules::date($_POST['tanggal_publikasi'] ?? null);
            if (!$tanggal) throw new RuntimeException('Tanggal publikasi wajib diisi.');
            $slug = BlogModel::slug($judul);
            $slug .= '-' . ($id ?: bin2hex(random_bytes(3)));
            $gambar = $existing['gambar'] ?? null;
            $file = $_FILES['gambar'] ?? [];
            $uploadError = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
            if ($uploadError !== UPLOAD_ERR_NO_FILE) {
                if ($uploadError !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) throw new RuntimeException('Gambar gagal diunggah. Pilih ulang file gambar.');
                if ((int)($file['size'] ?? 0) > MAX_IMAGE_UPLOAD_BYTES) throw new RuntimeException('Ukuran gambar maksimal 6 MB.');
                $mime = uploaded_image_mime($file);
                $extensions = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                if (!isset($extensions[$mime])) throw new RuntimeException('Gambar harus JPG, PNG, atau WEBP.');
                $dir = BASE_PATH.'/public/assets/uploads/blog';
                if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) throw new RuntimeException('Folder gambar blog tidak dapat dibuat.');
                if (!is_writable($dir)) throw new RuntimeException('Folder gambar blog tidak dapat ditulis.');
                $filename = 'blog-'.bin2hex(random_bytes(12)).'.'.$extensions[$mime];
                $newPath = $dir.'/'.$filename;
                if (!move_uploaded_file($file['tmp_name'], $newPath)) throw new RuntimeException('Gambar blog gagal disimpan.');
                $gambar = 'assets/uploads/blog/'.$filename;
            }
            $model->save(['judul'=>$judul,'isi'=>$isi,'tanggal_publikasi'=>$tanggal,'slug'=>$slug,'gambar'=>$gambar], $id);
            if ($newPath && !empty($existing['gambar'])) $this->deleteLocalImage((string)$existing['gambar']);
            flash('success', $id ? 'Artikel berhasil diperbarui.' : 'Artikel berhasil ditambahkan.');
        } catch (Throwable $e) {
            if ($newPath && is_file($newPath)) @unlink($newPath);
            flash('error', $e instanceof PDOException ? 'Artikel gagal disimpan. Periksa koneksi database dan slug.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/blog');
    }

    public function delete(): void {
        $this->guard();
        verify_csrf();
        try {
            $model = new BlogModel();
            $id = (int)($_POST['id'] ?? 0);
            if ($id < 1 || !$model->find($id)) throw new RuntimeException('Artikel tidak ditemukan.');
            $image = $model->delete($id);
            if ($image) $this->deleteLocalImage($image);
            flash('success', 'Artikel berhasil dihapus.');
        } catch (Throwable $e) {
            flash('error', 'Artikel gagal dihapus.');
        }
        redirect(APP_URL.'/index.php?r=admin/blog');
    }

    private function deleteLocalImage(string $relative): void {
        $prefix = 'assets/uploads/blog/';
        if (!str_starts_with($relative, $prefix)) return;
        $name = basename($relative);
        $path = BASE_PATH.'/public/'.$prefix.$name;
        if (is_file($path)) @unlink($path);
    }
}
