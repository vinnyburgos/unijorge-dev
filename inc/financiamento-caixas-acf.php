<?php
/**
 * Página Financiamento — abas repetíveis (payment-offers__box)
 *
 * Importa o grupo ACF, migra o conteúdo atual (aba_fies / aba_pravaler)
 * para um único repetidor de abas e permite criar novas abas no painel.
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if ( ! function_exists( 'uj_fin_page_id' ) ) {
  function uj_fin_page_id() {
    $pages = get_posts(
      array(
        'post_type'      => 'page',
        'post_status'    => array( 'publish', 'draft', 'private', 'pending' ),
        'posts_per_page' => 1,
        'meta_key'       => '_wp_page_template',
        'meta_value'     => 'page-financiamento.php',
        'fields'         => 'ids',
      )
    );

    if ( ! empty( $pages[0] ) ) {
      return (int) $pages[0];
    }

    $by_slug = get_page_by_path( 'financiamento' );
    return $by_slug ? (int) $by_slug->ID : 0;
  }
}

if ( ! function_exists( 'uj_fin_json_paths' ) ) {
  function uj_fin_json_paths() {
    return array(
      get_stylesheet_directory() . '/acf-json/group_financiamento_caixas.json',
      get_template_directory() . '/acf-json/group_financiamento_caixas.json',
    );
  }
}

if ( ! function_exists( 'uj_fin_load_group_array' ) ) {
  function uj_fin_load_group_array() {
    foreach ( uj_fin_json_paths() as $path ) {
      if ( ! is_readable( $path ) ) {
        continue;
      }
      $decoded = json_decode( (string) file_get_contents( $path ), true );
      if ( is_array( $decoded ) && isset( $decoded['key'] ) ) {
        return $decoded;
      }
      if ( is_array( $decoded ) && isset( $decoded[0]['key'] ) ) {
        return $decoded[0];
      }
    }
    return null;
  }
}

if ( ! function_exists( 'uj_fin_group_id_in_db' ) ) {
  function uj_fin_group_id_in_db() {
    $posts = get_posts(
      array(
        'post_type'      => 'acf-field-group',
        'name'           => 'group_financiamento_caixas',
        'posts_per_page' => 1,
        'post_status'    => array( 'publish', 'acf-disabled', 'draft', 'pending', 'private' ),
        'fields'         => 'ids',
      )
    );

    if ( ! empty( $posts[0] ) ) {
      return (int) $posts[0];
    }

    if ( function_exists( 'acf_get_field_group' ) ) {
      $group = acf_get_field_group( 'group_financiamento_caixas' );
      if ( is_array( $group ) && ! empty( $group['ID'] ) ) {
        return (int) $group['ID'];
      }
    }

    return 0;
  }
}

if ( ! function_exists( 'uj_fin_group_has_tabs_field' ) ) {
  function uj_fin_group_has_tabs_field() {
    if ( function_exists( 'acf_get_field' ) ) {
      $field = acf_get_field( 'field_fin_abas' );
      if ( is_array( $field ) && ( $field['name'] ?? '' ) === 'abas_financiamento' ) {
        return true;
      }
    }

    $group_id = uj_fin_group_id_in_db();
    if ( ! $group_id ) {
      return false;
    }

    $fields = get_posts(
      array(
        'post_type'      => 'acf-field',
        'post_parent'    => $group_id,
        'posts_per_page' => -1,
        'post_status'    => 'any',
      )
    );

    foreach ( $fields as $field_post ) {
      if ( $field_post->post_excerpt === 'abas_financiamento' || $field_post->post_name === 'field_fin_abas' ) {
        return true;
      }
    }

    return false;
  }
}

if ( ! function_exists( 'uj_fin_import_group' ) ) {
  /**
   * Grava o grupo no banco do plugin ACF se ele ainda não existir.
   * Se o grupo antigo de caixas já estiver no banco, atualiza a estrutura
   * uma única vez para o repetidor de abas. Depois disso o grupo pode ser
   * editado pelo usuário e novas cargas da página não sobrescrevem essas edições.
   */
  function uj_fin_import_group() {
    if ( ! function_exists( 'acf_import_field_group' ) ) {
      return 0;
    }

    $existing = uj_fin_group_id_in_db();
    $group    = uj_fin_load_group_array();
    if ( ! is_array( $group ) ) {
      return $existing;
    }

    if ( $existing && uj_fin_group_has_tabs_field() ) {
      return $existing;
    }

    if ( $existing ) {
      $group['ID'] = $existing;
    }

    acf_import_field_group( $group );
    return uj_fin_group_id_in_db();
  }
}

if ( ! function_exists( 'uj_fin_text' ) ) {
  function uj_fin_text( $value ) {
    if ( is_array( $value ) ) {
      return '';
    }
    return is_string( $value ) ? $value : ( is_numeric( $value ) ? (string) $value : '' );
  }
}

if ( ! function_exists( 'uj_fin_image' ) ) {
  function uj_fin_image( $value ) {
    if ( is_array( $value ) && ! empty( $value['url'] ) ) {
      return array(
        'url' => $value['url'],
        'alt' => uj_fin_text( $value['alt'] ?? '' ),
        'id'  => isset( $value['ID'] ) ? (int) $value['ID'] : ( isset( $value['id'] ) ? (int) $value['id'] : 0 ),
      );
    }

    if ( is_string( $value ) && filter_var( $value, FILTER_VALIDATE_URL ) ) {
      return array(
        'url' => $value,
        'alt' => '',
        'id'  => 0,
      );
    }

    if ( is_numeric( $value ) && (int) $value > 0 ) {
      $id  = (int) $value;
      $url = wp_get_attachment_image_url( $id, 'full' );
      if ( $url ) {
        return array(
          'url' => $url,
          'alt' => uj_fin_text( get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
          'id'  => $id,
        );
      }
    }

    return array(
      'url' => '',
      'alt' => '',
      'id'  => 0,
    );
  }
}

if ( ! function_exists( 'uj_fin_image_id' ) ) {
  function uj_fin_image_id( $value ) {
    $image = uj_fin_image( $value );
    return ! empty( $image['id'] ) ? (int) $image['id'] : '';
  }
}

if ( ! function_exists( 'uj_fin_slug' ) ) {
  function uj_fin_slug( $value, $fallback = 'aba' ) {
    $slug = sanitize_title( uj_fin_text( $value ) );
    return $slug !== '' ? $slug : $fallback;
  }
}

if ( ! function_exists( 'uj_fin_legacy_tab_fies' ) ) {
  function uj_fin_legacy_tab_fies( $page_id ) {
    $group = get_field( 'aba_fies', $page_id );
    if ( ! is_array( $group ) ) {
      return null;
    }

    $docs     = is_array( $group['texto_documentos'] ?? null ) ? $group['texto_documentos'] : array();
    $button   = is_array( $group['botao'] ?? null ) ? $group['botao'] : array();
    $center   = is_array( $group['central_fies_texto'] ?? null ) ? $group['central_fies_texto'] : array();
    $center_b = is_array( $center['botao'] ?? null ) ? $center['botao'] : array();
    $infos    = array();

    if ( ! empty( $group['informacoes_fies'] ) && is_array( $group['informacoes_fies'] ) ) {
      foreach ( $group['informacoes_fies'] as $item ) {
        if ( ! is_array( $item ) ) {
          continue;
        }
        $infos[] = array(
          'titulo'   => uj_fin_text( $item['titulo'] ?? '' ),
          'conteudo' => uj_fin_text( $item['conteudo'] ?? '' ),
        );
      }
    }

    return array(
      'titulo_aba'           => 'FIES',
      'identificador'        => 'fies',
      'modelo'               => 'completo',
      'primeiro_texto'       => uj_fin_text( $group['primeiro_texto'] ?? '' ),
      'documentos_titulo'    => uj_fin_text( $docs['titulo'] ?? '' ),
      'documentos_texto'     => uj_fin_text( $docs['texto'] ?? '' ),
      'imagem_tabela'        => uj_fin_image_id( $group['imagem_tabela_fies'] ?? '' ),
      'informacoes'          => $infos,
      'botao_texto'          => uj_fin_text( $button['texto'] ?? '' ),
      'botao_link'           => uj_fin_text( $button['link'] ?? '' ),
      'botao_nova_aba'       => 1,
      'central_titulo'       => uj_fin_text( $center['titulo'] ?? '' ),
      'central_conteudo'     => uj_fin_text( $center['conteudo'] ?? '' ),
      'central_botao_texto'  => uj_fin_text( $center_b['texto'] ?? '' ),
      'central_botao_link'   => uj_fin_text( $center_b['link'] ?? '' ),
      'texto_simples'        => '',
      'livre_conteudo'       => '',
    );
  }
}

if ( ! function_exists( 'uj_fin_legacy_tab_pravaler' ) ) {
  function uj_fin_legacy_tab_pravaler( $page_id ) {
    $group = get_field( 'aba_pravaler', $page_id );
    if ( ! is_array( $group ) ) {
      return null;
    }

    $text   = uj_fin_text( $group['texto'] ?? '' );
    $button = is_array( $group['botao'] ?? null ) ? $group['botao'] : array();
    $btn_t  = uj_fin_text( $button['texto'] ?? '' );
    $btn_l  = uj_fin_text( $button['link'] ?? '' );

    if ( $text === '' && $btn_t === '' && $btn_l === '' ) {
      return null;
    }

    $plain = strtolower( wp_strip_all_tags( $text ) );
    $is_pede = ( strpos( $plain, 'pé-de-meia' ) !== false || strpos( $plain, 'pe-de-meia' ) !== false || strpos( $plain, 'pé de meia' ) !== false );
    $title = $is_pede ? 'PÉ DE MEIA' : 'PRAVALER';

    $looks_like_html_block = (bool) preg_match( '/<h[1-3]|<ul|<ol/i', $text );

    return array(
      'titulo_aba'           => $title,
      'identificador'        => $is_pede ? 'pe-de-meia' : 'pravaler',
      'modelo'               => $looks_like_html_block ? 'livre' : 'simples',
      'primeiro_texto'       => '',
      'documentos_titulo'    => '',
      'documentos_texto'     => '',
      'imagem_tabela'        => '',
      'informacoes'          => array(),
      'botao_texto'          => $btn_t,
      'botao_link'           => $btn_l,
      'botao_nova_aba'       => 1,
      'central_titulo'       => '',
      'central_conteudo'     => '',
      'central_botao_texto'  => '',
      'central_botao_link'   => '',
      'texto_simples'        => $looks_like_html_block ? '' : $text,
      'livre_conteudo'       => $looks_like_html_block ? $text : '',
    );
  }
}

if ( ! function_exists( 'uj_fin_blank_tab' ) ) {
  function uj_fin_blank_tab() {
    return array(
      'titulo_aba'          => '',
      'identificador'       => '',
      'modelo'              => 'completo',
      'primeiro_texto'      => '',
      'documentos_titulo'   => '',
      'documentos_texto'    => '',
      'imagem_tabela'       => '',
      'informacoes'         => array(),
      'botao_texto'         => '',
      'botao_link'          => '',
      'botao_nova_aba'      => 1,
      'central_titulo'      => '',
      'central_conteudo'    => '',
      'central_botao_texto' => '',
      'central_botao_link'  => '',
      'texto_simples'       => '',
      'livre_conteudo'      => '',
      'texto_intro'         => '',
      'titulo_lista'        => '',
      'itens_lista'         => array(),
      'texto_destaque'      => '',
      'texto_rodape'        => '',
      'botoes'              => array(),
    );
  }
}

if ( ! function_exists( 'uj_fin_fies_fallback_tab' ) ) {
  function uj_fin_fies_fallback_tab() {
    $tab = uj_fin_blank_tab();
    $tab['titulo_aba']        = 'FIES';
    $tab['identificador']     = 'fies';
    $tab['modelo']            = 'completo';
    $tab['primeiro_texto']    = 'O Fundo de Financiamento Estudantil (Fies) é ação do Ministério da Educação que financia cursos superiores não gratuitos e com avaliação positiva no Sistema Nacional de Avaliação da Educação Superior (Sinaes).';
    $tab['documentos_titulo'] = 'Fui selecionado(a), e agora?';
    $tab['botao_texto']    = 'Inscreva-se no FIES';
    $tab['botao_link']     = 'https://acessounico.mec.gov.br/fies';
    $tab['botao_nova_aba'] = 1;
    $tab['imagem_tabela']  = 'https://www.unijorge.edu.br/wp-content/uploads/2026/07/image003-1.png';
    $tab['documentos_texto'] = '<p>A fim de maior agilidade para o processo seletivo, a análise da documentação é realizada de forma 100% online. Confira as instruções:</p>'
      . '<p><strong>1 – </strong>Agora é hora de finalizar sua inscrição no SisFIES para validação do orçamento</p>'
      . '<p><strong>2 – </strong>Depois, o FIES libera para que você entregue os documentos na Universidade (UJ)</p>'
      . '<p><strong>3 –</strong> Faça <a href="https://www.unijorge.edu.br/ingresso/?wayForm">sua inscrição</a> na UJ via ENEM, pelo site</p>'
      . '<p><strong>4 –</strong> Envie sua documentação e do seu grupo familiar pelo <a href="https://portalaluno.unijorge.edu.br/">portal do aluno</a></p>'
      . '<p><strong>5 – </strong>A equipe da CPSA vai revisar tudo e emitir o DRI para você;</p>'
      . '<p><strong>6 –</strong> Com o DRI em mãos, leve para o banco;</p>'
      . '<p><strong>7 – </strong>O banco gera seu contrato de financiamento;</p>'
      . '<p><strong>8 – </strong>Envie esse contrato pelo <a href="https://portalaluno.unijorge.edu.br/Login">portal do aluno</a>: acesse com sua matrícula e senha &gt; vá em Solicitações &gt; Concessão FIES;</p>'
      . '<p><strong>9 – </strong>Pronto! A UJ finaliza o cadastro do benefício e sua matrícula.</p>';
    $tab['informacoes'] = array(
      array(
        'titulo'   => 'Passo a passo FIES',
        'conteudo' => '<p><a href="https://www.unijorge.edu.br/financiamento/zv_383160_fies_passo-a-passo_infografico_202503060952206465345-2/" target="_blank" rel="noopener"><span style="color: #cc0000;">Clique aqui e confira o passo a passo do FIES</span></a></p>',
      ),
      array(
        'titulo'   => 'Documentos',
        'conteudo' => '<p><strong>Fique atento:</strong> caso seja selecionado no FIES, você deverá providenciar a documentação exigida pelo MEC no prazo estabelecido pelo edital. Confira os <span style="color: #cc0000;"><a style="color: #cc0000;" href="https://acessounico.mec.gov.br/FIES_documentacao.c68cb57e.pdf">documentos necessários aqui</a></span> e prepare-se com antecedência.</p>',
      ),
    );
    return $tab;
  }
}

if ( ! function_exists( 'uj_fin_sicoob_tab' ) ) {
  function uj_fin_sicoob_tab() {
    $sicoob = uj_fin_blank_tab();
    $sicoob['titulo_aba']     = 'Faça Acontecer – Sicoob';
    $sicoob['identificador']  = 'faca-acontecer';
    $sicoob['modelo']         = 'lista';
    $sicoob['texto_intro']    = 'Com o Faça Acontecer da Sicoob, você vai realizar o seu sonho de cursar uma Graduação na Unijorge. Assim você garante os recursos para investir no seu futuro sem complicação.';
    $sicoob['titulo_lista']   = 'Vantagens do Faça Acontecer';
    $sicoob['itens_lista']    = array(
      array( 'texto' => 'O dobro do tempo do curso para pagar;' ),
      array( 'texto' => 'Melhores taxas do mercado;' ),
      array( 'texto' => 'Crédito a partir do 1º período;' ),
      array( 'texto' => 'O aluno precisa inserir, no mínimo 1 avalista, sem limite de avalistas para atingir a renda mínima;' ),
      array( 'texto' => 'Não há necessidade de garantia real, apenas avalista(s);' ),
      array( 'texto' => 'O aluno não precisa ter renda;' ),
      array( 'texto' => '100% digital.' ),
    );
    $sicoob['texto_destaque'] = 'Em caso de dúvida, fale com a gente pelo <a href="https://api.whatsapp.com/send?phone=557132068001" target="_blank" rel="noopener">WhatsApp</a> ou (71) 3206-8000 - Salvador e Região Metropolitana e 0800-071-1121 - Demais localidades e saiba mais.';
    $sicoob['texto_rodape']   = 'A análise da documentação será feita após o envio digitalizado por parte do candidato.';
    $sicoob['botoes']         = array(
      array(
        'texto'    => 'Faça sua simulação',
        'link'     => 'https://facaacontecer.sicoobes.com.br/cadastro/unijorge',
        'nova_aba' => 1,
      ),
      array(
        'texto'    => 'Saiba mais sobre o curso de Medicina',
        'link'     => 'https://www.unijorge.edu.br/listagem-de-cursos/',
        'nova_aba' => 1,
      ),
    );
    return $sicoob;
  }
}

if ( ! function_exists( 'uj_fin_pede_meia_fallback_tab' ) ) {
  function uj_fin_pede_meia_fallback_tab() {
    $pede = uj_fin_blank_tab();
    $pede['titulo_aba']     = 'PÉ DE MEIA';
    $pede['identificador']  = 'pe-de-meia';
    $pede['modelo']         = 'livre';
    $pede['livre_conteudo'] = '<h1 style="margin-bottom: 20px;">Pé-de-Meia Licenciaturas</h1>'
      . '<h2 style="margin-top: 30px; margin-bottom: 15px;">Comece sua licenciatura na Unijorge com um incentivo para seguir em frente</h2>'
      . '<p style="margin-bottom: 15px;">O Pé-de-Meia Licenciaturas é um programa do Governo Federal que oferece apoio financeiro para estudantes de cursos presenciais de licenciatura que atendam aos critérios estabelecidos pela CAPES.</p>'
      . '<p style="margin-bottom: 30px;">São <strong>R$ 1.050 por mês</strong> para apoiar sua formação e incentivar o ingresso na carreira docente.</p>'
      . '<h2 style="margin-top: 30px; margin-bottom: 15px;">Como funciona o Pé-de-Meia Licenciaturas?</h2>'
      . '<p style="margin-bottom: 15px;">O benefício é dividido em:</p>'
      . '<p style="margin-bottom: 12px;"><strong>R$ 700 por mês:</strong> valor destinado ao estudante para apoiar sua permanência e seus estudos durante a graduação.</p>'
      . '<p style="margin-bottom: 30px;"><strong>R$ 350 por mês:</strong> valor depositado em uma poupança de incentivo à docência, que poderá ser resgatada após a conclusão da licenciatura, conforme as regras do programa.</p>'
      . '<h2 style="margin-top: 30px; margin-bottom: 15px;">Quem pode participar?</h2>'
      . '<p style="margin-bottom: 15px;">Para participar do Pé-de-Meia Licenciaturas, é necessário atender aos critérios definidos pela CAPES, incluindo:</p>'
      . '<ul style="margin-bottom: 20px;">'
      . '<li style="margin-bottom: 8px;">ter o desempenho no Enem exigido pelo programa;</li>'
      . '<li style="margin-bottom: 8px;">ingressar em um curso presencial de licenciatura por meio do Sisu, Prouni ou Fies;</li>'
      . '<li style="margin-bottom: 8px;">realizar o cadastro e a pré-inscrição na Plataforma Freire;</li>'
      . '<li>atender às demais condições previstas no edital vigente.</li>'
      . '</ul>'
      . '<p style="margin-bottom: 20px;">O cumprimento dos requisitos não garante automaticamente a concessão do benefício. A seleção segue as regras e a disponibilidade de bolsas do programa.</p>'
      . '<p style="margin-bottom: 35px;"><a href="https://www.gov.br/capes/pt-br/acesso-a-informacao/acoes-e-programas/educacao-basica/pe-de-meia-licenciaturas" target="_blank" rel="noopener">Consulte as regras oficiais do Pé-de-Meia Licenciaturas</a></p>'
      . '<h2 style="margin-top: 30px; margin-bottom: 15px;">Faça sua licenciatura na Unijorge</h2>'
      . '<p style="margin-bottom: 30px;">Na Unijorge, acreditamos que a educação muda destinos. Ao escolher uma licenciatura, você se prepara para transformar seu futuro e contribuir para a formação de muitas outras pessoas.</p>'
      . '<h2 style="margin-top: 30px; margin-bottom: 15px;">Como participar?</h2>'
      . '<p style="margin-bottom: 15px;">O caminho é simples:</p>'
      . '<p style="margin-bottom: 12px;"><strong>1. Escolha sua licenciatura presencial na Unijorge</strong> e confira as possibilidades de ingresso pelo Prouni ou Fies.</p>'
      . '<p style="margin-bottom: 12px;"><strong>2. Faça sua matrícula</strong> conforme uma das formas de ingresso previstas pelo programa.</p>'
      . '<p style="margin-bottom: 12px;"><strong>3. Acesse a Plataforma Freire</strong>, faça seu cadastro e realize a pré-inscrição no Pé-de-Meia Licenciaturas.</p>'
      . '<p style="margin-bottom: 20px;"><strong>4. Acompanhe sua solicitação</strong> e as próximas etapas diretamente pela plataforma.</p>'
      . '<p style="margin-bottom: 35px;"><a href="https://freire.capes.gov.br/portal/" target="_blank" rel="noopener">Acesse a Plataforma Freire</a></p>'
      . '<p style="margin-top: 30px;"><small>O Pé-de-Meia Licenciaturas é um programa do Governo Federal executado pela CAPES. A concessão e a manutenção do benefício estão sujeitas aos critérios, prazos, disponibilidade de bolsas e demais condições estabelecidas pela CAPES no edital vigente.</small></p>';
    $pede['botao_texto']    = 'Conheça as Licenciaturas UJ';
    $pede['botao_link']     = 'https://www.unijorge.edu.br/listagem-de-cursos/';
    $pede['botao_nova_aba'] = 1;
    return $pede;
  }
}

if ( ! function_exists( 'uj_fin_tab_matches' ) ) {
  function uj_fin_tab_matches( $tab, $needles ) {
    if ( ! is_array( $tab ) ) {
      return false;
    }
    $haystack = strtolower(
      uj_fin_text( $tab['titulo_aba'] ?? '' ) . ' ' . uj_fin_text( $tab['identificador'] ?? '' )
    );
    foreach ( (array) $needles as $needle ) {
      if ( $needle !== '' && strpos( $haystack, strtolower( $needle ) ) !== false ) {
        return true;
      }
    }
    return false;
  }
}

if ( ! function_exists( 'uj_fin_default_tabs' ) ) {
  function uj_fin_default_tabs( $page_id ) {
    $tabs = array();

    $fies = uj_fin_legacy_tab_fies( $page_id );
    if ( is_array( $fies ) && uj_fin_tab_has_content( $fies ) ) {
      $image = uj_fin_image( $fies['imagem_tabela'] ?? '' );
      if ( $image['url'] === '' ) {
        $fallback = uj_fin_fies_fallback_tab();
        $fies['imagem_tabela'] = $fallback['imagem_tabela'];
      }
      $tabs[] = $fies;
    } else {
      $tabs[] = uj_fin_fies_fallback_tab();
    }

    $second = uj_fin_legacy_tab_pravaler( $page_id );
    if ( is_array( $second ) && uj_fin_tab_has_content( $second ) && uj_fin_tab_matches( $second, array( 'pé de meia', 'pe de meia', 'pe-de-meia', 'pé-de-meia' ) ) ) {
      $second['titulo_aba']    = 'PÉ DE MEIA';
      $second['identificador'] = 'pe-de-meia';
      $tabs[] = $second;
    } else {
      $tabs[] = uj_fin_pede_meia_fallback_tab();
    }

    $tabs[] = uj_fin_sicoob_tab();
    return $tabs;
  }
}

if ( ! function_exists( 'uj_fin_tabs_have_content' ) ) {
  function uj_fin_tabs_have_content( $tabs ) {
    if ( ! is_array( $tabs ) ) {
      return false;
    }
    foreach ( $tabs as $tab ) {
      if ( uj_fin_tab_has_content( $tab ) ) {
        return true;
      }
    }
    return false;
  }
}

if ( ! function_exists( 'uj_fin_tabs_have_required' ) ) {
  function uj_fin_tabs_have_required( $tabs ) {
    if ( ! is_array( $tabs ) ) {
      return false;
    }
    $has_fies   = false;
    $has_pede   = false;
    $has_sicoob = false;
    foreach ( $tabs as $tab ) {
      if ( uj_fin_tab_matches( $tab, array( 'fies' ) ) ) {
        $has_fies = true;
      }
      if ( uj_fin_tab_matches( $tab, array( 'pé de meia', 'pe de meia', 'pe-de-meia', 'pé-de-meia', 'padme' ) ) ) {
        $has_pede = true;
      }
      if ( uj_fin_tab_matches( $tab, array( 'sicoob', 'faca-acontecer', 'faça acontecer', 'faca acontecer' ) ) ) {
        $has_sicoob = true;
      }
    }
    return $has_fies && $has_pede && $has_sicoob;
  }
}

if ( ! function_exists( 'uj_fin_box_has_content' ) ) {
  function uj_fin_box_has_content( $box ) {
    if ( ! is_array( $box ) || empty( $box['abas'] ) || ! is_array( $box['abas'] ) ) {
      return false;
    }
    foreach ( $box['abas'] as $tab ) {
      if ( uj_fin_tab_has_content( $tab ) ) {
        return true;
      }
    }
    return false;
  }
}

if ( ! function_exists( 'uj_fin_attachment_from_url' ) ) {
  function uj_fin_attachment_from_url( $url, $page_id ) {
    if ( ! is_string( $url ) || ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
      return 0;
    }

    $existing = get_posts(
      array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
        'meta_key'       => '_uj_fin_source_url',
        'meta_value'     => $url,
        'fields'         => 'ids',
      )
    );
    if ( ! empty( $existing[0] ) ) {
      return (int) $existing[0];
    }

    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $attachment_id = media_sideload_image( $url, $page_id, 'Tabela FIES', 'id' );
    if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
      return 0;
    }

    update_post_meta( (int) $attachment_id, '_uj_fin_source_url', $url );
    return (int) $attachment_id;
  }
}

if ( ! function_exists( 'uj_fin_prepare_tabs_for_save' ) ) {
  function uj_fin_prepare_tabs_for_save( $tabs, $page_id ) {
    foreach ( $tabs as &$tab ) {
      if ( ! is_array( $tab ) ) {
        continue;
      }
      $image = uj_fin_text( $tab['imagem_tabela'] ?? '' );
      if ( filter_var( $image, FILTER_VALIDATE_URL ) ) {
        $attachment_id = uj_fin_attachment_from_url( $image, $page_id );
        if ( $attachment_id ) {
          $tab['imagem_tabela'] = $attachment_id;
        }
      }
    }
    unset( $tab );
    return $tabs;
  }
}

if ( ! function_exists( 'uj_fin_field_key_map' ) ) {
  function uj_fin_field_key_map() {
    return array(
      'titulo_aba'          => 'field_fin_aba_titulo',
      'identificador'       => 'field_fin_aba_id',
      'modelo'              => 'field_fin_aba_modelo',
      'primeiro_texto'      => 'field_fin_aba_primeiro',
      'documentos_titulo'   => 'field_fin_aba_doc_titulo',
      'documentos_texto'    => 'field_fin_aba_doc_texto',
      'imagem_tabela'       => 'field_fin_aba_imagem',
      'botao_texto'         => 'field_fin_aba_btn_texto',
      'botao_link'          => 'field_fin_aba_btn_link',
      'botao_nova_aba'      => 'field_fin_aba_btn_blank',
      'central_titulo'      => 'field_fin_aba_central_titulo',
      'central_conteudo'    => 'field_fin_aba_central_conteudo',
      'central_botao_texto' => 'field_fin_aba_central_btn_texto',
      'central_botao_link'  => 'field_fin_aba_central_btn_link',
      'texto_intro'         => 'field_fin_aba_intro',
      'titulo_lista'        => 'field_fin_aba_titulo_lista',
      'texto_destaque'      => 'field_fin_aba_destaque',
      'texto_rodape'        => 'field_fin_aba_rodape',
      'texto_simples'       => 'field_fin_aba_texto_simples',
      'livre_conteudo'      => 'field_fin_aba_livre',
    );
  }
}

if ( ! function_exists( 'uj_fin_nested_key_map' ) ) {
  function uj_fin_nested_key_map() {
    return array(
      'informacoes' => array(
        'key'    => 'field_fin_aba_infos',
        'fields' => array(
          'titulo'   => 'field_fin_info_titulo',
          'conteudo' => 'field_fin_info_conteudo',
        ),
      ),
      'itens_lista' => array(
        'key'    => 'field_fin_aba_itens',
        'fields' => array(
          'texto' => 'field_fin_item_texto',
        ),
      ),
      'botoes'      => array(
        'key'    => 'field_fin_aba_botoes',
        'fields' => array(
          'texto'    => 'field_fin_botao_texto',
          'link'     => 'field_fin_botao_link',
          'nova_aba' => 'field_fin_botao_blank',
        ),
      ),
    );
  }
}

if ( ! function_exists( 'uj_fin_delete_tabs_meta' ) ) {
  function uj_fin_delete_tabs_meta( $page_id ) {
    $all = get_post_meta( $page_id );
    if ( ! is_array( $all ) ) {
      return;
    }
    foreach ( array_keys( $all ) as $meta_key ) {
      if ( $meta_key === 'abas_financiamento' || strpos( $meta_key, 'abas_financiamento_' ) === 0 || $meta_key === '_abas_financiamento' || strpos( $meta_key, '_abas_financiamento_' ) === 0 ) {
        delete_post_meta( $page_id, $meta_key );
      }
    }
  }
}

if ( ! function_exists( 'uj_fin_write_meta_row' ) ) {
  function uj_fin_write_meta_row( $page_id, $prefix, $row, $field_map, $nested_map ) {
    foreach ( $field_map as $name => $key ) {
      $value = is_array( $row ) ? ( $row[ $name ] ?? '' ) : '';
      if ( is_array( $value ) ) {
        $value = uj_fin_image_id( $value );
      }
      update_post_meta( $page_id, $prefix . $name, $value );
      update_post_meta( $page_id, '_' . $prefix . $name, $key );
    }

    foreach ( $nested_map as $name => $nested ) {
      $rows = ( is_array( $row ) && isset( $row[ $name ] ) && is_array( $row[ $name ] ) ) ? $row[ $name ] : array();
      update_post_meta( $page_id, $prefix . $name, count( $rows ) );
      update_post_meta( $page_id, '_' . $prefix . $name, $nested['key'] );
      foreach ( $rows as $index => $sub_row ) {
        uj_fin_write_meta_row( $page_id, $prefix . $name . '_' . $index . '_', $sub_row, $nested['fields'], array() );
      }
    }
  }
}

if ( ! function_exists( 'uj_fin_save_tabs_meta' ) ) {
  function uj_fin_save_tabs_meta( $page_id, $tabs ) {
    uj_fin_delete_tabs_meta( $page_id );
    update_post_meta( $page_id, 'abas_financiamento', count( $tabs ) );
    update_post_meta( $page_id, '_abas_financiamento', 'field_fin_abas' );

    foreach ( $tabs as $index => $tab ) {
      uj_fin_write_meta_row(
        $page_id,
        'abas_financiamento_' . $index . '_',
        is_array( $tab ) ? $tab : array(),
        uj_fin_field_key_map(),
        uj_fin_nested_key_map()
      );
    }

    return (int) get_post_meta( $page_id, 'abas_financiamento', true );
  }
}

if ( ! function_exists( 'uj_fin_tabs_to_acf_rows' ) ) {
  function uj_fin_tabs_to_acf_rows( $tabs ) {
    $rows   = array();
    $map    = uj_fin_field_key_map();
    $nested = uj_fin_nested_key_map();

    foreach ( $tabs as $tab ) {
      if ( ! is_array( $tab ) ) {
        continue;
      }
      $row = array();
      foreach ( $map as $name => $key ) {
        $row[ $key ] = $tab[ $name ] ?? '';
      }
      foreach ( $nested as $name => $info ) {
        $sub_rows = array();
        $items    = is_array( $tab[ $name ] ?? null ) ? $tab[ $name ] : array();
        foreach ( $items as $item ) {
          $sub = array();
          foreach ( $info['fields'] as $sub_name => $sub_key ) {
            $sub[ $sub_key ] = is_array( $item ) ? ( $item[ $sub_name ] ?? '' ) : '';
          }
          $sub_rows[] = $sub;
        }
        $row[ $info['key'] ] = $sub_rows;
      }
      $rows[] = $row;
    }

    return $rows;
  }
}

if ( ! function_exists( 'uj_fin_saved_tab_count' ) ) {
  function uj_fin_saved_tab_count( $page_id ) {
    return (int) get_post_meta( $page_id, 'abas_financiamento', true );
  }
}

if ( ! function_exists( 'uj_fin_migrate_content' ) ) {
  function uj_fin_migrate_content( $force = false ) {
    if ( ! function_exists( 'get_field' ) || ! function_exists( 'update_field' ) ) {
      return array(
        'ok'      => false,
        'message' => 'O plugin ACF não está ativo.',
      );
    }

    $page_id = uj_fin_page_id();
    if ( ! $page_id ) {
      return array(
        'ok'      => false,
        'message' => 'A página Financiamento não foi encontrada.',
      );
    }

    $saved_count = uj_fin_saved_tab_count( $page_id );
    $current     = $saved_count > 0 ? get_field( 'abas_financiamento', $page_id ) : array();
    $tabs        = is_array( $current ) ? $current : array();

    if ( ! $force && $saved_count > 0 && uj_fin_tabs_have_content( $tabs ) && uj_fin_tabs_have_required( $tabs ) ) {
      return array(
        'ok'      => true,
        'message' => 'As três abas já estão no repetidor e continuam editáveis na página Financiamento.',
        'page_id' => $page_id,
      );
    }

    if ( ! $force && $saved_count > 0 && uj_fin_tabs_have_content( $tabs ) ) {
      return array(
        'ok'      => true,
        'message' => 'O repetidor de abas já tem conteúdo e foi mantido.',
        'page_id' => $page_id,
      );
    }

    $to_save = uj_fin_prepare_tabs_for_save( uj_fin_default_tabs( $page_id ), $page_id );
    if ( function_exists( 'update_field' ) ) {
      update_field( 'field_fin_abas', $to_save, $page_id );
    }

    uj_fin_save_tabs_meta( $page_id, $to_save );
    if ( function_exists( 'acf_flush_value_cache' ) ) {
      acf_flush_value_cache( $page_id, 'abas_financiamento' );
    }
    wp_cache_delete( $page_id, 'post_meta' );

    $saved_count = uj_fin_saved_tab_count( $page_id );
    $first_title = (string) get_post_meta( $page_id, 'abas_financiamento_0_titulo_aba', true );
    if ( $saved_count < 1 || $first_title === '' ) {
      return array(
        'ok'      => false,
        'message' => 'O conteúdo não foi gravado nos campos da página Financiamento.',
        'page_id' => $page_id,
      );
    }

    update_post_meta( $page_id, '_uj_fin_abas_migrated', 1 );

    return array(
      'ok'      => true,
      'message' => 'As três abas foram gravadas no repetidor da página Financiamento: FIES, Pé de meia e Faça Acontecer – Sicoob.',
      'page_id' => $page_id,
    );
  }
}

if ( ! function_exists( 'uj_fin_setup' ) ) {
  function uj_fin_setup() {
    uj_fin_import_group();
    uj_fin_migrate_content( true );
  }
}

add_action( 'acf/init', 'uj_fin_import_group', 20 );
add_action( 'acf/init', function () {
  $page_id = uj_fin_page_id();
  if ( get_option( 'uj_fin_live_seed_v3' ) && $page_id && uj_fin_saved_tab_count( $page_id ) > 0 ) {
    return;
  }

  uj_fin_import_group();
  $result = uj_fin_migrate_content( true );
  if ( ! empty( $result['ok'] ) ) {
    update_option( 'uj_fin_live_seed_v3', 1, false );
    update_option( 'uj_fin_live_seed_v2', 1, false );
    update_option( 'uj_fin_abas_setup_done', 1, false );
  }
}, 30 );

add_action( 'load-post.php', function () {
  if ( ! current_user_can( 'edit_pages' ) ) {
    return;
  }

  $post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
  if ( $post_id <= 0 || $post_id !== uj_fin_page_id() ) {
    return;
  }

  uj_fin_import_group();
  $first_title = (string) get_post_meta( $post_id, 'abas_financiamento_0_titulo_aba', true );
  if ( uj_fin_saved_tab_count( $post_id ) < 1 || $first_title === '' ) {
    uj_fin_migrate_content( true );
  }
} );

add_filter( 'acf/load_value/name=abas_financiamento', function ( $value, $post_id ) {
  $first_title = (string) get_post_meta( (int) $post_id, 'abas_financiamento_0_titulo_aba', true );
  if ( uj_fin_saved_tab_count( (int) $post_id ) > 0 && $first_title !== '' ) {
    return $value;
  }

  $post_id = (int) $post_id;
  if ( $post_id <= 0 || get_post_type( $post_id ) !== 'page' ) {
    return $value;
  }

  $template = get_page_template_slug( $post_id );
  $slug     = get_post_field( 'post_name', $post_id );
  if ( $template !== 'page-financiamento.php' && $slug !== 'financiamento' ) {
    return $value;
  }

  return uj_fin_tabs_to_acf_rows( uj_fin_default_tabs( $post_id ) );
}, 10, 2 );

add_filter( 'acf/location/rule_match/page_template', function ( $match, $rule, $screen ) {
  if ( ( $rule['value'] ?? '' ) !== 'page-financiamento.php' ) {
    return $match;
  }

  $post_id = isset( $screen['post_id'] ) ? (int) $screen['post_id'] : 0;
  if ( $post_id && get_post_field( 'post_name', $post_id ) === 'financiamento' ) {
    return true;
  }

  return $match;
}, 10, 3 );

add_action( 'admin_notices', function () {
  if ( ! current_user_can( 'manage_options' ) || ! function_exists( 'acf_get_field_group' ) ) {
    return;
  }

  $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
  if ( ! $screen || ! in_array( $screen->id, array( 'page', 'edit-page', 'acf-field-group', 'edit-acf-field-group' ), true ) ) {
    return;
  }

  $group_id = uj_fin_group_id_in_db();
  if ( ! $group_id ) {
    return;
  }

  $edit_group = admin_url( 'post.php?post=' . $group_id . '&action=edit' );
  echo '<div class="notice notice-info"><p>';
  echo 'Os campos da página Financiamento estão no grupo <strong>Financiamento – Abas da página</strong>. ';
  echo 'Você pode editar rótulos, campos e a estrutura em <a href="' . esc_url( $edit_group ) . '">ACF &gt; Grupos de campos</a>. ';
  echo 'Os textos, links e abas são editados na própria página Financiamento, no repetidor Abas.';
  echo '</p></div>';
} );

add_filter( 'acf/settings/load_json', function ( $paths ) {
  $paths[] = get_stylesheet_directory() . '/acf-json';
  $paths[] = get_template_directory() . '/acf-json';
  return array_unique( $paths );
} );

add_action( 'wp_enqueue_scripts', function () {
  if ( ! is_page_template( 'page-financiamento.php' ) && ! is_page( 'financiamento' ) ) {
    return;
  }

  $css = get_template_directory() . '/template-part/pages/payment-offers/financiamento-caixas.css';
  if ( ! is_readable( $css ) ) {
    return;
  }

  wp_enqueue_style(
    'uj-financiamento-caixas',
    get_template_directory_uri() . '/template-part/pages/payment-offers/financiamento-caixas.css',
    array( 'theme-css' ),
    (string) filemtime( $css )
  );
} );

if ( ! function_exists( 'uj_fin_tab_has_content' ) ) {
  function uj_fin_tab_has_content( $tab ) {
    if ( ! is_array( $tab ) ) {
      return false;
    }

    $modelo = uj_fin_text( $tab['modelo'] ?? 'completo' );
    if ( $modelo === 'simples' ) {
      return uj_fin_text( $tab['texto_simples'] ?? '' ) !== '' || uj_fin_text( $tab['botao_texto'] ?? '' ) !== '';
    }
    if ( $modelo === 'livre' ) {
      return uj_fin_text( $tab['livre_conteudo'] ?? '' ) !== '' || uj_fin_text( $tab['botao_texto'] ?? '' ) !== '';
    }
    if ( $modelo === 'lista' ) {
      $itens = is_array( $tab['itens_lista'] ?? null ) ? $tab['itens_lista'] : array();
      return uj_fin_text( $tab['texto_intro'] ?? '' ) !== ''
        || uj_fin_text( $tab['titulo_lista'] ?? '' ) !== ''
        || count( $itens ) > 0
        || uj_fin_text( $tab['texto_destaque'] ?? '' ) !== '';
    }

    $image = uj_fin_image( $tab['imagem_tabela'] ?? '' );
    $infos = is_array( $tab['informacoes'] ?? null ) ? $tab['informacoes'] : array();
    foreach ( $infos as $info ) {
      if ( uj_fin_text( $info['titulo'] ?? '' ) !== '' ) {
        return true;
      }
    }

    return uj_fin_text( $tab['primeiro_texto'] ?? '' ) !== ''
      || uj_fin_text( $tab['documentos_titulo'] ?? '' ) !== ''
      || uj_fin_text( $tab['documentos_texto'] ?? '' ) !== ''
      || $image['url'] !== ''
      || uj_fin_text( $tab['botao_texto'] ?? '' ) !== ''
      || uj_fin_text( $tab['central_titulo'] ?? '' ) !== ''
      || uj_fin_text( $tab['central_conteudo'] ?? '' ) !== '';
  }
}

if ( ! function_exists( 'uj_fin_tabs_for_render' ) ) {
  function uj_fin_tabs_for_render() {
    $tabs = function_exists( 'get_field' ) ? get_field( 'abas_financiamento' ) : null;
    if ( is_array( $tabs ) && uj_fin_tabs_have_content( $tabs ) ) {
      return $tabs;
    }

    return uj_fin_default_tabs( get_the_ID() );
  }
}

if ( ! function_exists( 'uj_fin_render_tab_content' ) ) {
  function uj_fin_render_tab_content( $tab, $tab_id, $is_first ) {
    $modelo = uj_fin_text( $tab['modelo'] ?? 'completo' );
    if ( ! in_array( $modelo, array( 'completo', 'simples', 'livre', 'lista' ), true ) ) {
      $modelo = 'completo';
    }

    $classes = 'payment-offers__content payment-offers__content--' . $modelo;
    if ( ! $is_first ) {
      $classes .= ' d-block';
    }
    ?>
    <div class="<?php echo esc_attr( $classes ); ?>" data-tab-content="<?php echo esc_attr( $tab_id ); ?>">
      <?php if ( $modelo === 'completo' ) : ?>
        <div>
          <?php if ( uj_fin_text( $tab['primeiro_texto'] ?? '' ) !== '' ) : ?>
            <div class="payment-offers__paragraph">
              <?php echo $tab['primeiro_texto']; ?>
            </div>
          <?php endif; ?>

          <?php if ( uj_fin_text( $tab['documentos_titulo'] ?? '' ) !== '' ) : ?>
            <p class="payment-offers__subtitle"><?php echo $tab['documentos_titulo']; ?></p>
          <?php endif; ?>

          <?php if ( uj_fin_text( $tab['documentos_texto'] ?? '' ) !== '' ) : ?>
            <div class="payment-offers__paragraph">
              <?php echo $tab['documentos_texto']; ?>
            </div>
          <?php endif; ?>
        </div>

        <?php $image = uj_fin_image( $tab['imagem_tabela'] ?? '' ); ?>
        <div>
          <?php if ( $image['url'] !== '' ) : ?>
            <div class="payment-offers__table">
              <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>">
            </div>
          <?php endif; ?>
        </div>

        <div class="full">
          <?php
            $infos = is_array( $tab['informacoes'] ?? null ) ? $tab['informacoes'] : array();
            $has_accordion = false;
            foreach ( $infos as $info ) {
              if ( uj_fin_text( $info['titulo'] ?? '' ) !== '' ) {
                $has_accordion = true;
                break;
              }
            }
          ?>
          <?php if ( $has_accordion ) : ?>
            <div class="payment-offers__accordion">
              <?php foreach ( $infos as $info ) : ?>
                <?php
                  $info_title = uj_fin_text( $info['titulo'] ?? '' );
                  if ( $info_title === '' ) {
                    continue;
                  }
                ?>
                <div class="accordion__item">
                  <p class="accordion__title"><?php echo $info_title; ?></p>
                  <div class="accordion__content">
                    <?php echo $info['conteudo'] ?? ''; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <?php
            $btn_text = uj_fin_text( $tab['botao_texto'] ?? '' );
            $btn_link = uj_fin_text( $tab['botao_link'] ?? '' );
            $btn_blank = ! empty( $tab['botao_nova_aba'] );
          ?>
          <?php if ( $btn_text !== '' && $btn_link !== '' ) : ?>
            <a <?php echo $btn_blank ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> href="<?php echo esc_url( $btn_link ); ?>" class="payment-offers__button btn btn--newBlue"><?php echo esc_html( $btn_text ); ?></a>
          <?php endif; ?>

          <?php if ( uj_fin_text( $tab['central_titulo'] ?? '' ) !== '' ) : ?>
            <p class="payment-offers__subtitle"><?php echo $tab['central_titulo']; ?></p>
          <?php endif; ?>

          <?php if ( uj_fin_text( $tab['central_conteudo'] ?? '' ) !== '' ) : ?>
            <div class="payment-offers__paragraph">
              <?php echo $tab['central_conteudo']; ?>
            </div>
          <?php endif; ?>

          <?php
            $center_btn_text = uj_fin_text( $tab['central_botao_texto'] ?? '' );
            $center_btn_link = uj_fin_text( $tab['central_botao_link'] ?? '' );
          ?>
          <?php if ( $center_btn_text !== '' && $center_btn_link !== '' ) : ?>
            <a href="<?php echo esc_url( $center_btn_link ); ?>" class="payment-offers__link"><?php echo esc_html( $center_btn_text ); ?></a>
          <?php endif; ?>
        </div>
      <?php elseif ( $modelo === 'lista' ) : ?>
        <div class="payment-offers__lista">
          <?php if ( uj_fin_text( $tab['texto_intro'] ?? '' ) !== '' ) : ?>
            <div class="payment-offers__paragraph">
              <?php echo $tab['texto_intro']; ?>
            </div>
          <?php endif; ?>

          <?php if ( uj_fin_text( $tab['titulo_lista'] ?? '' ) !== '' ) : ?>
            <p class="payment-offers__subtitle"><?php echo $tab['titulo_lista']; ?></p>
          <?php endif; ?>

          <?php $itens = is_array( $tab['itens_lista'] ?? null ) ? $tab['itens_lista'] : array(); ?>
          <?php if ( ! empty( $itens ) ) : ?>
            <ul class="payment-offers__list">
              <?php foreach ( $itens as $item ) : ?>
                <?php $item_text = uj_fin_text( is_array( $item ) ? ( $item['texto'] ?? '' ) : $item ); ?>
                <?php if ( $item_text !== '' ) : ?>
                  <li><p class="payment-offers__paragraph"><?php echo esc_html( $item_text ); ?></p></li>
                <?php endif; ?>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

          <?php if ( uj_fin_text( $tab['texto_destaque'] ?? '' ) !== '' ) : ?>
            <div class="payment-offers__destaque">
              <?php echo $tab['texto_destaque']; ?>
            </div>
          <?php endif; ?>

          <?php if ( uj_fin_text( $tab['texto_rodape'] ?? '' ) !== '' ) : ?>
            <p class="payment-offers__paragraph"><?php echo $tab['texto_rodape']; ?></p>
          <?php endif; ?>

          <?php $botoes = is_array( $tab['botoes'] ?? null ) ? $tab['botoes'] : array(); ?>
          <?php if ( ! empty( $botoes ) ) : ?>
            <div class="payment-offers__acoes">
              <?php foreach ( $botoes as $botao ) : ?>
                <?php
                  $btn_text = uj_fin_text( $botao['texto'] ?? '' );
                  $btn_link = uj_fin_text( $botao['link'] ?? '' );
                  if ( $btn_text === '' || $btn_link === '' ) {
                    continue;
                  }
                  $btn_blank = ! isset( $botao['nova_aba'] ) || ! empty( $botao['nova_aba'] );
                ?>
                <a <?php echo $btn_blank ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> href="<?php echo esc_url( $btn_link ); ?>" class="payment-offers__button btn btn--newBlue"><?php echo esc_html( $btn_text ); ?></a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php elseif ( $modelo === 'simples' ) : ?>
        <?php if ( uj_fin_text( $tab['texto_simples'] ?? '' ) !== '' ) : ?>
          <div class="payment-offers__paragraph">
            <?php echo $tab['texto_simples']; ?>
          </div>
        <?php endif; ?>
        <?php
          $btn_text = uj_fin_text( $tab['botao_texto'] ?? '' );
          $btn_link = uj_fin_text( $tab['botao_link'] ?? '' );
        ?>
        <?php if ( $btn_text !== '' && $btn_link !== '' ) : ?>
          <br>
          <a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( $btn_link ); ?>" class="payment-offers__button btn btn--newBlue"><?php echo esc_html( $btn_text ); ?></a>
        <?php endif; ?>
      <?php else : ?>
        <div class="payment-offers__livre">
          <?php echo $tab['livre_conteudo'] ?? ''; ?>
          <?php
            $btn_text = uj_fin_text( $tab['botao_texto'] ?? '' );
            $btn_link = uj_fin_text( $tab['botao_link'] ?? '' );
          ?>
          <?php if ( $btn_text !== '' && $btn_link !== '' ) : ?>
            <br>
            <a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( $btn_link ); ?>" class="payment-offers__button btn btn--newBlue"><?php echo esc_html( $btn_text ); ?></a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php
  }
}
