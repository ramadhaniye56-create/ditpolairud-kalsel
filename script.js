const menuButton = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');

menuButton?.addEventListener('click', () => {
  const open = nav.classList.toggle('open');
  menuButton.setAttribute('aria-expanded', String(open));
  menuButton.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
});

document.querySelectorAll('.nav a').forEach((link) => {
  link.addEventListener('click', () => {
    nav.classList.remove('open');
    menuButton?.setAttribute('aria-expanded', 'false');
  });
});

const sections = [...document.querySelectorAll('main section[id], footer[id]')];
const navLinks = [...document.querySelectorAll('.nav a[href^="#"]')];

const observer = new IntersectionObserver((entries) => {
  const visible = entries.find((entry) => entry.isIntersecting);
  if (!visible) return;
  navLinks.forEach((link) => {
    link.classList.toggle('active', link.getAttribute('href') === `#${visible.target.id}`);
  });
}, { rootMargin: '-35% 0px -55%', threshold: 0 });

sections.forEach((section) => observer.observe(section));

window.addEventListener('scroll', () => {
  document.querySelector('.header')?.classList.toggle('scrolled', window.scrollY > 20);
}, { passive: true });

const searchOverlay = document.getElementById('searchOverlay');
const searchTrigger = document.querySelector('.search-trigger');
const searchClose = document.querySelector('.search-close');
const searchForm = document.getElementById('searchForm');
const searchInput = document.getElementById('siteSearch');
const searchResults = document.getElementById('searchResults');

const searchableContent = [
  ['Patroli Terintegrasi Wilayah Sungai & Laut', 'Portofolio / Operasi', '#portofolio'],
  ['Pencarian dan Pertolongan', 'Portofolio / SAR', '#portofolio'],
  ['Keselamatan Berlayar', 'Portofolio / Binmas', '#layanan'],
  ['Operasi Keselamatan Pelayaran 2026', 'Berita', '#berita'],
  ['Visi, Misi, dan Tugas Pokok', 'Profil Institusi', '#profil'],
  ['Galeri Kegiatan', 'Dokumentasi', '#galeri'],
  ['Informasi PPID dan Pengaduan', 'Layanan Publik', '#kontak']
];

searchTrigger?.addEventListener('click', () => {
  searchOverlay.classList.add('open');
  setTimeout(() => searchInput.focus(), 100);
});
searchClose?.addEventListener('click', () => searchOverlay.classList.remove('open'));
searchOverlay?.addEventListener('click', (event) => {
  if (event.target === searchOverlay) searchOverlay.classList.remove('open');
});
window.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') searchOverlay?.classList.remove('open');
});

searchForm?.addEventListener('submit', (event) => {
  event.preventEvent?.();
  event.preventDefault();
  const query = searchInput.value.trim().toLowerCase();
  const matches = query ? searchableContent.filter((item) => item.join(' ').toLowerCase().includes(query)) : searchableContent;
  searchResults.innerHTML = matches.length
    ? matches.map(([title, category, href]) => `<article><a href="${href}">${title}</a><small>${category}</small></article>`).join('')
    : '<article>Tidak ditemukan hasil yang sesuai.</article>';
});
