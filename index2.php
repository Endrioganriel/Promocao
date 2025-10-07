<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Promoção Cliente de Sorte</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<!-- CSS do Bootstrap 5.3 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
  
 </head>

<body>
  <!-- Cabeçalho do site -->
  <header class="header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap py-3">
      <a href="index2.php"><img src="imagem/ÍCONE ECOMMERCE.png" alt="Logo Marfel" class="logo" /></a>
      <nav>
        <a href="#sobre">Sobre</a>
        <a href="#pilares">Pilares</a>
        <a href="regras.html">Regras</a>
        <a href="#contato">Contato</a>
      </nav>
    </div>
  </header>

  <!-- Conteúdo principal -->
  <main>


  <section class="promocao-sorte">
  <img src="imagem/doble.png" alt="Doodle" class="doodle-img">
  <div class="container">
 
    <div class="row align-items-center">
      
      <div class="col-lg-6 text-white text-lg-start text-center mb-5 mb-lg-0">
        <h2 class="fw-bold text-uppercase">Cliente de Sorte</h2>
        <p class="mt-3">O que era bom e no precinho, agora ficou melhor: <strong>São R$ 10.000 reais em prêmios e dezenas de brindes. Aqui na </strong> <strong>Lojas Menor Preço & LR Refrigeração</strong>.</p>
        <div class="text-center"><a href="#cad" class="btn btn-primary mt-4">🎯 Participar</a></div>
      </div>
      
      <div class="col-lg-6 text-center">
        <img src="imagem/lobosorte.png" alt="Mascote LR" class="img-fluid mascote-img">
      </div>

    </div>
  </div>
  
</section>

  <!-- Seção de detalhes da promoção -->
  <section class="promo-section text-center">
      <div class="container">
        <h2 class="textopromo fw-bold mb-4">Promoção Cliente de Sorte</h2>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="promo-card card p-4 text-center">
              <img src="imagem/bilhete.png" alt="Ícone compras" class="promo-icon mb-3" />
              <h5 class="card-title">COMPRE ACIMA DE R$ 200</h5><br />
              <p class="card-text">A cada R$200 em compras, você ganha um cupom para concorrer.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="promo-card card p-4 text-center">
              <img src="imagem/urna2.png" alt="Ícone automático" class="promo-icon mb-3" />
              <h5 class="card-title">PARTICIPE AUTOMATICAMENTE</h5><br />
              <p class="card-text">O cupom é entregue automaticamente ao atingir o valor mínimo.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="promo-card card p-4 text-center">
              <img src="imagem/tempo.png" alt="Ícone calendário" class="promo-icon mb-3" />
              <h5 class="card-title">OFERTA VÁLIDA</h5><br />
              <p class="card-text">De 01/04/2025 a 22/11/2025. Sorteio dia 29/11/2025 às 11h.</p>
            </div>
          </div>
        </div>

      
    </section>



   

  



  <!-- <img src="imagem/relogio.gif" alt="Relógio" class="gif-relogio"> -->
    <!-- Seção de contagem regressiva -->
    <section class="countdown-section">
   
      <div class="container">
      
        <h2 class="countdown-title">⏳ Contagem Regressiva para o Sorteio</h2>
        <div id="countdown" class="countdown-wrapper">
       
        <div class="countdown-box">
    <div class="countdown-number" id="days">03</div>
    <div class="countdown-label">Days</div>
  </div>

  <div class="countdown-separator">|</div>

  <div class="countdown-box">
    <div class="countdown-number" id="hours">15</div>
    <div class="countdown-label">Hours</div>
  </div>
  <div class="countdown-separator">|</div>
  <div class="countdown-box">
    <div class="countdown-number" id="minutes">40</div>
    <div class="countdown-label">Minutes</div>
  </div>
  <div class="countdown-separator">|</div>
  <div class="countdown-box">
    <div class="countdown-number" id="seconds">29</div>
    <div class="countdown-label">Seconds</div>
  </div>
        </div>
        <div id="expired-message" class="expired-message">
          🎉 Promoção encerrada! Boa sorte aos participantes!
        </div>
      </div>
    </section>
    </div>



     <!-- Seção de carrossel -->
     <!-- <section class="carousel-section">
      <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="imagem/1.png" class="d-block w-100" alt="Banner 1" />
          </div>
          <div class="carousel-item">
            <img src="imagem/2.png" class="d-block w-100" alt="Banner 2" />
          </div>
        </div>
      </div>
    </section> -->


  

    <section class="participantes-section">
        <div class="conteudo container d-flex flex-wrap align-items-start justify-content-between">
         
      
          <div class="tabela-participantes">
            <h3 class="mb-3">🎟️ Participantes</h3>
            <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar nome...">
            <div class="tabela-scroll">
              <table class="table table-dark table-striped table-sm">
                <thead class="sticky-top bg-dark">
                  <tr>
                    <th>Nome</th>
                    <th>Número do Cupom</th>
                  </tr>
                </thead>
                <tbody id="tabelaDados">
                  <tr><td>Gabriel Santos</td><td>00123</td></tr>
                  <tr><td>Ana Maria</td><td>00456</td></tr>
                  <tr><td>João Pedro</td><td>00789</td></tr>
                  <tr><td>Gabriel Santos</td><td>00123</td></tr>
                  <tr><td>Ana Maria</td><td>00456</td></tr>
                  <tr><td>João Pedro</td><td>00789</td></tr>
                  <tr><td>Gabriel Santos</td><td>00123</td></tr>
                  <tr><td>Ana Maria</td><td>00456</td></tr>
                  <tr><td>João Pedro</td><td>00789</td></tr>
                  <tr><td>Gabriel Santos</td><td>00123</td></tr>
                  <tr><td>Ana Maria</td><td>00456</td></tr>
                  <tr><td>Felipe Barbosa</td><td>00789</td></tr>
                  <tr><td>Gabriel Santos</td><td>00123</td></tr>
                  <tr><td>Ana Maria</td><td>00456</td></tr>
                  <tr><td>João Pedro</td><td>00789</td></tr>
                  <tr><td>Gabriel Santos</td><td>00123</td></tr>
                  <tr><td>Ana Maria</td><td>00456</td></tr>
                  <tr><td>Felipe Barbosa</td><td>00789</td></tr>
                  <tr><td>Felipe Barbosa</td><td>00789</td></tr>
                  <tr><td>Felipe Barbosa</td><td>00789</td></tr>
                  <tr><td>Felipe Barbosa</td><td>00789</td></tr>
                  <!-- Adicione mais linhas conforme necessário -->
                </tbody>
              </table>
            </div>
          </div>
          <div class="urna-imagem">
            <img src="imagem/lobolr.png" alt="Imagem da urna" class="img-fluid">
          </div>
        </div>
      </section>
     

      

    
<section class="login-section py-5 text-center" id="cad">
  <div class="container">
    <h2 class="mb-4">Cadastre-se para Participar</h2>
    <form id="loginForm" class="mx-auto" style="max-width: 400px;" action="banco_dados/salvar.php"" method="POST">
      <div class="mb-3">
        <input type="text" name="nome" class="form-control" placeholder="Seu nome:" required>
      </div>
      <div class="mb-3">
        <input type="email" id="email" name="email" class="form-control" placeholder="Seu e-mail:" required>
      </div>
      <div class="mb-3">
        <input type="tel" id="telefone" name="telefone" class="form-control" placeholder="Seu telefone (somente números):" required>
      </div>
      
      <div>
      <small>Ao enviar, você concorda com o uso dos dados para contato e marketing.</small>
      </div>
      <button type="submit" class="btn btn-primary">Cadastrar</button>
      <div id="loginErro" class="text-danger mt-2" style="display: none;">❌ Telefone não autorizado.</div>
    </form>
  </div>
</section>

<!-- Modal Chamativo -->
<div class="modal fade" id="modalBoasVindas" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-warning text-center p-4 shadow-lg rounded-4">
      <div class="modal-header border-0">
        <h4 class="modal-title w-100 fw-bold text-dark">🎉 Bem-vindo à Promoção LR Refrigeração!</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <p class="fs-5 text-dark">Você desbloqueou acesso à roleta premiada e cartas da sorte!</p>
        <p class="fw-bold text-danger">Boa sorte e aproveite 🔥</p>
        <button type="button" class="btn btn-danger fw-bold mt-3" data-bs-dismiss="modal">Partiu girar!</button>
      </div>
    </div>
  </div>
</div>

<div id="conteudoPromocao" style="display: none;">

<section class="text-center my-5">
    <h2 class="titulo-jogos fw-bold text-uppercase mb-4">🎮 Escolha seu Jogo da Sorte</h2>

    <!-- Capas dos Jogos -->
    <div id="jogos-wrapper" class="d-flex justify-content-center gap-5 flex-wrap mb-4">
      <div class="jogo-capa text-center" id="capa-roleta" onclick="abrirJogo('roleta')">
        <img src="imagem/cartasdasorte.png"  alt="Roleta Premiada" class="img-fluid rounded shadow">
        <div class="nome-jogo mt-2 fw-semibold">Roleta Premiada</div>
        <div class="jogo-bloqueado-msg">🎮 Jogada Usada</div>
      </div>
      <div class="jogo-capa text-center" id="capa-cartas" onclick="abrirJogo('cartas')">
        <img src="imagem/roletapremiada.png" alt="Cartas da Sorte" class="img-fluid rounded shadow">
        <div class="nome-jogo mt-2 fw-semibold">Cartas da Sorte</div>
        <div class="jogo-bloqueado-msg">🎮 Jogada Usada</div>
      </div>
    </div>
</section>

<section class="container my-5">
  <div class="row">
    <!-- Caixa Vermelha para Tabela de Prêmios -->
    <div class="col-md-6 p-3 bg-danger text-white rounded-start">
      <h3 class="fw-bold text-center mb-4">🏆 Seus Prêmios</h3>
      <div class="table-responsive">
        <table id="tabela-premios" class="table table-bordered table-hover align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th>Jogo</th>
              <th>Prêmio</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="2">Carregando prêmios...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Linha Divisória -->
    <div class="col-1 d-flex align-items-center justify-content-center">
      <div class="divider"></div>
    </div>

    <!-- Caixa Azul para Sistema de Vidas -->
    <div class="col-md-5 p-3 rounded-end">
    
      <div id="vidas-container" class="d-flex justify-content-center align-items-center gap-2">
        <span class="vida">❤️</span>
        <span class="vida">❤️</span>
      </div>
    </div>
  </div>
</section>



    <!-- Tabela de Prêmios -->
<!-- <div class="container">
  <h4 class="text-center text-warning mb-2">🎁 Prêmios Obtidos</h4>
  <table class="table table-dark table-bordered text-center" id="tabelaPremios">
    <thead>
      <tr>
        <th>#</th>
        <th>Resultado</th>
      </tr>
    </thead>
    <tbody>
      <tr><td colspan="2">Nenhum prêmio obtido ainda</td></tr>
    </tbody>
  </table>
</div> -->

    <!-- Mensagem de chances esgotadas -->
    <div id="fimChances" style="display: none;" class="text-center">
  <img src="imagem/duplinha.png" alt="Fim das chances" class="img-fluid mb-3" style="max-width: 200px;">
  <h3 class="text-danger fw-bold">Suas chances acabaram!</h3>
  <p class="text-muted">Obrigado por participar da promoção.</p>
</div>
  </section>
</div>












<!-- Modal Roleta -->
<div class="modal fade" id="modalRoleta" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-dark text-white p-4">
      <!-- Seção da Roleta -->
    <section class="roleta-section py-5 text-center">
        <div class="container">
          <h2 class="mb-4">🎰Roleta Premiada | Menor Preço</h2>
          <div class="roleta-wrapper mx-auto mb-4">
            <div id="roleta" class="roleta">
              <div class="seta">▼</div>
              <div class="roleta-circulo">
                <div class="roleta-item" style="--i: 0;">Desconto 10%</div>
                <div class="roleta-item" style="--i: 1;">Tente Novamente</div>
                <div class="roleta-item" style="--i: 2;">Frete Grátis</div>
                <div class="roleta-item" style="--i: 3;">Cupom R$20</div>
                <div class="roleta-item" style="--i: 4;">Tente Novamente</div>
                <div class="roleta-item" style="--i: 5;">Desconto 15%</div>
              </div>
            </div>
          </div>
          <button class="btn btn-success" onclick="girarRoleta()">Girar</button>
        </div>
      </section>
    
      <!-- Modal de Resultado da Roleta -->
      <div class="modal fade" id="modalResultado" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content text-center">
            <div class="modal-header">
              <h5 class="modal-title w-100 fw-bold">🎉 Parabéns!</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <p id="resultadoTexto" class="fs-4 text-success fw-semibold"></p>
            </div>
          </div>
        </div>
      </div>
      <section class="roleta-section text-center">
        <h2 class="mb-4">🎰 Roleta Premiada</h2>
        <!-- ...roleta... -->
      </section>
    </div>
  </div>
</div>

<!-- Modal Cartas -->
<div class="modal fade" id="modalCartas" tabindex="-1">
<div class="modal-dialog modal-xl modal-dialog-centered custom-modal-cartas">

    <div class="modal-content bg-dark text-white p-4">
      
      <!-- Seção das Cartas -->
    

        <section class="cartas-section py-5 text-center">
        <div class="container">
          <h2 class="mb-4">🃏Cartas da Sorte – LR Refrigeração</h2>
          <div class="cartas-wrapper d-flex flex-wrap justify-content-center gap-3 mb-4">
            <div class="carta" onclick="virarCarta(this)"><div class="frente"></div><div class="verso">🎁</div></div>
            <div class="carta" onclick="virarCarta(this)"><div class="frente"></div><div class="verso">😢</div></div>
            <div class="carta" onclick="virarCarta(this)"><div class="frente"></div><div class="verso">🚚 Frete Grátis</div></div>
            <div class="carta" onclick="virarCarta(this)"><div class="frente"></div><div class="verso">💸 R$20 Off</div></div>
            <div class="carta" onclick="virarCarta(this)"><div class="frente"></div><div class="verso">🔁 Tente Novamente</div></div>
            <div class="carta" onclick="virarCarta(this)"><div class="frente"></div><div class="verso">🎉 15% Desconto</div></div>
            
          </div>
          <div id="resultadoCarta" class="fs-4 fw-bold text-primary"></div>
        </div>
      </section>
   
    </div>
  </div>







  <!-- Rodapé do site -->
  <footer class="text-center py-4">
    <div class="container">
      <p class="mb-2">&copy; 2025 Promoção Cliente de Sorte - Todos os direitos reservados.</p>
      <!--
      <div class="d-flex justify-content-center">
        <img src="imagem/logo-MP-COM-FUNDO-2.png" alt="Logo 1" class="logo-footer">
        <img src="imagem/LR-COM-FUNDO.png" alt="Logo 2" class="logo-footer">
      </div>
      -->
    </div>
  </footer>
  <script src="js/script-promocao.js"></script>
  <script src="js/script-contagem.js"></script>

  <!-- Scripts Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>



</body>

</html>
