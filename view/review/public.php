<?php
$title = 'Ulasan Pelanggan';
require BASE_PATH.'/view/partials/header.php';
?>
<main class="public-reviews-page">
  <div class="public-reviews-shell">
    <header class="public-reviews-heading">
      <span class="landing-eyebrow">PENGALAMAN PELANGGAN</span>
      <h1>Ulasan pelanggan.</h1>
      <p>Pengalaman pelanggan yang telah menyelesaikan pesanan di Warung Maem Jadoel.</p>
    </header>

    <section class="public-reviews-summary" aria-label="Ringkasan ulasan pelanggan">
      <div class="public-reviews-average">
        <strong><?= $totalReviews > 0 ? number_format($averageRating, 1, ',', '.') : '—' ?></strong>
        <span class="landing-stars" aria-label="Rata-rata rating">
          <?php $filledStars = (int)round($averageRating); ?>
          <?= str_repeat(icon('star'), $filledStars) ?><?= str_repeat(icon('star', ['class'=>'is-empty']), 5 - $filledStars) ?>
        </span>
        <small>Rata-rata penilaian</small>
      </div>
      <div class="public-reviews-total"><strong><?= number_format($totalReviews, 0, ',', '.') ?></strong><small>ulasan ditampilkan</small></div>
    </section>

    <?php if (!$reviews): ?>
      <div class="public-reviews-empty">
        <span><?= icon('message-square') ?></span>
        <h2>Belum ada ulasan yang ditampilkan.</h2>
        <p>Ulasan pelanggan akan muncul di halaman ini setelah dikirim dan ditampilkan oleh sistem.</p>
        <a class="landing-btn landing-btn-dark" href="<?=APP_URL?>/index.php?r=public/menu">Lihat semua menu</a>
      </div>
    <?php else: ?>
      <section class="public-reviews-grid" aria-label="Daftar ulasan pelanggan">
        <?php foreach ($reviews as $review): ?>
          <article class="public-review-card">
            <div class="public-review-card-top">
              <div class="landing-stars" aria-label="Rating <?= (int)$review['rating'] ?> dari 5">
                <?= str_repeat(icon('star'), (int)$review['rating']) ?><?= str_repeat(icon('star', ['class'=>'is-empty']), 5 - (int)$review['rating']) ?>
              </div>
              <time datetime="<?=e(date('Y-m-d', strtotime($review['created_at'])))?>"><?=e(date('d M Y', strtotime($review['created_at'])))?></time>
            </div>
            <p>“<?=nl2br(e($review['komentar'] ?: 'Pelanggan memberikan rating tanpa komentar.'))?>”</p>
            <strong><?=e($review['nama'])?></strong>
            <small>Pelanggan Warung Maem Jadoel</small>
          </article>
        <?php endforeach; ?>
      </section>

      <?php if ($totalPages > 1): ?>
        <nav class="public-reviews-pagination" aria-label="Halaman ulasan">
          <?php if ($page > 1): ?><a href="<?=APP_URL?>/index.php?r=info/reviews&amp;page=<?=$page-1?>" rel="prev"><?=icon('chevron-left')?> Sebelumnya</a><?php else: ?><span class="is-disabled"><?=icon('chevron-left')?> Sebelumnya</span><?php endif; ?>
          <span>Halaman <?=$page?> dari <?=$totalPages?></span>
          <?php if ($page < $totalPages): ?><a href="<?=APP_URL?>/index.php?r=info/reviews&amp;page=<?=$page+1?>" rel="next">Berikutnya <?=icon('chevron-right')?></a><?php else: ?><span class="is-disabled">Berikutnya <?=icon('chevron-right')?></span><?php endif; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>

    <div class="public-reviews-footer-cta">
      <div><strong>Punya pengalaman setelah memesan?</strong><p>Berikan penilaian melalui Riwayat Pesanan setelah transaksi selesai.</p></div>
      <?php if (!empty($_SESSION['customer_id'])): ?>
        <a href="<?=APP_URL?>/index.php?r=review/mine">Lihat ulasan saya</a>
      <?php else: ?>
        <a href="<?=APP_URL?>/index.php?r=public/menu">Lihat semua menu</a>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
