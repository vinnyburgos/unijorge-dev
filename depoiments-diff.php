<?php
// Depoiments
$titleSectionDepoiments = get_field('titulo_da_secao');
?>

<section class="depoiments depoiments--diff">
  <div class="depoiments__wrapper">
    <p class="depoiments__title">
      <?php echo $titleSectionDepoiments;?>
    </p>

    <div class="depoiments__list">
      <?php if( have_rows('depoimentos') ): ?>
      <?php while( have_rows('depoimentos') ): the_row();
            $profession = get_sub_field('profissao');
            $name = get_sub_field('nome');
            $entitlement = get_sub_field('entitulacao');
            $photoStudent = get_sub_field('foto_do_aluno');
            $photoStudentUrl = $photoStudent['url'];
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
