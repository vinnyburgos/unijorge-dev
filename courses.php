<?php
$firstCategoryParentId = (int)$_GET['firstCategoryParentId'];
$firstCategoryId = (int)$_GET['firstCategoryId'];
$secondCategoryParentId = (int)$_GET['secondCategoryParentId'];
$secondCategoryId = (int)$_GET['secondCategoryId'];
?>
<section class="courses">
  <div class="courses__top">
    <div class="top__wrapper">
      <div class="courses__tabs tabs" data-active-tab="courses-1">
        <div class="courses__tab">
          <input type="radio" name="courses-tab" data-category-id="" id="tab-courses-1" checked />
          <label for="tab-courses-1">
            <img src="<?php echo $pathToImages ?>courses/todas-as-areas.png">
            Todas as<br /> áreas
          </label>
        </div>
        <?php
          $studyAreaCategoryId = get_category_by_slug('areas-de-estudo')->term_id;
          $categories = get_categories( array(
            'orderby' => 'name',
            'order'   => 'ASC',
            'parent' => $studyAreaCategoryId,
          ));
          $count = 2;
          foreach($categories as $category) :
            $categoryParentId = get_category($category->parent)->term_id;
        ?>
        <div class="courses__tab">
          <input type="radio" name="courses-tab" data-category-parent-id="<?php echo $categoryParentId;?>"
            data-category-id="<?php echo $category->term_id;?>" id="tab-courses-<?php echo $count;?>" />
          <label for="tab-courses-<?php echo $count;?>">
            <img src="<?php echo $pathToImages ?>courses/<?php echo $category->term_id;?>.png">
            <?php echo $category->name; ?>
          </label>
        </div>
        <?php $count++; endforeach;?>
      </div>

      <div class="courses__filters">
        <div class="courses__filter courses__filter--search">
          <div class="filter__input filter__input--search">
            <input type="text" id="courses-search" placeholder="Buscando o curso que deseja" />
            <div class="filter__button filter__button--search active"></div>
            <div class="filter__button filter__button--clear"></div>
          </div>
        </div>

        <div class="courses__filter">
          <p class="filter__text">Tipo de programa</p>

          <div class="filter__input">
            <select name="type-program" class="filter__input__type-program">
              <option value="" class="mobile-only">Tipo de programa</option>
              <option value="" class="desktop-only">Qualquer</option>
              <?php
                $categorieTypeProgramsId = get_category_by_slug('tipos-de-cursos')->term_id;
                $categoriesTypePrograms = get_categories(array('child_of' => $categorieTypeProgramsId, 'hide_empty' => 1));
              ?>
              <?php foreach($categoriesTypePrograms as &$category) : ?>
                <?php if (trim(uj_plain_text($category->name)) === 'Extensão') continue; ?>
                <option data-category-parent-id="<?php echo $categorieTypeProgramsId;?>" data-category-id="<?php echo $category->term_id;?>" value="<?php echo $category->term_id;?>" class="dynamic-item">
                  <?php echo uj_plain_text($category->name);?>
                </option>
              <?php endforeach;?>
            </select>
          </div>
        </div>

    <div class="courses__filter">
          <p class="filter__text">Modalidade do curso</p>
          <?php
            $categorieModalitiesId = get_category_by_slug('modalidades')->term_id;
            $categoriesModalities = get_categories(array('child_of' => $categorieModalitiesId, 'hide_empty' => 1));
          ?>
          <div class="filter__input">
            <select name="modality" class="filter__input__modality">
              <option value="" class="mobile-only">Modalidade</option>
              <option value="" class="desktop-only">Qualquer</option>
              <?php foreach($categoriesModalities as &$category) : ?>
                <option data-category-parent-id="<?php echo $categorieModalitiesId;?>" data-category-id="<?php echo $category->term_id;?>" value="<?php echo $category->term_id;?>" class="hideable">
                  <?php echo uj_plain_text($category->name);?>
                </option>
              <?php endforeach;?>
            </select>
          </div>
        </div>

        <div class="courses__filter">
          <p class="filter__text">Campi/Unidades</p>

          <div class="filter__input">
            <?php
              $argsCampiPolo = array(
                'post_type' => 'campi-polos',
                'posts_per_page'=> -1,
                'post_status' => array( 'publish'),
                'orderby'=>'title',
                'order'=>'ASC'
              );
              $result = new WP_Query($argsCampiPolo);
            ?>
            <select name="campi-polo" class="filter__input__campi-polo">
              <option value="" class="mobile-only">Campi/Unidades</option>
              <option value="" class="desktop-only">Qualquer</option>
              <?php while ( $result->have_posts() ) : $result->the_post(); ?>
                <option value="<?php the_ID(); ?>"><?php echo uj_plain_text(get_the_title()); ?></option>
              <?php endwhile; ?>
              <?php wp_reset_postdata(); ?>
            </select>
          </div>
        </div>

        <div class="courses__filter desktop-only">
          <p class="filter__text">Ordenar por</p>

          <div class="filter__input">
            <select class="filter__input__order">
              <option value="">Qualquer</option>
              <option value="alphabetic">Ordem Alfabética</option>
            </select>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="courses__list">
    <div class="courses__list__loader loader loader--hide"></div>
    <div class="list__grid">
    </div>
  </div>
</section>




<!-- criação de cta inscreva-se temporariamente, até descobrir a falha vin -->
<script>
  function adicionarBotoesInscricao() {
    const container = document.querySelector('.courses__list');
    if (!container) return;

    const HREF_INSCRICAO = 'https://app.unijorge.edu.br/inscricao/Home/IndexLab';

    const processarCards = () => {
      const courses = container.querySelectorAll('.list__course');

      courses.forEach(course => {
        const buttonWrapper = course.querySelector('.course__buttons');
        if (!buttonWrapper) return;

        // Verifica se já não inseriu o botão antes para evitar duplicação
        const jaExisteInscricao = buttonWrapper.querySelector('#btn_inscreva-se_lista-de-cursos');
        if (jaExisteInscricao) return;

        const aboutBtn = buttonWrapper.querySelector('a.course__button.about');
        const totalButtons = buttonWrapper.querySelectorAll('a.course__button');

        // Se houver apenas 1 botão e ele for o 'about'
        if (aboutBtn && totalButtons.length === 1) {
          const novoBotao = document.createElement('a');
          novoBotao.className = 'course__button';
          novoBotao.id = 'btn_inscreva-se_lista-de-cursos';
          novoBotao.href = HREF_INSCRICAO;
          novoBotao.textContent = 'Inscreva-se';

          // Insere o novo botão logo após o botão "about"
          aboutBtn.insertAdjacentElement('afterend', novoBotao);
        }
      });
    };

    // Executa uma vez de imediato
    processarCards();

    // Observa inserções dinâmicas de novos cards dentro de .courses__list
    const observer = new MutationObserver(() => {
      processarCards();
    });

    observer.observe(container, {
      childList: true,
      subtree: true
    });
  }

  // Inicializa quando o DOM estiver pronto
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', adicionarBotoesInscricao);
  } else {
    adicionarBotoesInscricao();
  }
</script>

<!-- filtra as opções de campi/unidades conforme a modalidade escolhida -->
<script>
  (function () {
    var SELECT_MODALITY = '.filter__input__modality';
    var SELECT_TYPE_PROGRAM = '.filter__input__type-program';
    var SELECT_CAMPI = '.filter__input__campi-polo';

    var campiCache = null; // todas as opções originais
    var requestId = 0;

    function getCampiSelect() {
      return document.querySelector(SELECT_CAMPI);
    }

    function normalizeKey(text) {
      return (text || '')
        .toString()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '') // remove acentos
        .replace(/[\s\-_.]+/g, '') // remove espaços, hífens, etc.
        .toLowerCase()
        .trim();
    }

    function getSelectedOptionKey(selector) {
      var select = document.querySelector(selector);
      if (!select) return '';

      var option = select.options[select.selectedIndex];
      if (!option || option.value === '') return '';

      return normalizeKey(option.textContent);
    }

    // "Pós-graduação" + "On-line" => exibe TODOS os campi/unidades
    function showAllCampi() {
      var select = document.querySelector(SELECT_TYPE_PROGRAM);
      var modality = document.querySelector(SELECT_MODALITY);
      if (!select || !modality) return false;

      var typeProgramKey = getSelectedOptionKey(SELECT_TYPE_PROGRAM);
      var modalityKey = getSelectedOptionKey(SELECT_MODALITY);

      return typeProgramKey === 'posgraduacao' && modalityKey === 'online';
    }

    function getModalityValue() {
      var modality = document.querySelector(SELECT_MODALITY);
      return modality ? modality.value : '';
    }

    function storeOriginalOptions() {
      if (campiCache) return;

      var campiSelect = getCampiSelect();
      if (!campiSelect) return;

      campiCache = Array.prototype.slice.call(campiSelect.options)
        .filter(function (option) {
          return option.value !== '';
        })
        .map(function (option) {
          return { id: option.value, title: option.textContent.trim() };
        });
    }

    function renderCampiOptions(items, preserveSelection) {
      var campiSelect = getCampiSelect();
      if (!campiSelect) return;

      var previousValue = preserveSelection ? campiSelect.value : '';

      campiSelect.innerHTML = '';

      var mobileOption = document.createElement('option');
      mobileOption.value = '';
      mobileOption.className = 'mobile-only';
      mobileOption.textContent = 'Campi/Unidades';
      campiSelect.appendChild(mobileOption);

      var desktopOption = document.createElement('option');
      desktopOption.value = '';
      desktopOption.className = 'desktop-only';
      desktopOption.textContent = 'Qualquer';
      campiSelect.appendChild(desktopOption);

      if (!items.length) {
        var emptyOption = document.createElement('option');
        emptyOption.value = '';
        emptyOption.disabled = true;
        emptyOption.textContent = 'Nenhuma unidade disponível';
        campiSelect.appendChild(emptyOption);
      }

      items.forEach(function (item) {
        var option = document.createElement('option');
        option.value = item.id;
        option.textContent = item.title;
        campiSelect.appendChild(option);
      });

      var hasPrevious = items.some(function (item) {
        return String(item.id) === String(previousValue);
      });

      campiSelect.value = hasPrevious ? previousValue : '';
    }

    function loadCampiByModality(modality, preserveSelection) {
      var campiSelect = getCampiSelect();
      if (!campiSelect) return;

      var currentRequest = ++requestId;

      // Pós-graduação + On-line: lista completa de campi/unidades
      if (showAllCampi()) {
        storeOriginalOptions();
        renderCampiOptions(campiCache || [], preserveSelection);
        return;
      }

      if (!modality) {
        storeOriginalOptions();
        renderCampiOptions(campiCache || [], preserveSelection);
        return;
      }

      var formData = new FormData();
      formData.append('action', 'get_campi_by_modality');
      formData.append('modality', modality);

      fetch(WPAJAX.ajaxUrl, {
          method: 'POST',
          body: formData,
          credentials: 'same-origin'
        })
        .then(function (response) {
          return response.json();
        })
        .then(function (data) {
          if (currentRequest !== requestId) return;
          renderCampiOptions(Array.isArray(data) ? data : [], preserveSelection);
        })
        .catch(function () {});
    }

    // capture: true garante que o reset do campi aconteça antes dos
    // listeners que disparam o AJAX principal da listagem de cursos
    document.addEventListener('change', function (event) {
      if (!event.target.closest(SELECT_MODALITY)) return;

      var campiSelect = getCampiSelect();
      if (campiSelect) campiSelect.value = '';

      storeOriginalOptions();
      loadCampiByModality(event.target.value);
    }, true);

    // ao trocar o tipo de programa, reavalia a lista de campi/unidades
    document.addEventListener('change', function (event) {
      if (!event.target.closest(SELECT_TYPE_PROGRAM)) return;

      storeOriginalOptions();
      loadCampiByModality(getModalityValue(), true);
    }, true);

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', storeOriginalOptions);
    } else {
      storeOriginalOptions();
    }
  })();
</script>
<!-- criação de cta inscreva-se temporariamente, até descobrir a falha vin -->