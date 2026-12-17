<?php
$title = 'Blog & Berita';
require BASE_PATH.'/view/partials/header.php';
$editPost = null;
$defaultPublishDate = date('Y-m-d');
?>
<div class="admin-content">
  <?php if ($message = flash('success')): ?><div class="alert alert-success"><?=e($message)?></div><?php endif; ?>
  <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?=e($message)?></div><?php endif; ?>

  <section class="panel-card admin-blog-list-card">
    <div class="panel-header admin-blog-list-head">
      <button class="btn btn-primary" type="button" id="blogAddButton"><?=icon('plus')?> Tambah Blog</button>
    </div>

    <div class="table-responsive admin-table-wrap">
      <table class="table admin-table align-middle mb-0">
        <thead><tr><th>Artikel</th><th>Tanggal publikasi</th><th>Terakhir diubah</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php if (!$posts): ?>
          <tr><td colspan="4"><div class="empty-state"><strong>Belum ada artikel.</strong><span>Tekan Tambah Blog untuk menerbitkan informasi pertama.</span></div></td></tr>
        <?php endif; ?>
        <?php foreach ($posts as $post):
          $plain = trim(strip_tags((string)$post['isi']));
          preg_match('/^.{0,90}/us', $plain, $excerptMatch);
          $excerpt = $excerptMatch[0] ?? '';
          $payload = [
              'id' => (int)$post['id'],
              'judul' => (string)$post['judul'],
              'isi' => (string)$post['isi'],
              'tanggal_publikasi' => (string)$post['tanggal_publikasi'],
              'gambar' => (string)($post['gambar'] ?? ''),
              'gambar_url' => StoreLocationRules::imageUrl($post['gambar'] ?? ''),
          ];
        ?>
          <tr>
            <td>
              <div class="admin-blog-article-cell">
                <?php if ($blogPhotoUrl = StoreLocationRules::imageUrl($post['gambar'] ?? '')): ?>
                  <img src="<?=e($blogPhotoUrl)?>" alt="" loading="lazy">
                <?php else: ?>
                  <span class="admin-blog-thumb-placeholder"><?=icon('newspaper')?></span>
                <?php endif; ?>
                <div><strong><?=e($post['judul'])?></strong><small><?=e($excerpt . (strlen($plain) > strlen($excerpt) ? '…' : ''))?></small></div>
              </div>
            </td>
            <td><?=e($post['tanggal_publikasi'])?></td>
            <td><?=e($post['updated_at'] ?? $post['created_at'] ?? '—')?></td>
            <td class="text-end">
              <div class="table-actions admin-blog-actions">
                <a class="btn btn-sm btn-secondary-soft" href="<?=APP_URL?>/index.php?r=info/article&amp;slug=<?=e($post['slug'])?>" target="_blank" rel="noopener">Lihat</a>
                <button class="btn btn-sm btn-secondary-soft" type="button" data-blog-edit data-blog-payload='<?=e(json_encode($payload, JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP|JSON_UNESCAPED_UNICODE))?>'>Edit</button>
                <form method="post" action="<?=APP_URL?>/index.php?r=admin/blog-delete" data-confirm="Hapus artikel ini? Artikel tidak akan tampil lagi di website."><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)$post['id']?>"><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<div class="modal fade admin-crud-modal admin-blog-modal" id="blogEditorModal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="blogEditorTitle">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="admin-modal-head">
        <div>
          <span class="admin-modal-kicker">Konten website</span>
          <h2 id="blogEditorTitle">Tambah Blog</h2>
          <p id="blogEditorDescription" class="text-muted-custom mb-0">Buat artikel atau informasi yang akan dibaca pengunjung.</p>
        </div>
        <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup formulir"><?=icon('x')?></button>
      </div>
      <form method="post" enctype="multipart/form-data" action="<?=APP_URL?>/index.php?r=admin/blog-save" id="blogEditorForm">
        <?=csrf_field()?>
        <input type="hidden" name="id" id="blogPostId" value="">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label" for="blogTitle">Judul artikel</label>
              <input class="form-control" id="blogTitle" name="judul" maxlength="180" required placeholder="Contoh: Cerita dan menu terbaru Warung Maem Jadoel">
            </div>
            <div class="col-md-5">
              <label class="form-label" for="blogDate">Tanggal publikasi</label>
              <input class="form-control" type="date" id="blogDate" name="tanggal_publikasi" required value="<?=e($defaultPublishDate)?>">
            </div>
            <div class="col-md-7">
              <label class="form-label" for="blogImage">Gambar artikel</label>
              <input class="form-control" type="file" id="blogImage" name="gambar" accept="image/jpeg,image/png,image/webp">
              <small class="text-muted-custom">JPG, PNG, atau WEBP; maksimal 6 MB. Saat mengedit, kosongkan jika gambar tidak diganti.</small>
              <div class="admin-blog-image-preview" id="blogImagePreview" hidden>
                <img id="blogImagePreviewImg" src="" alt="Pratinjau gambar artikel">
                <span id="blogImagePreviewLabel">Pratinjau gambar</span>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label" for="blogContent">Deskripsi / isi artikel</label>
              <textarea class="form-control" id="blogContent" name="isi" rows="8" maxlength="12000" required placeholder="Tuliskan informasi dengan jelas untuk pengunjung..."></textarea>
              <small class="text-muted-custom">Gunakan paragraf yang jelas. Baris baru akan dipertahankan pada halaman artikel.</small>
            </div>
          </div>
        </div>
        <div class="form-actions admin-blog-form-actions">
          <button class="btn btn-secondary-soft" type="button" data-modal-close>Kembali</button>
          <button class="btn btn-primary" type="submit" id="blogSubmitButton">Terbitkan Blog</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('blogEditorModal');
  const form = document.getElementById('blogEditorForm');
  if (!modal || !form || !window.WMJ) return;
  // Pindahkan modal ke body agar backdrop dan z-index menutupi sidebar admin.
  document.body.appendChild(modal);

  const title = document.getElementById('blogEditorTitle');
  const description = document.getElementById('blogEditorDescription');
  const postId = document.getElementById('blogPostId');
  const titleInput = document.getElementById('blogTitle');
  const dateInput = document.getElementById('blogDate');
  const contentInput = document.getElementById('blogContent');
  const imageInput = document.getElementById('blogImage');
  const preview = document.getElementById('blogImagePreview');
  const previewImage = document.getElementById('blogImagePreviewImg');
  const previewLabel = document.getElementById('blogImagePreviewLabel');
  const submit = document.getElementById('blogSubmitButton');
  const defaultDate = <?=json_encode($defaultPublishDate)?>;
  let objectUrl = null;

  function showPreview(src, labelText) {
    if (!src) {
      preview.hidden = true;
      previewImage.removeAttribute('src');
      previewLabel.textContent = '';
      return;
    }
    previewImage.src = src;
    previewLabel.textContent = labelText || 'Pratinjau gambar';
    preview.hidden = false;
  }

  function resetEditor() {
    form.reset();
    postId.value = '';
    dateInput.value = defaultDate;
    title.textContent = 'Tambah Blog';
    description.textContent = 'Buat artikel atau informasi yang akan dibaca pengunjung.';
    submit.textContent = 'Terbitkan Blog';
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = null;
    showPreview('', '');
  }

  document.getElementById('blogAddButton')?.addEventListener('click', function () {
    resetEditor();
    WMJ.modal.open(modal);
  });

  document.querySelectorAll('[data-blog-edit]').forEach(function (button) {
    button.addEventListener('click', function () {
      let post;
      try { post = JSON.parse(button.getAttribute('data-blog-payload') || '{}'); }
      catch (error) { alert('Data artikel tidak dapat dibaca. Muat ulang halaman.'); return; }
      resetEditor();
      postId.value = String(post.id || '');
      titleInput.value = post.judul || '';
      dateInput.value = post.tanggal_publikasi || defaultDate;
      contentInput.value = post.isi || '';
      title.textContent = 'Edit Blog';
      description.textContent = 'Perbarui informasi artikel. Gambar lama tetap digunakan jika tidak memilih gambar baru.';
      submit.textContent = 'Simpan Perubahan';
      if (post.gambar_url) showPreview(post.gambar_url, 'Gambar saat ini');
      WMJ.modal.open(modal);
    });
  });

  imageInput?.addEventListener('change', function () {
    const file = imageInput.files && imageInput.files[0];
    if (!file) return;
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = URL.createObjectURL(file);
    showPreview(objectUrl, 'Gambar yang akan diunggah');
  });

  modal.addEventListener('wmj:hidden', function () {
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = null;
    showPreview('', '');
  });
});
</script>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
