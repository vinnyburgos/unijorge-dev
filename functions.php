<?php

function themeStyle(): void {
  $theme_dir = get_template_directory();
  $theme_uri = get_template_directory_uri();

  // Adobe Fonts - Bebas Neue
  wp_enqueue_style(
      'unijorge-adobe-fonts',
      'https://use.typekit.net/ytu3psk.css',
      [],
      null,
      'all'
  );

  $assets = [
      'css' => [
          [
              'handle' => 'theme-css',
              'path'   => '/dist/css/main.css',
              'deps'   => ['unijorge-adobe-fonts'],
              'media'  => 'all',
          ],
          [
              'handle'  => 'style-lab-css',
              'path'    => '/dist/css/style-lab.css',
              'deps'    => ['theme-css'],
              'media'   => 'all',
          ],
      ],
      'js' => [
          [
              'handle' => 'theme-scripts',
              'path'   => '/dist/js/script.js',
              'deps'   => [],
              'footer' => true,
          ],
      ],
  ];

  foreach ( $assets['css'] as $asset ) {
      $full_path = $theme_dir . $asset['path'];
      wp_enqueue_style(
          $asset['handle'],
          $theme_uri . $asset['path'],
          $asset['deps'],
          file_exists( $full_path ) ? (string) filemtime( $full_path ) : null,
          $asset['media']
      );
  }

  foreach ( $assets['js'] as $asset ) {
      $full_path = $theme_dir . $asset['path'];
      wp_enqueue_script(
          $asset['handle'],
          $theme_uri . $asset['path'],
          $asset['deps'],
          file_exists( $full_path ) ? (string) filemtime( $full_path ) : null,
          $asset['footer']
      );
  }

  wp_localize_script( 'theme-scripts', 'WPAJAX', [
      'ajaxUrl' => admin_url( 'admin-ajax.php' ),
  ]);
  wp_localize_script( 'theme-scripts', 'WPURLS', [
      'siteUrl'      => home_url( '/', 'https' ),
      'templateSlug' => get_page_template_slug(),
      'urlTheme'     => $theme_uri,
  ]);

  // Scripts condicionais por template (mantidos iguais ao original)
  $template = get_page_template();

  if ( strpos( $template, 'page-simulator.php' ) !== false || strpos( $template, 'page-graduacao.php' ) !== false ) {
      $sim_base = '/simulador/tradicional';
      foreach ( [
          [ 'jqueryvalidate', "$sim_base/lib/jquery.validate.js" ],
          [ 'func',           "$sim_base/lib/functions.js" ],
          [ 'script1',        "$sim_base/js/script1.js" ],
          [ 'controlfront',   "$sim_base/controlFront/scriptFront.js" ],
          [ 'validadores',    "$sim_base/lib/validadores.js" ],
      ] as [ $handle, $path ] ) {
          $full = $theme_dir . $path;
          wp_enqueue_script( $handle, $theme_uri . $path, [], file_exists( $full ) ? (string) filemtime( $full ) : null, true );
      }
  }

  if ( strpos( $template, 'page-convenios.php' ) !== false ) {
      $sim_base = '/simulador/convenio';
      foreach ( [
          [ 'jqueryvalidate', "$sim_base/lib/jquery.validate.js" ],
          [ 'func',           "$sim_base/lib/functions.js" ],
          [ 'script1',        "$sim_base/js/script1.js" ],
          [ 'controlfront',   "$sim_base/controlFront/scriptFront.js" ],
          [ 'validadores',    "$sim_base/lib/validadores.js" ],
      ] as [ $handle, $path ] ) {
          $full = $theme_dir . $path;
          wp_enqueue_script( $handle, $theme_uri . $path, [], file_exists( $full ) ? (string) filemtime( $full ) : null, true );
      }
  }
}
add_action( 'wp_enqueue_scripts', 'themeStyle' );
add_action('wp_ajax_nopriv_filter', 'master_filter_ajax');
add_action('wp_ajax_filter', 'master_filter_ajax');
function master_filter_ajax()
{
  $postTypeRequest = $_POST['postType'];
  if ($postTypeRequest === 'campi-polos') {
    function filter_ajax_campi()
    {
      $orderCampi = $_POST['orderBy'];
      $cityName = $_POST['cityName'];
      $loadMore = $_POST['loadMore'];
      $numberPosts = $_POST['numberPosts'];
      $argsCampiPolo = array(
        'post_type' => 'campi-polos',
        'posts_per_page' => 5,
        'public'   => true,
      );
      if ($orderCampi) {
        $argsCampiPolo['orderby'] = 'title';
        $argsCampiPolo['order'] = 'ASC';
      }
      if ($cityName) {
        $argsCampiPolo['s'] = esc_attr($cityName);
      }
      $hasCampisToLoad = true;
      if ($loadMore) {
        $argsCampiPoloWithoutNumberPerPage = $argsCampiPolo;
        $argsCampiPoloWithoutNumberPerPage['posts_per_page'] = -1;
        $queryCampiPoloWithoutNumberPerPage = new WP_Query($argsCampiPoloWithoutNumberPerPage);
        $loadMorePostsCount = $queryCampiPoloWithoutNumberPerPage->post_count - $argsCampiPolo['posts_per_page'];
        $argsCampiPolo['posts_per_page'] = $numberPosts + 5;
        if ($queryCampiPoloWithoutNumberPerPage->post_count <= $argsCampiPolo['posts_per_page']) {
          $hasCampisToLoad = false;
        }
      }
      $queryCampiPolos = new WP_Query($argsCampiPolo);
      $argsCampiPoloWithoutNumberPerPage = $argsCampiPolo;
      $argsCampiPoloWithoutNumberPerPage['posts_per_page'] = -1;
      $queryCampiPolosWithoutNumberPerPage = new WP_Query($argsCampiPoloWithoutNumberPerPage);
      esc_html(get_template_part('template-part/pages/campi-polo/campi', 'campi-polo-result', array(
        'numberCampisPolosFound' => $queryCampiPolosWithoutNumberPerPage->post_count,
      )));
      while ($queryCampiPolos->have_posts()) : $queryCampiPolos->the_post();
        get_template_part('template-part/pages/campi-polo/campi', 'campi-polo-card', null);
      endwhile;
      wp_reset_postdata();
      if ($queryCampiPolosWithoutNumberPerPage->post_count > 5 && $hasCampisToLoad) :
        esc_html(get_template_part('template-part/pages/campi-polo/campi', 'campi-polo-load-more', array(
          'number-posts-render' => $argsCampiPolo['posts_per_page']
        )));
      endif;
    }
    filter_ajax_campi();
  } else if ($postTypeRequest === 'evento') {
    $formatEvent = $_POST['formatEvent'];
    $themeEvent = $_POST['themeEvent'];
    $campusEvent = $_POST['campusEvent'];
    $termSearch = $_POST['termEvent'];
    $loadMore = $_POST['loadMore'];
    $numberPosts = $_POST['numberPosts'];
    $currentDate = $_POST['currentDate'];
    $argsEvents = array(
      'post_type' => 'evento',
      'posts_per_page' => 6,
      'post_status' => array('publish'),
      'meta_key' => 'dia_do_evento',
      'orderby' => 'meta_value_num',
      'order' => 'DESC',
    );
    $arrCategories = array();
    if ((bool)$themeEvent) {
      array_push($arrCategories, $themeEvent);
      $argsEvents['category__and'] = $arrCategories;
    }
    if ((bool)$formatEvent) {
      array_push($arrCategories, $formatEvent);
      $argsEvents['category__and'] = $arrCategories;
    }
    if ((bool)$termSearch) {
      $argsEvents['s'] = $termSearch;
    }
    $customQuery = array(
      'relation' => 'AND'
    );
    if ((bool)$campusEvent) {
      array_push($customQuery, array(
        'key' => 'local',
        'value' => $campusEvent,
        'compare' => 'LIKE'
      ));
    }
    if ($currentDate) {
      $currentDate = $currentDate;
      $currentDateToTime = strtotime($currentDate);
      $currentDateToTimeFormatted = date('Y-m-d', $currentDateToTime);
      array_push($customQuery, array(
        'key' => 'dia_do_evento',
        'value' => $currentDateToTimeFormatted,
        'compare' => '>=',
        'type' => 'DATETIME'
      ));
    }
    $argsEvents['meta_query'] = $customQuery;
    $hasEventsToLoad = true;
    if ($loadMore) {
      $argsEventsWithoutNumberPerPage = $argsEvents;
      $argsEventsWithoutNumberPerPage['posts_per_page'] = -1;
      $queryEventsWithoutNumberPerPage = new WP_Query($argsEventsWithoutNumberPerPage);
      $loadMorePostsCount = $queryEventsWithoutNumberPerPage->post_count - $argsEvents['posts_per_page'];
      $argsEvents['posts_per_page'] = $numberPosts + 6;
      if ($queryEventsWithoutNumberPerPage->post_count <= $argsEvents['posts_per_page']) {
        $hasEventsToLoad = false;
      }
    }
    $queryEvents = new WP_Query($argsEvents);
    $argsEventsWithoutNumberPerPage = $argsEvents;
    $argsEventsWithoutNumberPerPage['posts_per_page'] = -1;
    $queryEventsWithoutNumberPerPage = new WP_Query($argsEventsWithoutNumberPerPage);
    esc_html(get_template_part('template-part/events/events', 'found', array(
      'numberEventsFound' => $queryEventsWithoutNumberPerPage->post_count,
    )));
    $eventsData = get_posts($argsEvents);
    get_template_part('template-part/events/events', 'grid', array('eventsData' => $eventsData));
    if ($queryEventsWithoutNumberPerPage->post_count > 5 && $hasEventsToLoad) :
      esc_html(get_template_part('template-part/events/events', 'load-more', array(
        'number-posts-render' => $argsEvents['posts_per_page']
      )));
    endif;
    exit();
  } else if ($postTypeRequest === 'lista-de-noticias') {
    $formatNotice = $_POST['formatNotice'];
    $themeNotice = $_POST['themeNotice'];
    $campusNotice = $_POST['campusNotice'];
    $termSearch = $_POST['termNotice'];
    $loadMore = $_POST['loadMore'];
    $numberPosts = $_POST['numberPosts'];
    $firstAjax = $_POST['firstAjax'];
    $argsNoticies = array(
      'post_type' => 'lista-de-noticias',
      'posts_per_page' => wp_is_mobile() ? 4 : 8,
    );
    $arrCategories = array();
    if ((bool)$themeNotice) {
      array_push($arrCategories, $themeNotice);
      $argsNoticies['category__and'] = $arrCategories;
    }
    if ((bool)$formatNotice) {
      array_push($arrCategories, $formatNotice);
      $argsNoticies['category__and'] = $arrCategories;
    }
    if ((bool)$termSearch) {
      $argsNoticies['s'] = $termSearch;
    }
    $customQuery = array(
      'relation' => 'OR'
    );
    if ((bool)$campusNotice) {
      array_push($customQuery, array(
        'key' => 'noticia_campus',
        'value' => $campusNotice,
        'compare' => 'LIKE'
      ));
    }
    $argsNoticies['meta_query'] = $customQuery;
    if ($firstAjax) {
      $argsNoticies['meta_key'] = 'noticia_possui_destaque';
      $argsNoticies['meta_value'] = 'destaque0';
    }
    $hasNoticiesToLoad = true;
    if ($loadMore) {
      $argsNoticiesWithoutNumberPerPage = $argsNoticies;
      $argsNoticiesWithoutNumberPerPage['posts_per_page'] = -1;
      $queryNoticiesWithoutNumberPerPage = new WP_Query($argsNoticiesWithoutNumberPerPage);
      $loadMorePostsCount = $queryNoticiesWithoutNumberPerPage->post_count - $argsNoticies['posts_per_page'];
      $argsNoticies['posts_per_page'] = $numberPosts + 4;
      if ($queryNoticiesWithoutNumberPerPage->post_count <= $argsNoticies['posts_per_page']) {
        $hasNoticiesToLoad = false;
      }
    }
    $queryNoticies = new WP_Query($argsNoticies);
    $argsNoticiesWithoutNumberPerPage = $argsNoticies;
    $argsNoticiesWithoutNumberPerPage['posts_per_page'] = -1;
    $queryNoticiesWithoutNumberPerPage = new WP_Query($argsNoticiesWithoutNumberPerPage);
    if (!$firstAjax) {
      esc_html(get_template_part('template-part/pages/noticies/noticies', 'found', array(
        'numberNoticiesFound' => $queryNoticiesWithoutNumberPerPage->post_count,
      )));
    }
    $noticiesData = get_posts($argsNoticies);
    get_template_part('template-part/pages/noticies/noticies', 'grid', array('noticiesData' => $noticiesData));
    if ($queryNoticiesWithoutNumberPerPage->post_count > 8 && $hasNoticiesToLoad) :
      esc_html(get_template_part('template-part/pages/noticies/noticies', 'load-more', array(
        'number-posts-render' => $argsNoticies['posts_per_page'],
        'firstAjax' => $firstAjax
      )));
    endif;
    exit();
  } else if ($postTypeRequest === 'postagens') {
    $theme = $_POST['theme'];
    $location = $_POST['location'];
    $format = $_POST['format'];
    $show = $_POST['show'];
    $orderBy = $_POST['orderBy'];
    $studyArea = $_POST['studyArea'];
    $perDate = $_POST['perDate'];
    $blogSearch = $_POST['blogSearch'];
    $loadMore = $_POST['loadMore'];
    $numberPosts = $_POST['numberPosts'];
    $firstAjax = $_POST['firstAjax'];
    $argsBlog = array(
      'post_type' => 'postagens',
      'posts_per_page' => wp_is_mobile() ? 4 : 8,
    );
    $arrCategories = array();
    if ((bool)$theme) {
      array_push($arrCategories, $theme);
      $argsBlog['category__and'] = $theme;
    }
    if ((bool)$format) {
      array_push($arrCategories, $format);
      $argsBlog['category__and'] = $arrCategories;
    }
    if ((bool)$studyArea) {
      array_push($arrCategories, $studyArea);
      $argsBlog['category__and'] = $studyArea;
    }
    if ((bool)$show) {
      array_push($arrCategories, $show);
      $argsBlog['category__and'] = $arrCategories;
    }
    if ((bool)$orderBy) {
      if ($orderBy === 'recents') {
      } else if ($orderBy === 'relevants') {
        $argsBlog['meta_key'] = 'wpb_post_views_count';
        $argsBlog['orderby'] = 'meta_value_num';
      }
    }
    if ((bool)$perDate) {
      if ($perDate === 'latest-24hours') {
        $argsBlog['date_query'] = array(
          array(
            'after' => '24 hours ago'
          ),
        );
      } else if ($perDate === 'latest-week') {
        $argsBlog['date_query'] = array(
          array(
            'after'     => strtotime('previous week Monday'),
            'before'    => strtotime('previous week Friday')
          ),
        );
      } else if ($perDate === 'latest-month') {
        $argsBlog['date_query'] = array(
          array(
            'after'   => '-1 month',
          ),
        );
      } else if ($perDate === 'latest-year') {
        $argsBlog['date_query'] = array(
          array(
            'before'   => '-1 year',
          ),
        );
      }
    }
    $customQuery = array(
      'relation' => 'OR'
    );
    if ((bool)$location) {
      array_push($customQuery, array(
        'key' => 'campus',
        'value' => $location,
        'compare' => 'LIKE'
      ));
    }
    if ((bool)$blogSearch) {
      $argsBlog['s'] = $blogSearch;
    }
    $argsBlog['meta_query'] = $customQuery;
    if ($firstAjax) {
    }
    $hasBlogToLoad = true;
    if ($loadMore) {
      $argsBlogWithoutNumberPerPage = $argsBlog;
      $argsBlogWithoutNumberPerPage['posts_per_page'] = -1;
      $queryBlogWithoutNumberPerPage = new WP_Query($argsBlogWithoutNumberPerPage);
      $loadMorePostsCount = $queryBlogWithoutNumberPerPage->post_count - $argsBlog['posts_per_page'];
      $numberPostsToRender = wp_is_mobile() ? 4 : 8;
      $argsBlog['posts_per_page'] = $numberPosts + $numberPostsToRender;
      if ($queryBlogWithoutNumberPerPage->post_count <= $argsBlog['posts_per_page']) {
        $hasBlogToLoad = false;
      }
    }
    $queryBlog = new WP_Query($argsBlog);
    $argsBlogWithoutNumberPerPage = $argsBlog;
    $argsBlogWithoutNumberPerPage['posts_per_page'] = -1;
    $queryBlogWithoutNumberPerPage = new WP_Query($argsBlogWithoutNumberPerPage);
    if (!$firstAjax) {
      esc_html(get_template_part('template-part/pages/blog/blog', 'found', array(
        'numberPosts' => $queryBlogWithoutNumberPerPage->post_count,
        'term' => $blogSearch
      )));
      esc_html(get_template_part('template-part/pages/blog/blog', 'no-result', array(
        'numberPosts' => $queryBlogWithoutNumberPerPage->post_count,
        'term' => $blogSearch
      )));
    }
    $blogData = get_posts($argsBlog);
    get_template_part('template-part/pages/blog/blog', 'grid', array('blogData' => $blogData));
    $showPostsInMobileOrDesktop = wp_is_mobile() ? 4 : 8;
    if ($queryBlogWithoutNumberPerPage->post_count > 5 && $hasBlogToLoad) :
      esc_html(get_template_part('template-part/pages/blog/blog', 'load-more', array(
        'number-posts-render' => $argsBlog['posts_per_page'],
        'firstAjax' => $firstAjax
      )));
    endif;
    exit();
  } else {
    function filter_ajax()
    {
      $categoryTypeProgram = $_POST['categoryTypeProgram'];
      $categoryCampiPolo = $_POST['categoryCampiPolo'];
      $categoryModality = $_POST['categoryModality'];
      $categoryStudyArea = $_POST['categoryStudyArea'];
      $courseName = $_POST['courseName'];
      $loadMore = $_POST['loadMore'];
      $numberPosts = $_POST['numberPosts'];
      $orderPosts = $_POST['order'];
      $argsCourses = array(
        'post_type' => 'cursos',
        'posts_per_page' => wp_is_mobile() ? 5 : 12,
        'orderby' => 'title',
        'order'   => 'ASC'
      );
      if ($orderPosts) {
        $argsCourses = array(
          'post_type' => 'cursos',
          'posts_per_page' => 5,
          'orderby' => 'title',
          'order'   => 'ASC'
        );
      }
      $arrCategories = array();
      $customQuery = array(
        'relation' => 'AND'
      );
      array_push($customQuery, array(
        'key' => 'campos_do_curso_curso_ativo',
        'value' => '1',
        'compare' => '=='
      ));
      $argsCourses['meta_query'] = $customQuery;
      if ((bool)$categoryStudyArea) {
        array_push($arrCategories, $categoryStudyArea);
        $argsCourses['category__and'] = $arrCategories;
      }
      if ((bool)$categoryTypeProgram) {
        array_push($arrCategories, $categoryTypeProgram);
        $argsCourses['category__and'] = $arrCategories;
      }
      if ((bool)$categoryCampiPolo) {
        $campiArray = array('relation' => 'OR');
        array_push($campiArray, array(
          'key' => 'campos_modalidade_ead_campipolo',
          'value' => '"' . (int)$categoryCampiPolo . '"',
          'compare' => 'LIKE'
        ));
        array_push($campiArray, array(
          'key' => 'campos_modalidade_presencial_campipolo',
          'value' => '"' . (int)$categoryCampiPolo . '"',
          'compare' => 'LIKE'
        ));
        array_push($campiArray, array(
          'key' => 'campos_modalidade_semipresencial_campipolo',
          'value' => '"' . (int)$categoryCampiPolo . '"',
          'compare' => 'LIKE'
        ));
        array_push($customQuery, $campiArray);
        $argsCourses['meta_query'] = $customQuery;
      }
      if ((bool)$categoryModality) {
        array_push($arrCategories, $categoryModality);
        $argsCourses['category__and'] = $arrCategories;
      }
      if ((bool)$courseName) {
        // $argsCourses['post_title_like'] = $courseName;
        // array_push($customQuery, array(
        //   'key' => 'descricao',
        //   'value' => $courseName,
        //   'compare' => 'LIKE'
        // ));
        // $argsCourses['meta_query'] = $customQuery;
      }
      if ((bool)$courseName) {
        // $argsCourses['post_title_like'] = $courseName;
        // array_push($customQuery, array(
        //   'key' => 'descricao',
        //   'value' => $courseName,
        //   'compare' => 'LIKE'
        // ));
        $argsCourses['s'] = esc_attr($courseName);
      }
      $hasCoursesToLoad = true;
      if ($loadMore) {
        $argsCoursesWithoutNumberPerPage = $argsCourses;
        $argsCoursesWithoutNumberPerPage['posts_per_page'] = -1;
        $queryCoursesWithoutNumberPerPage = new WP_Query($argsCoursesWithoutNumberPerPage);
        $loadMorePostsCount = $queryCoursesWithoutNumberPerPage->post_count - $argsCourses['posts_per_page'];
        $loadMoreNumber = wp_is_mobile() ? 5 : 12;
        $argsCourses['posts_per_page'] = $numberPosts + $loadMoreNumber;
        if ($queryCoursesWithoutNumberPerPage->post_count <= $argsCourses['posts_per_page']) {
          $hasCoursesToLoad = false;
        }
      }
      $queryCourses = new WP_Query($argsCourses);
      $argsCoursesWithoutNumberPerPage = $argsCourses;
      $argsCoursesWithoutNumberPerPage['posts_per_page'] = -1;
      $queryCoursesWithoutNumberPerPage = new WP_Query($argsCoursesWithoutNumberPerPage);
      esc_html(get_template_part('course-filter', null, array(
        'categoryTypeProgram' => $categoryTypeProgram,
        'numberCourses' => $queryCoursesWithoutNumberPerPage->post_count,
        'categoryCampiPolo' => $categoryCampiPolo,
        'categoryModality' => $categoryModality,
        'categoryStudyArea' => $categoryStudyArea
      )));
      while ($queryCourses->have_posts()) : $queryCourses->the_post();
        get_template_part('course-card', null, array(
          'numberCourses' => $queryCoursesWithoutNumberPerPage->post_count,
          'categoryModality' => $categoryModality
        ));
      endwhile;
      wp_reset_postdata();
      // if($queryCoursesWithoutNumberPerPage->post_count === 0) :
      //   get_template_part('no-courses-found');
      // endif;
      if ($queryCoursesWithoutNumberPerPage->post_count >= 5 && $hasCoursesToLoad) :
        esc_html(get_template_part('template-part/pages/list-course/list-course', 'load-more', array(
          'number-posts-render' => $argsCourses['posts_per_page']
        )));
      endif;
    }
    filter_ajax();
  }
  // $queryCourses = new WP_Query($argsCourses);
  // $argsCoursesWithoutNumberPerPage = $argsCourses;
  // $argsCoursesWithoutNumberPerPage['posts_per_page'] = -1;
  // $queryCoursesWithoutNumberPerPage = new WP_Query($argsCoursesWithoutNumberPerPage);
  // esc_html(get_template_part('course-filter', null , array(
  //   'categoryTypeProgram' => $categoryTypeProgram,
  //   'numberCourses' => $queryCoursesWithoutNumberPerPage->post_count,
  //   'categoryCampiPolo' => $categoryCampiPolo,
  //   'categoryModality' => $categoryModality,
  //   'categoryStudyArea' => $categoryStudyArea
  // )));
  // while ( $queryCourses->have_posts() ) : $queryCourses->the_post();
  // get_template_part('course-card', null, array(
  //   'numberCourses' => $queryCoursesWithoutNumberPerPage->post_count,
  //   'categoryModality' => $categoryModality
  // ));
  // endwhile; wp_reset_postdata();
  // // if($queryCoursesWithoutNumberPerPage->post_count === 0) :
  // //   get_template_part('no-courses-found');
  // // endif;
  // if($queryCoursesWithoutNumberPerPage->post_count > 5 && $hasCoursesToLoad) :
  //   esc_html(get_template_part('template-part/pages/list-course/list-course', 'load-more', array(
  //     'number-posts-render' => $argsCourses['posts_per_page']
  //   )));
  // endif;
}



/**
 * Converte entidades HTML (ex: &#8217;) em texto legível.
 * get_the_title() aplica wptexturize, que gera essas entidades.
 */
function uj_plain_text($text): string
{
  return html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Retorna os campi/polos relacionados a uma modalidade de curso.
 * Usado para filtrar dinamicamente o select "Campi/Unidades".
 */
add_action('wp_ajax_nopriv_get_campi_by_modality', 'uj_get_campi_by_modality');
add_action('wp_ajax_get_campi_by_modality', 'uj_get_campi_by_modality');

function uj_get_campi_by_modality()
{
  $modalityId = isset($_POST['modality']) ? (int) $_POST['modality'] : 0;

  // null = sem filtro de modalidade (devolve todos)
  $campiIds = $modalityId ? uj_get_campi_ids_by_modality($modalityId) : null;

  $argsCampi = array(
    'post_type'      => 'campi-polos',
    'posts_per_page' => -1,
    'post_status'    => array('publish'),
    'orderby'        => 'title',
    'order'          => 'ASC',
  );

  if (is_array($campiIds)) {
    if (empty($campiIds)) {
      wp_send_json(array());
    }
    $argsCampi['post__in'] = $campiIds;
  }

  $queryCampi = new WP_Query($argsCampi);
  $campi = array();

  while ($queryCampi->have_posts()) : $queryCampi->the_post();
    $campi[] = array(
      'id'    => get_the_ID(),
      'title' => uj_plain_text(get_the_title()),
    );
  endwhile;

  wp_reset_postdata();

  wp_send_json($campi);
}

/**
 * Resolve quais campi/polos estão ligados a uma modalidade.
 *
 * @param int $modalityId ID do termo da categoria de modalidade.
 * @return array Lista de IDs de campi-polos.
 */
function uj_get_campi_ids_by_modality(int $modalityId): array
{
  $term = get_term($modalityId, 'category');

  if (!$term || is_wp_error($term)) {
    return array();
  }

  $haystack = strtolower(remove_accents($term->slug . ' ' . $term->name));

  if (str_contains($haystack, 'semipresencial')) {
    $metaKey = 'campos_modalidade_semipresencial_campipolo';
  } elseif (str_contains($haystack, 'presencial')) {
    $metaKey = 'campos_modalidade_presencial_campipolo';
  } elseif (str_contains($haystack, 'ead') || str_contains($haystack, 'distancia')) {
    $metaKey = 'campos_modalidade_ead_campipolo';
  } else {
    return array();
  }

  $cursosIds = get_posts(array(
    'post_type'      => 'cursos',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'fields'         => 'ids',
    'category__and'  => array($modalityId),
    'meta_query'     => array(
      'relation' => 'AND',
      array(
        'key'     => 'campos_do_curso_curso_ativo',
        'value'   => '1',
        'compare' => '==',
      ),
    ),
  ));

  $campiIds = array();

  foreach ($cursosIds as $cursoId) {
    $value = get_post_meta($cursoId, $metaKey, true);

    if (!$value) {
      continue;
    }

    $value = maybe_unserialize($value);

    if (!is_array($value)) {
      $value = array($value);
    }

    foreach ($value as $item) {
      if (is_array($item)) {
        $id = (int) ($item['ID'] ?? $item['id'] ?? 0);
      } elseif (is_object($item)) {
        $id = (int) ($item->ID ?? 0);
      } else {
        $id = (int) $item;
      }

      if ($id) {
        $campiIds[$id] = $id;
      }
    }
  }

  return array_values($campiIds);
}

add_filter('posts_where', 'title_like_posts_where', 10, 2);
function title_like_posts_where($where, $wp_query)
{
  global $wpdb;
  if ($post_title_like = $wp_query->get('post_title_like')) {
    $where .= ' AND ' . $wpdb->posts . '.post_title LIKE ' % ' . esc_sql($wpdb->esc_like($post_title_like)) . ' % '';
  }
  return $where;
}
function wpb_set_post_views($postID)
{
  $count_key = 'wpb_post_views_count';
  $count = get_post_meta($postID, $count_key, true);
  if ($count == '') {
    $count = 0;
    delete_post_meta($postID, $count_key);
    add_post_meta($postID, $count_key, '0');
  } else {
    $count++;
    update_post_meta($postID, $count_key, $count);
  }
}
//To keep the count accurate, lets get rid of prefetching
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);

function wpb_track_post_views($post_id)
{
  if (!is_single()) return;
  if (empty($post_id)) {
    global $post;
    $post_id = $post->ID;
  }
  wpb_set_post_views($post_id);
}
add_action('wp_head', 'wpb_track_post_views');

function wpb_get_post_views($postID)
{
  $count_key = 'wpb_post_views_count';
  $count = get_post_meta($postID, $count_key, true);
  if ($count == '') {
    delete_post_meta($postID, $count_key);
    add_post_meta($postID, $count_key, '0');
    return "0 View";
  }
  return $count . ' Views';
}
function mime_types($mimes)
{
  $mimes['doc'] = 'application/msword';
  $mimes['docx'] = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
  return $mimes;
}
add_filter('upload_mimes', 'mime_types');

function send_covenants_company_request()
{

  $headers = array('From: contato.unijorge@unijorge.edu.br', 'Content-Type: text/html; charset=UTF-8');
  $body = "<br /><br />
      Nome: " . $_POST["nome"] . "<br />
      CNPJ: " . $_POST["cnpj"] . "<br />
      Responsável: " . $_POST["responsavel"] . "<br />
      Número de funcionários:  " . $_POST["numero_funcionarios"] . "<br />
      Telefone:  " . $_POST["telefone"] . "<br />
      Celular:  " . $_POST["celular"] . "<br />
      Email:  " . $_POST["email"] . "<br />
      CEP:  " . $_POST["cep"] . "<br />
      Endereço:  " . $_POST["endereco"] . "<br />
      Complemento:  " . $_POST["complemento"] . "<br />
      Número:  " . $_POST["numero"] . "<br />
      Bairro:  " . $_POST["bairro"] . "<br />
      Estado:  " . $_POST["estado"] . "<br />
      Cidade:  " . $_POST["cidade"] . "<br /><br />
  ";

  $sent = wp_mail("comercial@unijorge.edu.br", "Nova solicitação de convênio", $body, $headers);

  header('Content-type: application/json');

  if ($sent) {
    echo json_encode('ok');
  } else {
    echo json_encode('nok');
  }

  die();
}

add_action('wp_ajax_send_covenants_company', 'send_covenants_company_request');
add_action('wp_ajax_nopriv_send_covenants_company', 'send_covenants_company_request');

function get_visible_categories_course_search()
{
  global $wpdb;
  $rows = $wpdb->get_results("SELECT DISTINCT pri.parent as pri_parent, pri.term_id as pri_term_id, pri.name as pri_name, sec.parent as sec_parent, sec.term_id as sec_term_id, sec.name as sec_name
      FROM (
        SELECT cat_term_taxonomy.parent, cat_terms.term_id, cat_terms.name, cat_posts.ID
        FROM wp_term_taxonomy AS cat_term_taxonomy
        INNER JOIN wp_terms AS cat_terms ON cat_term_taxonomy.term_id = cat_terms.term_id
        INNER JOIN wp_term_relationships AS cat_term_relationships ON cat_term_taxonomy.term_taxonomy_id = cat_term_relationships.term_taxonomy_id
        INNER JOIN wp_posts AS cat_posts ON cat_term_relationships.object_id = cat_posts.ID
        WHERE cat_posts.post_type = 'cursos' AND cat_term_taxonomy.parent IN (9) AND cat_term_taxonomy.taxonomy = 'category' AND cat_posts.post_status = 'publish'
      ) AS pri
      INNER JOIN (
        SELECT cat_term_taxonomy.parent, cat_terms.term_id, cat_terms.name, cat_posts.ID
        FROM wp_term_taxonomy AS cat_term_taxonomy
        INNER JOIN wp_terms AS cat_terms ON cat_term_taxonomy.term_id = cat_terms.term_id
        INNER JOIN wp_term_relationships AS cat_term_relationships ON cat_term_taxonomy.term_taxonomy_id = cat_term_relationships.term_taxonomy_id
        INNER JOIN wp_posts AS cat_posts ON cat_term_relationships.object_id = cat_posts.ID
        WHERE cat_posts.post_type = 'cursos' AND cat_term_taxonomy.parent IN (15) AND cat_term_taxonomy.taxonomy = 'category' AND cat_posts.post_status = 'publish'
      ) AS sec ON pri.ID = sec.ID");
  $ids = array();
  foreach ($rows as $row) {
    if ($_POST["parent"] == $row->pri_term_id) {
      array_push($ids, $row->sec_term_id);
    }
  }
  echo json_encode($ids);

  die();
}

add_action('wp_ajax_get_visible_categories', 'get_visible_categories_course_search');
add_action('wp_ajax_nopriv_get_visible_categories', 'get_visible_categories_course_search');

function get_all_active_wayform()
{
  $args = array('pagename' => 'ingresso');
  $query = new WP_Query($args);
  $postId = 0;

  if ($query->have_posts()) {
    while ($query->have_posts()) {
      $query->the_post();
      $postId = get_the_ID();
    }
  }

  wp_reset_postdata();
  $active["aba_enem"] = get_field("aba_enem", $postId)["ativo"];
  $active["aba_vestibular_online"] = get_field("aba_vestibular_online", $postId)["ativo"];
  $active["aba_transferencia_externa"] = get_field("aba_transferencia_externa", $postId)["ativo"];
  $active["aba_diplomados"] = get_field("aba_diplomados", $postId)["ativo"];
  $active["aba_vestibular_anterior"] = get_field("aba_vestibular_anterior", $postId)["ativo"];
  $active["aba_reingresso"] = get_field("aba_reingresso", $postId)["ativo"];
  $active["aba_vestibular_tradicional"] = get_field("aba_vestibular_tradicional", $postId)["ativo"];
  $active["aba_segunda_licenciatura"] = get_field("aba_segunda_licenciatura", $postId)["ativo"];

  return $active;
}


function send_be_our_partner_request()
{

  $headers = array('From: contato.unijorge@unijorge.edu.br', 'Content-Type: text/html; charset=UTF-8');
  $body = "<br /><br />
      Nome: " . $_POST["name"] . "<br />
      Email: " . $_POST["email"] . "<br />
      Responsável: " . $_POST["responsavel"] . "<br />
      Telefone:  " . $_POST["tel"] . "<br />
      Celular:  " . $_POST["mobile"] . "<br />
      CEP:  " . $_POST["postcode"] . "<br />
      Cidade:  " . $_POST["city"] . "<br />
      Experiência na área educacional:  " . $_POST["has_experience"] . "<br /><br />
  ";

  $sent = wp_mail("parceriaead@unijorge.edu.br", "Nova solicitação de parceiro EAD", $body, $headers);

  header('Content-type: application/json');

  if ($sent) {
    echo json_encode('ok');
  } else {
    echo json_encode('nok');
  }

  die();
}

add_action('wp_ajax_send_be_our_partner', 'send_be_our_partner_request');
add_action('wp_ajax_nopriv_send_be_our_partner', 'send_be_our_partner_request');

function redirect_uj_tool_menu()
{
  echo '<script>window.location.href = "/wp-content/themes/unijorge/tools/index.php"; </script>';
}

add_action('admin_menu', 'uj_tool_menu');

function uj_tool_menu()
{
  add_menu_page('redirecting', 'Painel Controle UJ', 'read', 'mock', 'redirect_uj_tool_menu');
}

function set_test_variable()
{
  global $isTestEnvironment;
  $isTestEnvironment = (strpos($_SERVER['HTTP_HOST'], "www.unijorge.edu.br") === 0 || strpos($_SERVER['HTTP_HOST'], "unijorge.edu.br") === 0) ? false : true;
}
add_action('after_setup_theme', 'set_test_variable');

function send_ombudsman_request()
{

  $headers = array('From: contato.unijorge@unijorge.edu.br', 'Content-Type: text/html; charset=UTF-8');
  $body = "<br /><br />
      Nome: " . $_POST["nome"] . "<br />
      Email:  " . $_POST["email"] . "<br />
      Telefone:  " . $_POST["telefone"] . "<br />
      Assunto: " . $_POST["assunto"] . "<br />
      Mensagem:  " . strip_tags($_POST["mensagem"]) . "<br /><br />
  ";

  $sent = wp_mail("ouvidoria@unijorge.edu.br", "Nova mensagem ouvidoria", $body, $headers);

  header('Content-type: application/json');

  if ($sent) {
    echo json_encode('ok');
  } else {
    echo json_encode('nok');
  }

  die();
}

add_action('wp_ajax_send_ombudsman', 'send_ombudsman_request');
add_action('wp_ajax_nopriv_send_ombudsman', 'send_ombudsman_request');

function add_lead()
{

  global $wpdb;
  $wpdb->insert(
    $wpdb->prefix . 'uj_lead',
    array(
      'name' => strip_tags($_POST['name']),
      'socialname' => strip_tags($_POST['socialname']),
      'email' => strip_tags($_POST['email']),
      'phone' => strip_tags($_POST['phone']),
      'cpf' => strip_tags($_POST['cpf']),
      'wayform' => strip_tags($_POST['wayform']),
      'modality' => strip_tags($_POST['modality']),
      'campus' => strip_tags($_POST['campus']),
      'course' => strip_tags($_POST['course']),
      'turn' => strip_tags($_POST['turn']),
      'created_at' => date('Y-m-d H:i:s')
    ),
    array('%s', '%s')
  );

  echo $wpdb->rows_affected;
}

add_action('rest_api_init', function () {
  register_rest_route('api', 'addlead', array(
    'methods' => 'POST',
    'callback' => 'add_lead',
  ));
});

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

// Impede o Elementor de carregar fontes do Google, como a Roboto
add_filter('elementor/frontend/print_google_fonts', '__return_false');

function unijorge_get_even3_events_cached(int $limit = 3, int $ttl = 30 * MINUTE_IN_SECONDS): array
{
  $cache_key = 'uj_even3_events_v1_' . $limit;
  $cached = get_transient($cache_key);
  if ($cached !== false) return $cached;

  $events = [];

  // 1) lista
  $list = wp_remote_get('https://www.even3.com.br/api/v1/CustomClient/Events', [
    'timeout' => 4,
    'headers' => [
      'Authorization-App'   => 'WP3C0759O5SMLGZ6OFX9ICO55IRMB',
      'Authorization-Token' => 'zR5WV2YTOkI=',
    ],
  ]);

  if (is_wp_error($list)) {
    set_transient($cache_key, [], 5 * MINUTE_IN_SECONDS);
    return [];
  }

  $list_body = json_decode(wp_remote_retrieve_body($list), true);
  if (empty($list_body['data']) || !is_array($list_body['data'])) {
    set_transient($cache_key, [], 5 * MINUTE_IN_SECONDS);
    return [];
  }

  $tokens = array_slice(array_column($list_body['data'], 'token'), 0, $limit);

  // 2) detalhes (ainda serão 3 chamadas, mas 1x a cada 30min, não por request)
  foreach ($tokens as $token) {
    $detail = wp_remote_get('https://www.even3.com.br/api/v1/event', [
      'timeout' => 4,
      'headers' => [
        'Authorization-Token' => $token,
      ],
    ]);

    if (!is_wp_error($detail)) {
      $detail_body = json_decode(wp_remote_retrieve_body($detail), true);
      if (!empty($detail_body)) $events[] = $detail_body;
    }
  }

  set_transient($cache_key, $events, $ttl);
  return $events;
}

function unijorge_get_active_courses_count_by_category(int $ttl = 6 * HOUR_IN_SECONDS): array
{
  $cache_key = 'uj_active_courses_cat_count_v1';
  $cached = get_transient($cache_key);
  if ($cached !== false) return $cached;

  global $wpdb;

  // Ajuste: meta_key/meta_value do seu ACF (campos_do_curso_curso_ativo = '1')
  $sql = "
    SELECT tr.term_taxonomy_id as term_taxonomy_id, COUNT(DISTINCT p.ID) as total
    FROM {$wpdb->posts} p
    INNER JOIN {$wpdb->postmeta} pm
      ON pm.post_id = p.ID
     AND pm.meta_key = 'campos_do_curso_curso_ativo'
     AND pm.meta_value = '1'
    INNER JOIN {$wpdb->term_relationships} tr
      ON tr.object_id = p.ID
    WHERE p.post_type = 'cursos'
      AND p.post_status = 'publish'
    GROUP BY tr.term_taxonomy_id
  ";

  $rows = $wpdb->get_results($sql, ARRAY_A);
  $map = [];

  foreach ($rows as $r) {
    $map[(int)$r['term_taxonomy_id']] = (int)$r['total'];
  }

  set_transient($cache_key, $map, $ttl);
  return $map;
}

add_action('wp_ajax_nopriv_uj_modais', 'uj_ajax_modais');
add_action('wp_ajax_uj_modais', 'uj_ajax_modais');

function uj_ajax_modais()
{
  get_template_part('modais');
  wp_die();
}

function uj_get_course_card_data(int $curso_id, int $ttl = 12 * HOUR_IN_SECONDS): array
{
  $key = 'uj_course_card_v1_' . $curso_id;
  $cached = get_transient($key);
  if ($cached !== false) return $cached;

  // ACF (puxa uma vez)
  $campos = get_field('campos_do_curso', $curso_id);
  $img = '';
  if (!empty($campos['thumbnail_do_curso']['url'])) $img = $campos['thumbnail_do_curso']['url'];
  elseif (!empty($campos['banner_desktop']['url'])) $img = $campos['banner_desktop']['url'];
  elseif (!empty($campos['banner_mobile']['url'])) $img = $campos['banner_mobile']['url'];

  if (!$img) $img = get_template_directory_uri() . '/assets/img/placeholder.png';

  // termos
  $terms = get_the_terms($curso_id, 'category');
  $tipo = '';
  $modalidades = [];

  if ($terms && !is_wp_error($terms)) {
    foreach ($terms as $t) {
      $slug = strtolower((string) $t->slug);
      $name = strtolower(remove_accents((string) $t->name));

      if (str_contains($slug, 'graduacao') || str_contains($name, 'graduacao')) {
        $tipo = $t->name;
      }

      if (str_contains($slug, 'semipresencial') || str_contains($name, 'semipresencial')) $modalidades['Semipresencial'] = true;
      elseif (str_contains($slug, 'presencial') || str_contains($name, 'presencial')) $modalidades['Presencial'] = true;
      elseif (str_contains($slug, 'ead') || str_contains($name, 'distancia') || str_contains($name, 'a distancia')) $modalidades['EAD'] = true;
    }
  }

  $data = [
    'id' => $curso_id,
    'title' => get_the_title($curso_id),
    'permalink' => get_permalink($curso_id),
    'image' => $img,
    'tipo' => $tipo,
    'modalidades' => array_keys($modalidades),
  ];

  set_transient($key, $data, $ttl);
  return $data;
}

/**
 * Microsoft Clarity - carregamento otimizado
 * Projeto: ioekkhs1x5
 *
 * Estratégia:
 * - Não carrega no admin
 * - Não carrega para usuários logados
 * - Injeta o script no footer
 * - Aguarda o carregamento da página
 * - Usa requestIdleCallback quando disponível
 */
add_action('wp_footer', function () {
  if (is_admin()) {
    return;
  }

  // Opcional: evita medir administradores/equipe logada e reduz ruído nos dados
  if (is_user_logged_in()) {
    return;
  }
?>
  <script>
    (function() {
      var clarityProjectId = 'ioekkhs1x5';

      function loadClarity() {
        if (window.__ujClarityLoaded) return;
        window.__ujClarityLoaded = true;

        (function(c, l, a, r, i, t, y) {
          c[a] = c[a] || function() {
            (c[a].q = c[a].q || []).push(arguments)
          };
          t = l.createElement(r);
          t.async = 1;
          t.src = "https://www.clarity.ms/tag/" + i;
          y = l.getElementsByTagName(r)[0];
          y.parentNode.insertBefore(t, y);
        })(window, document, "clarity", "script", clarityProjectId);
      }

      function scheduleClarity() {
        if ('requestIdleCallback' in window) {
          requestIdleCallback(loadClarity, {
            timeout: 5000
          });
        } else {
          setTimeout(loadClarity, 3500);
        }
      }

      if (document.readyState === 'complete') {
        scheduleClarity();
      } else {
        window.addEventListener('load', scheduleClarity, {
          once: true
        });
      }
    })();
  </script>
<?php
}, 99);

function unijorge_enqueue_institutional_template_assets(): void
{
  if (!is_page_template('template-institucional.php')) {
    return;
  }

  $theme_dir = get_template_directory();
  $theme_uri = get_template_directory_uri();

  $css_path = '/dist/css/templates/institucional.css';
  $js_path  = '/dist/js/templates/institucional-carousel.js';

  wp_enqueue_style(
    'unijorge-institucional',
    $theme_uri . $css_path,
    [],
    file_exists($theme_dir . $css_path)
      ? (string) filemtime($theme_dir . $css_path)
      : null
  );

  wp_enqueue_script(
    'unijorge-institucional-carousel',
    $theme_uri . $js_path,
    [],
    file_exists($theme_dir . $js_path)
      ? (string) filemtime($theme_dir . $js_path)
      : null,
    true
  );
}
add_action('wp_enqueue_scripts', 'unijorge_enqueue_institutional_template_assets');




// RETIRAR DEPOIS

add_filter( 'register_post_type_args', function( $args, $post_type ) {
    $ignorar = [
        'revision', 'nav_menu_item', 'custom_css', 'customize_changeset',
        'oembed_cache', 'user_request', 'wp_block', 'wp_template',
        'wp_template_part', 'wp_global_styles', 'wp_navigation'
    ];
    if ( ! in_array( $post_type, $ignorar, true ) ) {
        $args['can_export'] = true;
    }
    return $args;
}, 999, 2 );


add_action( 'admin_footer-export.php', function() {
    $users_dropdown = wp_dropdown_users( [
        'name'            => 'cpt_author',
        'id'              => 'cpt-author-select',
        'show_option_all' => 'Todos os autores',
        'echo'            => false,
    ] );
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const nativos = ['all', 'posts', 'pages', 'attachment'];
        const radios = document.querySelectorAll('input[name="content"]');
        if (!radios.length) return;

        const container = document.createElement('ul');
        container.id = 'cpt-export-filters';
        container.className = 'export-filters';
        container.style.display = 'none';
        container.innerHTML = '<li><label><span class="label-responsive">Autores:</span> <?php echo addslashes( str_replace( ["\r", "\n"], '', $users_dropdown ) ); ?></label></li>';

        function atualizarFiltroAutor() {
            const selecionado = document.querySelector('input[name="content"]:checked');
            if (selecionado && !nativos.includes(selecionado.value)) {
                selecionado.closest('p').after(container);
                container.style.display = 'block';
            } else {
                container.style.display = 'none';
            }
        }

        radios.forEach(function(radio) {
            radio.addEventListener('change', atualizarFiltroAutor);
        });

        atualizarFiltroAutor();
    });
    </script>
    <?php
} );

add_action( 'export_wp', function( $args ) {
    $nativos = [ 'all', 'posts', 'pages', 'attachment' ];
    if ( ! empty( $_GET['cpt_author'] ) && isset( $_GET['content'] ) && ! in_array( $_GET['content'], $nativos, true ) ) {
        remove_all_actions( 'export_wp' );
        $args['author'] = absint( $_GET['cpt_author'] );
        export_wp( $args );
        exit;
    }
} );
// RETIRAR DEPOIS


// clear wprocket vin
// 1. Libera o CORS corretamente na REST API do WordPress
add_action('rest_api_init', function () {
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
    add_filter('rest_pre_serve_request', function ($value) {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        return $value;
    });
}, 15);

// 2. Cria a rota
add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/limpar-cache', [
        'methods'             => ['POST', 'GET'],
        'permission_callback' => '__return_true',
        'callback'            => function () {
            if (function_exists('rocket_clean_domain')) {
                rocket_clean_domain();
                return 'Cache limpo!';
            }
            return 'WP Rocket não encontrado.';
        }
    ]);
});
// clear wprocket vin







/* ============================================================================
   INICIO BLOCO ANTI-TERMO  "lyceum" (SERVIDOR) — rollback: apagar este bloco inteiro
   ========================================================================== */

const UJ_TERMO_ALVO            = 'ly' . 'ce' . 'um';
const UJ_TERMO_MASCARAR        = true;   // false = não mexe no que sobrar
const UJ_TERMO_MASCARA         = '***';
const UJ_TERMO_SCRIPT_INLINE   = false;  // true = remove <script> inline
const UJ_TERMO_PROTEGER_ASSETS = true;   // true = não toca em <style>/<script>

add_action('template_redirect', 'uj_anti_termo_iniciar_buffer', 1);  // página não cacheada
add_filter('rocket_buffer', 'uj_anti_termo_filtrar_html', 99);       // cache do WP Rocket

function uj_anti_termo_iniciar_buffer(): void
{
  if (is_admin() || wp_doing_ajax() || wp_doing_cron() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST) || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || (function_exists('is_customize_preview') && is_customize_preview()) || PHP_SAPI === 'cli') return;

  ob_start('uj_anti_termo_filtrar_html');
}

/**
 * Callback do output buffer: devolve o HTML sem o termo alvo.
 */
function uj_anti_termo_filtrar_html(string $html): string
{
  $debug = isset($_GET['uj_debug_termo']);

  // GUARDA: caminho rápido para 99% das páginas
  if ($html === '' || stripos($html, UJ_TERMO_ALVO) === false) {
    if ($debug) {
      $html .= "
<!--uj_anti_termo: RODOU, mas o termo nao existe neste HTML -->";
    }

    return $html;
  }

  $termo = preg_quote(UJ_TERMO_ALVO, '/');

  // <script src> do termo: remover é seguro (arquivo externo)
  $html = uj_anti_termo_preg('/<script\b[^>]*\bsrc\s*=\s*["\'][^"\']*' . $termo . '[^"\']*["\'][^>]*>.*?<\/script>/is', $html);

  // protege <style>/<script>: mexer neles é o que quebrava o CSS
  $blocos = [];
  if (UJ_TERMO_PROTEGER_ASSETS) {
    $protegido = preg_replace_callback('/<(style|script)\b[^>]*>.*?<\/\1>/is', function ($m) use (&$blocos) {
      $chave = '%%UJ_PROTEGIDO_' . count($blocos) . '%%';
      $blocos[$chave] = $m[0];
      return $chave;
    }, $html);

    if (is_string($protegido)) $html = $protegido;
  }

  // comentários: o match nunca atravessa um "-->" (senão engole o HTML no meio)
  $html = uj_anti_termo_preg('/<!--(?:(?!-->).)*?' . $termo . '(?:(?!-->).)*?-->/is', $html);

  // tags sem filho ('link' fora: remover <link rel=stylesheet> mataria o CSS)
  foreach (['meta', 'base', 'param', 'img', 'source', 'embed', 'track', 'input', 'area', 'wbr', 'col', 'br'] as $tag) {
    $html = uj_anti_termo_preg('/<' . $tag . '\b[^>]*' . $termo . '[^>]*>/is', $html);
  }

  $html = uj_anti_termo_preg('/<iframe\b[^>]*' . $termo . '[^>]*>.*?<\/iframe>/is', $html);
  $html = uj_anti_termo_preg('/<iframe\b[^>]*' . $termo . '[^>]*>/is', $html);

  // a/button/option não aninham neles mesmos -> match preguiçoso é seguro
  foreach (['a', 'button', 'option'] as $tag) {
    $html = uj_anti_termo_preg('/<' . $tag . '\b[^>]*' . $termo . '[^>]*>.*?<\/' . $tag . '>/is', $html);
    $html = uj_anti_termo_preg('/<' . $tag . '\b[^>]*>[^<>]*' . $termo . '[^<>]*<\/' . $tag . '>/is', $html);
  }

  if (UJ_TERMO_SCRIPT_INLINE) {
    $html = uj_anti_termo_preg('/<script\b[^>]*>.*?' . $termo . '.*?<\/script>/is', $html);
  }

  // máscara: roda só fora de <style>/<script>
  if (UJ_TERMO_MASCARAR) {
    $html = uj_anti_termo_preg('/' . $termo . '/i', $html, UJ_TERMO_MASCARA);
  }

  // devolve os blocos exatamente como vieram
  foreach ($blocos as $chave => $bloco) {
    $html = str_replace($chave, $bloco, $html);
  }

  // DIAGNÓSTICO: acesse qualquer URL com ?uj_debug_termo=1 e veja o Ctrl+U.
  //  - sem esse comentário na página  -> o filtro NÃO está rodando
  //  - "restantes=0"                  -> limpeza efetiva
  //  - "restantes>0"                  -> sobrou dentro de <style>/<script>
  if ($debug) {
    $restantes = substr_count(strtolower($html), strtolower(UJ_TERMO_ALVO));
    $html .= "
<!--uj_anti_termo: RODOU | restantes={$restantes} | blocos_protegidos=" . count($blocos) . " -->";
  }

  return $html;
}

/**
 * Wrapper de preg_replace: se a regex falhar (retorna null),
 * devolve o HTML original em vez de vazio.
 */
function uj_anti_termo_preg(string $pattern, string $html, string $substituir = ''): string
{
  $resultado = preg_replace($pattern, $substituir, $html);

  return is_string($resultado) ? $resultado : $html;
}

/* ============================================================================
   FINAL BLOCO ANTI-TERMO  "lyceum" (SERVIDOR) — rollback: apagar este bloco 
   inteiro
   ========================================================================== */