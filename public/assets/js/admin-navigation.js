(() => {
  const sidebar = document.getElementById('adminSidebar');
  if (!sidebar) return;

  const toggle = document.querySelector('.admin-menu-toggle');
  const overlay = document.querySelector('.admin-sidebar-overlay');
  const mobile = matchMedia('(max-width:820px)');
  const scrollArea = sidebar.querySelector('.admin-sidebar-content') || sidebar;

  function setOpen(open, restoreFocus = false) {
    sidebar.classList.toggle('open', open);
    toggle?.setAttribute('aria-expanded', String(open));
    if (overlay) overlay.hidden = !open;
    if (restoreFocus) toggle?.focus();
  }

  toggle?.addEventListener('click', () => setOpen(!sidebar.classList.contains('open')));
  sidebar.querySelector('.admin-sidebar-close')?.addEventListener('click', () => setOpen(false, true));
  overlay?.addEventListener('click', () => setOpen(false, true));
  mobile.addEventListener('change', () => setOpen(false));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && mobile.matches && sidebar.classList.contains('open') && !document.querySelector('.modal.show')) {
      setOpen(false, true);
    }
  });

  // The active link scrolls within the one shared area containing nav and bottom actions.
  const active = scrollArea.querySelector('[aria-current="page"], a.active');
  if (active) {
    const areaRect = scrollArea.getBoundingClientRect();
    const activeRect = active.getBoundingClientRect();
    if (activeRect.bottom > areaRect.bottom) {
      scrollArea.scrollTop += activeRect.bottom - areaRect.bottom + 12;
    } else if (activeRect.top < areaRect.top) {
      scrollArea.scrollTop -= areaRect.top - activeRect.top + 12;
    }
  }

  // Support bookmarks from the previous hash-based navigation.
  const url = new URL(location.href);
  const groups = {
    'admin/menu': ['produk', 'stok', 'bahan', 'resep', 'master', 'voucher', 'bonus'],
    'admin/operations': ['pengeluaran', 'meja'],
    'admin/customers': ['pelanggan', 'ulasan']
  };
  const hash = url.hash.slice(1) === 'produk-form' ? 'produk' : url.hash.slice(1);
  if (!url.searchParams.has('tab') && groups[url.searchParams.get('r')]?.includes(hash)) {
    url.searchParams.set('tab', hash);
    url.hash = '';
    location.replace(url.href);
  }
})();
