/* Same client for admin and customer. Cursor moves ONLY on successful fetch. */
(() => {
  'use strict';
  const workspace = document.querySelector('[data-chat-workspace]');
  const host = workspace?.querySelector('[data-chat-host]');
  let active = Number(workspace?.dataset.activeId)||0, current, generation=0;
  const emptyConversation = workspace?.querySelector('[data-chat-empty-template]')?.innerHTML || ''; 
  const narrowLayout = () => window.matchMedia ? window.matchMedia('(max-width: 1024px)').matches : window.innerWidth <= 1024;
  const drafts = new Map();
  const list = document.querySelector('[data-chat-inbox]');
  const search = document.querySelector('[data-chat-search-input]');
  const inboxStatus = document.querySelector('[data-chat-inbox-status]');
  const inboxURL = document.body.dataset.chatInboxUrl;
  const query = (base, values) => {
    const url = new URL(base, location.href);
    for (const [key, val] of Object.entries(values)) url.searchParams.set(key, val);
    return url.href;
  };
  async function json(url, options = {}) {
    const ctrl = new AbortController();
    const timeout = setTimeout(() => ctrl.abort(), 12000);
    try {
      const res = await fetch(url, {...options, credentials: 'same-origin', cache: 'no-store',
        signal: ctrl.signal, headers: {'Accept':'application/json', ...(options.headers || {})}});
      if (res.redirected || res.status === 401 || res.status === 403 || res.status === 419)
        throw new Error('Sesi berakhir atau akses ditolak. Muat ulang / masuk kembali.');
      if (!(res.headers.get('content-type') || '').includes('application/json'))
        throw new Error('Server tidak mengirim data chat. Periksa koneksi atau muat ulang.');
      const data = await res.json();
      if (!res.ok || !data.ok) throw new Error(data.message || 'Koneksi chat bermasalah.');
      return data;
    } finally { clearTimeout(timeout); }
  }
  function filterInbox() {
    if (!list || !search) return;
    const term = search.value.trim().toLowerCase();
    list.querySelectorAll('[data-chat-search]').forEach(el => {
      el.hidden = !el.dataset.chatSearch.includes(term);
    });
  }
  search?.addEventListener('input', filterInbox);
  let inboxBusy = false, inboxTimer, lastInboxHTML;
  async function refreshInbox() {
    if (!inboxURL || inboxBusy || document.hidden) return;
    inboxBusy = true;
    clearTimeout(inboxTimer);
    try {
      const requestedActive=active;
      const data = await json(query(inboxURL, list ? {inbox:1,active} : {}));
      const n = Math.max(0, Number(data.unread) || 0);
      document.querySelectorAll('[data-chat-badge]').forEach(b => {b.hidden = !n; b.textContent = n > 99 ? '99+' : String(n);});
      document.querySelectorAll('[data-chat-dot]').forEach(b => {b.hidden = !n; b.setAttribute('aria-label', n+' pesan baru');});
      if (list && requestedActive===active && typeof data.html === 'string' && data.html !== lastInboxHTML) {
        const oldTop = list.scrollTop;
        // HTML rendered/escaped by the project's own PHP partial, not raw user input.
        list.innerHTML = data.html;
        lastInboxHTML = data.html;
        filterInbox();
        list.scrollTop = oldTop;
      }
      if (Number.isFinite(data.count)) document.querySelectorAll('[data-chat-count]').forEach(el=>{el.textContent=data.count+' percakapan';});
      if (inboxStatus) inboxStatus.textContent = '';
    } catch (e) {
      if (inboxStatus) inboxStatus.textContent = 'Inbox belum tersinkron: '+e.message;
    } finally {
      inboxBusy = false;
      inboxTimer = setTimeout(refreshInbox, list ? 7000 : 15000);
    }
  }
  refreshInbox();
  document.addEventListener('visibilitychange', () => {if (!document.hidden) refreshInbox();});
  if (!workspace || !host) return;
  function mount() {
  const scroll = host.querySelector('#chatScroll');
  if (!scroll) return;
  let disposed=false;
  const threadId=Number(scroll.dataset.thread);

  const form = document.getElementById('chatForm');
  const input = document.getElementById('chatInput');
  const button = form.querySelector('button[type=submit]');
  const status = document.getElementById('chatStatus');
  const role = scroll.dataset.role;
  let after = Number(scroll.dataset.after) || 0;
  let polling = false, pollAgain = false, sending = false, timer, failed = false, sendFailure = '';
  const bottom = () => {scroll.scrollTop = scroll.scrollHeight;};
  input.value=drafts.get(threadId)||'';
  bottom();
  function showStatus(message) {status.textContent = message;}
  function append(m) {
    if (scroll.querySelector('[data-message-id="'+Number(m.id)+'"]')) return;
    const mine = m.pengirim === role;
    const wrap = document.createElement('div');
    wrap.className = 'ec-msg'+(mine?' me':'');
    wrap.dataset.messageId = String(m.id);
    const bubble = document.createElement('div');
    bubble.className = 'ec-msg-bubble';
    // This is the same sanitized link markup used in server-rendered messages.
    if (typeof m.html === 'string') bubble.innerHTML = m.html; else bubble.textContent = m.isi;
    const time = document.createElement('small');
    time.textContent = m.jam || '';
    wrap.append(bubble,time);
    document.getElementById('chatEmpty')?.remove();
    scroll.appendChild(wrap);
  }
  function receipts(through) {
    scroll.querySelectorAll('.ec-msg.me').forEach(el => {
      const label=el.querySelector('small');
      if (label && Number(el.dataset.messageId)<=through && !label.textContent.endsWith(' · Dibaca'))
        label.textContent += ' · Dibaca';
    });
  }
  async function poll(force = false) {
    if (disposed || (document.hidden && !force)) return;
    if (polling) {pollAgain ||= force; return;}
    clearTimeout(timer);
    polling = true;
    try {
      const data = await json(query(scroll.dataset.fetch,{id:scroll.dataset.thread,after}));
      if(disposed) return;
      const stick = scroll.scrollHeight-scroll.scrollTop-scroll.clientHeight < 100;
      let ownNew = false;
      for (const m of data.messages || []) {
        const id = Number(m.id);
        if (!Number.isSafeInteger(id) || id<=after) continue;
        append(m);
        ownNew ||= m.pengirim === role;
        after = id;
      }
      receipts(Number(data.readThrough)||0);
      const chip=host.querySelector('.ec-chat-top .ec-status-chip');
      if(chip && typeof data.orderStatus==='string' && /^[A-Z_]+$/.test(data.orderStatus)){
        chip.className='ec-status-chip st-'+data.orderStatus.toLowerCase();
        chip.textContent=data.orderLabel;
      }
      if (stick || ownNew) bottom();
      failed = false;
      if (!sending) showStatus(sendFailure || 'Tersinkron');
    } catch (e) {
      if(disposed) return;
      failed = true;
      if (!sending) showStatus((sendFailure ? sendFailure+' ' : '')+'Sinkronisasi terputus. '+e.message);
    } finally {
      polling = false;
      if(disposed) return;
      if (pollAgain) {pollAgain=false; poll(true);}
      else timer = setTimeout(poll,failed?6000:3000);
    }
  }
  form.addEventListener('submit',async e => {
    e.preventDefault();
    const text=input.value.trim();
    if (!text || sending) return;
    sending=true; button.disabled=true; sendFailure='';
    const data=new FormData(form); data.set('isi',text); data.set('ajax','1');
    showStatus('Mengirim…');
    try {
      await json(form.action,{method:'POST',body:data});
      if (input.value.trim()===text) input.value='';
      if(drafts.get(threadId)?.trim()===text) drafts.delete(threadId);
      // Never jump past incoming messages that arrived just before this send.
      showStatus('Tersimpan. Menyinkronkan…');
    } catch(err) {
      sendFailure='Pengiriman belum terkonfirmasi. Periksa percakapan sebelum mengirim ulang. '+err.message;
      showStatus(sendFailure);
    } finally {
      sending=false; button.disabled=false;
      if(!disposed) poll(true); refreshInbox();
    }
  });
  host.querySelectorAll('[data-quick]').forEach(b=>b.addEventListener('click',()=>{
    input.value=b.dataset.quick; input.focus();
  }));
  poll(true);
  return {poll, bottom, nearBottom:()=>scroll.scrollHeight-scroll.scrollTop-scroll.clientHeight<160,
    sending:()=>sending, status:showStatus,
    destroy(){disposed=true;clearTimeout(timer);drafts.set(threadId,input.value);}};
  }
  const vv=window.visualViewport;
  function fit(){
    const mobile=narrowLayout();
    document.body.classList.toggle('chat-conversation-open',mobile&&active>0);
    workspace.classList.toggle('is-narrow',mobile);
    const vh=vv?.height||window.innerHeight;
    const nav=document.querySelector('.ec-bottom-nav');
    const navRect=nav?.getBoundingClientRect();
    const reserved=navRect&&navRect.height&&navRect.top<vh&&getComputedStyle(nav).display!=='none'?navRect.height:0;
    workspace.style.setProperty('--wmj-chat-height',Math.max(180,Math.min(vh-16,vh-workspace.getBoundingClientRect().top-reserved-16))+'px');
    workspace.classList.toggle('is-compact',vh<490);
    workspace.style.setProperty('--chat-vh',vh+'px');
    workspace.style.setProperty('--chat-top',(vv?.offsetTop||0)+'px');
    if(current?.nearBottom()) current.bottom();
  }
  function selectLink(){
    list?.querySelectorAll('[data-chat-thread]').forEach(a=>{
      const yes=Number(new URL(a.href,location.href).searchParams.get('id'))===active;
      a.classList.toggle('active',yes);
      if(yes)a.setAttribute('aria-current','page');else a.removeAttribute('aria-current');
    });
  }
  function setActive(id,html,url,push){
    current?.destroy();current=undefined;
    active=id;workspace.dataset.activeId=String(id);
    workspace.classList.toggle('has-conversation',id>0);
    host.hidden=false;host.innerHTML=id?(html||''):emptyConversation;
    if(push)history.pushState(null,'',url);
    selectLink();fit();current=mount();refreshInbox();
  }
  async function navigate(url,push=true){
    const id=Number(new URL(url,location.href).searchParams.get('id'))||0;
    if(current?.sending()&&push){current.status('Tunggu sampai pesan tersimpan sebelum beralih.');return;}
    const token=++generation;
    if(!id){setActive(0,'',url,push);return;}
    if(active===id)return;
    if(inboxStatus)inboxStatus.textContent='Membuka percakapan…';
    try{
      const result=await json(query(url,{fragment:1}));
      if(token!==generation)return;
      if(Number(result.threadId)!==id||typeof result.html!=='string')throw new Error('Percakapan tidak cocok.');
      setActive(id,result.html,url,push);
      if(inboxStatus)inboxStatus.textContent='';
    }catch(e){if(token===generation&&inboxStatus)inboxStatus.textContent='Gagal membuka percakapan. '+e.message;}
  }
  workspace.addEventListener('click',e=>{
    const a=e.target.closest('a[data-chat-thread],a[data-chat-back]');
    if(!a||e.button!==0||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;
    e.preventDefault();navigate(a.href);
  });
  window.addEventListener('popstate',()=>navigate(location.href,false));
  document.addEventListener('visibilitychange',()=>{if(!document.hidden)current?.poll(true);});
  window.addEventListener('online',()=>{current?.poll(true);refreshInbox();});
  window.addEventListener('resize',fit);
  const layoutQuery = window.matchMedia?.('(max-width: 1024px)');
  layoutQuery?.addEventListener?.('change',fit);
  vv?.addEventListener('resize',fit);vv?.addEventListener('scroll',fit);
  fit();current=mount();selectLink();
  window.addEventListener('load',fit,{once:true});
})();
