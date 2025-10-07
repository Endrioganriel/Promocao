// ==============================
// 1. PESQUISA NA TABELA
// ==============================
document.getElementById('searchInput').addEventListener('input', function () {
  const filtro = this.value.toLowerCase();
  const linhas = document.querySelectorAll('#tabelaDados tr');

  linhas.forEach(tr => {
    const texto = tr.textContent.toLowerCase();
    tr.style.display = texto.includes(filtro) ? '' : 'none';
  });
});


// ==============================
// 2. VARIÁVEIS GLOBAIS
// ==============================
let vidas = 2;
let jogosUsados = {
  roleta: false,
  cartas: false
};
let cartaJaVirada = false;
let anguloAcumulado = 0;
let jaGirou = false; // flag de controle


// ==============================
// 3. LOGIN E AUTENTICAÇÃO
// ==============================
const telefonesAutorizados = [
  '11999999999', '11988888888', '11977777777',
  '11111111111', '22222222222', '33333333333',
  '99999999999', '92992644451', '12121212121'
];

document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const telefone = document.getElementById("telefone").value.replace(/\D/g, '');
  const erro = document.getElementById("loginErro");

  if (!telefonesAutorizados.includes(telefone)) {
    erro.style.display = "block";
    return;
  }

  erro.style.display = "none";
  localStorage.setItem("usuarioAutenticado", telefone);

  const formData = new FormData(this);

  fetch("banco_dados/salvar.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(response => {
    console.log(response);

    document.getElementById("conteudoPromocao").style.display = "block";
    document.querySelector(".login-section").style.display = "none";
    new bootstrap.Modal(document.getElementById("modalBoasVindas")).show();

    // ====================================
    // Carrega os prêmios na tabela
    // ====================================
    fetch('banco_dados/buscar_premios.php', {
      credentials: 'include' // 🔥 ESTA LINHA É ESSENCIAL
    })
    .then(response => response.json())
    .then(premios => {
      console.log(premios);  // Verifique se os dados estão sendo recebidos
      const tabela = document.getElementById('tabela-premios');
      tabela.innerHTML = ''; // Limpa a tabela antes

      if (!premios || premios.length === 0 || premios.erro) {
        tabela.innerHTML = '<tr><td colspan="4">Nenhum prêmio encontrado.</td></tr>';
        return;
      }

      premios.forEach(p => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${p.jogo}</td>
          <td>${p.premio}</td>
      
        `;
        tabela.appendChild(tr);
      });
    })
    .catch(err => {
      console.error('Erro ao buscar prêmios:', err);
    });
  })
  .catch(error => {
    console.error("Erro ao salvar:", error);
    erro.innerText = "Erro ao cadastrar. Tente novamente.";
    erro.style.display = "block";
  });
});



// ==============================
// 4. JOGOS - INICIALIZAÇÃO
// ==============================
window.onload = function () {
  const usuario = localStorage.getItem("usuarioAutenticado");
  if (!usuario) return;

  fetch("banco_dados/get_progresso.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: new URLSearchParams({ telefone: usuario })
  })
  .then(res => res.json())
  .then(data => {
    if (data.erro) return console.warn(data.erro);

    vidas = parseInt(data.vidas);
    jogosUsados.roleta = data.roleta_usada == 1;
    jogosUsados.cartas = data.cartas_usadas == 1;

    if (jogosUsados.roleta) bloquearCapa('roleta');
    if (jogosUsados.cartas) bloquearCapa('cartas');

    atualizarVidasVisuais();
    verificarFim();
  })
  .catch(err => console.error("Erro ao buscar progresso:", err));

  atualizarVidasVisuais();
  verificarFim();
};


// ==============================
// 5. ABERTURA DOS JOGOS
// ==============================
function abrirJogo(jogo) {
  const telefone = localStorage.getItem("usuarioAutenticado");
  if (!telefone) return alert("Você precisa estar logado para jogar.");

  fetch("banco_dados/get_status_jogo.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({ telefone })
  })
  .then(res => res.json())
  .then(data => {
    if (data.erro) return alert(data.erro);

    vidas = parseInt(data.vidas);
    const roletaUsada = data.roleta_usada === 1;
    const cartasUsadas = data.cartas_usadas === 1;

    if (vidas <= 0) return verificarFim();

    if (jogo === "roleta" && roletaUsada) {
      bloquearCapa('roleta');
      return alert("Este jogo já foi usado.");
    }

    if (jogo === "cartas" && cartasUsadas) {
      bloquearCapa('cartas');
      return alert("Este jogo já foi usado.");
    }

    // ✅ Só mostra o modal aqui, sem contar ainda
    const modal = new bootstrap.Modal(document.getElementById(jogo === "roleta" ? "modalRoleta" : "modalCartas"));
    modal.show();

    // ✅ Quando o modal for fechado, aí sim conta
    const modalElement = document.getElementById(jogo === "roleta" ? "modalRoleta" : "modalCartas");
    modalElement.addEventListener('hidden.bs.modal', () => {
      fetch("banco_dados/atualizar_status_jogo.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({ telefone, jogo })
      })
      .then(res => res.json())
      .then(response => {
        if (response.status === "ok") {
          vidas = response.dados.vidas;
          atualizarVidasVisuais();
          bloquearCapa(jogo);
          verificarFim();
        } else {
          alert(response.mensagem);
        }
      });
    }, { once: true }); // ⚠️ pra evitar múltiplos triggers
  });
}



// ==============================
// 6. FUNÇÕES VISUAIS
// ==============================
function atualizarVidasVisuais() {
  const container = document.getElementById('vidas-container');
  container.innerHTML = '<strong>Vidas:</strong> ';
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
    const msg = capa.querySelector('.jogo-bloqueado-msg');
    if (msg) msg.style.display = 'block';
  }
}

function verificarFim() {
  if (vidas <= 0) {
    document.getElementById('fimChances').style.display = 'block';
    document.getElementById('jogos-wrapper').classList.add('opacity-50', 'pointer-events-none');
  }
}


// ==============================
// 7. JOGO - ROLETA
// ==============================

function girarRoleta() {
  if (jaGirou) return; // impede giros adicionais

  jaGirou = true;

  const roleta = document.querySelector('.roleta-circulo');
  const resultadoTexto = document.getElementById('resultadoTexto');

  const premios = [
    "Desconto 10%",
    "Tente Novamente",
    "Frete Grátis",
    "Cupom R$20",
    "Tente Novamente",
    "Desconto 15%"
  ];

  const anguloPorPremio = 360 / premios.length;
  const premioIndex = Math.floor(Math.random() * premios.length);
  const giros = 5;
  const anguloFinal = premioIndex * anguloPorPremio;

  anguloAcumulado += giros * 360 + anguloFinal;
  roleta.style.transition = 'transform 4s ease-out';
  roleta.style.transform = `rotate(${anguloAcumulado}deg)`;

  setTimeout(() => {
    const premioGanho = premios[premioIndex];
    resultadoTexto.textContent = `Você ganhou: ${premioGanho}!`;
    new bootstrap.Modal(document.getElementById('modalResultado')).show();

    // SALVAR NO BANCO
    fetch('banco_dados/salvar_premio.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        telefone: localStorage.getItem('usuarioAutenticado'),
        jogo: 'roleta',
        premio: premioGanho
      })
    })
    .then(res => res.text())
    .then(data => {
      console.log('[Roleta] ' + data);
      carregarPremios(); // Atualiza a tabela imediatamente após salvar o prêmio
    })
    .catch(err => console.error('[Roleta] Erro ao salvar prêmio:', err));

  }, 4200); // Delay para a animação terminar
}




// ==============================
// 8. JOGO - CARTAS
// ==============================
function virarCarta(elemento) {
  if (cartaJaVirada || elemento.classList.contains('virada')) return;

  elemento.classList.add('virada');
  const premio = elemento.querySelector('.verso').innerText;
  document.getElementById('resultadoCarta').innerText = `Você ganhou: ${premio}`;
  cartaJaVirada = true;

  document.querySelectorAll('.carta:not(.virada)').forEach(carta => {
    carta.style.transform = `rotateY(${Math.random() > 0.5 ? 20 : -20}deg) scale(0.95)`;
    carta.style.transition = 'transform 0.5s ease';
  });

  // SALVAR NO BANCO
  fetch('banco_dados/salvar_premio.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({
      telefone: localStorage.getItem('usuarioAutenticado'),
      jogo: 'cartas',
      premio: premio
    })
  })
  .then(res => res.text())
  .then(data => {
    console.log('[Cartas] ' + data);
    carregarPremios(); // Atualiza a tabela imediatamente após salvar o prêmio
  })
  .catch(err => console.error('[Cartas] Erro ao salvar prêmio:', err));
}

function carregarPremios() {
  fetch('banco_dados/buscar_premios.php')
    .then(response => response.json())
    .then(premios => {
      const tabela = document.getElementById('tabela-premios').getElementsByTagName('tbody')[0];
      tabela.innerHTML = ''; // limpa antes

      if (!premios || premios.length === 0 || premios.erro) {
        tabela.innerHTML = '<tr><td colspan="2">Nenhum prêmio encontrado.</td></tr>';
        return;
      }

      premios.forEach(p => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${p.jogo}</td>
          <td><strong>${p.premio}</strong></td>
        `;
        tabela.appendChild(tr);
      });
    })
    .catch(err => {
      console.error('Erro ao buscar prêmios:', err);
      document.getElementById('tabela-premios').innerHTML = '<tr><td colspan="2">Erro ao carregar.</td></tr>';
    });
}
