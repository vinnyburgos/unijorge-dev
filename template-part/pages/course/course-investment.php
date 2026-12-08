<?php
  $fieldsModality = $args['fieldsModality'];
  $hasFinancingsForms = $fieldsModality['investimento']['possui_financiamento'];
  $financingForms = $fieldsModality['investimento']['financiamentos'];
  $hasStudentAgreement = $fieldsModality['investimento']['possui_convenio'];
  $studentAgreements = $fieldsModality['investimento']['convenios'];
  $hasBagsForms = $fieldsModality['investimento']['possui_bolsa'];
  $bagsForms = $fieldsModality['investimento']['bolsas'];
  $hasBenefit = $fieldsModality['investimento']['possui_beneficios'];
  $benefitsForms = $fieldsModality['investimento']['beneficios'];
?>
<div class="investment">
  <?php if ($fieldsModality['investimento']['titulo']) : ?>
    <p class="investment__title"><?php echo $fieldsModality['investimento']['titulo']; ?></p>
    <p class="investment__subtitle"><?php echo $fieldsModality['investimento']['subtitulo']; ?></p>
    <p class="investment__text"><?php echo $fieldsModality['investimento']['conteudo']; ?></p>
  <?php else :?>
    <p class="investment__title">investimento</p>
    <p class="investment__subtitle">Na UJ você tem excelência acadêmica com mensalidades acessíveis.</p>
    <p class="investment__text">São várias opções de descontos e bolsas pra você conseguir fazer o curso do seu sonho e investir na sua carreira.<br/><br/>
    Descubra a oferta especial para o seu curso.
    </p>
  <?php endif ?>
  

  <a href="/simulador-de-desconto" target="_blank" class="investment__button">Simulador de
    Desconto</a>

  <div class="investment__boxes-list">
    <?php if($hasStudentAgreement) : ?>
    <div class="investment__boxes">
      <p class="boxes__title">Convênios</p>

      <div class="boxes__grid">
        <?php foreach($studentAgreements as $studentAgreement) : ?>
        <a href="#" class="boxes__item">
          <p class="item__title"><?php echo $studentAgreement->post_title;?></p>
          <p class="item__link">Conferir</p>
        </a>
        <?php endforeach;?>
      </div>
    </div>
    <?php endif;?>
    <?php if($hasFinancingsForms) : ?>
    <div class="investment__boxes">
      <p class="boxes__title">Financiamentos</p>
      <div class="boxes__grid">
        <?php foreach($financingForms as $financingForm) : ?>
        <a href="#" class="boxes__item">
          <p class="item__title"><?php echo $financingForm->post_title;?></p>
          <p class="item__link">Conferir</p>
        </a>
        <?php endforeach;?>
      </div>
    </div>
    <?php endif; ?>
    <?php if($hasBagsForms) : ?>
    <div class="investment__boxes">
      <p class="boxes__title">Bolsa de estudo</p>

      <div class="boxes__grid">
        <?php foreach($bagsForms as $bagForm) : ?>
        <a href="#" class="boxes__item">
          <p class="item__title"><?php echo $bagForm->post_title;?></p>
          <p class="item__link">Conferir</p>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif;?>
    <?php if($hasBenefit) : ?>
    <div class="investment__boxes">
      <p class="boxes__title">Benefícios</p>
      <div class="boxes__grid">
        <?php foreach($benefitsForms as $benefitForm) : ?>
        <a href="#" class="boxes__item">
          <p class="item__title"><?php echo $benefitForm->post_title;?></p>
          <p class="item__link">Conferir</p>
        </a>
        <?php endforeach;?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<style>
  .course-investment__discount {
    display: none;
  }
</style>