<?php
  global $isTestEnvironment;
  $lyceymURL = $isTestEnvironment ? "https://homolog-uva-unijorge.lyceum.com.br/processo-seletivo/cadastro" : "https://sis.lyceum.com.br/processo-seletivo/cadastro"
?>

<section class="registration">
  <div class="registration__wrapper">
    <p class="registration__title">Escolha o curso que combina com você. São diversas opções em formatos flexíveis.</p>

    <div class="registration__search">
      <div class="registration__input">
        <form>
          <input data-search-course="" type="text" placeholder="O que você vai estudar?" />
          <button></button>
        </form>
      </div>

      <p class="registration__text">Você pode encontrar seu curso através:</p>

      <div class="tabs" data-active-tab="field">
        <div class="tab">
          <input type="radio" name="registration-tab" id="tab-field" checked />
          <label for="tab-field">Área de<br class="mobile-only" /> estudo</label>
        </div>

        <div class="tab">
          <input type="radio" name="registration-tab" id="tab-type" />
          <label for="tab-type">Tipos de<br class="mobile-only" /> cursos</label>
        </div>

        <div class="tab">
          <input type="radio" name="registration-tab" id="tab-modality" />
          <label for="tab-modality">Modalidade</label>
        </div>
      </div>

      <div class="tab-content" data-tab-content="field">
        <div class="registration__courses"> 
          <?php
            $studyAreasCategoryId = get_category_by_slug('areas-de-estudo')->term_id;
            $argsSubCategoriesStudyAreas = array('child_of' => $studyAreasCategoryId);
            $subCategoriesStudyAreas = get_categories($argsSubCategoriesStudyAreas);
          ?>
          <?php foreach($subCategoriesStudyAreas as $subCategorieStudyArea) : ?>
          <?php
            $categoryName = $subCategorieStudyArea->name;
            $numberCoursesCategory = $subCategorieStudyArea->count;
            $categoryId = $subCategorieStudyArea->term_id;
            $categoryParentStudyAreaId = get_category($subCategorieStudyArea->parent)->term_id;

            // Create a query for the category to determine the number of posts
            $cat_query = new WP_Query( 
              array( 
                'post_type' => 'cursos',
                'posts_per_page' => -1,
                'meta_query' => array(
                  array(
                    'key'      => 'campos_do_curso_curso_ativo',
                    'value'    => '1'
                  )
                ),
                'cat' => $categoryId
              ) 
            );
            $count = $cat_query->found_posts;
          ?>
          <a data-category-parent-id="<?php echo $categoryParentStudyAreaId;?>"
            data-filter-sub-category-id="<?php echo $categoryId; ?>" href="#" class="item">
            <p class="item__text"><?php echo $categoryName;?></p>
            <p class="item__number">
              <?php echo $count;//echo $numberCoursesCategory;?>
              cursos
            </p>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="tab-content" data-tab-content="type">
        <div class="registration__courses">
          <?php
            $typeProgramsCategoryId = get_category_by_slug('tipos-de-cursos')->term_id;
            $argsSubCategoriesTypePrograms = array('child_of' => $typeProgramsCategoryId);
            $subCategoriesTypePrograms = get_categories($argsSubCategoriesTypePrograms);
          ?>
          <?php foreach($subCategoriesTypePrograms as $subCategorieTypeProgram) : ?>
          <?php
            $categoryName = $subCategorieTypeProgram->name;
            $numberCoursesCategory = $subCategorieTypeProgram->count;
            $categoryId = $subCategorieTypeProgram->term_id;
            $categoryParentTypeProgramId = get_category($subCategorieTypeProgram->parent)->term_id;

            // Create a query for the category to determine the number of posts
            $cat_query = new WP_Query( 
              array( 
                'post_type' => 'cursos',
                'posts_per_page' => -1,
                'meta_query' => array(
                    array(
                      'key'      => 'campos_do_curso_curso_ativo',
                      'value'    => '1'
                    )
            			),
                        'cat' => $categoryId
            ) );
            $count = $cat_query->found_posts;

          ?>
          <a data-category-parent-id="<?php echo $categoryParentTypeProgramId;?>"
            data-filter-sub-category-id="<?php echo $categoryId; ?>" href="#" class="item">
            <p class="item__text"><?php echo $categoryName;?></p>
            <p class="item__number"><?php echo $count;//echo $numberCoursesCategory;?> cursos</p>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="tab-content" data-tab-content="modality">
        <div class="registration__courses">
          <?php
            $modalitiesCategoryId = get_category_by_slug('modalidades')->term_id;
            $argsSubCategoriesModalities = array('child_of' => $modalitiesCategoryId);
            $argsSubCategoriesModalities = get_categories($argsSubCategoriesModalities);
          ?>
          <?php foreach($argsSubCategoriesModalities as $subCategorieModality) : ?>
          <?php
            $categoryName = $subCategorieModality->name;
            $numberCoursesCategory = $subCategorieModality->count;
            $categoryId = $subCategorieModality->term_id;
            $categoryParentModalityId = get_category($subCategorieModality->parent)->term_id;

            // Create a query for the category to determine the number of posts
            $cat_query = new WP_Query( 
              array( 
                'post_type' => 'cursos', 
                'posts_per_page' => -1,
                'meta_query' => array(
                    array(
                      'key'      => 'campos_do_curso_curso_ativo',
                      'value'    => '1'
                    )
            			),
                'cat' => $categoryId
            ) );
            $count = $cat_query->found_posts;

          ?>
          <a data-category-parent-id="<?php echo $categoryParentModalityId;?>"
            data-filter-sub-category-id="<?php echo $categoryId; ?>" href="#" class="item">
            <p class="item__text"><?php echo $categoryName;?></p>
            <p class="item__number"><?php echo $count;//echo $numberCoursesCategory;?> cursos</p>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="registration__doubt">
        <p class="doubt__title">AINDA EM DÚVIDA?</p>

        <div class="doubt__links">
          <a href="https://transformauj.com.br/escolas/teste-de-orientacao-de-carreira/">Teste vocacional</a>
          <a href="https://admission.worka.love/chat/unijorge?utm_source=Site&utm_content=Site+UJ+-+Home&link_identification=8110&utm_medium=link">Teste de orientação<br class="mobile-only" /> de
            carreira</a>
        </div>
      </div>
    </div>

    <div class="registration__form">
      <p class="form__title">Faça sua inscrição:</p>

      <form method="POST" action="<?php echo $lyceymURL; ?>">
        <input type="hidden" name="et" value="5">
        <input type="hidden" name="codOferta" value="">

        <div class="form__select">
          <select required id="inscri-entrance" name="ingresso">
            <?php include 'get-entrance.php'; ?>
          </select>
        </div>

        <div class="form__select">
          <select required id="inscri-modality" name="modalidade" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__select">
          <select required id="inscri-campus" name="campus" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__select">
          <select required id="inscri-course" name="curso" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__select">
          <select required id="inscri-turn" name="turno" disabled="disabled">
            <option></option>
          </select>
        </div>

        <div class="form__buttons">
          <button type="button" class="btn btn--blue" name="inscri-submit" disabled>Continuar Inscrição</button>
          <button  class="btn btn--blue" type="button">
            Mais informações dos programas
            <a href="#informacoes" rel="modal:open"></a>
          </button>
        </div>

      </form>

    </div>
  </div>

</section>