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
