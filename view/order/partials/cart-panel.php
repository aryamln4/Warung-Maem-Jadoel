        <aside class="customer-cart-panel" id="cartPanel" aria-hidden="true" aria-label="Keranjang pesanan">
            <div class="cart-panel-head">
                <h2>Pesananmu</h2>
                <span id="cartBadge"><?= (int) $cartCount ?> item</span>
                <button class="cart-panel-close" type="button" id="cartCloseBtn" aria-label="Tutup keranjang">
                    <?= icon('x') ?>
                </button>
            </div>

            <div class="cart-panel-items" id="cartItems">
                <div class="cart-empty-state">Keranjangmu masih kosong.</div>
            </div>

            <div class="cart-panel-total">
                <div>
                    <span>Subtotal</span>
                    <strong id="cartSubtotal"><?= rupiah($cartSubtotal) ?></strong>
                </div>
                <div>
                    <span>Biaya layanan</span>
                    <strong>Rp 0</strong>
                </div>
                <div class="cart-total-line">
                    <span>Total</span>
                    <strong id="cartTotalSide"><?= rupiah($cartSubtotal) ?></strong>
                </div>
                <button class="customer-checkout-btn" type="button" id="checkoutBtn">Lanjut checkout</button>
                <div class="ec-cart-note">Harga sudah termasuk pajak</div>
            </div>
        </aside>
