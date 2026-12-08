<?php
  $groupTabBodyDirective = get_field('aba_-_corpo_diretivo');
  $titleBodyDirective = $groupTabBodyDirective['titulo'];
  $imageBodyDirectiveUrl = $groupTabBodyDirective['imagem']['url'];
  $imageBodyDirectiveAltText = $groupTabBodyDirective['imagem']['alt'];
  $bodyDirectiveList = $groupTabBodyDirective['corpo_diretivo'];
?>
<div class="directive__intro">
  <h1 class="directive__title"><?php echo $titleBodyDirective;?></h1>
  <img src="<?php echo $imageBodyDirectiveUrl;?>" alt="<?php echo $imageBodyDirectiveAltText;?>">
</div>
<div class="body-directive body-directive--without-photos">
  <?php if($bodyDirectiveList) : ?>
  <?php foreach($bodyDirectiveList as $bodyDirectiveItem) : ?>
  <?php
    $imageBodyDirectiveUrl = $bodyDirectiveItem['imagem']['url'];
    $imageBodyDirectiveAltText = $bodyDirectiveItem['image']['alt'];
    $generalIntitulation = $bodyDirectiveItem['intitulacao_geral'];
    $intitulationList = $bodyDirectiveItem['intitulacoes'];
    $nameList = $bodyDirectiveItem['nomes'];
  ?>
  <div class="body-directive__item">
    <h4 class="item__label"><?php echo $generalIntitulation;?></h4>
    <!-- <p class="item__title">barra</p> -->

    <img class="item__image" src="<?php echo $imageBodyDirectiveUrl;?>" alt="<?php echo $imageBodyDirectiveUrl;?>">

    <div class="item__infos">
      <?php if($intitulationList) : ?>
      <?php foreach($intitulationList as $intitulationItem) : ?>
      <?php
        $intitulationName = $intitulationItem['intitulacao'];
      ?>
      <div class="item__info">
        <span><?php echo $intitulationName;?></span>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
      <?php if($nameList) : ?>
      <?php foreach($nameList as $nameItem) : ?>
      <?php
        $name = $nameItem['nome'];
      ?>
      <div class="item__info">
        <span><?php echo $name;?></span>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach;?>
  <?php endif; ?>
</div>
