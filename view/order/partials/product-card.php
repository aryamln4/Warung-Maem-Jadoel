                    <?php $stok = (int) ($menu['stok'] ?? 0); $photoUrl=StoreLocationRules::imageUrl($menu['foto']??'');
?>
                    <article
                        class="customer-product-card"
                        data-name="<?= e(strtolower($menu['nama_produk'] . ' ' . $menu['kategori'] . ' ' . ($menu['deskripsi'] ?? ''))) ?>"
                        data-category="<?= e(strtolower($menu['kategori'])) ?>"
                    >
                        <button
                            class="customer-product-clickarea"
                            type="button"
                            data-product-id="<?= (int) $menu['id'] ?>"
                            aria-label="Lihat detail <?= e($menu['nama_produk']) ?>"
                        >
                            <div class="customer-product-image">
                                <?php if ($photoUrl): ?>
                                    <img loading="lazy" decoding="async" src="<?= e($photoUrl) ?>" alt="<?= e($menu['nama_produk']) ?>">
                                <?php else: ?>
                                    <span><?= e($menu['kategori']) ?></span>
                                <?php endif;
?>
                                <span class="ec-product-flag ec-product-flag--<?= $stok > 0 ? ($stok <= 5 ? 'low' : 'ready') : 'empty' ?>">
                                    <?= $stok > 0 ? ($stok <= 5 ? 'Stok terbatas' : 'Tersedia') : 'Habis' ?>
                                </span>
                            </div>
                        </button>

                        <div class="customer-product-info">
                            <div class="customer-product-label"><?= e(strtoupper($menu['kategori'])) ?></div>
                            <h3><?= e($menu['nama_produk']) ?></h3>
                            <p class="ec-product-desc">
                                <?php $desc=(string)($menu['deskripsi'] ?: 'Menu favorit Warung Maem Jadoel dengan rasa khas.'); ?>
                                <?= e(function_exists('mb_strimwidth') ? mb_strimwidth($desc,0,90,'…') : $desc) ?>
                            </p>
                            <div class="customer-stock-line <?= $stok > 0 ? 'is-available' : 'is-empty' ?>">
                                <?= $stok > 0 ? 'Stok tersedia: '.number_format($stok, 0, ',', '.') : 'Stok habis' ?>
                            </div>
                            <div class="customer-product-bottom">
                                <strong><?= rupiah($menu['harga']) ?></strong>
                                <button
                                    class="customer-add-btn add"
                                    type="button"
                                    data-id="<?= (int) $menu['id'] ?>"
                                    aria-label="Lihat detail dan tambah <?= e($menu['nama_produk']) ?> ke keranjang"
                                    <?= $stok < 1 ? 'disabled' : '' ?>
                                ><?= $stok > 0 ? icon('plus') : 'Habis' ?></button>
                            </div>
                        </div>
                    </article>
