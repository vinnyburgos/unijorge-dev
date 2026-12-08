<?php
  $groupContentIntroduction = get_field('conteudo_de_introducao');
  $titleIntroduction = $groupContentIntroduction['titulo'];
  $descriptionIntroduction = $groupContentIntroduction['descricao'];
  $conquestList = $groupContentIntroduction['conquistas'];
?>
<section class="about-intro">
  <div class="about-intro__wrapper">
    <div class="about-intro__content">
      <h1 class="about-intro__title"><?php echo $titleIntroduction;?></h1>
      <p class="about-intro__text"><?php echo $descriptionIntroduction;?></p>
    </div>

    <div class="about-intro__tags">
      <?php foreach($conquestList as $conquestItem) : ?>
      <?php
        $conquestImageUrl = $conquestItem['selo']['url'];
        $conquestImageAltText = $conquestItem['selo']['alt'];
      ?>
      <div class="about-intro__tag">
        <img class="desktop-only" src="<?php echo $conquestImageUrl ?>" alt="<?php echo $conquestImageAltText;?>">
        <img class="mobile-only" src="<?php echo $conquestImageUrl;?>" alt="<?php echo $conquestImageAltText;?>">
      </div>
      <?php endforeach;?>
    </div>

  </div>

</section>
