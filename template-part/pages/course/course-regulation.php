<?php
  $fieldsModality = $args['fieldsModality'];
  $fieldsInfoRegulamentation = $fieldsModality['plano_de_estudos']['informacoes_de_regulamentacao'];

?>
<?php if($fieldsInfoRegulamentation) : ?>
<div class="regulation">
  <div class="regulation__wrapper">
    <p class="regulation__title">informações de regulamentação</p>
    <?php foreach($fieldsInfoRegulamentation as $infoRegulamentation) : ?>
    <?php
      $infoRegulamentationTitle = $infoRegulamentation['titulo'];
      $infoRegulamentationInfos = $infoRegulamentation['informacoes'];
      $infoRegulamentationArchive = $infoRegulamentation['arquivo_pdf'];
      $infoRegulamentationTexButton = $infoRegulamentation['texto_do_botao_do_arquivo'];
    ?>
    <div class="regulation__item">
      <?php if($infoRegulamentationTitle) : ?>
      <p class="item__title"><?php echo $infoRegulamentationTitle;?></p>
      <?php endif; ?>
      <?php foreach($infoRegulamentationInfos as $infoRegulamentationInfo) :?>
      <?php
        $infoRegulamentationInfoTitle = $infoRegulamentationInfo['titulo_da_informacao'];
        $infoRegulamentationInfoDescription = $infoRegulamentationInfo['descricao_da_informacao'];
      ?>
      <?php if($infoRegulamentationInfoTitle) : ?>
      <p class="item__subtitle"><?php echo $infoRegulamentationInfoTitle;?></p>
      <?php endif;?>
      <?php if($infoRegulamentationInfoDescription) : ?>
      <p class="item__text"><?php echo $infoRegulamentationInfoDescription;?></p>
      <?php endif; ?>
      <?php endforeach ; ?>
      <?php if($infoRegulamentationArchive && $infoRegulamentationTexButton) : ?>
      <a href="<?php echo $infoRegulamentationArchive?>" target="_blank"
        class="item__link"><?php echo $infoRegulamentationTexButton;?></a>
      <?php endif;?>
    </div>
    <?php endforeach;?>
  </div>
</div>


<?php endif; ?>
