<?php
  $tag = get_term_by('slug', 'secao-formas-de-ingresso', 'post_tag');
  $fieldsEntryWays = get_field('formas_de_ingresso', $tag->term_id);
  $titleSection = '';
  $firstColumn = '';
  $secondColumn = '';
  $thirdColumn = '';
  $query = new WP_Query(
    array(
      "post_type" => "secoes-interna-curso",
      "tag" => "secao-formas-de-ingresso"
    ));
  while ($query->have_posts()) : $query->the_post();
  $titleSection = get_field('formas_de_ingresso')['titulo'];
  $firstColumn = get_field('formas_de_ingresso')['coluna_1'];
  $secondColumn = get_field('formas_de_ingresso')['coluna_2'];
  $thirdColumn = get_field('formas_de_ingresso')['coluna_3'];
  endwhile; ?>
<div class="course-entry">
  <div class="course-entry__wrapper">
    <?php if($titleSection): ?>
    <p class="course-entry__title"><?php echo $titleSection;?></p>
    <?php endif;?>
    <div class="course-entry__items">
      <?php if($firstColumn) :?>
      <div id="simuladorNoPos" class="course-entry__item course-entry__item--simulation">
        <p class="item__title"><?php echo $firstColumn['titulo'];?></p>
        <p class="item__text"><?php echo $firstColumn['descricao'];?></p>

        <a href="<?php echo $firstColumn['botao']['link_do_botao'];?>" target="_blank"
          class="item__button"><?php echo $firstColumn['botao']['titulo_do_botao'];?></a>
      </div>
      <?php endif; ?>

      <div class="course-entry__column">
        <?php if($secondColumn) :?>
        <div class="course-entry__item course-entry__item--default">
          <p class="item__title"><?php echo $secondColumn['titulo'];?></p>
          <p class="item__text"><?php echo $secondColumn['descricao'];?></p>
          <a href="<?php echo $secondColumn['botao']['link_do_botao'];?>"
            class="item__button"><?php echo $secondColumn['botao']['titulo_do_botao'];?></a>
        </div>
        <?php endif;?>

        <div class="course-entry__item course-entry__item--financing">
          <?php if($thirdColumn) : ?>
          <p class="item__title"><?php echo $thirdColumn['titulo'];?></p>
          <p class="item__text"><?php echo $thirdColumn['descricao'];?></p>
          <a href="<?php echo $thirdColumn['botao']['link_do_botao'];?>" target="_blank"
            class="item__button"><?php echo $thirdColumn['botao']['titulo_do_botao'];?></a>
          <?php endif;?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- coontrole do botao do simulador vin  -->
<script>
  (function () {
    var simNopos = document.getElementById('simuladorNoPos');
    if (!simNopos) return;

    var label = document.querySelector('.course-intro__label');
    var labelText = label ? label.textContent.replace(/\s+/g, ' ').trim() : '';
    var isPosGraduacao = labelText.indexOf('Pós-graduação') !== -1;

    // Remove o "Simulador de Desconto" quando FOR Pós-graduação.
    if (isPosGraduacao) {
      simNopos.remove();
    }
  })();
</script>
<!-- coontrole do botao do simulador vin  -->

