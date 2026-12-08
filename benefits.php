<div class="high">
  <div class="high__top">
    <?php
      $groupTabHighSchool = get_field('aba_high_school');
      $titleHighSchool = $groupTabHighSchool['titulo'];
      $textHighSchool = $groupTabHighSchool['texto'];
      $imageHighSchool = $groupTabHighSchool['imagem'];
      $imageHighSchoolUrl = $imageHighSchool['url'];
      $imageHighSchoolAlt = $imageHighSchool['alt'];
      $contentHighSchool = $groupTabHighSchool['conteudo'];
      $textEbook = $groupTabHighSchool['texto_ebook'];
      $linkEbook = $groupTabHighSchool['link_ebooks'];
      $textDoubtEbook = $groupTabHighSchool['texto_duvidas_ebooks'];
      $blockTestCareer = $groupTabHighSchool['bloco_teste_de_carreira'];
      $titleTestCareer = $blockTestCareer['titulo'];
      $textTestCareer = $blockTestCareer['texto'];
      $linkTestCareer = $blockTestCareer['link'];
      $contentForContact = $groupTabHighSchool['conteudo_para_contato'];
    ?>
    <div class="high__wrapper">
      <h3 class="high__title"><?php echo $titleHighSchool;?></h3>
      <p class="high__subtitle--top"><?php echo $textHighSchool;?></p>
    </div>
    <img src="<?php echo $imageHighSchoolUrl;?>" alt="<?php echo $imageHighSchoolAlt;?>">
  </div>

  <div class="high__block">
    <div class="template-high-school">
      <?php echo $contentHighSchool;?>
    </div>
  </div>

  <div class="high__block high__block--flex">
    <div class="high__description">
      <p class="high__text"><?php echo $textEbook;?></p>
      <a href="<?php echo $linkEbook;?>" class="btn high__block--btn">Conferir E-books</a>
      <p class="high__text"><?php echo $textDoubtEbook;?></p>
    </div>

    <div class="high__cta cta">
      <a href="<?php echo $linkTestCareer;?>" target="_blank" class="cta__box">
        <p class="cta__title"><?php echo $titleTestCareer;?></p>
        <p class="cta__subtitle"><?php echo $textTestCareer;?></p>
      </a>
    </div>
  </div>

  <div class="high__block template-high-school">
    <p class="high__text ">
      <?php echo $contentForContact;?>
    </p>
  </div>
</div>
