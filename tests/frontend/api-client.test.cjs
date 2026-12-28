// Run with node --test tests/frontend/api-client.test.cjs (no npm packages required).
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');

const script = fs.readFileSync(path.join(__dirname,'../../public/flipplay/app.js'),'utf8').replace(/\nboot\(\);\s*$/, '');
function store(initial = {}) {
    const entries = new Map(Object.entries(initial));
    return { getItem: key => entries.get(key) ?? null, setItem: (key,val)=>entries.set(key,String(val)), removeItem:key=>entries.delete(key) };
}
function fixture(initial = {}, reply = {status:200,data:{}}, page = 'studio') {
    const localStorage = store(initial);
    const sessionStorage = store();
    const calls = [], redirects = [];
    const nodes = {};
    const node = id => nodes[id] ||= {hidden:false, textContent:'', replaceChildren(){}, append(){}, classList:{toggle(){}}};
    const ctx = vm.createContext({
        document: {querySelector:()=>({content:'/api/'}),body:{dataset:{page}},getElementById:node,createElement:()=>({append(){},addEventListener(){},setAttribute(){}})},
        localStorage,sessionStorage,FormData,URL,URLSearchParams,
        location:{href:'http://127.0.0.1:8000/',replace:url=>redirects.push(url),assign:url=>redirects.push(url)},
        fetch:async(url,options)=>{calls.push({url,options});return {status:reply.status,ok:reply.status>=200&&reply.status<300,json:async()=>reply.data};},
    });
    vm.runInContext(script,ctx);
    return {ctx,localStorage,sessionStorage,calls,redirects,nodes,evaluate:code=>vm.runInContext(code,ctx)};
}
test('JWT current token and JSON request use centralized base URL',async()=>{
    const f=fixture({token:'old',role:'creator'});
    f.localStorage.setItem('token','new');
    await f.evaluate("apiFetch('/creator/media',{method:'POST',body:{title:'Example'},auth:true})");
    assert.equal(f.calls[0].url,'/api/creator/media');
    assert.equal(f.calls[0].options.headers.Authorization,'Bearer new');
    assert.equal(f.calls[0].options.headers['Content-Type'],'application/json');
    assert.equal(f.calls[0].options.body,'{"title":"Example"}');
});
test('multipart boundary is left to browser and PATCH method override kept',async()=>{
    const f=fixture({token:'abc'});
    await f.evaluate("const data = new FormData(); data.append('title','Example'); data.append('_method','PATCH'); apiFetch('/creator/media/1',{auth:true,method:'POST',body:data})");
    assert.equal(f.calls[0].options.headers['Content-Type'],undefined);
    assert.equal(f.calls[0].options.body.get('_method'),'PATCH');
});
test('missing token rejects without API call and redirects to login',async()=>{
    const f=fixture({role:'creator'});
    await assert.rejects(f.evaluate("apiFetch('/creator/media',{auth:true})"),/Sesi berakhir/);
    assert.equal(f.calls.length,0);
    assert.deepEqual(f.redirects,['/login']);
    assert.equal(f.localStorage.getItem('role'),null);
});
test('401 from protected endpoint invalidates session and redirects',async()=>{
    const f=fixture({token:'invalid',role:'creator',user:'{}'},{status:401,data:{message:'Unauthorized'}});
    await assert.rejects(f.evaluate("apiFetch('/creator/media',{auth:true})"));
    assert.deepEqual(f.redirects,['/login']);
    assert.equal(f.localStorage.getItem('token'),null);
    assert.match(f.sessionStorage.getItem('flipplay_notice'),/Sesi berakhir/);
});
test('403 and 422 are handled without redirect, field errors preserved',async()=>{
    const f=fixture({token:'user'},{status:403,data:{message:'Forbidden'}});
    await assert.rejects(f.evaluate("apiFetch('/creator/media',{auth:true})"),/403/);
    assert.deepEqual(f.redirects,[]);
    const v=fixture({token:'creator'},{status:422,data:{message:'Invalid data',errors:{title:['Judul wajib diisi.']}}});
    await assert.rejects(v.evaluate("apiFetch('/creator/media',{auth:true})"),e=>e.status===422&&e.errors.title[0]==='Judul wajib diisi.');
});
test('login stores role and token, session clearance removes all',()=>{
    const f=fixture();
    f.evaluate("saveSession({token:'jwt',user:{id:1,role:'creator'}})");
    assert.equal(f.localStorage.getItem('token'),'jwt');
    assert.equal(f.localStorage.getItem('role'),'creator');
    f.evaluate('clearSession()');
    assert.equal(f.localStorage.getItem('user'),null);
});
test('guest Studio route guard redirects without requesting protected data',async()=>{
    const f=fixture();
    await f.evaluate('boot()');
    assert.deepEqual(f.redirects,['/login']);
    assert.equal(f.calls.length,0);
});
test('cover rejects executable URL but accepts server image',()=>{
    const f=fixture();
    assert.equal(f.evaluate("safeCover('javascript:alert(1)')"),null);
    assert.equal(f.evaluate("safeCover('/storage/thumbnails/test.png')"),'http://127.0.0.1:8000/storage/thumbnails/test.png');
});
test('rating POST sends integer rating and media id, not a caller-supplied user id',async()=>{
    const f=fixture({token:'rating-user'},{status:201,data:{message:'Rating berhasil diberikan.'}});
    await f.evaluate("apiFetch('/ratings',{method:'POST',auth:true,body:{media_id:1,rating:5}})");
    assert.equal(f.calls[0].url,'/api/ratings');
    assert.equal(f.calls[0].options.headers.Authorization,'Bearer rating-user');
    assert.deepEqual(JSON.parse(f.calls[0].options.body),{media_id:1,rating:5});
});
test('guest Rating Saya is redirected to login',async()=>{
    const f=fixture({},undefined,'ratings');
    await f.evaluate('boot()');
    assert.deepEqual(f.redirects,['/login']);
    assert.equal(f.calls.length,0);
});
