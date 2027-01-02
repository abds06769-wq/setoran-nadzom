const tombolTema = document.getElementById('toggle-tema');

function terapkanTema(mode) {
  const gelap = mode === 'dark';
  document.body.classList.toggle('dark', gelap);

  if (tombolTema) {
    tombolTema.textContent = gelap ? 'Mode Terang' : 'Mode Gelap';
  }
}

terapkanTema(localStorage.getItem('tema') || 'light');

if (tombolTema) {
  tombolTema.addEventListener('click', function () {
    const modeBaru = document.body.classList.contains('dark') ? 'light' : 'dark';
    localStorage.setItem('tema', modeBaru);
    terapkanTema(modeBaru);
  });
}
