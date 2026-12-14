document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('publicMenuSearch');
    const category = document.getElementById('publicMenuCategory');
    const cards = [...document.querySelectorAll('[data-public-product]')];
    const empty = document.getElementById('publicMenuEmpty');
    function filter() {
        const q = (search?.value || '').trim().toLocaleLowerCase('id');
        let visible = 0;
        for (const card of cards) {
            const name = card.querySelector('h3')?.textContent.toLocaleLowerCase('id') || '';
            card.hidden = !name.includes(q) || (!!category?.value && card.dataset.category !== category.value);
            if (!card.hidden) visible++;
        }
        if (empty) empty.hidden = !cards.length || visible > 0;
    }
    search?.addEventListener('input', filter);
    category?.addEventListener('change', filter);
    const params = new URLSearchParams(location.search);
    const product = params.get('product');
    if (/^[1-9][0-9]*$/.test(product || '') && !params.has('login') && !params.has('register')) {
        const modal = document.getElementById('landingProductModal' + product);
        if (modal && window.WMJ) WMJ.modal.open(modal);
    }
});
