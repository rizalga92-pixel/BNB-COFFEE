(() => {
  const KEY = 'kedai_cart';
  const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
  const getCart = () => { try { return JSON.parse(localStorage.getItem(KEY)) || {}; } catch (e) { return {}; } };
  const saveCart = c => { try { localStorage.setItem(KEY, JSON.stringify(c)); } catch (e) {} updateBadge(); };
  const updateBadge = (bump) => {
    const bs = document.querySelectorAll('.cart-count'); if (!bs.length) return;
    const n = Object.values(getCart()).reduce((a, i) => a + i.qty, 0);
    bs.forEach(b => {
      b.textContent = n; b.classList.toggle('on', n > 0);
      if (bump) { b.classList.remove('bump'); void b.offsetWidth; b.classList.add('bump'); }
    });
  };
  updateBadge();

  // Setelah pesanan sukses, kosongkan keranjang
  if (document.body.dataset.clearCart) { try { localStorage.removeItem(KEY); } catch (e) {} updateBadge(); }

  // Navbar mobile
  const tg = document.getElementById('navToggle'), links = document.getElementById('navLinks');
  if (tg) tg.addEventListener('click', () => {
    const open = links.classList.toggle('open');
    tg.setAttribute('aria-expanded', open);
  });

  // Tombol Tambah
  document.addEventListener('click', e => {
    const btn = e.target.closest('.btn-add'); if (!btn) return;
    const c = getCart(), id = btn.dataset.id;
    c[id] = c[id] || { nama: btn.dataset.nama, harga: +btn.dataset.harga, emoji: btn.dataset.emoji, qty: 0 };
    c[id].qty++;
    saveCart(c); updateBadge(true);
    const old = btn.textContent; btn.textContent = 'Ditambahkan'; btn.classList.add('done');
    setTimeout(() => { btn.textContent = old; btn.classList.remove('done'); }, 900);
  });

  // Filter kategori
  const chips = document.querySelectorAll('.chip');
  chips.forEach(ch => ch.addEventListener('click', () => {
    chips.forEach(x => x.classList.toggle('on', x === ch));
    document.querySelectorAll('#menuGrid .card').forEach(card => {
      card.hidden = ch.dataset.kat !== '*' && card.dataset.kat !== ch.dataset.kat;
    });
  }));

  // Muncul saat di-scroll (sekali)
  const rv = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(x => { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } }), { threshold: .15 });
    rv.forEach(el => io.observe(el));
  } else rv.forEach(el => el.classList.add('in'));

  // Halaman keranjang
  const list = document.getElementById('cartList');
  if (list) {
    const total = document.getElementById('cartTotal'), input = document.getElementById('itemsInput');
    const empty = document.getElementById('cartEmpty'), submit = document.getElementById('submitBtn');
    const mk = (tag, cls, txt) => { const x = document.createElement(tag); if (cls) x.className = cls; if (txt != null) x.textContent = txt; return x; };
    const render = () => {
      const c = getCart(); list.innerHTML = ''; let sum = 0; const payload = {};
      Object.entries(c).forEach(([id, it]) => {
        sum += it.harga * it.qty; payload[id] = it.qty;
        const row = mk('div', 'cart-row');
        row.appendChild(mk('div', 'em', it.emoji || ''));
        const mid = mk('div'); mid.appendChild(mk('strong', '', it.nama)); mid.appendChild(mk('div', 'muted', rp(it.harga)));
        const q = mk('div', 'qty');
        const minus = mk('button', '', '-'), plus = mk('button', '', '+');
        minus.type = plus.type = 'button'; minus.setAttribute('aria-label', 'Kurangi'); plus.setAttribute('aria-label', 'Tambah');
        minus.onclick = () => { it.qty > 1 ? it.qty-- : delete c[id]; saveCart(c); render(); };
        plus.onclick = () => { it.qty < 50 && it.qty++; saveCart(c); render(); };
        q.append(minus, mk('span', '', it.qty), plus); mid.appendChild(q);
        const right = mk('div'); right.style.textAlign = 'right';
        right.appendChild(mk('strong', '', rp(it.harga * it.qty)));
        const rm = mk('button', 'rm', 'Hapus'); rm.type = 'button'; rm.style.display = 'block';
        rm.onclick = () => { delete c[id]; saveCart(c); render(); };
        right.appendChild(rm);
        row.append(mid, right);
        list.appendChild(row);
      });
      const n = Object.keys(c).length;
      total.textContent = rp(sum); input.value = JSON.stringify(payload);
      empty.hidden = n > 0; submit.disabled = n === 0;
    };
    render();
  }
})();
