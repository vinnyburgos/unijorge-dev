<!-- POPUP SAÍDA -->
<div id="popup-exit-overlay">
  <div class="popup-exit">
    <span class="popup-lateral-text">
    Condições especiais por tempo limitado.
  </span>

    <!-- Botão fechar -->
    <button class="popup-close" aria-label="Fechar">×</button>

    <!-- Conteúdo -->
    <div class="popup-content">

      <!-- Texto topo -->
      <div class="popup-top">
        <span class="badge">CONDIÇÕES ESPECIAIS<br>POR TEMPO LIMITADO.</span>

        <h2>
          SUA NOTA NO ENEM É<br>
          <strong>PORTA PARA NOVOS DESTINOS.</strong>
        </h2>
      </div>

      <!-- Arte principal -->
      <div class="popup-art">
        <img src="https://www.uva.br/conteudo/UJ-Oferta.png" alt="Bolsas de até 100%">
      </div>

      <!-- CTA -->
      <a href="https://app.unijorge.edu.br/inscricao/Home/IndexLab" class="popup-cta">INSCREVA-SE</a>

    </div>
  </div>
</div>

<style>
  /* TEXTO LATERAL */
.popup-lateral-text {
  position: absolute;
    right: -87px;
    top: 50%;
    transform: rotate(-90deg) translateY(-30%);
    transform-origin: center;
    font-size: 10px;
    font-weight: 500;
    color: #ffffff;
    letter-spacing: 1px;
    opacity: 0.9;
    white-space: nowrap;
    z-index: 5;
}

/* OVERLAY */
#popup-exit-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.6);
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 99999;
}

/* CONTAINER */
.popup-exit {
  position: relative;
  width: 58%;
  max-width: 900px;
  background: url('https://www.uva.br/conteudo/BG.png') no-repeat center center;
  background-size: cover;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(0,0,0,0.4);
}

/* FECHAR */
.popup-close {
  position: absolute;
  top: 15px;
  right: 20px;
  background: transparent;
  border: none;
  font-size: 32px;
  color: #fff;
  cursor: pointer;
  z-index: 10;
}

/* CONTEÚDO */
.popup-content {
  padding: 10px 40px 19px;
  text-align: center;
  color: #fff;
}

/* BADGE */
.popup-top .badge {
  
  background: #fff;
  font-weight: 700;
  font-size: 14px;
  border-radius: 20px;
  margin-bottom: -2px;
  margin-top: 13px;
  display: inline-block;
  padding: 10px 18px;
  border: 3px solid #0b3a8f; 
  border-radius: 999px;      
  background-color: #ffffff;
  color: #0b3a8f;
  font-weight: 700;
  font-size: 14px;
  text-transform: uppercase;
  margin-left: -611px;
}

/* TÍTULO */
.popup-top h2 {
  font-size: 32px;
  line-height: 1.2;
  font-weight: 600;
  margin-bottom: 30px;
  margin-top: -30px;
}

.popup-top h2 strong {
  font-weight: 800;
}

/* ARTE */
.popup-art img {
  max-width: 100%;
  height: auto;
  margin: 20px auto 30px;
  display: block;
}

/* BOTÃO */
.popup-cta {
  display: inline-block;
  background: #2bb0e6;
  color: #003a8f;
  font-weight: 800;
  padding: 16px 50px;
  border-radius: 40px;
  text-decoration: none;
  font-size: 18px;
  transition: transform .2s ease, box-shadow .2s ease;
}

.popup-cta:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

/* MOBILE */
@media (max-width: 600px) {
  .popup-content {
    padding: 35px 20px 40px;
  }

  .popup-top h2 {
    font-size: 22px;
  }
}
</style>


<script>
(function () {
  let popupShown = false;

  document.addEventListener('mouseout', function (e) {
    if (e.clientY <= 0 && !popupShown) {
      popupShown = true;
      document.getElementById('popup-exit-overlay').style.display = 'flex';
    }
  });

  document.querySelector('.popup-close').addEventListener('click', function () {
    document.getElementById('popup-exit-overlay').style.display = 'none';
  });

  document.getElementById('popup-exit-overlay').addEventListener('click', function (e) {
    if (e.target === this) {
      this.style.display = 'none';
    }
  });
})();
</script>