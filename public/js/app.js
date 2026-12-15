// Desplegar la descripción completa al pulsar sobre ella
document.querySelectorAll('.desc-texto').forEach(function (el) {
  function alternar() {
    el.setAttribute('aria-expanded', el.classList.toggle('abierta'));
  }
  el.addEventListener('click', alternar);
  el.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      alternar();
    }
  });
});

// Pedir confirmación antes de eliminar
document.querySelectorAll('form[data-confirmar]').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    if (!confirm(form.dataset.confirmar)) {
      e.preventDefault();
    }
  });
});
