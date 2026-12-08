<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $titleSection = get_field('titulo_da_secao');
?>

<section class="campi">
  
  <div class="campi__header">
    <h1 class="campi__title"><?php echo $titleSection; ?></h1>
  </div>

  <!-- <div class="campi__map">
    <iframe src="https://www.google.com/maps/d/u/0/embed?mid=1DAFHQQKBdkXGjOpRYdAbAQ_lomr4W4sv" width="100%"
      height="100%" frameborder="0"></iframe>
  </div> -->

  <div class="campi__intro">


    <p>Se você está buscando uma faculdade com localização acessível e estrutura de qualidade, a Unijorge oferece diversas unidades estrategicamente distribuídas para facilitar o seu dia a dia. Nossos campi e polos foram pensados para quem quer estudar perto de casa, do trabalho ou com fácil acesso ao transporte.</p>

    <h2>Onde ficam as unidades da Unijorge?</h2>

    <p>A Unijorge está presente em diferentes regiões, com unidades modernas e preparadas para oferecer uma experiência completa de ensino. Cada campus conta com salas equipadas, laboratórios, áreas de convivência e toda a infraestrutura necessária para apoiar sua jornada acadêmica.</p>

    <h2>Qual é a melhor unidade da Unijorge para você?</h2>

    <p>A escolha da unidade ideal depende da sua rotina, localização e curso de interesse. Aqui você pode explorar todas as opções disponíveis, visualizar endereços e entender qual campus faz mais sentido para o seu dia a dia.</p>

    <h2>Por que estudar em uma unidade próxima faz diferença?</h2>

    <p>Estudar perto de você significa mais praticidade, economia de tempo e uma rotina mais equilibrada. Na Unijorge, você encontra unidades bem localizadas para facilitar o acesso e permitir que você foque no que realmente importa: sua formação.</p>
  </div>

  <div class="campi__filters">
    
    <div class="campi__filter">
      <p>Ordenar por</p>
      <select name="order-by">
        <option value="">Qualquer</option>
        <option value="ASC">Ordem Alfabética</option>
      </select>
    </div>

    <div class="campi__filter">
      <input name="city" id="campi-search" type="text" placeholder="Busque aqui o campi/unidade" />
      <div class="filter__button filter__button--search active"></div>
      <div class="filter__button filter__button--clear"></div>
    </div>

  </div>

  <div class="campi__body">
    <div class="campi__loader loader loader--hide"></div>
    <div class="campi__grid"></div>
  </div>

</section>

<style>
  .campi__intro {
  max-width: 1275px;
  margin: 0 auto 32px;
  padding: 0 24px;
}

.campi__intro h1 {
  font-size: 22px;
  line-height: 1.3;
  font-weight: 500;
  margin-bottom: 16px;
}

.campi__intro h2 {
  font-size: 17px;
  line-height: 1.4;
  font-weight: 500;
  margin: 24px 0 8px;
}

.campi__intro p {
  font-size: 15px;
  line-height: 1.6;
  font-weight: 400;
  margin: 0 0 16px;
}
</style>