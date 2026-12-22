<?php
  $fieldsModality = $args['fieldsModality'];
  $fieldsCourse = $args['fieldsCourse'];
  $campiPolos = $fieldsModality['campipolo'];
  $descriptiveSupport = $fieldsModality['descritivos_de_apoio'];
  $textSupportToSubscription = $fieldsModality['texto_de_apoio_inscricoes_abertas'];
  $subscriptionOpen = $fieldsModality['inscricoes_abertas'];
  $enrollmentUrl = $args['enrollmentUrl'] ?? '';
?>
<div class="presentation">
  <div class="presentation__infos">
    <?php if($fieldsCourse['habilitacao']) : ?>
    <p class="presentation__info"><span>Habilitação:</span><?php echo $fieldsCourse['habilitacao'];?></p>
    <?php endif;?>
    <?php if($fieldsModality['duracao']) : ?>
    <p class="presentation__info"><span>Duração:</span><?php echo $fieldsModality['duracao'];?></p>
    <?php endif; ?>
    <?php if($fieldsModality['carga_horaria_total_das_disciplinas']) : ?>
    <p class="presentation__info"><span>Carga
        horária:</span><?php echo $fieldsModality['carga_horaria_total_das_disciplinas'];?></p>
    <?php endif; ?>
    <?php if($fieldsModality['proxima_turma']) : ?>
    <p class="presentation__info"><span>Próxima turma:</span><?php echo $fieldsModality['proxima_turma'];?></p>
    <?php endif; ?>
  </div>

  <?php if($campiPolos) : ?>
  <div class="presentation__addresses">
    <p class="addresses__title">Conheça todas as unidades</p>
    <select data-js="select-polos">
      <option value="">Selecione uma unidade</option>
      <?php foreach ($campiPolos as $campiPolo) : ?>
      <?php
        $addressFields = get_field('endereco', $campiPolo->ID);
      ?>
      <option data-address="<?php echo $addressFields;?>"><?php echo $campiPolo->post_title;?></option>
      <?php endforeach; ?>
    </select>
    <p data-js="address-selected" class="addresses__text">Selecione uma unidade</p>
  </div>
  <?php endif;?>

  <?php if($descriptiveSupport) : ?>
  <div class="presentation__features">
    <?php foreach ($descriptiveSupport as $descriptive) : ?>
    <?php
      $descriptiveTitle = $descriptive['titulo'];
      $descriptiveDescription = $descriptive['descricao'];
    ?>
    <div class="presentation__feature">

      <p class="feature__title"><?php echo $descriptiveTitle;?></p>
      <p class="feature__text"><?php echo $descriptiveDescription;?></p>
    </div>
    <?php endforeach;?>

    <p class="features__open">Conheça mais +</p>
  </div>
  <?php endif; ?>
  <?php if($subscriptionOpen) : ?>
    <div style="display: flex;">
      <div class="presentation__register">
        <?php if ($enrollmentUrl) : ?>
        <a id="btn_inscreva-se_registro-de-curso_ead" href="<?php echo esc_url($enrollmentUrl); ?>" target="_blank" rel="noopener noreferrer" class="register__button">Inscrição</a>
        <?php endif; ?>
        <!--?php if($textSupportToSubscription && $subscriptionOpen) : ?>
        <p class="register__text"><-?php echo $textSupportToSubscription;?></p>
        <-?php endif;?-->
      </div>
      <?php endif;?>
      <?php if($subscriptionOpen) : ?>
      <div class="presentation__buttons">
        <a id="nopos" href="/simulador-de-desconto" target="_blank"
          class="presentation__button">Simulador<br />
          de Desconto</a>
        <a href="/ingresso" class="presentation__button">Formas de<br /> ingresso</a>
      </div>
    </div>
  <?php endif;?>
</div>

<style>
  .presentation__buttons, .presentation__register {
    width: auto!important;
  }
  @media (min-width: 900px) {
    .presentation__buttons {
      margin: 30px 0 0!important;
    }
  }
</style>

<!-- coontrole do botao do simulador vin  -->
<script>
  (function () {
    var nopos = document.getElementById('nopos');
    if (!nopos) return;

    var label = document.querySelector('.course-intro__label');
    var labelText = label ? label.textContent.replace(/\s+/g, ' ').trim() : '';
    var isPosGraduacao = labelText.indexOf('Pós-graduação') !== -1;

    // Remove o "Simulador de Desconto" quando FOR Pós-graduação.
    if (isPosGraduacao && nopos.parentNode) {
      nopos.remove();
    }
  })();
</script>
<!-- coontrole do botao do simulador vin  -->