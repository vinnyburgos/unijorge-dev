<?php
  $groupAboutWhy = get_field('aba_-_porque_a_uj');
  $videoAboutWhy = $groupAboutWhy['video'];
  $thumbnailVideoAboutWhyUrl = $videoAboutWhy['capa_do_video']['url'];
  $linkVideoAboutWhyUrl = $videoAboutWhy['link_do_video'];
	
	$url = $_SERVER['REQUEST_URI'];

	  $por_que_a_uj = false;
    $avaliacoes_mec = false;
    $high_scool = false;
    $corpo_diretivo = false;

if (strpos($url, 'porque-a-uj') !== false) {
  $por_que_a_uj = true;
}
if (strpos($url, 'avaliacoes-mec') !== false) {
  $avaliacoes_mec = true;
}
if (strpos($url, 'high-school') !== false) {
  $high_school = true;
}
if (strpos($url, 'corpo-diretivo') !== false) {
  $corpo_diretivo = true;
}
?>
<section class="about">
  <div class="about__tabs" data-active-tab="about-why">
    <input type="radio" name="about-tab" id="about-why" checked <?php if($por_que_a_uj){ echo 'checked';}?> />
    <label class="about__tab" onclick="window.open('<?php echo get_permalink(get_page_by_title('Porque a UJ')); ?>', '_self')" for="about-why">Porque a UJ</label>
    <h2 style="display: none;">Porque a UJ</h2>

    <input type="radio" name="about-tab" id="about-reviews" <?php if($avaliacoes_mec){ echo 'checked';}?> />
    <label class="about__tab" onclick="window.open('<?php echo get_permalink(get_page_by_title('Avaliacoes MEC')); ?>', '_self')" for="about-reviews">Avaliação<br /> Institucional</label>
    <h2 style="display: none;">Avaliação Institucional</h2>

    <input type="radio" name="about-tab" id="about-benefits" <?php if($high_school){ echo 'checked';}?> />
    <label class="about__tab" onclick="window.open('<?php echo get_permalink(get_page_by_title('High school')); ?>', '_self')" for="about-benefits">High<br /> School</label>
    <h2 style="display: none;">High School</h2>

    <input type="radio" name="about-tab" id="about-directive" <?php if($corpo_diretivo){ echo 'checked';}?> />
    <label class="about__tab" onclick="window.open('<?php echo get_permalink(get_page_by_title('Corpo diretivo')); ?>', '_self')" for="about-directive">Corpo<br /> Diretivo</label>
    <h2 style="display: none;">Corpo Diretivo</h2>

  </div>

  <div style="<?php if(!$por_que_a_uj){ echo 'display: none !important;';}else{echo 'display: block !important;';}if(!$por_que_a_uj && !$avaliacoes_mec && !$high_school && !$corpo_diretivo){echo 'display: block !important;';}?>" data-tab-content="about-why">
    <?php include 'university.php'; ?>
    <?php include 'about-accordion.php'; ?>
    <?php include 'more-cta.php'; ?>
    <?php include 'values.php'; ?>
  </div>

  <div style="<?php if(!$avaliacoes_mec){ echo 'display: none !important;';}else{echo 'display: block !important;';}?>" data-tab-content="about-reviews">
    <?php include 'reviews.php'; ?>
  </div>

  <div style="<?php if(!$high_school){ echo 'display: none !important;';}else{echo 'display: block !important;';}?>" data-tab-content="about-benefits">
    <?php include 'benefits.php'; ?>
  </div>

  <div style="<?php if(!$corpo_diretivo){ echo 'display: none !important;';}else{echo 'display: block !important;';}?>" data-tab-content="about-directive">
    <?php include 'directive.php'; ?>

  </div>
  <div class="university__video__modal modal-video" data-video-modal="data-video-university">
    <div class="university__video__modal__header modal-video__header">
      <p class="university__video__modal__header__name"></p>
      <button type="button" class="university__video__modal__header__close modal-video__header__close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="university__video__modal__body modal-video__body">
      <iframe class="university__video__modal__video modal-video__body__video"
        src="<?php echo $linkVideoAboutWhyUrl;?>">
      </iframe>
    </div>
  </div>

</section>