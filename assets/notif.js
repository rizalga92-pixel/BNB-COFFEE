(() => {
  // Notifikasi status pesanan untuk pelanggan (aktif jika browser ini punya pesanan)
  if (!document.body.dataset.orders) return;
  const KEY = 'bnb_status';
  const LABEL = { baru: 'Menunggu kasir', diproses: 'Sedang dibuat', selesai: 'Selesai', batal: 'Dibatalkan' };
  let ctx = null;
  const audio = () => {
    try {
      ctx = ctx || new (window.AudioContext || window.webkitAudioContext)();
      if (ctx.state === 'suspended') ctx.resume();
      return ctx;
    } catch (e) { return null; }
  };
  document.addEventListener('pointerdown', audio, { once: true });
  const chime = () => {
    const c = audio(); if (!c) return;
    [784, 988].forEach((f, i) => {
      const o = c.createOscillator(), g = c.createGain(), t = c.currentTime + i * 0.2;
      o.type = 'sine'; o.frequency.value = f; o.connect(g); g.connect(c.destination);
      g.gain.setValueAtTime(0.0001, t);
      g.gain.exponentialRampToValueAtTime(0.35, t + 0.03);
      g.gain.exponentialRampToValueAtTime(0.0001, t + 0.6);
      o.start(t); o.stop(t + 0.65);
    });
  };

  // kartu pemberitahuan di dalam halaman
  const toast = (judul, isi) => {
    document.querySelectorAll('.toast').forEach(x => x.remove());
    const t = document.createElement('div');
    t.className = 'toast'; t.setAttribute('role', 'status');
    const b = document.createElement('strong'); b.textContent = judul;
    const p = document.createElement('span'); p.textContent = isi;
    t.append(b, p);
    t.onclick = () => t.remove();
    document.body.appendChild(t);
    requestAnimationFrame(() => t.classList.add('show'));
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 500); }, 9000);
  };

  const pesan = o => {
    const dineIn = /^Dine in/.test(o.jenis);
    if (o.status === 'diproses') return ['Pesananmu sedang dibuat ☕', 'Pesanan #' + o.id + ' sedang disiapkan oleh barista kami.'];
    if (o.status === 'selesai') return ['Pesananmu sudah siap! 🎉', dineIn ? 'Pesanan #' + o.id + ' segera diantar ke mejamu. Selamat menikmati!' : 'Pesanan #' + o.id + ' sudah bisa diambil di kasir. Selamat menikmati!'];
    if (o.status === 'batal') return ['Pesanan dibatalkan', 'Pesanan #' + o.id + ' dibatalkan. Tanyakan ke kasir bila ada pertanyaan.'];
    return null;
  };
  const beritahu = o => {
    const m = pesan(o); if (!m) return;
    toast(m[0], m[1]); chime();
    try { if (navigator.vibrate) navigator.vibrate([200, 100, 200]); } catch (e) {}
    if ('Notification' in window && Notification.permission === 'granted') {
      try { new Notification(m[0], { body: m[1], tag: 'pesanan-' + o.id, icon: 'assets/img/favicon.png' }); } catch (e) {}
    }
  };

  const tampilStatus = o => {
    document.querySelectorAll('[data-order-status="' + o.id + '"]').forEach(x => {
      x.textContent = LABEL[o.status] || o.status;
      x.className = 'badge b-' + o.status;
    });
  };

  async function cek() {
    try {
      const r = await fetch('status.php', { cache: 'no-store' });
      const d = await r.json();
      let lama = {};
      try { lama = JSON.parse(localStorage.getItem(KEY)) || {}; } catch (e) {}
      d.orders.forEach(o => {
        if (lama[o.id] && lama[o.id] !== o.status) beritahu(o);
        lama[o.id] = o.status;
        tampilStatus(o);
      });
      try { localStorage.setItem(KEY, JSON.stringify(lama)); } catch (e) {}
    } catch (e) {}
  }
  cek();
  setInterval(cek, 7000);

  // tombol izin notifikasi browser
  const btn = document.getElementById('notifBtn');
  if (btn && 'Notification' in window && Notification.permission === 'default') {
    btn.hidden = false;
    btn.onclick = async () => {
      const p = await Notification.requestPermission();
      btn.hidden = true;
      if (p === 'granted') toast('Notifikasi aktif 🔔', 'Kamu akan diberi tahu saat status pesananmu berubah.');
    };
  }
})();
