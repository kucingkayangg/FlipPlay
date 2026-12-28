'use strict';

// One API client for all pages. Read the JWT from storage for every protected request.
const API_BASE = document.querySelector('meta[name="api-base"]').content.replace(/\/+$/, '');
const page = document.body.dataset.page;
const $ = id => document.getElementById(id);
const token = () => localStorage.getItem('token');
const types = {Anime:'episode', Movie:'menit', Drama:'season', Manga:'chapter', 'Light Novel':'volume'};
let user = null;
let redirecting = false;

function element(tag, text, className) {
    const node = document.createElement(tag);
    if (text != null) node.textContent = text;
    if (className) node.className = className;
    return node;
}
function button(text, action, classes = 'btn small') {
    const node = element('button', text, classes);
    node.type = 'button';
    node.addEventListener('click', action);
    return node;
}
function link(text, href, className = '') {
    const node = element('a', text, className);
    node.href = href;
    return node;
}
function notice(message, error = false) {
    const box = $('notice');
    box.textContent = message;
    box.classList.toggle('error', error);
    box.hidden = !message;
}
function flash(message, error = false) {
    sessionStorage.setItem('flipplay_notice', JSON.stringify({message,error}));
}
function clearSession() {
    ['token','role','user'].forEach(key => localStorage.removeItem(key));
    user = null;
}
function loginRedirect(message, invalidate = true) {
    if (redirecting) return;
    redirecting = true;
    if (invalidate) clearSession();
    flash(message, true);
    location.replace('/login');
}
class ApiError extends Error {
    constructor(message, status, errors = {}) {
        super(message);
        this.status = status;
        this.errors = errors;
    }
}
async function apiFetch(path, {method = 'GET', body, auth = false, redirect401 = true} = {}) {
    const headers = {Accept:'application/json'};
    if (auth) {
        const jwt = token();
        if (!jwt) {
            if (redirect401) loginRedirect('Sesi berakhir. Silakan login kembali.');
            throw new ApiError('Sesi berakhir. Silakan login kembali.', 401);
        }
        headers.Authorization = 'Bearer ' + jwt;
    }
    // Never set Content-Type yourself for FormData; browser supplies multipart boundary.
    if (body && !(body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(body);
    }
    let response;
    try {
        response = await fetch(API_BASE + path, {method, headers, body, cache:'no-store'});
    } catch {
        throw new ApiError('Tidak dapat terhubung ke API. Pastikan server Laravel berjalan.', 0);
    }
    let data = {};
    try { data = await response.json(); } catch { /* non-JSON error response */ }
    if (!response.ok) {
        if (response.status === 401 && auth && redirect401) {
            loginRedirect('Sesi berakhir atau token tidak valid. Silakan login kembali.');
        }
        const message = response.status === 403 ? 'Akses ditolak (403). Kamu tidak memiliki izin.'
            : response.status === 429 ? 'Terlalu banyak percobaan. Coba lagi sebentar.'
            : response.status >= 500 ? 'Terjadi kesalahan pada server. Coba lagi.'
            : data.message || ('Request gagal (HTTP ' + response.status + ').');
        throw new ApiError(message, response.status, data.errors || {});
    }
    return data;
}
function saveSession(data) {
    localStorage.setItem('token', data.token);
    saveUser(data.user);
}
function saveUser(value) {
    user = value;
    localStorage.setItem('role', value.role);
    localStorage.setItem('user', JSON.stringify(value));
}
function renderNav() {
    const account = $('account');
    account.replaceChildren();
    $('studio-link').hidden = user?.role !== 'creator';
    $('ratings-link').hidden = !user;
    if (!user) {
        account.append(link('Masuk','/login','btn small'),link('Daftar','/register','btn primary small'));
        return;
    }
    const identity = element('div');
    identity.append(element('div', user.name, 'account-name'), element('div', user.role, 'role'));
    account.append(identity, button('Logout', logout, 'btn small'));
}
async function logout(event) {
    const btn = event.currentTarget;
    if (btn.disabled) return;
    btn.disabled = true;
    btn.textContent = 'Keluar...';
    let message = 'Berhasil logout.';
    let failed = false;
    try {
        await apiFetch('/auth/logout', {method:'POST',auth:true,redirect401:false});
    } catch (error) {
        if (error.status !== 401) {
            // Keep the session if revocation failed; let the user retry.
            notice('Logout gagal: ' + error.message, true);
            btn.disabled = false;
            btn.textContent = 'Logout';
            return;
        }
        message = 'Sesi sudah berakhir. Silakan login kembali.';
        failed = true;
    }
    clearSession();
    flash(message, failed);
    location.replace('/login');
}
async function checkSession() {
    if (!token()) {
        clearSession();
        renderNav();
        return;
    }
    try {
        const data = await apiFetch('/auth/me', {auth:true});
        saveUser(data.user);
        renderNav();
    } catch (error) {
        renderNav();
        if (!redirecting) notice(error.message,true);
        throw error;
    }
}
function clearErrors(form) {
    form.querySelectorAll('[data-error]').forEach(node => node.textContent = '');
    form.querySelectorAll('[aria-invalid]').forEach(node => node.removeAttribute('aria-invalid'));
    const error = form.querySelector('.form-error');
    error.hidden = true;
    error.textContent = '';
}
function showErrors(form, error) {
    Object.entries(error.errors || {}).forEach(([field, messages]) => {
        const node = [...form.querySelectorAll('[data-error]')].find(el=>el.dataset.error===field);
        if (node) {
            node.textContent = Array.isArray(messages) ? messages.join(' ') : String(messages);
            form.elements.namedItem(field)?.setAttribute('aria-invalid','true');
        }
    });
    const summary = form.querySelector('.form-error');
    summary.textContent = error.message;
    summary.hidden = false;
}
function busy(form, state, label = 'Memproses...') {
    const submit = form.querySelector('[type="submit"]');
    if (state) {
        submit.dataset.original = submit.textContent;
        submit.textContent = label;
    } else {
        submit.textContent = submit.dataset.original || submit.textContent;
    }
    submit.disabled = state;
    form.setAttribute('aria-busy', String(state));
}
function initAuth() {
    const form = $('auth-form');
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (form.getAttribute('aria-busy') === 'true') return;
        clearErrors(form);
        busy(form,true);
        try {
            const payload = Object.fromEntries(new FormData(form));
            if (page === 'register') {
                await apiFetch('/auth/register',{method:'POST',body:payload});
                flash('Registrasi berhasil. Silakan login.');
                location.assign('/login');
            } else {
                const data = await apiFetch('/auth/login',{method:'POST',body:payload});
                saveSession(data);
                flash('Login berhasil. Selamat datang, ' + data.user.name + '!');
                location.assign('/');
            }
        } catch (error) { showErrors(form,error); }
        finally { busy(form,false); }
    });
}
function safeCover(url) {
    if (!url) return null;
    try {
        const parsed = new URL(url, location.href);
        return ['http:','https:'].includes(parsed.protocol) ? parsed.href : null;
    } catch { return null; }
}
function coverImage(url, title, className = '') {
    const img = element('img', null, className);
    img.src = url;
    img.alt = 'Cover ' + title;
    img.loading = 'lazy';
    img.addEventListener('error', () => img.remove());
    return img;
}
function card(media) {
    const panel = element('article', null,'media-card');
    const url = safeCover(media.thumbnail_url);
    const cover = url ? link('',url,'cover') : element('div',null,'cover');
    cover.dataset.type = media.type;
    cover.append(element('div',media.title,'poster-name'));
    if (url) {
        cover.target = '_blank';
        cover.rel = 'noopener noreferrer';
        cover.setAttribute('aria-label','Buka cover ' + media.title);
        cover.append(coverImage(url,media.title));
    }
    const body = element('div',null,'card-body');
    const meta = element('div',null,'card-meta');
    meta.append(element('span',media.type),element('span','★ ' + Number(media.rating).toFixed(1),'rating'));
    body.append(meta,element('h3',media.title),element('p',media.synopsis,'synopsis'),
        element('p',media.genre+' · '+media.extra_value+' '+(types[media.type]||''),'detail-meta'));
    if (user) body.append(ratingForm(media));
    else body.append(link('Masuk untuk memberi rating','/login','btn small full'));
    panel.append(cover,body);
    return panel;
}
function pagination(target, meta, go) {
    target.replaceChildren();
    if (!meta || meta.last_page <= 1) return;
    const prev = button('‹ Sebelumnya',()=>go(meta.current_page-1));
    const next = button('Berikutnya ›',()=>go(meta.current_page+1));
    prev.disabled = meta.current_page <= 1;
    next.disabled = meta.current_page >= meta.last_page;
    target.append(prev,element('span',meta.current_page+' / '+meta.last_page),next);
}
let catalogSearch = '';
let catalogVersion = 0;
async function loadCatalog(number = 1) {
    const version = ++catalogVersion;
    const list = $('catalog-list');
    const searchButton = $('search-form').querySelector('button');
    searchButton.disabled = true;
    list.replaceChildren(element('div','Memuat katalog...','loading'));
    $('catalog-pages').replaceChildren();
    try {
        const data = await apiFetch('/media?' + new URLSearchParams({page:number,search:catalogSearch,sort:'latest'}));
        if (version !== catalogVersion) return;
        list.replaceChildren(...data.data.map(card));
        if (!data.data.length) list.append(element('div','Tidak ada konten yang ditemukan.','empty'));
        $('catalog-count').textContent = (data.meta?.total ?? data.data.length)+' konten tersedia';
        pagination($('catalog-pages'),data.meta,loadCatalog);
    } catch (error) {
        if (version === catalogVersion) {
            list.replaceChildren(element('div',error.message,'empty'));
            list.append(button('Coba lagi',()=>loadCatalog(number),'btn'));
        }
    } finally {
        if (version === catalogVersion) searchButton.disabled = false;
    }
}
function initCatalog() {
    $('search-form').addEventListener('submit',e=>{
        e.preventDefault();
        catalogSearch = $('search').value.trim();
        loadCatalog();
    });
    loadCatalog();
}
let editing = null;
let studioPage = 1;
let previewObjectUrl = null;
function preview(url) {
    if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
    previewObjectUrl = null;
    $('cover-preview').hidden = !url;
    if (url) $('preview-img').src = url;
    else $('preview-img').removeAttribute('src');
}
function updateExtraLabel() {
    $('extra-label').textContent = 'Jumlah ' + (types[$('type').value] || 'unit');
    if ($('type').value === 'Movie') $('extra-label').textContent = 'Durasi (menit)';
}
function resetMediaForm() {
    editing = null;
    const form = $('media-form');
    form.reset();
    clearErrors(form);
    $('form-title').textContent = 'Tambah konten';
    $('cancel-edit').hidden = true;
    preview(null);
    updateExtraLabel();
}
function editMedia(media) {
    const form = $('media-form');
    if (form.getAttribute('aria-busy') === 'true') return;
    resetMediaForm();
    editing = media;
    ['title','type','genre','synopsis','rating','extra_value'].forEach(key=>form.elements.namedItem(key).value=media[key]);
    $('form-title').textContent = 'Ubah konten';
    $('cancel-edit').hidden = false;
    preview(safeCover(media.thumbnail_url));
    updateExtraLabel();
    $('title').focus();
}
async function loadStudio(number = studioPage) {
    const list = $('studio-list');
    const row = element('tr');
    const cell = element('td','Memuat konten...','loading');
    cell.colSpan = 4;
    row.append(cell);
    list.replaceChildren(row);
    $('studio-pages').replaceChildren();
    try {
        const data = await apiFetch('/creator/media?' + new URLSearchParams({page:number,sort:'latest'}),{auth:true});
        studioPage = data.meta?.current_page || number;
        if (data.meta && number > data.meta.last_page) return loadStudio(data.meta.last_page);
        list.replaceChildren();
        $('studio-count').textContent = (data.meta?.total ?? data.data.length)+' konten';
        for (const media of data.data) {
            const tr = element('tr');
            const title = element('td',null,'table-title');
            const url = safeCover(media.thumbnail_url);
            if (url) {
                const a = link('',url);
                a.target='_blank'; a.rel='noopener noreferrer'; a.append(coverImage(url,media.title,'table-thumb'));
                title.append(a);
            }
            title.append(document.createTextNode(media.title));
            const actions = element('td');
            const wrapper = element('div',null,'table-actions');
            wrapper.append(button('Ubah',()=>editMedia(media)),button('Hapus',e=>deleteMedia(media,e.currentTarget),'btn small danger'));
            actions.append(wrapper);
            tr.append(title,element('td',media.type),element('td',Number(media.rating).toFixed(1)),actions);
            list.append(tr);
        }
        if (!data.data.length) {
            const emptyRow=element('tr'),emptyCell=element('td','Belum ada konten.');
            emptyCell.colSpan=4; emptyRow.append(emptyCell); list.append(emptyRow);
        }
        pagination($('studio-pages'),data.meta,loadStudio);
    } catch(error) {
        cell.textContent=error.message;
        notice(error.message,true);
    }
}
async function deleteMedia(media, btn) {
    if ($('media-form').getAttribute('aria-busy')==='true') return;
    if (!confirm('Hapus konten "'+media.title+'"?')) return;
    btn.disabled=true;btn.textContent='Menghapus...';
    try {
        await apiFetch('/creator/media/'+media.id,{method:'DELETE',auth:true});
        if (editing?.id === media.id) resetMediaForm();
        notice('Konten berhasil dihapus.');
        await loadStudio();
    } catch(error) { notice(error.message,true); }
    finally {btn.disabled=false;btn.textContent='Hapus';}
}
function initStudio() {
    const form = $('media-form');
    $('studio-loading').hidden = true;
    $('studio').hidden = false;
    $('new-media').addEventListener('click',()=>{if (form.getAttribute('aria-busy')!=='true') {resetMediaForm();$('title').focus();}});
    $('cancel-edit').addEventListener('click',()=>{if (form.getAttribute('aria-busy')!=='true') resetMediaForm();});
    $('type').addEventListener('change',updateExtraLabel);
    $('thumbnail').addEventListener('change',()=>{
        const file = $('thumbnail').files[0];
        preview(null);
        if (file && file.type.startsWith('image/')) {
            previewObjectUrl = URL.createObjectURL(file);
            $('preview-img').src = previewObjectUrl;
            $('cover-preview').hidden = false;
        } else if (!file && editing) preview(safeCover(editing.thumbnail_url));
    });
    form.addEventListener('submit',async e=>{
        e.preventDefault();
        if (form.getAttribute('aria-busy')==='true') return;
        clearErrors(form);
        const data = new FormData(form);
        if (!$('thumbnail').files.length) data.delete('thumbnail');
        const current = editing;
        // POST + _method PATCH enables PHP to parse a multipart update.
        if (current) data.append('_method','PATCH');
        busy(form,true,'Menyimpan...');
        try {
            await apiFetch('/creator/media'+(current ? '/'+current.id : ''),{method:'POST',auth:true,body:data});
            notice(current ? 'Konten berhasil diubah.' : 'Konten berhasil ditambahkan.');
            resetMediaForm();
            // The frontend requests newest media first, so a new item appears on page one.
            await loadStudio(current ? studioPage : 1);
        } catch(error) {showErrors(form,error);}
        finally {busy(form,false);}
    });
    loadStudio();
}

const ratingLabels = ['Sangat Buruk','Buruk','Cukup','Baik','Sangat Baik'];
function ratingSelect(current = null) {
    const select = element('select');
    select.setAttribute('aria-label', 'Nilai rating pribadi');
    select.required = true;
    const placeholder = element('option','Pilih rating 1–5');
    placeholder.value = '';
    placeholder.disabled = true;
    select.append(placeholder);
    ratingLabels.forEach((label, i) => {
        const option = element('option', (i+1)+' — '+label);
        option.value = String(i+1);
        select.append(option);
    });
    select.value = current === null ? '' : String(current);
    return select;
}
function ratingForm(media) {
    const form = element('form',null,'personal-rating-form');
    const label = element('label','Rating pribadi (1–5)');
    const select = ratingSelect();
    const submit = element('button','Beri rating','btn primary small');
    submit.type = 'submit';
    const feedback = element('p',null,'rating-feedback');
    feedback.setAttribute('role','status');
    label.append(select);
    form.append(label,submit,feedback);
    form.addEventListener('submit',async event => {
        event.preventDefault();
        if (submit.disabled || !select.value) return;
        submit.disabled = true; select.disabled = true;
        feedback.textContent = '';
        try {
            const data = await apiFetch('/ratings',{method:'POST',auth:true,body:{media_id:media.id,rating:Number(select.value)}});
            feedback.classList.remove('error');
            feedback.textContent = data.message;
            form.append(link('Kelola di Rating Saya','/my-ratings','btn small'));
            submit.textContent = 'Rating tersimpan';
        } catch(error) {
            feedback.classList.add('error');
            feedback.textContent = error.errors?.media_id?.[0] || error.errors?.rating?.[0] || error.message;
            submit.disabled = false; select.disabled = false;
        }
    });
    return form;
}
async function loadMyRatings() {
    const target = $('my-ratings-list');
    target.replaceChildren(element('p','Memuat rating...','muted'));
    try {
        const result = await apiFetch('/ratings',{auth:true});
        if (!result.data.length) {
            target.replaceChildren(element('p','Belum ada rating pribadi.','muted'),link('Buka katalog','/#catalog','btn primary'));
            return;
        }
        const wrap = element('div',null,'table-wrap');
        const table = element('table');
        const head = element('thead'), headRow = element('tr');
        ['Media','Rating pribadi','Aksi'].forEach(title => headRow.append(element('th',title)));
        head.append(headRow); table.append(head);
        const list = element('tbody');
        for (const item of result.data) {
            const row = element('tr');
            const title = element('td',item.media.title,'table-title');
            title.append(element('div',item.media.type+' · '+item.media.genre,'muted'));
            const value = element('td');
            const select = ratingSelect(item.rating);
            select.className = 'rating-edit-select';
            value.append(select);
            const action = element('td');
            const actions = element('div',null,'rating-row-actions');
            const feedback = element('p',null,'rating-feedback');
            feedback.setAttribute('role','status');
            let save, remove;
            const setBusy = state => { save.disabled = state; remove.disabled = state; select.disabled = state; };
            save = button('Simpan perubahan',async () => {
                setBusy(true);
                try {
                    const updated = await apiFetch('/ratings/'+item.id,{method:'PATCH',auth:true,body:{rating:Number(select.value)}});
                    feedback.classList.remove('error'); feedback.textContent = updated.message;
                } catch(error) {
                    feedback.classList.add('error'); feedback.textContent = error.errors?.rating?.[0] || error.message;
                } finally { setBusy(false); }
            },'btn primary small');
            remove = button('Hapus',async () => {
                if (!confirm('Hapus rating untuk '+item.media.title+'?')) return;
                setBusy(true);
                try {
                    await apiFetch('/ratings/'+item.id,{method:'DELETE',auth:true});
                    notice('Rating berhasil dihapus.');
                    await loadMyRatings();
                } catch(error) {
                    feedback.classList.add('error'); feedback.textContent = error.message;
                    setBusy(false);
                }
            },'btn danger small');
            actions.append(save,remove); action.append(actions,feedback);
            row.append(title,value,action); list.append(row);
        }
        table.append(list); wrap.append(table);
        target.replaceChildren(wrap);
    } catch(error) {
        target.replaceChildren(element('p',error.message,'empty'),button('Coba lagi',loadMyRatings));
    }
}

async function boot() {
    const queued = sessionStorage.getItem('flipplay_notice');
    if (queued) {
        sessionStorage.removeItem('flipplay_notice');
        try {const data = JSON.parse(queued);notice(data.message,data.error);} catch {}
    }
    if (page === 'login' || page === 'register') {
        renderNav();
        initAuth();
        // Login remains available for switching from a user account to creator.
        return;
    }
    if (page === 'catalog') {
        try { await checkSession(); } catch {}
        if (!redirecting) initCatalog();
        return;
    }
    if (page === 'ratings') {
        if (!token()) return loginRedirect('Silakan login untuk melihat rating pribadi.');
        try {
            await checkSession();
            await loadMyRatings();
        } catch(error) {
            if (!redirecting) $('my-ratings-list').textContent = error.message;
        }
        return;
    }
    if (page === 'studio') {
        if (!token()) return loginRedirect('Silakan login sebagai creator untuk membuka Creator Studio.');
        try {
            await checkSession();
            if (user?.role !== 'creator') {
                // Keep the user JWT; the restricted page is still inaccessible.
                return loginRedirect('Akses ditolak. Creator Studio hanya untuk role creator.', false);
            }
            initStudio();
        } catch(error) {
            if (!redirecting) {
                $('studio-loading').textContent=error.message;
                $('studio-loading').className='empty';
            }
        }
    }
}
boot();
