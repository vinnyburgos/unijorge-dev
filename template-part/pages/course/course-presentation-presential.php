<?php
$args = $args ?? [];
$fieldsCourse = $args['fieldsCourse'] ?? [];
$fieldsPresential = $args['fieldsModality'] ?? [];
$enrollmentUrl = $args['enrollmentUrl'] ?? '';
?>
<div class="presentation">
  <div class="presentation__infos">
    <?php if (!empty($fieldsCourse['habilitacao'])) : ?>
      <p class="presentation__info"><span>Habilitação:</span><?php echo $fieldsCourse['habilitacao']; ?></p>
    <?php endif; ?>
    <?php if (!empty($fieldsPresential['duracao'])) : ?>
      <p class="presentation__info"><span>Duração:</span><?php echo $fieldsPresential['duracao']; ?></p>
    <?php endif; ?>
    <?php if (!empty($fieldsPresential['carga_horaria_total_das_disciplinas'])) : ?>
      <p class="presentation__info"><span>Carga
          horária:</span><?php echo $fieldsPresential['carga_horaria_total_das_disciplinas']; ?></p>
    <?php endif; ?>
    <?php if (!empty($fieldsPresential['proxima_turma'])) : ?>
      <p class="presentation__info"><span>Próxima turma:</span><?php echo $fieldsPresential['proxima_turma']; ?></p>
    <?php endif; ?>
  </div>

  <div class="presentation__campus-list">
    <?php if (!empty($fieldsPresential['horarios_campipolo'])) : ?>
      <p class="campus-list__title">Campi Disponíveis:</p>
      <?php
      $campiPolosAndSchedules = $fieldsPresential['horarios_campipolo'] ?? [];
      ?>
      <?php foreach ($campiPolosAndSchedules as $campiPoloAndSchedule) : ?>
        <?php
        $campiPoloName = $campiPoloAndSchedule['nome_do_polo'] ?? '';
        $campiPoloSchedule = $campiPoloAndSchedule['horarios'] ?? '';
        ?>
        <div class="campus-list__item">
          <p class="item__name"><?php echo $campiPoloName; ?></p>
          <p class="item__schedule"><?php echo $campiPoloSchedule; ?></p>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <?php if (!empty($fieldsPresential['inscricoes_abertas'])) : ?>
    <div style="display: flex;">
      <div class="presentation__register">
        <?php if ($enrollmentUrl) : ?>
        <a id="btn_inscreva-se_registro-de-curso_presencial" href="<?php echo esc_url($enrollmentUrl); ?>" target="_blank" rel="noopener noreferrer" class="register__button">Inscrição</a>
        <?php endif; ?>
        <!--?php if(!empty($fieldsPresential['texto_de_apoio_inscricoes_abertas']) && !empty($fieldsPresential['inscricoes_abertas'])) : ?>
        <p class="register__text">
          <-?php echo $fieldsPresential['texto_de_apoio_inscricoes_abertas'];?>
        </p>
        <-?php endif; ?-->
      </div>
    <?php endif; ?>
    <?php if (!empty($fieldsPresential['inscricoes_abertas'])) : ?>
      <div class="presentation__buttons">
       <!--  <a href="/simulador-de-desconto" target="_blank"
          class="presentation__button">Simulador<br />
          de Desconto</a> -->
        <a href="/ingresso" class="presentation__button">Formas de<br /> ingresso</a>
      </div>
    </div>
  <?php endif; ?>
</div>

<style>
  .presentation__buttons,
  .presentation__register {
    width: auto !important;
  }

  @media (min-width: 900px) {
    .presentation__buttons {
      margin: 30px 0 0 !important;
    }
  }
</style>