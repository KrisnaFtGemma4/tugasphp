/* Menu, loading, konfirmasi, notifikasi */

document.addEventListener('DOMContentLoaded', function () {

  /* menu mobile */
  const toggle = document.querySelector('#nav-toggle');
  const menu = document.querySelector('#nav-menu');

  if (toggle && menu) {
    function tutupMenu() {
      menu.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Buka menu');
      toggle.querySelector('.ikon-buka').classList.remove('hidden');
      toggle.querySelector('.ikon-tutup').classList.add('hidden');
    }

    toggle.addEventListener('click', function () {
      const dibuka = menu.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(dibuka));
      toggle.setAttribute('aria-label', dibuka ? 'Tutup menu' : 'Buka menu');
      toggle.querySelector('.ikon-buka').classList.toggle('hidden', dibuka);
      toggle.querySelector('.ikon-tutup').classList.toggle('hidden', !dibuka);
    });

    menu.querySelectorAll('a').forEach(function (tautan) {
      tautan.addEventListener('click', tutupMenu);
    });

    document.addEventListener('click', function (event) {
      if (!event.target.closest('.navbar') && menu.classList.contains('open')) {
        tutupMenu();
      }
    });
  }

  /* form buku */
  const tombolTambah = document.querySelector('#btn-tambah-buku');
  const formTambah = document.querySelector('#form-tambah-buku');

  if (tombolTambah && formTambah) {
    tombolTambah.addEventListener('click', function () {
      formTambah.classList.toggle('hidden');
      tombolTambah.textContent = formTambah.classList.contains('hidden')
        ? '+ Tambah Buku'
        : 'Tutup Form';

      if (!formTambah.classList.contains('hidden')) {
        const pertama = formTambah.querySelector('input');
        if (pertama) pertama.focus();
      }
    });
  }

  /* loading submit */
  document.querySelectorAll('form[data-loading]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (form.dataset.sending === '1') return;

      const tombol = form.querySelector('button[type="submit"]');
      if (!tombol) return;

      event.preventDefault();
      form.dataset.sending = '1';
      tombol.disabled = true;
      tombol.classList.add('memuat');
      tombol.innerHTML = '<span class="spinner"></span> Mengirim...';

      window.setTimeout(function () { form.submit(); }, 350);
    });
  });

  /* konfirmasi */
  document.querySelectorAll('[data-konfirmasi]').forEach(function (el) {
    el.addEventListener('click', function (event) {
      const pesan = el.dataset.konfirmasi || 'Yakin ingin melanjutkan aksi ini?';
      if (!window.confirm(pesan)) {
        event.preventDefault();
      }
    });
  });

  /* tutup notifikasi */
  document.querySelectorAll('.pesan-tutup').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
      const pesan = tombol.closest('.pesan');
      if (pesan) pesan.remove();
    });
  });
});
