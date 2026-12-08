<?php
  $idPageListCourses = get_page_by_title('Listagem de Cursos')->ID;
  $parentSectionFacilities = get_field('secao_facilidades', $idPageListCourses);
?>
<section class="facilities">
  <div class="facilities__wrapper">
    <div class="facilities__texts">
      <h3 class="facilities__title">
        <?php echo $parentSectionFacilities['titulo_da_secao'];?>
      </h3>
      <p class="facilities__subtitle">
        <?php echo $parentSectionFacilities['texto_da_secao'];?>
      </p>
      <a class="facilities__button" href="<?php echo $parentSectionFacilities['link_do_botao_de_simular_desconto'];?>"
        target="_blank">
        <?php echo $parentSectionFacilities['texto_do_botao_de_simular_desconto'];?>
      </a>
    </div>

    <div class="facilities__boxes-list">
      <div class="facilities__boxes facilities__boxes--blue">
        <p class="boxes__title">
          <?php echo $parentSectionFacilities['texto_facilidades_para_entrar_formas_de_ingresso']?>
        </p>
        <div class="boxes__grid">
          <?php
            $argsEntryWays = array(
              'post_type' => 'formas-de-ingresso',
              'posts_per_page' => -1,
            );
            $queryEntryWays = new WP_Query($argsEntryWays);
            $entranceWays = $queryEntryWays->get_posts();
          ?>
          <?php foreach ($entranceWays as &$entryWay) :?>
          <a href="/ingresso?wayForm=<?php echo $entryWay->post_name;?>" class="facilities__box facilities__box--blue">
            <h4 class="box__title" style="text-transform: uppercase !important; display: contents !important; line-height: 30px !important;"><?php echo $entryWay->post_title;?></h4>
            <p class="box__link">Conferir</p>
          </a>
          <?php endforeach;?>
        </div>
      </div>

      <div class="facilities__boxes">
        <p class="boxes__title">Convênios</p>

        <div class="boxes__grid">
          <?php
            $argsCovenants = array(
              'post_type' => 'convenios',
              'posts_per_page' => -1,
            );
            $queryCovenants = new WP_Query($argsCovenants);
            $covenants = $queryCovenants->get_posts();
          ?>
          <?php foreach ($covenants as &$covenant) :?>
          <a href="/convenios" class="facilities__box">
            <h4 class="box__title"><?php echo $covenant->post_title;?></h4>
            <p class="box__link">Conferir</p>
          </a>
          <?php endforeach;?>
        </div>
      </div>

      <div class="facilities__boxes">
        <p class="boxes__title">
          Financiamentos
        </p>
        <?php
          $argsFinancings = array(
            'post_type' => 'financiamentos',
            'posts_per_page' => -1,
          );
          $queryFinancings = new WP_Query($argsFinancings);
          $financings = $queryFinancings->get_posts();
        ?>
        <div class="boxes__grid">
          <?php foreach($financings as &$financing) : ?>
          <a href="/financiament?financingForm=<?php echo $financing->post_name;?>"
            class="facilities__box facilities__box--green">
            <h4 class="box__title"><?php echo $financing->post_title; ?></h4>
            <p class="box__link">Conferir</p>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="facilities__boxes">
        <p class="boxes__title">Bolsa de estudo</p>
        <?php
          $argsBags = array(
            'post_type' => 'bolsas',
            'posts_per_page' => -1,
          );
          $queryBags = new WP_Query($argsBags);
          $bags = $queryBags->get_posts();
        ?>
        <div class="boxes__grid">
          <?php foreach($bags as &$bag) : ?>
          <a href="/bolsa-de-estudos?bagStudy=<?php echo $bag->post_name;?>"
            class="facilities__box facilities__box--green">
            <h4 class="box__title"><?php echo $bag->post_title; ?></h4>
            <p class="box__link">Conferir</p>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="facilities__boxes">
        <p class="boxes__title">Benefícios</p>
        <?php
          $argsBenefits = array(
            'post_type' => 'beneficios',
            'posts_per_page' => -1,
          );
          $queryBenefits = new WP_Query($argsBenefits);
          $benefits = $queryBenefits->get_posts();
        ?>
        <div class="boxes__grid">
          <?php foreach($benefits as &$benefit) : ?>
          <a href="/bolsa-de-estudos?bagStudy=<?php echo $benefit->post_name;?>"
            class="facilities__box facilities__box--green">
            <h4 class="box__title"><?php echo $benefit->post_title; ?></h4>
            <p class="box__link">Conferir</p>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>


</section>


