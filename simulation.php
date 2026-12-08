<?php
  $titleSimulate = get_field('title_simulate');
  $buttonTextSimulate = get_field('button_text_simulate');
  $buttonLinkSimulate = get_field('button_link_simulate');
?>
<section class="simulation">
  <div class="simulation__content">
    <h2 class="simulation__title"><?php echo $titleSimulate;?></h2>
    <a target="_blank" href="<?php echo $buttonLinkSimulate;?>"
      class="btn btn--blue"><?php echo $buttonTextSimulate;?></a>
  </div>

  <div class="simulation__infos">
    <?php
    if(have_rows('extra_infos')):
      while(have_rows('extra_infos')) : the_row();
        $titleInfo = get_sub_field('title_info');
        $description_info = get_sub_field('description_info');
        $linkPage = get_sub_field('link_page');
      ?>

    <div class="simulation__info">
      <p class="info__title"><?php echo $titleInfo;?></p>
      <p class="info__description"><?php echo $description_info;?></p>
      <a target="_blank" href="<?php echo $linkPage;?>" class="info__link">Saiba mais</a>
    </div>
    <?php endwhile; endif;?>
  </div>
</section>
<style>
  section.simulation {
    position: relative;
    z-index: 1;
  }
</style>
