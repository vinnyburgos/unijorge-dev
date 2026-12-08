<div class="admission-intro">
  <div class="admission-intro__wrapper">
    <?php
      $title = get_field('titulo');
      $description = get_field('conteudo');
    ?>
    <h1 class="admission-intro__title"><?php echo $title;?></h1>
    <p class="admission-intro__text"><?php echo $description;?></p>
  </div>
</div>