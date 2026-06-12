


document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.filme-card').forEach(card => {
    card.addEventListener('click', function () {
      const id = this.getAttribute('data-id');
      abrirDetalhes(id);
    });
  });
});

function abrirDetalhes(id) {
  const lista = document.getElementById('listaFilmes');
  if (!lista) return;

  lista.style.transition = 'opacity 0.28s ease, transform 0.28s ease';
  lista.style.opacity = '0';
  lista.style.transform = 'translateY(8px)';

  setTimeout(() => {
    lista.style.display = 'none';

    const detalhe = document.getElementById('detalhe-' + id);
    if (!detalhe) {
      console.warn('Detalhe não encontrado para id:', id);
      lista.style.display = '';
      lista.style.opacity = '1';
      lista.style.transform = 'translateY(0)';
      return;
    }

    detalhe.classList.add('mostrar');
    setTimeout(() => detalhe.scrollIntoView({ behavior: 'smooth', block: 'start' }), 40);
  }, 300);
}

function voltarLista() {
  document.querySelectorAll('.detalhe-filme').forEach(d => {
    d.classList.remove('mostrar');
  });

  const lista = document.getElementById('listaFilmes');
  lista.style.display = '';
  lista.style.opacity = '0';
  lista.style.transform = 'translateY(8px)';
  requestAnimationFrame(() => {
    lista.style.transition = 'opacity 0.28s ease, transform 0.28s ease';
    lista.style.opacity = '1';
    lista.style.transform = 'translateY(0)';
  });

  setTimeout(() => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }, 80);
}
