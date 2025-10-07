

fetch("salvar.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(response => {
    console.log(response);
  
    // Esconde o formulário
    document.querySelector(".login-section").style.display = "none";
  
    // Mostra a div com efeito
    const conteudo = document.getElementById("conteudoPromocao");
    conteudo.style.display = "block"; // Primeiro mostra
    setTimeout(() => {
      conteudo.classList.add("ativo"); // Depois ativa a transição
    }, 10);
  })
