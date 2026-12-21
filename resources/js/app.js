import './bootstrap';

/**
 * Perilaku global kerangka aplikasi: sidebar, dropdown, toast, modal, konfirmasi, loading state.
 * Skrip khusus modul berada di app/Modules/<Modul>/Resources/js.
 */
const root = document.body;
const shell = document.getElementById('shell');
const COLLAPSE_KEY = 'sidebar-collapsed';

// Sidebar: collapse di desktop (diingat), drawer di tablet/mobile.
const isDesktop = () => window.matchMedia('(min-width: 1025px)').matches;
try { if (shell && localStorage.getItem(COLLAPSE_KEY) === '1' && isDesktop()) shell.classList.add('is-collapsed'); } catch { /* storage tidak tersedia */ }

document.querySelectorAll('[data-nav-toggle]').forEach((btn) => btn.addEventListener('click', () => {
    if (isDesktop()) {
        const collapsed = shell.classList.toggle('is-collapsed');
        try { localStorage.setItem(COLLAPSE_KEY, collapsed ? '1' : '0'); } catch { /* abaikan */ }
    } else {
        shell.classList.toggle('nav-open');
    }
}));
// Drawer: tutup dengan Esc atau saat menu dipilih.
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') shell?.classList.remove('nav-open'); });
document.querySelectorAll('.sidebar .nav-link').forEach((a) => a.addEventListener('click', () => shell.classList.remove('nav-open')));
document.querySelectorAll('[data-nav-close]').forEach((el) => el.addEventListener('click', () => shell.classList.remove('nav-open')));

// Dropdown <details>: tutup saat klik di luar atau menekan Esc.
document.addEventListener('click', (e) => {
    document.querySelectorAll('details.dd[open]').forEach((d) => { if (!d.contains(e.target)) d.removeAttribute('open'); });
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') document.querySelectorAll('details.dd[open]').forEach((d) => d.removeAttribute('open'));
});

// Toast otomatis hilang.
document.querySelectorAll('[data-toast-stack]').forEach((stack) => {
    const close = () => stack.remove();
    stack.querySelector('[data-toast-close]')?.addEventListener('click', close);
    setTimeout(close, 6000);
});

// Modal <dialog>: tombol buka/tutup deklaratif.
document.addEventListener('click', (e) => {
    const open = e.target.closest('[data-modal-open]');
    if (open) { document.getElementById(open.dataset.modalOpen)?.showModal(); return; }
    if (e.target.closest('[data-modal-close]')) { e.target.closest('dialog')?.close(); return; }
    if (e.target.matches('dialog.modal')) e.target.close(); // klik latar
});

// Konfirmasi aksi berisiko: <form data-confirm="pesan">.
document.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-confirm]');
    if (form && !window.confirm(form.dataset.confirm)) e.preventDefault();
});

// Cegah kirim ganda & tampilkan loading pada tombol submit.
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (e.defaultPrevented || !(form instanceof HTMLFormElement) || form.dataset.noLoading !== undefined) return;
    const btn = form.querySelector('button:not([type]), button[type="submit"]');
    if (btn && !btn.disabled) {
        setTimeout(() => { btn.disabled = true; btn.classList.add('is-loading'); }, 0);
        setTimeout(() => { btn.disabled = false; btn.classList.remove('is-loading'); }, 15000);
    }
});

// Tampilkan/sembunyikan kata sandi.
document.querySelectorAll('[data-pw-toggle]').forEach((btn) => btn.addEventListener('click', () => {
    const input = btn.parentElement.querySelector('input');
    input.type = input.type === 'password' ? 'text' : 'password';
}));

// Input berkas: tampilkan nama berkas terpilih pada dropzone.
document.querySelectorAll('.dropzone input[type="file"]').forEach((input) => input.addEventListener('change', () => {
    const zone = input.closest('.dropzone');
    const name = input.files[0]?.name;
    zone.classList.toggle('has-file', Boolean(name));
    const label = zone.querySelector('[data-file-name]');
    if (label && name) label.textContent = name;
}));

root.classList.add('is-ready');

// Rich text editor ringkas untuk CMS berita.
document.querySelectorAll('[data-rich-editor]').forEach((editor) => {
    const area = editor.querySelector('.rich-editor-area');
    const hidden = editor.querySelector('textarea');
    const sync = () => { hidden.value = area.innerHTML.trim(); };
    area.addEventListener('input', sync);
    editor.closest('form')?.addEventListener('submit', sync);
    editor.querySelectorAll('[data-command]').forEach((button) => button.addEventListener('click', () => {
        area.focus();
        document.execCommand(button.dataset.command, false, button.dataset.value || null);
        sync();
    }));
});

// Navigasi publik responsif.
const publicMenu = document.querySelector('[data-public-menu]');
const publicNav = document.querySelector('[data-public-nav]');
publicMenu?.addEventListener('click', () => {
    const open = publicNav.classList.toggle('is-open');
    publicMenu.setAttribute('aria-expanded', open ? 'true' : 'false');
});

// Pencarian kata kunci pada tabel (client-side) — tampil bila baris cukup banyak.
document.querySelectorAll('[data-filterable]').forEach((wrap) => {
    const rows = [...wrap.querySelectorAll('tbody tr')].filter((r) => r.children.length > 1 || !r.querySelector('.empty'));
    if (rows.length < 6) return;
    const tools = document.createElement('div');
    tools.className = 'table-tools';
    tools.innerHTML = '<input type="search" class="input" placeholder="Cari di tabel…" aria-label="Cari di tabel"><span class="count"></span>';
    wrap.before(tools);
    const input = tools.querySelector('input');
    const count = tools.querySelector('.count');
    const apply = () => {
        const q = input.value.trim().toLowerCase();
        let shown = 0;
        rows.forEach((r) => { const hit = !q || r.textContent.toLowerCase().includes(q); r.classList.toggle('is-filtered-out', !hit); if (hit) shown++; });
        count.textContent = q ? `${shown} dari ${rows.length} baris` : '';
    };
    input.addEventListener('input', apply);
});

// Pencarian menu cepat (Ctrl/⌘ + K).
const menuLinks = [...document.querySelectorAll('.sidebar .nav-link')];
if (menuLinks.length) {
    const d = document.createElement('dialog');
    d.className = 'cmdk';
    d.innerHTML = '<input class="input" placeholder="Ketik nama menu…" aria-label="Cari menu"><div></div>';
    document.body.append(d);
    const input = d.querySelector('input'), list = d.querySelector('div');
    const draw = () => list.replaceChildren(...menuLinks.filter((a) => a.title.toLowerCase().includes(input.value.toLowerCase())).map((a) => Object.assign(document.createElement('a'), { href: a.href, textContent: a.title })));
    input.addEventListener('input', draw);
    input.addEventListener('keydown', (e) => { if (e.key === 'Enter') list.firstElementChild?.click(); });
    d.addEventListener('click', (e) => { if (e.target === d) d.close(); });
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); input.value = ''; draw(); d.showModal(); }
    });
}

// Isi otomatis akun demo di halaman masuk.
document.querySelectorAll('[data-demo]').forEach((b) => b.addEventListener('click', () => {
    document.getElementById('email').value = b.dataset.demo;
    document.getElementById('password').value = 'password';
    b.closest('.auth-card').querySelector('form').requestSubmit();
}));

// Kompetisi: pencarian, hitung mundur, dan efek miring kartu.
document.querySelector('[data-comp-search]')?.addEventListener('input', (e) => {
    document.querySelectorAll('[data-comp]').forEach((c) => { c.hidden = !c.dataset.comp.includes(e.target.value.toLowerCase()); });
});
const deadlines = document.querySelectorAll('[data-deadline]');
const tick = () => deadlines.forEach((el) => {
    const s = Math.max(0, Math.floor((new Date(el.dataset.deadline) - Date.now()) / 1000));
    el.textContent = `Ditutup dalam ${Math.floor(s / 86400)} hari ${Math.floor(s / 3600) % 24} jam`;
});
if (deadlines.length) { tick(); setInterval(tick, 1000); }
// Bagan organisasi: cari, perbesar, dan rincian.
const org = document.querySelector('[data-org]');
if (org) {
    let zoom = 1;
    document.querySelectorAll('[data-org-zoom]').forEach((b) => b.addEventListener('click', () => {
        zoom = Math.min(1.4, Math.max(.6, zoom + Number(b.dataset.orgZoom)));
        org.style.zoom = zoom;
    }));
    document.querySelector('[data-org-search]').addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase();
        org.querySelectorAll('.org-node').forEach((n) => n.classList.toggle('is-dim', !n.textContent.toLowerCase().includes(q)));
    });
    const dialog = document.querySelector('[data-org-dialog]');
    org.addEventListener('click', (e) => {
        const node = e.target.closest('.org-node');
        if (!node) return;
        dialog.querySelector('h2').textContent = node.dataset.name;
        dialog.querySelector('p').textContent = node.dataset.info;
        dialog.showModal();
    });
}

// Semua halaman: indikator gulir dan tombol kembali ke atas.
const up = Object.assign(document.createElement('button'), { className: 'btn btn-primary to-top', textContent: '↑', hidden: true, ariaLabel: 'Kembali ke atas' });
up.addEventListener('click', () => scrollTo({ top: 0, behavior: 'smooth' }));
document.body.append(up);
addEventListener('scroll', () => {
    up.hidden = scrollY < 400;
}, { passive: true });

document.querySelector('[data-cmdk-open]')?.addEventListener('click', () => document.dispatchEvent(new KeyboardEvent('keydown', { key: 'k', ctrlKey: true })));

// Landing: saring kalender kompetisi.
document.querySelectorAll('[data-filter]').forEach((b) => b.addEventListener('click', () => {
    document.querySelectorAll('[data-filter]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
    document.querySelectorAll('[data-mode]').forEach((c) => { c.hidden = b.dataset.filter !== '' && c.dataset.mode !== b.dataset.filter; });
}));

// Status memuat pada tombol kirim.
document.addEventListener('submit', (e) => {
    const b = e.submitter;
    // Ditunda agar name/value tombol tetap terkirim dan validasi lain sempat membatalkan.
    if (b && e.target.method !== 'dialog') setTimeout(() => { if (!e.defaultPrevented) b.setAttribute('aria-busy', 'true'); });
});
addEventListener('pageshow', () => document.querySelectorAll('[aria-busy]').forEach((b) => b.removeAttribute('aria-busy')));
