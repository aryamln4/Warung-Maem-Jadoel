// Run locally: node tests/browser_chat_patch_mock.js (requires Playwright + Chromium).
// Mocks PHP API, loads actual project styles/JS, tests layout + client state, not DB/PHP integration.
const { chromium }=require('playwright');
const fs=require('fs'),path=require('path'),assert=require('assert');
(async()=>{
 const browser=await chromium.launch({executablePath:process.env.CHROMIUM_PATH||'/usr/bin/chromium',headless:true,args:['--no-sandbox']});
 try {
  for(const role of ['PELANGGAN','ADMIN']){
   const page=await browser.newPage({viewport:{width:375,height:667}});
   const route=role==='ADMIN'?'admin/chat':'chat';
   const threadRoute=role==='ADMIN'?'admin/chat-thread':'chat/thread';
   const list=Array.from({length:60},(_,i)=>'<a class="ec-chat-item" data-chat-search="pesanan" data-chat-thread="'+(i+1)+'" href="/index.php?r='+threadRoute+'&id='+(i+1)+'"><span class="ec-chat-item-copy"><strong>Pesanan #MJ-'+(i+1)+'</strong><small>Pesan terakhir</small></span></a>').join('');
   const history=Array.from({length:35},(_,i)=>'<div class="ec-msg '+(i%2?'me':'')+'" data-message-id="'+(i+1)+'"><div class="ec-msg-bubble">Pesan lama '+i+' - riwayat panjang</div><small>17 Dec 11:00</small></div>').join('');
   const conversation='<section class="ec-chat-panel" data-chat-conversation><div class="ec-chat-top"><div class="ec-chat-top-copy"><a class="ec-chat-back" data-chat-back href="/index.php?r='+route+'">←</a><div><strong>Pesanan #MJ-TEST</strong><small>Warung Maem Jadoel</small></div></div><span class="ec-status-chip">Menunggu Konfirmasi</span></div><div class="ec-chat-context"><div class="ec-chat-context-copy"><strong>Konteks percakapan</strong><span>Mie</span></div><a>Detail</a></div><div class="ec-chat-scroll" id="chatScroll" data-thread="1" data-role="'+role+'" data-fetch="/api/fetch" data-after="35">'+history+'</div><div class="ec-chat-quick"><button data-quick="Halo">Halo</button><button data-quick="Pesanan">Pesanan</button></div><div class="ec-chat-sync" id="chatStatus"></div><form class="ec-chat-form" id="chatForm" action="/api/send"><input name="thread_id" type="hidden" value="1"><input name="isi" id="chatInput" required><button class="ec-chat-send" type="submit">➤</button></form><div class="ec-chat-note">Chat warung</div></section>';
   const chat='<div class="wmj-chat-page '+(role==='ADMIN'?'admin-content':'ec-page')+'"><div class="wmj-chat-workspace" data-chat-workspace data-active-id="0"><aside class="wmj-chat-inbox ec-chat-inbox"><input data-chat-search-input><div class="wmj-chat-list ec-chat-list" data-chat-inbox>'+list+'</div><div data-chat-inbox-status></div></aside><div class="wmj-chat-conversation-host" data-chat-host hidden></div></div></div>';
   let sent=false,failed=false,fetches=0;
   await page.route('http://fixture.test/**',async r=>{
    const u=new URL(r.request().url());
    if(u.pathname.startsWith('/assets/')){
     const file=path.join(__dirname,'../public',u.pathname);
     return r.fulfill({status:200,contentType:u.pathname.endsWith('.css')?'text/css':'application/javascript',body:fs.readFileSync(file)});
    }
    if(u.searchParams.has('fragment'))return r.fulfill({json:{ok:true,threadId:Number(u.searchParams.get('id')),html:conversation.replace('data-thread="1"','data-thread="'+u.searchParams.get('id')+'"')}});
    if(u.pathname==='/api/inbox')return r.fulfill({json:{ok:true,unread:2,count:1,html:list}});
    if(u.pathname==='/api/send'){if(failed)return r.fulfill({status:422,json:{ok:false,message:'Gagal uji'}});sent=true;return r.fulfill({json:{ok:true,id:37}});}
    if(u.pathname==='/api/fetch'){
     fetches++;
     const all=sent?[{id:36,pengirim:role==='ADMIN'?'PELANGGAN':'ADMIN',html:'Pesan masuk <a href="https://example.com" rel="noopener noreferrer">tautan</a>',jam:'17 Dec 11:01'},{id:37,pengirim:role,html:'Balasan tes',jam:'17 Dec 11:02'}]:[];
     return r.fulfill({json:{ok:true,messages:all.filter(x=>x.id>Number(u.searchParams.get('after'))),readThrough:sent?37:0}});
    }
    const styles=['foundation','app','ecommerce','revision','admin-navigation','chat-live'].map(x=>'<link rel="stylesheet" href="/assets/css/'+x+'.css">').join('');
    const wrap=role==='ADMIN'?'<div class="admin-layout"><aside class="admin-sidebar"></aside><main class="admin-main"><header class="admin-topbar">Admin</header>'+chat+'</main></div>':'<header class="ec-header">Pelanggan</header>'+chat+'<nav class="ec-bottom-nav">Chat</nav>';
    return r.fulfill({contentType:'text/html',body:'<!doctype html><html><head><meta name="viewport" content="width=device-width, initial-scale=1">'+styles+'</head><body class="'+(role==='ADMIN'?'admin-layout-body':'customer-layout-body')+' chat-thread-body" data-chat-inbox-url="/api/inbox">'+wrap+'<script defer src="/assets/js/chat-live.js"></script></body></html>'});
   });
   await page.goto('http://fixture.test/');
   assert.strictEqual(await page.locator('[data-chat-host]').isVisible(),false);
   await page.locator('[data-chat-thread="1"]').click();
   await page.waitForFunction(()=>document.getElementById('chatStatus')?.textContent==='Tersinkron');
   for(const size of [{width:320,height:568},{width:375,height:667},{width:390,height:844},{width:768,height:1024},{width:1280,height:800}]){
    await page.setViewportSize(size);await page.waitForTimeout(120);
    const result=await page.evaluate(()=>{const form=document.querySelector('#chatForm').getBoundingClientRect(),input=document.querySelector('#chatInput').getBoundingClientRect(),scroll=document.querySelector('#chatScroll'),inbox=document.querySelector('.ec-chat-inbox');return {formTop:form.top,formBottom:form.bottom,inputWidth:input.width,scrollHeight:scroll.scrollHeight,scrollClient:scroll.clientHeight,inbox:getComputedStyle(inbox).display,bodyWidth:document.documentElement.scrollWidth};});
    assert(result.formTop>=0&&result.formBottom<=size.height+1,role+' composer outside viewport '+JSON.stringify(result));
    assert(result.inputWidth>80&&result.scrollHeight>result.scrollClient&&result.scrollClient>40,role+' bad scroll/input '+JSON.stringify(result));
    if(size.width<768)assert(result.inbox==='none'&&result.bodyWidth<=size.width+1,role+' mobile overflow '+JSON.stringify(result));
    if(size.width>=768){const independent=await page.evaluate(()=>{const list=document.querySelector('[data-chat-inbox]'),messages=document.querySelector('#chatScroll');const m=messages.scrollTop;list.scrollTop=300;return list.scrollTop>0&&messages.scrollTop===m&&list.scrollHeight>list.clientHeight;});assert(independent,'desktop independent inbox scroll');}
    console.log('PASS',role,size.width+'x'+size.height,'composer visible; independent scroll');
   }
   await page.fill('#chatInput','Balasan tes');await page.click('.ec-chat-send');
   await page.waitForSelector('[data-message-id="37"]');
   assert.strictEqual(await page.locator('[data-message-id="36"]').count(),1);
   assert.strictEqual(await page.locator('[data-message-id="37"]').count(),1);
   assert((await page.locator('[data-message-id="37"] small').textContent()).includes('Dibaca'));
   assert.strictEqual(await page.locator('[data-message-id="36"] a').getAttribute('href'),'https://example.com');
   failed=true;await page.fill('#chatInput','Pertahankan draft');await page.click('.ec-chat-send');
   await page.waitForFunction(()=>document.getElementById('chatStatus').textContent.includes('belum terkonfirmasi'));
   assert.strictEqual(await page.inputValue('#chatInput'),'Pertahankan draft');
   console.log('PASS',role,'incoming-before-send preserved, read receipt, clickable link, failed draft retained');
   await page.locator('[data-chat-back]').click();
   assert.strictEqual(await page.locator('[data-chat-host]').isVisible(),false);
   await page.close();
  }
 } finally {await browser.close();}
})().catch(e=>{console.error(e);process.exit(1)});
