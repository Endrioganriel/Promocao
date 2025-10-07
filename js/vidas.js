let vidas = 2;
let jogosUsados = {
  roleta: false,
  cartas: false
};

// Ao carregar a página, verifica se tem dados salvos
window.onload = function () {
  const vidasSalvas = localStorage.getItem('vidas');
  const usadosSalvos = localStorage.getItem('jogosUsados');

  if (vidasSalvas !== null) {
    vidas = parseInt(vidasSalvas);
    atualizarVidasVisuais();
  }

  if (usadosSalvos) {
    jogosUsados = JSON.parse(usadosSalvos);
    Object.keys(jogosUsados).forEach(jogo => {
      if (jogosUsados[jogo]) bloquearCapa(jogo);
    });
  }

  verificarFim();
};

function abrirJogo(jogo) {
  if (vidas <= 0 || jogosUsados[jogo]) return;

  if (jogo === 'roleta') {
    new bootstrap.Modal(document.getElementById('modalRoleta')).show();
  } else if (jogo === 'cartas') {
    new bootstrap.Modal(document.getElementById('modalCartas')).show();
  }

  jogosUsados[jogo] = true;
  localStorage.setItem('jogosUsados', JSON.stringify(jogosUsados));

  removerVida();
  bloquearCapa(jogo);
  verificarFim();
}

function removerVida() {
  vidas--;
  localStorage.setItem('vidas', vidas);
  atualizarVidasVisuais();
}

function atualizarVidasVisuais() {
  const container = document.getElementById('vidas-container');
  container.innerHTML = '';
  for (let i = 0; i < vidas; i++) {
    const coracao = document.createElement('span');
    coracao.className = 'vida fs-3 text-danger me-2';
    coracao.textContent = '❤️';
    container.appendChild(coracao);
  }
}

function bloquearCapa(jogo) {
  const capa = document.getElementById(`capa-${jogo}`);
  if (capa) {
    capa.classList.add('jogo-usado');
    capa.querySelector('.jogo-bloqueado-msg').style.display = 'block';
  }
}

function verificarFim() {
  if (vidas <= 0) {
    document.getElementById('fimChances').style.display = 'block';
    document.getElementById('jogos-wrapper').classList.add('opacity-50', 'pointer-events-none');
  }
}
