// Crystal Heaven — front-end glue (PHP version)
function toast(msg){
  const el = document.getElementById('toast-msg');
  if (!el) { console.log(msg); return; }
  el.textContent = msg;
  const t = document.getElementById('toast');
  t.classList.add('show');
  clearTimeout(t._t);
  t._t = setTimeout(()=>t.classList.remove('show'), 2800);
}

async function api(action, data){
  const fd = new FormData();
  fd.append('action', action);
  Object.entries(data || {}).forEach(([k,v])=>fd.append(k, v));
  const res = await fetch('api/actions.php', { method: 'POST', body: fd, credentials: 'same-origin' });
  return res.json();
}

async function toggleFav(type, id, btn){
  const r = await api('toggle_fav', { type, id });
  if (!r.ok) { toast(r.error || 'Error'); return; }
  if (btn){
    btn.classList.toggle('active', r.is_fav);
    const i = btn.querySelector('i');
    if (i) i.className = `fa-${r.is_fav?'solid':'regular'} fa-heart`;
    if (type === 'product' && i) i.style.color = r.is_fav ? '#e74c3c' : '#888';
  }
  const fb = document.getElementById('fav-badge');
  if (fb){
    fb.textContent = r.fav_count;
    fb.style.display = r.fav_count > 0 ? 'flex' : 'none';
  }
  toast(r.is_fav ? 'Saved to favorites' : 'Removed from favorites');
}

async function addToCart(type, id){
  const r = await api('add_cart', { type, id });
  if (!r.ok) { toast(r.error || 'Error'); return; }
  const cb = document.getElementById('cart-badge');
  if (cb) cb.textContent = r.cart_count;
  toast(`${r.name} added to cart`);
}

async function changeQty(key, delta){
  const r = await api('update_qty', { key, delta });
  if (r.ok) location.reload();
}
async function removeCartItem(key){
  const r = await api('remove_cart', { key });
  if (r.ok) location.reload();
}

function toggleUserMenu(){
  const d = document.getElementById('user-dropdown');
  if (d) d.style.display = d.style.display === 'none' ? 'block' : 'none';
}
document.addEventListener('click', e => {
  const wrap = document.getElementById('user-menu-wrap');
  if (wrap && !e.target.closest('#user-menu-wrap')){
    const d = document.getElementById('user-dropdown');
    if (d) d.style.display = 'none';
  }
});

// Navbar shadow on scroll
window.addEventListener('scroll', ()=>{
  const n = document.getElementById('navbar');
  if (n) n.classList.toggle('scrolled', window.scrollY > 20);
}, { passive: true });

function togglePwd(id, btn){
  const el = document.getElementById(id);
  const isPw = el.type === 'password';
  el.type = isPw ? 'text' : 'password';
  const i = btn.querySelector('i');
  if (i) i.className = isPw ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
}
