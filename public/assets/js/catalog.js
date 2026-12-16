
(function () {
    const config = JSON.parse(document.getElementById('catalog-data').textContent);
    const {csrf, appUrl} = config;
    const money = (value) => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(value) || 0);

    const icoX = '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';
    const icoMinus = '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"/></svg>';
    const icoPlus = '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>';

    let cart = config.cart;

    const productData = config.products;

    const modal = document.getElementById('productModal');
    let activeProduct = null;

    function esc(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[char]));
    }

    function mapItems(items) {
        return items.map((item) => ({
            id: Number(item.id),
            menu_id: Number(item.menu_id),
            name: item.nama_produk,
            foto: item.foto || '',
            qty: Number(item.qty),
            unit_price: Number(item.unit_price),
            subtotal: Number(item.subtotal),
            topping_id: item.topping_id ? Number(item.topping_id) : null,
            topping_name: item.topping_name || '',
            level_pedas: item.level_pedas !== null ? Number(item.level_pedas) : null,
        }));
    }

    function syncBadges(count) {
        ['headerCartBadge', 'fabCartBadge'].forEach((id) => {
            const el = document.getElementById(id);
            if (!el) {
                return;
            }
            el.textContent = count > 99 ? '99+' : count;
            el.hidden = count <= 0;
        });

        const badge = document.getElementById('cartBadge');
        if (badge) {
            badge.classList.remove('bounce');
            void badge.offsetWidth;
            badge.classList.add('bounce');
            badge.textContent = count + ' item';
        }
    }

    function renderCart() {
        const quantity = cart.reduce((total, item) => total + item.qty, 0);
        const subtotal = cart.reduce((total, item) => total + item.subtotal, 0);

        syncBadges(quantity);

        const subtotalEl = document.getElementById('cartSubtotal');
        const totalEl = document.getElementById('cartTotalSide');
        if (subtotalEl) {
            subtotalEl.textContent = money(subtotal);
        }
        if (totalEl) {
            totalEl.textContent = money(subtotal);
        }

        const panel = document.getElementById('cartPanel');
        if (panel) {
            panel.classList.toggle('has-items', cart.length > 0);
        }

        const box = document.getElementById('cartItems');
        if (!box) {
            return;
        }

        if (!cart.length) {
            box.innerHTML = '<div class="cart-empty-state">Keranjangmu masih kosong.</div>';
            return;
        }

        box.innerHTML = cart.map((item) => {
            const topping = item.topping_name ? ' · ' + esc(item.topping_name) : '';
            const level = item.level_pedas !== null ? ' · Level ' + item.level_pedas : '';

            return `
                <div class="cart-item">
                    <div class="ec-cart-item-copy">
                        <strong>${esc(item.name)}</strong>
                        <small>${money(item.unit_price)}${topping}${level}</small>
                        <div class="ec-qty">
                            <button type="button" data-cart-minus="${item.id}" aria-label="Kurangi">${icoMinus}</button>
                            <span class="ec-qty-value">${item.qty}</span>
                            <button type="button" data-cart-plus="${item.id}" aria-label="Tambah">${icoPlus}</button>
                        </div>
                    </div>
                    <div class="cart-item-right">
                        <b>${money(item.subtotal)}</b>
                        <button type="button" data-cart-remove="${item.id}" aria-label="Hapus ${esc(item.name)}">${icoX}</button>
                    </div>
                </div>
            `;
        }).join('');
    }

    async function post(url, data) {
        const body = new FormData();
        body.append('_csrf', csrf);
        body.append('ajax', '1');

        Object.entries(data).forEach(([key, value]) => {
            if (value !== null && value !== undefined) {
                body.append(key, value);
            }
        });

        const response = await fetch(url, {
            method: 'POST',
            body,
            headers: { Accept: 'application/json' },
        });
        const result = await response.json();

        if (!result.ok) {
            throw new Error(result.message || 'Terjadi kesalahan.');
        }

        cart = mapItems(result.items || []);
        renderCart();
        return result;
    }

    function toast(message, type) {
        if (window.WMJ && WMJ.toast) {
            WMJ.toast(message, type);
        }
    }

    function openProduct(id) {
        activeProduct = productData.find((product) => product.id === Number(id));
        if (!activeProduct) {
            return;
        }

        document.getElementById('productModalTitle').textContent = activeProduct.name;
        document.getElementById('productModalCategory').textContent = String(activeProduct.category || '').toUpperCase();
        document.getElementById('productModalDescription').textContent = activeProduct.description || '';
        document.getElementById('productModalDescription').classList.toggle('d-none', !activeProduct.description);
        document.getElementById('productModalPrice').textContent = money(activeProduct.price);
        const stock = Math.max(0, Number(activeProduct.stock) || 0);
        const stockEl = document.getElementById('productModalStock');
        stockEl.textContent = stock > 0 ? `Stok tersedia: ${stock}` : 'Stok habis (0)';
        stockEl.classList.toggle('is-empty', stock < 1);
        const qtyInput = document.getElementById('productModalQty');
        qtyInput.value = 1;
        qtyInput.min = '1';
        qtyInput.max = String(Math.max(1, stock));
        qtyInput.disabled = stock < 1;
        const addButton = document.getElementById('modalAddBtn');
        addButton.disabled = stock < 1;
        addButton.textContent = stock > 0 ? 'Tambah ke keranjang' : 'Stok habis';

        const media = document.getElementById('productModalMedia');
        media.innerHTML = activeProduct.photo
            ? `<img src="${esc(activeProduct.photo)}" alt="${esc(activeProduct.name)}" loading="lazy" decoding="async">`
            : `<span>${esc(activeProduct.category)}</span>`;

        const options = document.getElementById('productModalOptions');
        let html = '';

        if (activeProduct.topping) {
            html += '<div class="modal-option-block"><label for="modalTopping">Topping</label><select id="modalTopping"><option value="" data-price="0">Tanpa topping</option>';
            activeProduct.toppings.forEach((topping) => {
                html += `<option value="${topping.id}" data-price="${topping.harga_tambahan}" data-name="${esc(topping.nama)}">${esc(topping.nama)} +${money(topping.harga_tambahan)}</option>`;
            });
            html += '</select></div>';
        }

        if (activeProduct.level) {
            html += '<div class="modal-option-block"><label for="modalLevel">Level pedas</label><select id="modalLevel">';
            for (let level = 0; level <= 5; level++) {
                html += `<option value="${level}">Level ${level}${level === 0 ? ' · Tidak pedas' : ''}</option>`;
            }
            html += '</select></div>';
        }

        options.innerHTML = html || '<div class="modal-no-options">Produk ini tidak memiliki pilihan tambahan.</div>';
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
    }

    function closeProduct() {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        activeProduct = null;
    }

    async function addActiveProduct() {
        if (!activeProduct) {
            return;
        }

        const stock = Math.max(0, Number(activeProduct.stock) || 0);
        if (stock < 1) {
            toast('Stok produk sedang habis.', 'error');
            return;
        }
        const qtyInput = document.getElementById('productModalQty');
        const quantity = Math.min(stock, Math.max(1, parseInt(qtyInput.value || 1, 10)));
        qtyInput.value = quantity;
        const topping = document.getElementById('modalTopping');
        const level = document.getElementById('modalLevel');
        const button = document.getElementById('modalAddBtn');
        button.disabled = true;

        try {
            await post(appUrl + '/index.php?r=cart/add', {
                menu_id: activeProduct.id,
                qty: quantity,
                topping_id: topping && topping.value ? parseInt(topping.value, 10) : null,
                level_pedas: level ? parseInt(level.value, 10) : null,
            });

            const name = activeProduct.name;
            closeProduct();
            toast(quantity + '× ' + name + ' masuk keranjang');
        } catch (error) {
            toast(error.message, 'error');
        }

        button.disabled = false;
    }

    document.querySelectorAll('.customer-product-clickarea, .customer-add-btn').forEach((button) => {
        button.addEventListener('click', () => {
            const id = button.dataset.productId || button.dataset.id;
            openProduct(id);
        });
    });

    document.querySelectorAll('[data-close-product-modal]').forEach((button) => {
        button.addEventListener('click', closeProduct);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.hidden) {
            closeProduct();
        }
    });

    document.getElementById('qtyMinus').addEventListener('click', () => {
        const input = document.getElementById('productModalQty');
        input.value = Math.max(1, parseInt(input.value || 1, 10) - 1);
    });

    document.getElementById('qtyPlus').addEventListener('click', () => {
        const input = document.getElementById('productModalQty');
        const max = Math.max(1, Number(activeProduct?.stock) || 1);
        input.value = Math.min(max, Math.max(1, parseInt(input.value || 1, 10) + 1));
    });

    document.getElementById('productModalQty').addEventListener('change', (event) => {
        const max = Math.max(1, Number(activeProduct?.stock) || 1);
        event.target.value = Math.min(max, Math.max(1, parseInt(event.target.value || 1, 10)));
    });

    document.getElementById('modalAddBtn').addEventListener('click', addActiveProduct);

    document.getElementById('cartItems')?.addEventListener('click', async (event) => {
        const minus = event.target.closest('[data-cart-minus]');
        const plus = event.target.closest('[data-cart-plus]');
        const remove = event.target.closest('[data-cart-remove]');

        if (!minus && !plus && !remove) {
            return;
        }

        const trigger = minus || plus || remove;
        const id = Number(trigger.dataset.cartMinus || trigger.dataset.cartPlus || trigger.dataset.cartRemove);
        const item = cart.find((entry) => entry.id === id);

        if (!item) {
            return;
        }

        try {
            if (remove) {
                await post(appUrl + '/index.php?r=cart/remove', { item_id: id });
            } else {
                await post(appUrl + '/index.php?r=cart/update', {
                    item_id: id,
                    qty: minus ? item.qty - 1 : item.qty + 1,
                });
            }
        } catch (error) {
            toast(error.message, 'error');
        }
    });

    const cartPanel = document.getElementById('cartPanel');
    const cartBackdrop = document.getElementById('cartBackdrop');

    function setCartOpen(isOpen) {
        if (!cartPanel) {
            return;
        }

        cartPanel.classList.toggle('is-open', isOpen);
        cartPanel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        document.body.classList.toggle('cart-open', isOpen);

        if (cartBackdrop) {
            cartBackdrop.hidden = !isOpen;
            if (isOpen) {
                requestAnimationFrame(() => cartBackdrop.classList.add('show'));
            } else {
                cartBackdrop.classList.remove('show');
            }
        }
    }

    function openCart() {
        setCartOpen(true);
    }

    function closeCart() {
        setCartOpen(false);
    }

    document.querySelectorAll('[data-cart-open]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            document.getElementById('customerMobileNav')?.classList.remove('open');
            openCart();
        });
    });

    document.getElementById('cartCloseBtn')?.addEventListener('click', closeCart);
    cartBackdrop?.addEventListener('click', closeCart);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && cartPanel?.classList.contains('is-open')) {
            closeCart();
        }
    });

    if (window.location.hash === '#cart') {
        openCart();
    }

    document.getElementById('checkoutBtn')?.addEventListener('click', () => {
        if (!cart.length) {
            toast('Keranjang masih kosong.', 'error');
            return;
        }

        window.location.href = appUrl + '/index.php?r=order/checkout';
    });

    function filterMenu(term = '') {
        term = term.toLowerCase().trim();

        const activeCategory = document.querySelector('.category-pill.active')?.dataset.category || 'all';
        let visible = 0;

        document.querySelectorAll('.customer-product-card').forEach((card) => {
            const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesSearch = !term || card.dataset.name.includes(term);
            const show = matchesCategory && matchesSearch;

            card.hidden = !show;

            if (show) {
                visible++;
            }
        });

        document.getElementById('visibleMenuCount').textContent = visible;
        document.getElementById('emptyMenu').hidden = visible !== 0;
    }

    document.querySelectorAll('.category-pill').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.category-pill').forEach((pill) => pill.classList.remove('active'));
            button.classList.add('active');
            filterMenu(document.getElementById('menuSearch')?.value || '');
        });
    });

    document.getElementById('menuSearch')?.addEventListener('input', (event) => {
        filterMenu(event.target.value);
    });

    renderCart();
})();
