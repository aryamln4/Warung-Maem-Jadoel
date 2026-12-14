<div class="customer-product-modal" id="productModal" hidden aria-hidden="true">
    <div class="customer-product-modal-backdrop" data-close-product-modal></div>
    <section
        class="customer-product-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="productModalTitle"
    >
        <button class="customer-modal-close" type="button" data-close-product-modal aria-label="Tutup">
            <?= icon('x') ?>
        </button>
        <div class="customer-modal-media" id="productModalMedia"></div>
        <div class="customer-modal-content">
            <span class="customer-product-label" id="productModalCategory"></span>
            <h2 id="productModalTitle"></h2>
            <p id="productModalDescription"></p>
            <div class="customer-modal-price" id="productModalPrice"></div>
            <div class="customer-modal-stock" id="productModalStock" aria-live="polite"></div>
            <div class="customer-modal-options" id="productModalOptions"></div>
            <div class="customer-modal-actions">
                <div class="customer-modal-qty">
                    <label for="productModalQty">Jumlah</label>
                    <div>
                        <button type="button" id="qtyMinus" aria-label="Kurangi jumlah">
                            <?= icon('minus',
['class' => 'qty-ico']) ?>
                        </button>
                        <input id="productModalQty" type="number" min="1" value="1">
                        <button type="button" id="qtyPlus" aria-label="Tambah jumlah">
                            <?= icon('plus',
['class' => 'qty-ico']) ?>
                        </button>
                    </div>
                </div>
                <button class="customer-modal-add" type="button" id="modalAddBtn">Tambah ke keranjang</button>
            </div>
        </div>
    </section>
</div>

