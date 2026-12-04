'use strict';
/* ============================================================
   Titik masuk: validasi sesi lalu jalankan router
   ============================================================ */
(async function () {
  window.addEventListener('hashchange', () => App.navigate());
  // sesi tersimpan dicek ke server; token kedaluwarsa atau akun dinonaktifkan langsung dibersihkan
  if (App.Auth.token) {
    try { App.Auth.setUser((await App.get('/auth/me')).user); }
    catch (e) { if (e.status === 401 || e.status === 403) App.Auth.clear(); }
  }
  App.navigate();
})();
