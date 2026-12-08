<?php
// Depoiments
$idPageHome = get_page_by_title('Home')->ID;
$titleSectionDepoiments = get_field('titulo_da_secao', $idPageHome);
$arrayUrlVideosDepoiments = array();
?>

<section class="depoiments depoiments--diff">
  <div class="depoiments__wrapper">
    <p class="depoiments__title">
      <?php echo $titleSectionDepoiments;?>
    </p>

    <div class="depoiments__list">
      <?php if( have_rows('depoimentos', $idPageHome) ): ?>
      <?php while( have_rows('depoimentos', $idPageHome) ): the_row();
           $backgroundColorInformations = get_sub_field('cor_de_fundo_informacoes');
           $ballColor = get_sub_field('cor_da_bolinha');
           $profession = get_sub_field('profissao');
           $name = get_sub_field('nome');
           $lineColor = get_sub_field('cor_da_linha');
           $entitlement = get_sub_field('entitulacao');
           $backgroundColorPhotoStudent = get_sub_field('cor_de_fundo_da_foto_do_aluno');
           $photoStudent = get_sub_field('foto_do_aluno');
           $photoStudentUrl = $photoStudent['url'];
           $linkVideo = get_sub_field('link_video');
           array_push($arrayUrlVideosDepoiments, $linkVideo);
          ?>
      <div class="depoiments__item">
        <div class="depoiments__image">
          <img src="<?php echo $photoStudentUrl; ?>" alt="Ex-Aluno Unijorge">
        </div>

        <a href="#" class="depoiments__content">
          <div class="depoiments__text">
            <?php echo $profession;?>
          </div>

          <p class="depoiments__name">
            <?php echo $name;?>
          </p>

          <p class="depoiments__student">
            <?php echo $entitlement; ?>
          </p>

          <p class="depoiments__link">Conhecer</p>
        </a>
      </div>
      <?php endwhile;?>
      <?php endif; ?>
    </div>
  </div>
</section>