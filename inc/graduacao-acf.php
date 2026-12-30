<?php
/**
 * Página Graduação — campos no plugin ACF
 *
 * Grava no banco o mesmo grupo de campos do wwwdev.
 * Depois da primeira importação, o grupo aparece em
 * ACF > Grupos de campos e pode ser editado no painel.
 *
 * Os textos, imagens e listas são editados em Páginas > Graduação.
 * Novas cargas da página não sobrescrevem edições feitas pelo usuário.
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if ( ! function_exists( 'uj_grad_page_id' ) ) {
  function uj_grad_page_id() {
    $pages = get_posts(
      array(
        'post_type'      => 'page',
        'post_status'    => array( 'publish', 'draft', 'private', 'pending' ),
        'posts_per_page' => 1,
        'meta_key'       => '_wp_page_template',
        'meta_value'     => 'page-graduacao.php',
        'fields'         => 'ids',
      )
    );

    if ( ! empty( $pages[0] ) ) {
      return (int) $pages[0];
    }

    $tilde = get_posts(
      array(
        'post_type'      => 'page',
        'post_status'    => array( 'publish', 'draft', 'private', 'pending' ),
        'posts_per_page' => 1,
        'meta_key'       => '_wp_page_template',
        'meta_value'     => 'page-graduacao~.php',
        'fields'         => 'ids',
      )
    );

    if ( ! empty( $tilde[0] ) ) {
      return (int) $tilde[0];
    }

    $by_slug = get_page_by_path( 'graduacao' );
    return $by_slug ? (int) $by_slug->ID : 0;
  }
}

if ( ! function_exists( 'uj_grad_json_paths' ) ) {
  function uj_grad_json_paths() {
    return array(
      get_stylesheet_directory() . '/acf-json/group_63da63cc8848b.json',
      get_template_directory() . '/acf-json/group_63da63cc8848b.json',
    );
  }
}

if ( ! function_exists( 'uj_grad_content_paths' ) ) {
  function uj_grad_content_paths() {
    return array(
      get_stylesheet_directory() . '/acf-json/graduacao-wwwdev-content.json',
      get_template_directory() . '/acf-json/graduacao-wwwdev-content.json',
    );
  }
}

if ( ! function_exists( 'uj_grad_load_json_file' ) ) {
  function uj_grad_load_json_file( $paths ) {
    foreach ( $paths as $path ) {
      if ( ! is_readable( $path ) ) {
        continue;
      }
      $decoded = json_decode( (string) file_get_contents( $path ), true );
      if ( is_array( $decoded ) ) {
        return $decoded;
      }
    }
    return null;
  }
}

if ( ! function_exists( 'uj_grad_load_group_array' ) ) {
  function uj_grad_load_group_array() {
    $decoded = uj_grad_load_json_file( uj_grad_json_paths() );
    if ( is_array( $decoded ) && isset( $decoded['key'] ) ) {
      return $decoded;
    }
    if ( is_array( $decoded ) && isset( $decoded[0]['key'] ) ) {
      return $decoded[0];
    }
    return null;
  }
}

if ( ! function_exists( 'uj_grad_load_seed_content' ) ) {
  function uj_grad_load_seed_content() {
    $decoded = uj_grad_load_json_file( uj_grad_content_paths() );
    return is_array( $decoded ) ? $decoded : array();
  }
}

if ( ! function_exists( 'uj_grad_group_id_in_db' ) ) {
  function uj_grad_group_id_in_db() {
    $posts = get_posts(
      array(
        'post_type'      => 'acf-field-group',
        'name'           => 'group_63da63cc8848b',
        'posts_per_page' => 1,
        'post_status'    => array( 'publish', 'acf-disabled', 'draft', 'pending', 'private' ),
        'fields'         => 'ids',
      )
    );

    if ( ! empty( $posts[0] ) ) {
      return (int) $posts[0];
    }

    if ( function_exists( 'acf_get_field_group' ) ) {
      $group = acf_get_field_group( 'group_63da63cc8848b' );
      if ( is_array( $group ) && ! empty( $group['ID'] ) ) {
        return (int) $group['ID'];
      }
    }

    return 0;
  }
}

if ( ! function_exists( 'uj_grad_group_has_wwwdev_fields' ) ) {
  function uj_grad_group_has_wwwdev_fields() {
    $needed = array(
      'field_6ae0b5a7cc79a' => 'titulo_da_pagina',
      'field_6ae38c335fb15' => 'modelos_interna',
      'field_6ae0df6a5d764' => 'menu_button_presencial',
    );

    foreach ( $needed as $key => $name ) {
      if ( function_exists( 'acf_get_field' ) ) {
        $field = acf_get_field( $key );
        if ( is_array( $field ) && ( $field['name'] ?? '' ) === $name ) {
          continue;
        }
      }

      $found = get_posts(
        array(
          'post_type'      => 'acf-field',
          'name'           => $key,
          'posts_per_page' => 1,
          'post_status'    => 'any',
          'fields'         => 'ids',
        )
      );

      if ( empty( $found[0] ) ) {
        return false;
      }
    }

    return true;
  }
}

if ( ! function_exists( 'uj_grad_prepare_group_for_import' ) ) {
  function uj_grad_prepare_group_for_import( $group ) {
    $page_id = uj_grad_page_id();
    $location = array(
      array(
        array(
          'param'    => 'page_template',
          'operator' => '==',
          'value'    => 'page-graduacao.php',
        ),
      ),
      array(
        array(
          'param'    => 'page_template',
          'operator' => '==',
          'value'    => 'page-graduacao~.php',
        ),
      ),
    );

    if ( $page_id ) {
      $location[] = array(
        array(
          'param'    => 'page',
          'operator' => '==',
          'value'    => (string) $page_id,
        ),
      );
    }

    $group['location'] = $location;
    $group['active']   = true;
    return $group;
  }
}

if ( ! function_exists( 'uj_grad_import_group' ) ) {
  /**
   * Importa o grupo do wwwdev uma única vez.
   * Se o grupo antigo já existir, atualiza a estrutura só nessa primeira vez.
   * Depois disso, edições no plugin ACF permanecem.
   */
  function uj_grad_import_group() {
    if ( ! function_exists( 'acf_import_field_group' ) ) {
      return 0;
    }

    $existing = uj_grad_group_id_in_db();
    if ( get_option( 'uj_grad_acf_imported_v1' ) && $existing ) {
      return $existing;
    }

    if ( $existing && uj_grad_group_has_wwwdev_fields() ) {
      update_option( 'uj_grad_acf_imported_v1', 1, false );
      return $existing;
    }

    $group = uj_grad_load_group_array();
    if ( ! is_array( $group ) ) {
      return $existing;
    }

    $group = uj_grad_prepare_group_for_import( $group );
    if ( $existing ) {
      $group['ID'] = $existing;
    }

    acf_import_field_group( $group );
    $group_id = uj_grad_group_id_in_db();
    if ( $group_id && uj_grad_group_has_wwwdev_fields() ) {
      update_option( 'uj_grad_acf_imported_v1', 1, false );
    }

    return $group_id;
  }
}

if ( ! function_exists( 'uj_grad_text' ) ) {
  function uj_grad_text( $value ) {
    if ( is_array( $value ) ) {
      return '';
    }
    return is_string( $value ) ? $value : ( is_numeric( $value ) ? (string) $value : '' );
  }
}

if ( ! function_exists( 'uj_grad_is_empty' ) ) {
  function uj_grad_is_empty( $value ) {
    if ( $value === null || $value === false || $value === '' ) {
      return true;
    }
    if ( is_array( $value ) ) {
      if ( isset( $value['url'] ) || isset( $value['ID'] ) || isset( $value['id'] ) ) {
        $url = uj_grad_text( $value['url'] ?? '' );
        $id  = (int) ( $value['ID'] ?? $value['id'] ?? 0 );
        return $url === '' && $id <= 0;
      }
      foreach ( $value as $item ) {
        if ( ! uj_grad_is_empty( $item ) ) {
          return false;
        }
      }
      return true;
    }
    return false;
  }
}

if ( ! function_exists( 'uj_grad_find_attachment_by_filename' ) ) {
  function uj_grad_find_attachment_by_filename( $filename ) {
    $filename = wp_basename( (string) $filename );
    if ( $filename === '' ) {
      return 0;
    }

    $found = get_posts(
      array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_query'     => array(
          array(
            'key'     => '_wp_attached_file',
            'value'   => $filename,
            'compare' => 'LIKE',
          ),
        ),
      )
    );

    return ! empty( $found[0] ) ? (int) $found[0] : 0;
  }
}

if ( ! function_exists( 'uj_grad_attachment_from_url' ) ) {
  function uj_grad_attachment_from_url( $url, $page_id, $filename = '' ) {
    $url = uj_grad_text( $url );
    if ( $url === '' ) {
      return 0;
    }

    $existing_by_source = get_posts(
      array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
        'meta_key'       => '_uj_grad_source_url',
        'meta_value'     => $url,
        'fields'         => 'ids',
      )
    );
    if ( ! empty( $existing_by_source[0] ) ) {
      return (int) $existing_by_source[0];
    }

    $filename = $filename !== '' ? $filename : wp_basename( (string) wp_parse_url( $url, PHP_URL_PATH ) );
    $existing_by_name = uj_grad_find_attachment_by_filename( $filename );
    if ( $existing_by_name ) {
      return $existing_by_name;
    }

    if ( ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
      return 0;
    }

    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $attachment_id = media_sideload_image( $url, $page_id, $filename, 'id' );
    if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
      return 0;
    }

    update_post_meta( (int) $attachment_id, '_uj_grad_source_url', $url );
    return (int) $attachment_id;
  }
}

if ( ! function_exists( 'uj_grad_image_url_for_site' ) ) {
  function uj_grad_image_url_for_site( $url, $page_id ) {
    $url = uj_grad_text( $url );
    if ( $url === '' ) {
      return '';
    }

    $attachment_id = uj_grad_attachment_from_url( $url, $page_id );
    if ( $attachment_id ) {
      $local = wp_get_attachment_image_url( $attachment_id, 'full' );
      if ( $local ) {
        return $local;
      }
    }

    $fallbacks = array(
      'm9JFJF2.png' => 'https://i.imgur.com/m9JFJF2.png',
      'OEz3yQJ.png' => 'https://i.imgur.com/OEz3yQJ.png',
      '4r4CCoq.png' => 'https://i.imgur.com/4r4CCoq.png',
    );
    $filename = wp_basename( (string) wp_parse_url( $url, PHP_URL_PATH ) );
    if ( isset( $fallbacks[ $filename ] ) ) {
      return $fallbacks[ $filename ];
    }

    return $url;
  }
}

if ( ! function_exists( 'uj_grad_image_id_for_site' ) ) {
  function uj_grad_image_id_for_site( $image, $page_id ) {
    if ( is_numeric( $image ) && (int) $image > 0 ) {
      $id = (int) $image;
      if ( wp_get_attachment_image_url( $id, 'full' ) ) {
        return $id;
      }
    }

    $url      = '';
    $filename = '';
    if ( is_array( $image ) ) {
      $url      = uj_grad_text( $image['url'] ?? '' );
      $filename = uj_grad_text( $image['filename'] ?? '' );
      $id       = (int) ( $image['id'] ?? $image['ID'] ?? 0 );
      if ( $id && wp_get_attachment_image_url( $id, 'full' ) ) {
        return $id;
      }
    } elseif ( is_string( $image ) ) {
      $url = $image;
    }

    return uj_grad_attachment_from_url( $url, $page_id, $filename );
  }
}

if ( ! function_exists( 'uj_grad_seed_text_field' ) ) {
  function uj_grad_seed_text_field( $page_id, $name, $key, $seed_value ) {
    $current = function_exists( 'get_field' ) ? get_field( $name, $page_id ) : get_post_meta( $page_id, $name, true );
    if ( ! uj_grad_is_empty( $current ) ) {
      return false;
    }
    if ( uj_grad_is_empty( $seed_value ) ) {
      return false;
    }
    if ( function_exists( 'update_field' ) ) {
      update_field( $key, $seed_value, $page_id );
    } else {
      update_post_meta( $page_id, $name, $seed_value );
      update_post_meta( $page_id, '_' . $name, $key );
    }
    return true;
  }
}

if ( ! function_exists( 'uj_grad_seed_content' ) ) {
  function uj_grad_seed_content() {
    if ( ! function_exists( 'get_field' ) || ! function_exists( 'update_field' ) ) {
      return array(
        'ok'      => false,
        'message' => 'O plugin ACF não está ativo.',
      );
    }

    $page_id = uj_grad_page_id();
    if ( ! $page_id ) {
      return array(
        'ok'      => false,
        'message' => 'A página Graduação não foi encontrada.',
      );
    }

    $seed = uj_grad_load_seed_content();
    if ( empty( $seed ) ) {
      return array(
        'ok'      => false,
        'message' => 'O conteúdo de referência do wwwdev não foi encontrado.',
      );
    }

    $filled = array();

    if ( uj_grad_seed_text_field( $page_id, 'titulo_da_pagina', 'field_6ae0b5a7cc79a', $seed['titulo_da_pagina'] ?? '' ) ) {
      $filled[] = 'titulo_da_pagina';
    }
    if ( uj_grad_seed_text_field( $page_id, 'introduction_text', 'field_63dbc373970d1', $seed['introduction_text'] ?? '' ) ) {
      $filled[] = 'introduction_text';
    }
    if ( uj_grad_seed_text_field( $page_id, 'menu_button_presencial', 'field_6ae0df6a5d764', $seed['menu_button_presencial'] ?? '' ) ) {
      $filled[] = 'menu_button_presencial';
    }
    if ( uj_grad_seed_text_field( $page_id, 'menu_button_semi_presencial', 'field_6ae0dfcb5d765', $seed['menu_button_semi_presencial'] ?? '' ) ) {
      $filled[] = 'menu_button_semi_presencial';
    }
    if ( uj_grad_seed_text_field( $page_id, 'menu_button_distancia', 'field_6ae0e0045d766', $seed['menu_button_distancia'] ?? '' ) ) {
      $filled[] = 'menu_button_distancia';
    }

    $current_modelos = get_field( 'modelos_interna', $page_id );
    if ( uj_grad_is_empty( $current_modelos ) && ! empty( $seed['modelos_interna'] ) && is_array( $seed['modelos_interna'] ) ) {
      $modelos = $seed['modelos_interna'];
      foreach ( array( 'imagem_modelo_presencial', 'imagem_modelo_semipresencial', 'imagem_modelo_distancia' ) as $image_key ) {
        $modelos[ $image_key ] = uj_grad_image_url_for_site( $modelos[ $image_key ] ?? '', $page_id );
      }
      update_field( 'field_6ae38c335fb15', $modelos, $page_id );
      $filled[] = 'modelos_interna';
    }

    $groups = array(
      'graduacao_presencial'     => 'field_63da994f29fa5',
      'graduacao_semipresencial' => 'field_63da9ba9d148e',
      'graduacao_a_distancia'    => 'field_63da9c93ee204',
    );

    foreach ( $groups as $name => $key ) {
      $current = get_field( $name, $page_id );
      if ( ! uj_grad_is_empty( $current ) ) {
        continue;
      }
      $group_seed = is_array( $seed[ $name ] ?? null ) ? $seed[ $name ] : array();
      if ( empty( $group_seed ) ) {
        continue;
      }
      $image_id = uj_grad_image_id_for_site( $group_seed['imagem'] ?? '', $page_id );
      $benefits = array();
      foreach ( (array) ( $group_seed['benefits'] ?? array() ) as $item ) {
        $text = is_array( $item ) ? uj_grad_text( $item['texto'] ?? '' ) : uj_grad_text( $item );
        if ( $text !== '' ) {
          $benefits[] = array( 'texto' => $text );
        }
      }
      update_field(
        $key,
        array(
          'texto'         => $group_seed['texto'] ?? '',
          'segundo_texto' => $group_seed['segundo_texto'] ?? '',
          'imagem'        => $image_id ? $image_id : ( $group_seed['imagem']['url'] ?? '' ),
          'benefits'      => $benefits,
        ),
        $page_id
      );
      $filled[] = $name;
    }

    $popup = is_array( $seed['popup'] ?? null ) ? $seed['popup'] : array();
    $popup_keys = array(
      'texto_1_popup'     => 'field_64b96a2e10025',
      'texto_2_popup'     => 'field_64b96a5010026',
      'texto_3_popup'     => 'field_64b96a5e10027',
      'texto_menor_popup' => 'field_64b96a6b10028',
    );
    foreach ( $popup_keys as $name => $key ) {
      if ( uj_grad_seed_text_field( $page_id, $name, $key, $popup[ $name ] ?? '' ) ) {
        $filled[] = $name;
      }
    }

    update_option( 'uj_grad_acf_seeded_v1', 1, false );

    return array(
      'ok'      => true,
      'page_id' => $page_id,
      'filled'  => $filled,
      'message' => empty( $filled )
        ? 'A página Graduação já tinha conteúdo nos campos. Nada foi sobrescrito.'
        : 'Campos vazios da página Graduação foram preenchidos com o conteúdo do wwwdev.',
    );
  }
}

add_action( 'acf/init', 'uj_grad_import_group', 20 );

add_filter( 'acf/location/rule_match/page_template', function ( $match, $rule, $screen ) {
  $value = $rule['value'] ?? '';
  if ( ! in_array( $value, array( 'page-graduacao.php', 'page-graduacao~.php' ), true ) ) {
    return $match;
  }

  $post_id = isset( $screen['post_id'] ) ? (int) $screen['post_id'] : 0;
  if ( $post_id && get_post_field( 'post_name', $post_id ) === 'graduacao' ) {
    return true;
  }

  return $match;
}, 10, 3 );

add_filter( 'acf/settings/load_json', function ( $paths ) {
  $paths[] = get_stylesheet_directory() . '/acf-json';
  $paths[] = get_template_directory() . '/acf-json';
  return array_unique( $paths );
} );

add_action( 'admin_notices', function () {
  if ( ! current_user_can( 'manage_options' ) || ! function_exists( 'acf_get_field_group' ) ) {
    return;
  }

  $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
  if ( ! $screen || ! in_array( $screen->id, array( 'page', 'edit-page', 'acf-field-group', 'edit-acf-field-group' ), true ) ) {
    return;
  }

  $group_id = uj_grad_group_id_in_db();
  if ( ! $group_id ) {
    return;
  }

  $page_id    = uj_grad_page_id();
  $edit_group = admin_url( 'post.php?post=' . $group_id . '&action=edit' );
  echo '<div class="notice notice-info"><p>';
  echo 'Os campos da página Graduação estão no grupo <strong>Campos Página Graduação</strong>. ';
  echo 'Você pode editar rótulos, campos e a estrutura em <a href="' . esc_url( $edit_group ) . '">ACF &gt; Grupos de campos</a>. ';
  if ( $page_id ) {
    echo 'Os textos, imagens e listas são editados em <a href="' . esc_url( get_edit_post_link( $page_id ) ) . '">Páginas &gt; Graduação</a>.';
  } else {
    echo 'Os textos, imagens e listas são editados na própria página Graduação.';
  }
  echo '</p></div>';
} );
