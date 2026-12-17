// Run: node tests/chat_workspace_v2_mock.js (no network/browser).
const assert=require('node:assert/strict'),vm=require('node:vm'),fs=require('node:fs');
const src=fs.readFileSync(__dirname+'/../public/assets/js/chat-live.js','utf8');
class E {
 constructor(tag='div'){this.tag=tag;this.dataset={};this.children=[];this.textContent='';this.value='';this.listeners={};this.scrollHeight=500;this.scrollTop=400;this.clientHeight=100;this.hidden=false;this.classes=new Set();this.classList={toggle:(k,on)=>on?this.classes.add(k):this.classes.delete(k)};this.style={setProperty:(k,v)=>this[k]=v};}
 append(...children){this.children.push(...children);}
 appendChild(child){this.children.push(child);return child;}
 addEventListener(name,cb){this.listeners[name]=cb;}
 getBoundingClientRect(){return {top:100,height:600};}
 setAttribute(){} removeAttribute(){}
 querySelector(selector){if(selector==='small')return this.children.find(x=>x.tag==='small');if(selector==='button[type=submit]')return this.button;const id=selector.match(/data-message-id="(\d+)"/)?.[1];return this.children.find(x=>x.dataset.messageId===id);}
 querySelectorAll(selector){return selector==='.ec-msg.me'?this.children.filter(x=>x.className==='ec-msg me'):[];}
}
async function run(role){
 const ws=new E(),host=new E(),list=new E(),body=new E(),status=new E(),loc={href:'https://fixture.test/index.php?r=chat'};
 body.dataset={};ws.dataset={activeId:'0'};host.hidden=true;
 let thread=null, fail=false,sent=false,delayed=null;const cursors=[],pushes=[];
 function newThread(id){let scroll=new E(),form=new E('form'),input=new E('input'),status=new E(),button=new E('button');scroll.dataset={after:'5',thread:String(id),role,fetch:'/fetch'};form.action='/send';form.button=button;return {chatScroll:scroll,chatForm:form,chatInput:input,chatStatus:status};}
 Object.defineProperty(host,'innerHTML',{set:html=>{thread=html?newThread(Number(html)):null;}});
 host.querySelector=s=>thread?.[s.slice(1)]||null;
 ws.querySelector=s=>s==='[data-chat-host]'?host:null;
 const doc={body,hidden:false,getElementById:id=>thread?.[id]||null,querySelector:s=>({'[data-chat-workspace]':ws,'[data-chat-inbox]':list,'[data-chat-inbox-status]':status}[s]||null),querySelectorAll:()=>[],createElement:tag=>new E(tag),addEventListener(){}};
 const response=(data,ok=true)=>({ok,status:ok?200:422,redirected:false,headers:{get:()=> 'application/json'},json:async()=>data});
 const fetch=async (url,opts)=>{
  const u=new URL(url,loc.href);
  if(u.searchParams.has('fragment')){const id=Number(u.searchParams.get('id'));if(id===3)return new Promise(resolve=>{delayed=()=>resolve(response({ok:true,threadId:3,html:'3'}));});return response({ok:true,threadId:id,html:String(id)});}
  if(u.pathname==='/send'){if(fail)return response({ok:false,message:'Gagal uji'},false);sent=true;return response({ok:true,id:7});}
  const after=Number(u.searchParams.get('after'));cursors.push([Number(u.searchParams.get('id')),after]);return response({ok:true,messages:sent?[{id:6,pengirim:role==='ADMIN'?'PELANGGAN':'ADMIN',html:'Pesan masuk',jam:'12:01'},{id:7,pengirim:role,html:'Balasan',jam:'12:02'}].filter(m=>m.id>after):[],readThrough:sent?7:0});
 };
 const history={pushState(_a,_b,url){pushes.push(url);loc.href=url;}};
 const window={innerWidth:1200,innerHeight:800,addEventListener(){}};
 const sandbox={document:doc,window,history,location:loc,URL,AbortController,fetch,FormData:class{set(){}},clearTimeout(){},setTimeout(){return 1;},console};
 vm.runInNewContext(src,sandbox);
 const tick=()=>new Promise(setImmediate);
 const click=(id)=>{const href='https://fixture.test/index.php?r=chat/thread'+(id?'&id='+id:'');ws.listeners.click({button:0,target:{closest:()=>({href})},preventDefault(){}});};
 assert.equal(host.hidden,true);assert.equal(thread,null);
 click(1);await tick();assert.equal(ws.dataset.activeId,'1');assert.equal(host.hidden,false);assert.equal(ws.classes.has('has-conversation'),true);
 let t=thread;t.chatInput.value='Balasan';await t.chatForm.listeners.submit({preventDefault(){}});await tick();
 assert.deepEqual(cursors.slice(0,2),[[1,5],[1,5]],'send must not skip cursor');
 assert.deepEqual(t.chatScroll.children.map(e=>e.dataset.messageId),['6','7']);assert.equal(t.chatScroll.children[1].children[1].textContent,'12:02 · Dibaca');
 assert.equal(t.chatInput.value,'');fail=true;t.chatInput.value='Draft';await t.chatForm.listeners.submit({preventDefault(){}});await tick();assert.match(t.chatStatus.textContent,/belum terkonfirmasi/);
 click(3);await tick();click(2);await tick();assert.equal(ws.dataset.activeId,'2');delayed();await tick();assert.equal(ws.dataset.activeId,'2','late response must not replace selected chat');
 click(1);await tick();assert.equal(thread.chatInput.value,'Draft','draft restored per thread');
 window.innerWidth=390;click(0);await tick();assert.equal(host.hidden,true);assert.equal(ws.dataset.activeId,'0');assert.equal(ws.classes.has('has-conversation'),false);
 click(2);await tick();assert.equal(body.classes.has('chat-conversation-open'),true);assert.equal(pushes.length,5);
 console.log('PASS '+role+' inbox only, fragment switch, stale response, send cursor, receipts, draft, mobile back');
}
(async()=>{await run('ADMIN');await run('PELANGGAN');})().catch(e=>{console.error(e);process.exit(1)});
