<?php
  $pathToImages = get_template_directory_uri() . '/dist/images/';

  function getYoutubeEmbedUrl($url)
  {
     $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
     $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';

    if (preg_match($longUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }

    if (preg_match($shortUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }
    return 'https://www.youtube.com/embed/' . $youtube_id ;
  }

?>

<section class="graduation">

  <?php
      $menuPresencial = get_field("menu_button_presencial");
      $menuSemiPresencial = get_field("menu_button_semi_presencial");
      $menuDistancia = get_field("menu_button_distancia");
      
    ?>

  <div class="graduation__tabs" data-active-tab="graduation-presencial">
    <input type="radio" name="graduation-tab" id="graduation-presencial" checked />
    <label class="graduation__tab" for="graduation-presencial"><?php echo $menuPresencial ?></label>

    <input type="radio" name="graduation-tab" id="graduation-semi" />
    <label class="graduation__tab" for="graduation-semi">Graduação<br /> Semipresencial</label>

    <input type="radio" name="graduation-tab" id="graduation-distancia" />
    <label class="graduation__tab" for="graduation-distancia">Graduação<br /> a Distância</label>
  </div>

  <div class="graduation__body" data-tab-content="graduation-presencial">
    <?php
      $groupGraduationPresencial = get_field("graduacao_presencial");
      $texto = $groupGraduationPresencial["texto"];
      $texto2 = $groupGraduationPresencial["segundo_texto"];
      $imagemUrl = $groupGraduationPresencial["imagem"]['url'];
      $imagemAlt = $groupGraduationPresencial["imagem"]['alt'];
    ?>


    <div class="graduation__body__wrapper">

      <div class="graduation__column__container">
        <div class="graduation__column">
          <a href="https://unijorge.edu.br/listagem-de-cursos/?firstCategoryId=10&&firstCategoryParentId=9&&secondCategoryId=16&&secondCategoryParentId=15" style="text-decoration: none" class="graduation__tab__title">Graduação Presencial</a>
          <div>
            <?php echo $texto ?>
          </div>
        </div>

        <div class="graduation__column image">
          <div class="graduation__video" overlay>
            <img src="<?php echo $imagemUrl; ?>" alt="<?php echo $imagemAlt; ?>">
          </div>
        </div>

        <div class="graduation__column w-100">
          <?php echo $texto2 ?>
        </div>

      </div>
    </div>

    <?php
      $vantagens = $groupGraduationPresencial['benefits'];
    ?>
    <div class="graduation__benefits" style="<?php if (!$vantagens) echo 'display: none;' ?>">
      <div class="graduation__benefits__wrapper">
        <div class="section-duvidas__title">
          <h1 class="title title--duvidas">
            ESCOLHA O PRESENCIAL UJ E TENHA MUITAS VANTAGENS:
          </h1>
        </div>
        <div class="graduation__benefits__content">
          <div class="graduation__benefits__content__column">
            <?php
              $index = 1;
              $final = sizeof($vantagens)/2;
              if (sizeof($vantagens) % 2 != 0) {
                $final += 1;
              }
            ?>
            <?php
              foreach($vantagens as $vantagem) :
                if($index <= $final) :
            ?>
              <div class="graduation__benefits__content__item">
                <span class="graduation__benefits__content__item__number"><?php echo $index ?></span>
                <p><?php echo $vantagem['texto'] ?></p>
              </div>
            <?php
                endif;
                $index++;
              endforeach;
            ?>
          </div>
          <div class="graduation__benefits__content__column">
            <?php
              $index = 1;
              $inicio = sizeof($vantagens)/2;
              if (sizeof($vantagens) % 2 != 0) {
                $inicio += 1;
              }
            ?>
            <?php
              foreach($vantagens as $vantagem) :
                if($index > $inicio) :
            ?>
              <div class="graduation__benefits__content__item">
                <span class="graduation__benefits__content__item__number"><?php echo $index ?></span>
                <p><?php echo $vantagem['texto'] ?></p>
              </div>
              <?php
                endif;
                $index++;
                endforeach;
              ?>
          </div>
        </div>
      </div>
    </div>
    <div class="graduation__allcourses">
      <a href="/listagem-de-cursos/?firstCategoryId=10&&firstCategoryParentId=9&&secondCategoryId=16&&secondCategoryParentId=15" class="graduation__button btn btn--pink">Conheça todos os cursos da <br>graduação presencial</a>
    </div>

  </div>

  <div class="graduation__body" data-tab-content="graduation-semi">
    <?php
      $groupGraduationSemiPresencial = get_field("graduacao_semipresencial");
      $texto = $groupGraduationSemiPresencial["texto"];
      $texto2 = $groupGraduationSemiPresencial["segundo_texto"];
      $imagemUrl = $groupGraduationSemiPresencial["imagem"]['url'];
      $imagemAlt = $groupGraduationSemiPresencial["imagem"]['alt'];
    ?>


    <div class="graduation__body__wrapper">

      <div class="graduation__column__container">
        <div class="graduation__column">
        <a href="https://unijorge.edu.br/listagem-de-cursos/?firstCategoryId=10&&firstCategoryParentId=9&&secondCategoryId=18&&secondCategoryParentId=15" style="text-decoration: none" class="graduation__tab__title">Graduação Semipresencial</a>
          <div>
            <?php echo $texto ?>
          </div>
        </div>

        <div class="graduation__column image">
          <div class="graduation__video" overlay>
            <img src="<?php echo $imagemUrl; ?>" alt="<?php echo $imagemAlt; ?>">
          </div>
        </div>

        <div class="graduation__column w-100">
          <?php echo $texto2 ?>
        </div>

      </div>
    </div>

    <?php
      $vantagens = $groupGraduationSemiPresencial['benefits'];
    ?>
    <div class="graduation__benefits" style="<?php if (!$vantagens) echo 'display: none;' ?>">
      <div class="graduation__benefits__wrapper">
        <div class="section-duvidas__title">
          <h1 class="title title--duvidas">
            ESCOLHA O SEMIPRESENCIAL UJ E TENHA MUITAS VANTAGENS:
          </h1>
        </div>
        <div class="graduation__benefits__content">
          <div class="graduation__benefits__content__column">
            <?php
              $index = 1;
              $final = sizeof($vantagens)/2;
              if (sizeof($vantagens) % 2 != 0) {
                $final += 1;
              }
            ?>
            <?php
              foreach($vantagens as $vantagem) :
                if($index <= $final) :
            ?>
              <div class="graduation__benefits__content__item">
                <span class="graduation__benefits__content__item__number"><?php echo $index ?></span>
                <p><?php echo $vantagem['texto'] ?></p>
              </div>
            <?php
                endif;
                $index++;
              endforeach;
            ?>
          </div>
          <div class="graduation__benefits__content__column">
            <?php
              $index = 1;
              $inicio = sizeof($vantagens)/2;
              if (sizeof($vantagens) % 2 != 0) {
                $inicio += 1;
              }
            ?>
            <?php
              foreach($vantagens as $vantagem) :
                if($index > $inicio) :
            ?>
              <div class="graduation__benefits__content__item">
                <span class="graduation__benefits__content__item__number"><?php echo $index ?></span>
                <p><?php echo $vantagem['texto'] ?></p>
              </div>
              <?php
                endif;
                $index++;
                endforeach;
              ?>
          </div>
        </div>
      </div>
    </div>
    <div class="graduation__allcourses">
      <a href="/listagem-de-cursos/?firstCategoryId=10&&firstCategoryParentId=9&&secondCategoryId=18&&secondCategoryParentId=15" class="graduation__button btn btn--pink">Conheça todos os cursos da <br>graduação semipresencial</a>
    </div>

  </div>

  <div class="graduation__body" data-tab-content="graduation-distancia">
    <?php
      $groupGraduationaDistancia = get_field("graduacao_a_distancia");
      $texto = $groupGraduationaDistancia["texto"];
      $texto2 = $groupGraduationaDistancia["segundo_texto"];
      $imagemUrl = $groupGraduationaDistancia["imagem"]['url'];
      $imagemAlt = $groupGraduationaDistancia["imagem"]['alt'];
    ?>


    <div class="graduation__body__wrapper">

      <div class="graduation__column__container">
        <div class="graduation__column">
          <a href="https://unijorge.edu.br/listagem-de-cursos/?firstCategoryId=10&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15" style="text-decoration: none" class="graduation__tab__title">Graduação a Distância</a>
          <div>
            <?php echo $texto ?>
          </div>
        </div>

        <div class="graduation__column image">
          <div class="graduation__video" overlay>
            <img src="<?php echo $imagemUrl; ?>" alt="<?php echo $imagemAlt; ?>">
          </div>
        </div>

        <div class="graduation__column w-100">
          <?php echo $texto2 ?>
        </div>

      </div>
    </div>

    <?php
      $vantagens = $groupGraduationaDistancia['benefits'];
    ?>
    <div class="graduation__benefits" style="<?php if (!$vantagens) echo 'display: none;' ?>">
      <div class="graduation__benefits__wrapper">
        <div class="section-duvidas__title">
          <h1 class="title title--duvidas">
            ESCOLHA O EAD UJ E TENHA MUITAS VANTAGENS:
          </h1>
        </div>
        <div class="graduation__benefits__content">
          <div class="graduation__benefits__content__column">
            <?php
              $index = 1;
              $final = sizeof($vantagens)/2;
              if (sizeof($vantagens) % 2 != 0) {
                $final += 1;
              }
            ?>
            <?php
              foreach($vantagens as $vantagem) :
                if($index <= $final) :
            ?>
              <div class="graduation__benefits__content__item">
                <span class="graduation__benefits__content__item__number"><?php echo $index ?></span>
                <p><?php echo $vantagem['texto'] ?></p>
              </div>
            <?php
                endif;
                $index++;
              endforeach;
            ?>
          </div>
          <div class="graduation__benefits__content__column">
            <?php
              $index = 1;
              $inicio = sizeof($vantagens)/2;
              if (sizeof($vantagens) % 2 != 0) {
                $inicio += 1;
              }
            ?>
            <?php
              foreach($vantagens as $vantagem) :
                if($index > $inicio) :
            ?>
              <div class="graduation__benefits__content__item">
                <span class="graduation__benefits__content__item__number"><?php echo $index ?></span>
                <p><?php echo $vantagem['texto'] ?></p>
              </div>
              <?php
                endif;
                $index++;
                endforeach;
              ?>
          </div>
        </div>
      </div>
    </div>
    <div class="graduation__allcourses">
      <a href="/listagem-de-cursos/?firstCategoryId=10&&firstCategoryParentId=9&&secondCategoryId=17&&secondCategoryParentId=15" class="graduation__button btn btn--pink">Conheça todos os cursos da <br>graduação à distância</a>
    </div>

  </div>

</section>

