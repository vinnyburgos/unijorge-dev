<?php
  $groupAboutWhy = get_field('aba_-_porque_a_uj');
  $videoAboutWhy = $groupAboutWhy['video'];
  $thumbnailVideoAboutWhyUrl = $videoAboutWhy['capa_do_video']['url'];
  $thumbnailVideoAboutWhyAltText = $videoAboutWhy['capa_do_video']['alt'];
  $phraseVideoAboutWhy = $videoAboutWhy['frase_do_video'];
  $groupContentAboutWhy = $groupAboutWhy['conteudo'];
  $titleContentAboutWhy = $groupContentAboutWhy['titulo'];
  $descriptionContentAboutWhy = $groupContentAboutWhy['descricao'];
?>
<div class="university">
  <h3 class="university__title"><?php echo $titleContentAboutWhy;?></h3>

  <div class="university__banner">
    <div class="university__thumbnail">
      <img src="<?php echo $thumbnailVideoAboutWhyUrl; ?>" alt="<?php echo $thumbnailVideoAboutWhyAltText;?>">
      <div class="university__play"><?php echo $phraseVideoAboutWhy;?></div>
    </div>
  </div>

  <div class="university__content">
    <p class="university__text">
      <?php echo $descriptionContentAboutWhy;?>
      <!-- <span class="university__more">Leia mais +</span> -->
    </p>
  </div>
</div>
