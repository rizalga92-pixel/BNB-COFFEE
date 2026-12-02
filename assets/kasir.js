(() => {
  const csrf = (window.KASIR || {}).csrf || '';
  const $ = id => document.getElementById(id);
  const el = (tag, cls, txt) => { const x = document.createElement(tag); if (cls) x.className = cls; if (txt != null) x.textContent = txt; return x; };
  const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');

  let soundOn = localStorage.getItem('kasir_sound') !== '0';
  let known = new Set(), pertama = true, adaBaru = false, ctx = null;

  // ---------- suara ----------
  const audio = () => {
    try {
      ctx = ctx || new (window.AudioContext || window.webkitAudioContext)();
      if (ctx.state === 'suspended') ctx.resume();
      return ctx;
    } catch (e) { return null; }
  };
  const ting = () => {
    if (!soundOn) return;
    const c = audio(); if (!c) return;
    [880, 1175, 1568].forEach((f, i) => {
      const o = c.createOscillator(), g = c.createGain(), t = c.currentTime + i * 0.17;
      o.type = 'sine'; o.frequency.value = f; o.connect(g); g.connect(c.destination);
      g.gain.setValueAtTime(0.0001, t);
      g.gain.exponentialRampToValueAtTime(0.5, t + 0.02);
      g.gain.exponentialRampToValueAtTime(0.0001, t + 0.55);
      o.start(t); o.stop(t + 0.6);
    });
  };
  const bicara = teks => {
    if (!soundOn || !('speechSynthesis' in window)) return;
    try {
      const u = new SpeechSynthesisUtterance(teks);
      u.lang = 'id-ID'; u.rate = 0.95;
      setTimeout(() => speechSynthesis.speak(u), 650);
    } catch (e) {}
  };
  // browser hanya mengizinkan suara setelah pengguna menyentuh halaman
  document.addEventListener('pointerdown', audio, { once: true });

  const ubahTombolSuara = () => { $('btnSuara').textContent = soundOn ? '🔊 Suara: nyala' : '🔇 Suara: mati'; };
  ubahTombolSuara();
  $('btnSuara').onclick = () => { soundOn = !soundOn; localStorage.setItem('kasir_sound', soundOn ? '1' : '0'); ubahTombolSuara(); if (soundOn) ting(); };
  $('btnAktif').onclick = async () => {
    audio(); ting();
    let info = 'Suara aktif.';
    if ('Notification' in window) {
      const p = Notification.permission === 'default' ? await Notification.requestPermission() : Notification.permission;
      info += p === 'granted' ? ' Notifikasi browser aktif.' : ' Notifikasi browser diblokir (suara dan tanda di layar tetap jalan).';
    }
    $('infoSuara').textContent = info + ' Biarkan halaman ini terbuka.';
    $('btnAktif').textContent = '✅ Aktif';
  };

  // ---------- pemberitahuan pesanan baru ----------
  const mejaText = o => /^Dine in - Meja /.test(o.jenis) ? 'meja ' + o.jenis.replace(/^Dine in - Meja /, '') : 'take away';
  const alarm = fresh => {
    ting();
    bicara(fresh.length === 1 ? 'Pesanan baru, ' + mejaText(fresh[0]) : fresh.length + ' pesanan baru');
    try { if (navigator.vibrate) navigator.vibrate([300, 150, 300]); } catch (e) {}
    if ('Notification' in window && Notification.permission === 'granted') {
      fresh.forEach(o => {
        try {
          const n = o.items.reduce((a, i) => a + i.qty, 0);
          new Notification('Pesanan baru #' + o.id, { body: o.jenis + ' - ' + n + ' item - ' + rp(o.total), tag: 'order-' + o.id, icon: '../assets/img/favicon.png' });
        } catch (e) {}
      });
    }
  };
  // selama masih ada pesanan baru yang belum diproses, bunyi diulang tiap 15 detik
  setInterval(() => { if (adaBaru) ting(); }, 15000);

  // ---------- tampilan ----------
  const kartu = o => {
    const c = el('div', 'ord ' + o.status);
    const top = el('div', 'ord-top');
    top.append(el('span', '', '#' + o.id + ' ' + o.nama), el('span', '', rp(o.total)));
    c.append(top, el('div', 'ord-meta', o.waktu + ' - ' + o.jenis + ' - ' + o.metode));
    const ul = el('ul');
    o.items.forEach(i => ul.append(el('li', '', i.qty + ' x ' + i.nama)));
    c.append(ul);
    if (o.catatan) c.append(el('div', 'ord-note', 'Catatan: ' + o.catatan));
    const act = el('div', 'ord-act');
    const tombol = (teks, st, cls) => { const b = el('button', 'btn btn-sm ' + cls, teks); b.type = 'button'; b.onclick = () => ubah(o.id, st, b); act.append(b); };
    if (o.status === 'baru') { tombol('Proses', 'diproses', 'btn-primary'); tombol('Batal', 'batal', 'btn-danger'); }
    else if (o.status === 'diproses') { tombol('Selesai', 'selesai', 'btn-primary'); tombol('Batal', 'batal', 'btn-danger'); }
    if (act.children.length) c.append(act);
    return c;
  };
  const isi = (id, list) => {
    const box = $(id); box.replaceChildren();
    if (!list.length) box.append(el('p', 'muted', 'Kosong'));
    list.forEach(o => box.append(kartu(o)));
  };
  const koneksi = (ok, teks) => { const k = $('koneksi'); k.textContent = teks; k.className = 'badge ' + (ok ? 'b-selesai' : 'b-gagal'); };

  async function muat() {
    try {
      const r = await fetch('api_kasir.php', { cache: 'no-store' });
      if (r.status === 401) { koneksi(false, 'Sesi habis - masuk lagi'); return; }
      const d = await r.json();
      const baru = d.orders.filter(o => o.status === 'baru'), proses = d.orders.filter(o => o.status === 'diproses'), selesai = d.orders.filter(o => o.status === 'selesai');
      isi('colBaru', baru); isi('colProses', proses); isi('colSelesai', selesai);
      $('nBaru').textContent = baru.length; $('nProses').textContent = proses.length; $('nSelesai').textContent = selesai.length;
      adaBaru = baru.length > 0;
      const fresh = baru.filter(o => !known.has(o.id));
      if (!pertama && fresh.length) alarm(fresh);
      d.orders.forEach(o => known.add(o.id));
      pertama = false;
      document.title = (baru.length ? '(' + baru.length + ') ' : '') + 'Kasir - Brew&Bloom';
      koneksi(true, 'Terhubung');
    } catch (e) { koneksi(false, 'Terputus - mencoba lagi'); }
  }
  async function ubah(id, status, tombol) {
    if (status === 'batal' && !confirm('Batalkan pesanan #' + id + '?')) return;
    tombol.disabled = true;
    const f = new FormData(); f.append('id', id); f.append('status', status); f.append('csrf', csrf);
    try { await fetch('api_status.php', { method: 'POST', body: f }); } catch (e) {}
    muat();
  }
  muat();
  setInterval(muat, 4000);
})();
