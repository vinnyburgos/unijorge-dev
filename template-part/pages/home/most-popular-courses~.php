<?php if (have_rows('cursos_mais_procurados')): ?>
  <section class="section-cursos-mais-procurados">
    <div class="container cursos-mais-procurados">
      <h2 class="title-section text-center">CURSOS MAIS PROCURADOS</h2>

      <div class="swiper cursosSwiper">
        <div class="swiper-wrapper">
          <?php while (have_rows('cursos_mais_procurados')) : the_row();
            $curso_obj = get_sub_field('nome_do_curso');
            if (!$curso_obj) continue;
            $curso_id = is_object($curso_obj) ? $curso_obj->ID : (int)$curso_obj;

            // === IMAGEM DO CURSO ===
            $campos_curso = get_field('campos_do_curso', $curso_id);
            $img_url = '';

            if (!empty($campos_curso['thumbnail_do_curso']['url'])) {
              $img_url = $campos_curso['thumbnail_do_curso']['url'];
            } elseif (!empty($campos_curso['banner_desktop']['url'])) {
              $img_url = $campos_curso['banner_desktop']['url'];
            } elseif (!empty($campos_curso['banner_mobile']['url'])) {
              $img_url = $campos_curso['banner_mobile']['url'];
            }

            if (empty($img_url)) {
              $img_url = get_template_directory_uri() . '/assets/img/placeholder.png';
            }

            // === TÍTULO ===
            $titulo = get_the_title($curso_id);

            // === TIPO E MODALIDADE (extraídos da categoria) - CORREÇÃO: semipresencial aparece ===
            $categorias = get_the_terms($curso_id, 'category');
            $tipo = '';
            $modalidade = [];

            if (!function_exists('__strip_accents_custom')) {
              function __strip_accents_custom($s)
              {
                $map_from = ['á', 'à', 'ã', 'â', 'ä', 'Á', 'À', 'Ã', 'Â', 'Ä', 'é', 'è', 'ê', 'ë', 'É', 'È', 'Ê', 'Ë', 'í', 'ì', 'î', 'ï', 'Í', 'Ì', 'Î', 'Ï', 'ó', 'ò', 'õ', 'ô', 'ö', 'Ó', 'Ò', 'Õ', 'Ô', 'Ö', 'ú', 'ù', 'û', 'ü', 'Ú', 'Ù', 'Û', 'Ü', 'ç', 'Ç'];
                $map_to   = ['a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A', 'A', 'e', 'e', 'e', 'e', 'E', 'E', 'E', 'E', 'i', 'i', 'i', 'i', 'I', 'I', 'I', 'I', 'o', 'o', 'o', 'o', 'o', 'O', 'O', 'O', 'O', 'O', 'u', 'u', 'u', 'u', 'U', 'U', 'U', 'U', 'c', 'C'];
                return str_replace($map_from, $map_to, $s);
              }
            }

            if ($categorias && !is_wp_error($categorias)) {
              foreach ($categorias as $cat) {
                $slug = (string) $cat->slug;
                $name = (string) $cat->name;
                $slug_l = strtolower($slug);
                $name_norm = strtolower(__strip_accents_custom($name));

                // TIPO (mantém como você tinha)
                if (strpos($slug_l, 'graduacao') !== false || strpos($slug_l, 'pos-graduacao') !== false || strpos($name_norm, 'graduacao') !== false || strpos($name_norm, 'pos graduacao') !== false) {
                  $tipo = ucfirst(str_replace('-', ' ', $cat->name));
                }

                // MODALIDADE: verificar primeiro semipresencial (mais específico), depois presencial, depois distância/EAD
                if (
                  strpos($slug_l, 'semipresencial') !== false ||
                  strpos($name_norm, 'semipresencial') !== false ||
                  strpos($name_norm, 'semi presencial') !== false ||
                  strpos($slug_l, 'semi') === 0 // casos de slug começando com 'semi...'
                ) {
                  $modalidade[] = 'Semipresencial';
                } elseif (
                  strpos($slug_l, 'presencial') !== false ||
                  strpos($name_norm, 'presencial') !== false
                ) {
                  $modalidade[] = 'Presencial';
                } elseif (
                  strpos($slug_l, 'dist') !== false || // cobre 'distancia' / 'distância'
                  strpos($name_norm, 'distancia') !== false ||
                  strpos($name_norm, 'a distancia') !== false ||
                  strpos($name_norm, 'ead') !== false
                ) {
                  $modalidade[] = 'EAD';
                }
              }
            }

            // Remove duplicados mantendo ordem original
            if (!empty($modalidade)) {
              $modalidade = array_values(array_unique($modalidade));
            }

            // Monta string com vírgulas e " e " apenas antes do último item
            if (empty($modalidade)) {
              $modalidade_texto = 'Modalidade não informada';
            } else {
              $count = count($modalidade);
              if ($count === 1) {
                $modalidade_texto = $modalidade[0];
              } elseif ($count === 2) {
                $modalidade_texto = $modalidade[0] . ' e ' . $modalidade[1];
              } else {
                // mais de 2: "A, B, C e D"
                $last = array_pop($modalidade);
                $modalidade_texto = implode(', ', $modalidade) . ' e ' . $last;
              }
            }

            // === DURAÇÃO ===
            $duracao = '';
            $duracao_pres = get_field('campos_modalidade_presencial_duracao', $curso_id);
            $duracao_ead  = get_field('campos_modalidade_ead_duracao', $curso_id);
            $duracao_semi = get_field('campos_modalidade_semipresencial_duracao', $curso_id);
            if ($duracao_pres) $duracao = $duracao_pres;
            elseif ($duracao_ead) $duracao = $duracao_ead;
            elseif ($duracao_semi) $duracao = $duracao_semi;
            if (empty($duracao)) $duracao = 'Duração não informada';

            // === LINKS ===
            $link_inscricao = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab?origem=UJ+%7C+Site+%7C+Botao+Inscreva-se+%7C+Cursos-Mais-Procurados';
            $link_saiba_mais = get_permalink($curso_id);

            // === TAGS ===
            $tag_novo   = (bool) get_sub_field('curso_novo');
            $tag_vendido = (bool) get_sub_field('curso_mais_vendido');
          ?>
            <div class="swiper-slide">
              <div class="course-card">
                <div class="tags">
                  <?php if ($tag_novo): ?><span class="tag tag_new-course">NOVO CURSO</span><?php endif; ?>
                  <?php if ($tag_vendido): ?><span class="tag tag_best-seller">MAIS VENDIDO</span><?php endif; ?>
                </div>
                <picture class="course-card-image">
                  <source media="(max-width: 767px)" srcset="<?php echo esc_url($img_url); ?>">
                  <img class="course-image" src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($titulo); ?>">
                </picture>
              </div>

              <div class="course-info">
                <?php if ($tipo): ?>
                  <span class="tag tag_course-type"><?php echo esc_html($tipo); ?></span>
                <?php endif; ?>

                <h3 class="course-name"><?php echo esc_html($titulo); ?></h3>

                <div class="calendar-duration">
                  <p><span class="dashicons dashicons-calendar-alt"></span><span class="duration"><?php echo esc_html($duracao); ?></span></p><span style="border-left: 1px dotted;" class="divisor"></span><span class="modality"><?php echo esc_html($modalidade_texto); ?></span>
                </div>

                <div class="buttons">
                  <a href="<?php echo esc_url($link_inscricao); ?>" class="btn-inscri" target="_blank" rel="noopener noreferrer">INSCREVA-SE</a>
                  <a href="<?php echo esc_url($link_saiba_mais); ?>" class="btn2 course-page">SAIBA MAIS ></a>
                </div>
              </div>
            </div>
          <?php endwhile; ?>

        </div>

        <!-- navegação/paginação -->
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>
<?php endif; ?>


<style>
  /* Estilos do chat */
  .section-cursos-mais-procurados .swiper-button-next svg,
  .section-cursos-mais-procurados .swiper-button-prev svg {
    display: none;
  }

  .section-cursos-mais-procurados {
    background-color: #70BEC9;
    padding: 60px 0;
    margin: 30px 0;
    ;
  }

  .section-cursos-mais-procurados .swiper.cursosSwiper {
    width: 90%;
    max-width: 1380px;
  }

  .section-cursos-mais-procurados h2 {
    color: #004B78;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 40px;
    text-align: center;
    font-size: 53px;
  }

  .section-cursos-mais-procurados .course-card {
    position: relative;
  }

  .section-cursos-mais-procurados .course-card .tags {
    position: absolute;
    top: 10px;
    left: 10px;
    display: flex;
    gap: 8px;
  }

  .section-cursos-mais-procurados span.tag.tag_course-type {
    color: #004B78;
    border: 1px solid #004B78;
    font-size: 11px;
    padding: 4px 8px;
    border-radius: 7px;
    font-weight: 600;
    text-transform: uppercase;
  }

  .section-cursos-mais-procurados .swiper-slide {
    margin-right: 0 !important;
    padding: 0;
  }

  .section-cursos-mais-procurados div.swiper-wrapper {
    gap: 30px;
  }

  .section-cursos-mais-procurados picture.course-card-image {
    display: block;
    width: 100%;
    height: 250px;
  }

  .section-cursos-mais-procurados .course-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .section-cursos-mais-procurados .tag_new-course,
  .section-cursos-mais-procurados .tag_best-seller {
    background-color: #004B78;
    font-size: 11px;
    padding: 4px 8px;
    border-radius: 7px;
    font-weight: 600;
    color: #fff;
  }

  .section-cursos-mais-procurados .course-info {
    padding: 16px 0;
    border-radius: 6px;
    text-align: left;
  }

  .section-cursos-mais-procurados .course-info h3 {
    font-size: 20px;
    color: #004B78;
    font-weight: 700;
    margin: 14px 0 8px;
    text-transform: uppercase;
    height: 55px;
  }

  .section-cursos-mais-procurados .calendar-duration {
    color: #004B78;
    display: flex;
    font-weight: 600;
    gap: 12px;
    font-size: 13px;
  }

  .section-cursos-mais-procurados .calendar-duration p {
    display: flex;
    flex-direction: row;
  }

  .section-cursos-mais-procurados span.duration {
    white-space: nowrap;
  }

  .section-cursos-mais-procurados span.dashicons.dashicons-calendar-alt {
    font-size: 14px;
    display: flex;
  }

  .section-cursos-mais-procurados .buttons {
    margin: 10px 10% 0 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-weight: 700;
}

  .section-cursos-mais-procurados .btn-inscri {
    background: #004B78;
    color: #fff;
    padding: 6px 16px;
    border-radius: 3px;
    text-transform: uppercase;
    font-size: 12px;
  }

  .section-cursos-mais-procurados a.btn-inscri::after {
    content: '>';
    margin-left: 15px;
}

.section-cursos-mais-procurados .btn2 {
    display: inline-block;
    color: #004B78;
    font-size: 11px;
    margin-top: 8px;
    text-decoration: underline;
  }

  .section-cursos-mais-procurados .swiper-pagination {
    text-align: center !important;
    position: relative;
    margin-top: 24px;
  }

  .section-cursos-mais-procurados .swiper-pagination-bullet {
    background: #004B78;
    opacity: 0.3;
    width: 10px;
    height: 10px;
    margin: 0 4px !important;
    transition: all .2s ease;
  }

  .section-cursos-mais-procurados .swiper-pagination-bullet-active {
    opacity: 1;
    transform: scale(1.2);
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof Swiper === 'undefined') return;

    new Swiper('.cursosSwiper', {
      slidesPerView: 4,
      spaceBetween: 24,
      loop: true,
      centeredSlides: false,
      watchSlidesProgress: true,

      // navegação
      navigation: {
        nextEl: '.section-cursos-mais-procurados .swiper-button-next',
        prevEl: '.section-cursos-mais-procurados .swiper-button-prev',
      },

      // paginação
      pagination: {
        el: '.section-cursos-mais-procurados .swiper-pagination',
        clickable: true,
      },

      // responsivo
      breakpoints: {
        0: {
          slidesPerView: 1,
          spaceBetween: 16
        },
        576: {
          slidesPerView: 2,
          spaceBetween: 20
        },
        992: {
          slidesPerView: 3,
          spaceBetween: 22
        },
        1200: {
          slidesPerView: 4,
          spaceBetween: 24
        },
      }
    });
  });
</script>