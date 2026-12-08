<div class="course-suggestions course-suggestions--simulator">
  <?php
    $groupDifferencials = get_field("diferenciais");
    $titleDifferencials = $groupDifferencials['titulo_diferenciais'];
    $textoDifferencials = $groupDifferencials['texto_diferenciais'];
    $btnTextoDifferencials = $groupDifferencials['texto_do_botao'];
    $btnUrlDifferencials = $groupDifferencials['url_do_botao'];
    $listaDifferencials = $groupDifferencials['lista_diferenciais'];
  ?>
  <div class="course-suggestions__descriptions">
    <h3 class="course-suggestions__title">
      <?php echo $titleDifferencials; ?>
    </h3>

    <?php echo $textoDifferencials; ?>
  </div>

  <div class="course-suggestions__slider">
    <div class="course-suggestions__wrapper">
      <?php foreach($listaDifferencials as $itemDifferencials) : ?>
        <?php
          $linkDifferencial = $itemDifferencials['link_diferencial'];
          $imageDifferencialUrl = $itemDifferencials['imagem_diferencial']['url'];
          $imageDifferencialAlt = $itemDifferencials['imagem_diferencial']['alt'];
          $titleDifferencial = $itemDifferencials['titulo_diferencial'];
        ?>
        <div class="course-suggestions__slide-item">
          <a target="_blank" href="<?php echo $linkDifferencial; ?>" class="course-suggestions__course">
            <img class="course__image" src="<?php echo $imageDifferencialUrl; ?>" alt="<?php echo $imageDifferencialAlt; ?>">
            <h4 class="course__name">
              <?php echo $titleDifferencial; ?>
            </h4>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="course-suggestions__links">
    <a href="<?php echo $btnUrlDifferencials; ?>" class="course-suggestions__link btn btn--blue"><?php echo $btnTextoDifferencials; ?></a>
  </div>
</div>
