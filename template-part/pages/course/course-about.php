<?php

if (!function_exists('get_nested_value')) {
  function get_nested_value(array $array, array $keys, $default = '')
  {
    foreach ($keys as $key) {
      if (!is_array($array) || !isset($array[$key])) {
        return $default;
      }
      $array = $array[$key];
    }
    return $array;
  }
}

$fieldsCourse = $args['fieldsCourse'];
$fieldsPresential = $args['fieldsModality'];
$enrollmentUrl = $args['enrollmentUrl'] ?? '';
$typeContentAbout = $fieldsPresential['sobre_o_curso']['tipo_de_conteudo'];
$hasVideo = $fieldsPresential['sobre_o_curso']['video']['link_do_video'];
$hasAudio = $fieldsPresential['sobre_o_curso']['audio']['arquivo_de_audio'];
$hasDescriptionCourse = $fieldsPresential['sobre_o_curso']['textos']['descricao'];

global $isTestEnvironment;
$lyceymURL = $isTestEnvironment ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro";
?>
<?php $pathToSrc = get_template_directory_uri() . '/dist/'; ?>
<?php if ($typeContentAbout && $hasVideo || $typeContentAbout && $hasAudio || $typeContentAbout && $hasDescriptionCourse) : ?>
  <input type="hidden" id="current-course-name" value="<?php echo get_the_title() ?>" />
  <div class="course-about <?php
                            if ($typeContentAbout === 'video' || $typeContentAbout === 'audio' || $typeContentAbout === 'image'):
                              echo '';
                            else: echo 'course-about--text-only';
                            endif; ?>" style="display:flex">
    <p class="course-about__title" style="order:0">sobre o curso</p>

    <?php if ($typeContentAbout === 'video' || $typeContentAbout === 'audio' || $typeContentAbout === 'image') : ?>
      <div class="course-about__video">
        <div class="course-about__thumbnail">
          <?php if ($typeContentAbout === 'video') : ?>
            <picture overlay>
              <source media="(min-width:900px)"
                srcset="<?php echo $fieldsPresential['sobre_o_curso']['video']['capa_do_video']['url']; ?>">
              <img src="<?php echo $fieldsPresential['sobre_o_curso']['video']['capa_do_video']['url']; ?>"
                alt="<?php echo $fieldsPresential['sobre_o_curso']['video']['capa_do_video']['alt']; ?>">
            </picture>
          <?php endif; ?>
          <?php if ($typeContentAbout === 'image') : ?>
            <picture overlay>
              <source media="(min-width:900px)" srcset="<?php echo $fieldsPresential['sobre_o_curso']['imagem']['url']; ?>">
              <img src="<?php echo $fieldsPresential['sobre_o_curso']['imagem']['url']; ?>;?>"
                alt="<?php echo $fieldsPresential['sobre_o_curso']['imagem']['alt']; ?>">
            </picture>
          <?php endif; ?>
          <?php if ($typeContentAbout === 'audio') : ?>
            <picture overlay>
              <source media="(min-width:900px)"
                srcset="<?php echo $fieldsPresential['sobre_o_curso']['audio']['capa_do_audio']['url']; ?>">
              <img src="<?php echo $fieldsPresential['sobre_o_curso']['audio']['capa_do_audio']['url']; ?>"
                alt="<?php echo $fieldsPresential['sobre_o_curso']['audio']['capa_do_audio']['alt']; ?>">
            </picture>
          <?php endif; ?>
          <?php if ($typeContentAbout === 'video') : ?>
            <?php if ($fieldsPresential['sobre_o_curso']['video']['link_do_video']['title']) : ?>
              <p class="course-about__play">
                <?php echo $fieldsPresential['sobre_o_curso']['video']['link_do_video']['title']; ?>
              </p>
            <?php endif; ?>
            <div class="about-course__modal modal-video" data-video-modal="data-video-about-course-presencial">
              <div class="about-course__modal__header modal-video__header">
                <p class="about-course__modal__header__name"></p>
                <button type="button" class="about-course__modal__header__close modal-video__header__close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="about-course__modal__body modal-video__body">
                <iframe class="about-course__modal__video modal-video__body__video"
                  src="<?php echo $fieldsPresential['sobre_o_curso']['video']['link_do_video']['url']; ?>">
                </iframe>
              </div>
            </div>
          <?php elseif ($typeContentAbout === 'audio') : ?>
            <audio class="course-about__audio" controls="controls">
              <source src="<?php echo $fieldsPresential['sobre_o_curso']['audio']['arquivo_de_audio']['url']; ?>"
                type="audio/mp3" />
            </audio>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="course-about__content">
      <p class="course-about__text">
        <?php if ($fieldsPresential['sobre_o_curso']['textos']['descricao']) : ?>
          <?php echo $fieldsPresential['sobre_o_curso']['textos']['descricao']; ?>
          <span>Leia mais +</span>
        <?php endif; ?>
      </p>
    </div>

    <?php
    $videoDestaques = $fieldsPresential['video_destaque'];

    if (!empty($videoDestaques)) :
    ?>
      <div class="course-about__video-destaque">
        <?php foreach ($videoDestaques as $video) :
          $urlVideo = trim($video['video_sobre_o_curso'] ?? '');
          $textoVideo = trim($video['texto_abaixo_do_video'] ?? '');

          if (!empty($urlVideo) && (strpos($urlVideo, 'youtu.be') !== false || strpos($urlVideo, 'youtube.com') !== false)) {
            // Extrair ID do vídeo
            if (strpos($urlVideo, 'youtu.be') !== false) {
              $video_id = substr(parse_url($urlVideo, PHP_URL_PATH), 1);
            } else {
              parse_str(parse_url($urlVideo, PHP_URL_QUERY), $query_params);
              $video_id = $query_params['v'] ?? '';
            }

            if (!empty($video_id)) {
              $video_embed_url = 'https://www.youtube.com/embed/' . esc_attr($video_id);
        ?>
              <div class="course-about__video">
                <iframe width="100%" height="400" src="<?php echo esc_url($video_embed_url); ?>" frameborder="0" allowfullscreen></iframe>
                <?php if (!empty($textoVideo)) : ?>
                  <p class="video-caption"><?php echo esc_html($textoVideo); ?></p>
                <?php endif; ?>
              </div>
        <?php
            }
          }
        endforeach; ?>
      </div>
    <?php endif; ?>

    <a data-js="talk-coordinator" href="#" class="course-about__link">Fale direto com o coordenador</a>

    <?php if ($fieldsPresential['sobre_o_curso']['textos']['depoimento']['texto_do_depoimento']) : ?>
      <div class="course-about__testimony">
        <?php if ($fieldsPresential['sobre_o_curso']['textos']['depoimento']['texto_do_depoimento']) : ?>
          <p class="testimony__text">
            <?php echo $fieldsPresential['sobre_o_curso']['textos']['depoimento']['texto_do_depoimento']; ?>
          </p>
        <?php endif; ?>
        <?php if ($fieldsPresential['sobre_o_curso']['textos']['depoimento']['autor'] && $fieldsPresential['sobre_o_curso']['textos']['depoimento']['cargo']) : ?>
          <p class="testimony__author">
            <?php echo $fieldsPresential['sobre_o_curso']['textos']['depoimento']['autor']; ?>
            <span>
              <?php echo $fieldsPresential['sobre_o_curso']['textos']['depoimento']['cargo']; ?>
            </span>
          <p>
          <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($fieldsPresential['inscricoes_abertas'] && $enrollmentUrl) : ?>
      <a id="btn_inscreva-se_sobre-o-curso" href="<?php echo esc_url($enrollmentUrl); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--blue" name="inscri-submit">Inscreva-se</a>
    <?php endif; ?>
  </div>

<?php endif; ?>

<style>
  .course-about__video {
    background-color: #f4f4f4;
    margin-bottom: 20px;
  }

  .course-about a {
    width: fit-content;
    margin-bottom: 30px;
    height: 50px;
    display: flex;
    align-items: center;
  }

  .course-about__content {
    flex-direction: column;
  }

  @media (min-width: 900px) {
    .differentials {
      padding: 75px 63px 52px;
      margin: 25px auto 0;
    }
  }
</style>
