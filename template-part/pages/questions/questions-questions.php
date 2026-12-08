<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
// $idPageHomeStudent = get_page_by_title('Home Alunos')->ID;
$commonQuestionsList = get_field('perguntas_frequentes');
// $commonQuestionsList = $groupSectionCommonQuestion['perguntas_frequentes'];
?>

<?php
$groupBanner = get_field('banner');
$bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
$bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
$bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
$bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
?>


<section class="questions">
  <div class="banner">
    <picture class="banner__image">
      <source media="(max-width:900px)" srcset="<?php echo $bannerImageMobileUrl; ?>">
      <source media="(min-width:900px)" srcset="<?php echo $bannerImageDesktopUrl; ?>">
      <img src="<?php echo $bannerImageDesktopUrl; ?>" alt="<?php echo $bannerImageDesktopAlt; ?>">
    </picture>

  </div>

  <div class="questions__body">
    <h1 class="questions__title">Perguntas<br /> frequentes</h1>

    <div class="questions__tabs" data-active-tab="questions-1">
      <input type="radio" name="questions-tab" id="questions-1" checked>
      <label class="questions__tab" for="questions-1">Acadêmico</label>

      <input type="radio" name="questions-tab" id="questions-2">
      <label class="questions__tab" for="questions-2">Bolsas, Descontos e Financiamento</label>

      <input type="radio" name="questions-tab" id="questions-3">
      <label class="questions__tab" for="questions-3">Empresas conveniadas</label>

      <input type="radio" name="questions-tab" id="questions-4">
      <label class="questions__tab" for="questions-4">Financeiro</label>

      <input type="radio" name="questions-tab" id="questions-5">
      <label class="questions__tab" for="questions-5">Inscrição e Matrícula</label>

      <input type="radio" name="questions-tab" id="questions-6">
      <label class="questions__tab" for="questions-6">Atendimento</label>

      <input type="radio" name="questions-tab" id="questions-7">
      <label class="questions__tab" for="questions-7">Metodologia e Infraestrutura</label>
    </div>
    <?php if ($commonQuestionsList) : ?>
      <div class="questions__accordion" data-tab-content="questions-1">
        <?php foreach ($commonQuestionsList as $commonQuestionItem) : ?>
          <?php
          $question = $commonQuestionItem['pergunta'];
          $answer = $commonQuestionItem['resposta'];
          $categoryQuestion = $commonQuestionItem['categoria']
          ?>
          <?php if ($categoryQuestion === 'academico') : ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $question; ?></p>
              <p class="accordion__text"><?php echo $answer; ?></p>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($commonQuestionsList) : ?>
      <div class="questions__accordion" data-tab-content="questions-2">
        <?php foreach ($commonQuestionsList as $commonQuestionItem) : ?>
          <?php
          $question = $commonQuestionItem['pergunta'];
          $answer = $commonQuestionItem['resposta'];
          $categoryQuestion = $commonQuestionItem['categoria']
          ?>
          <?php if ($categoryQuestion === 'financiamento') : ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $question; ?></p>
              <p class="accordion__text"><?php echo $answer; ?></p>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($commonQuestionsList) : ?>
      <div class="questions__accordion" data-tab-content="questions-3">
        <?php foreach ($commonQuestionsList as $commonQuestionItem) : ?>
          <?php
          $question = $commonQuestionItem['pergunta'];
          $answer = $commonQuestionItem['resposta'];
          $categoryQuestion = $commonQuestionItem['categoria']
          ?>
          <?php if ($categoryQuestion === 'empresas') : ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $question; ?></p>
              <p class="accordion__text"><?php echo $answer; ?></p>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($commonQuestionsList) : ?>
      <div class="questions__accordion" data-tab-content="questions-4">
        <?php foreach ($commonQuestionsList as $commonQuestionItem) : ?>
          <?php
          $question = $commonQuestionItem['pergunta'];
          $answer = $commonQuestionItem['resposta'];
          $categoryQuestion = $commonQuestionItem['categoria']
          ?>
          <?php if ($categoryQuestion === 'financeiro') : ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $question; ?></p>
              <p class="accordion__text"><?php echo $answer; ?></p>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($commonQuestionsList) : ?>
      <div class="questions__accordion" data-tab-content="questions-5">
        <?php foreach ($commonQuestionsList as $commonQuestionItem) : ?>
          <?php
          $question = $commonQuestionItem['pergunta'];
          $answer = $commonQuestionItem['resposta'];
          $categoryQuestion = $commonQuestionItem['categoria']
          ?>
          <?php if ($categoryQuestion === 'inscricao') : ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $question; ?></p>
              <p class="accordion__text"><?php echo $answer; ?></p>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($commonQuestionsList) : ?>
      <div class="questions__accordion" data-tab-content="questions-6">
        <?php foreach ($commonQuestionsList as $commonQuestionItem) : ?>
          <?php
          $question = $commonQuestionItem['pergunta'];
          $answer = $commonQuestionItem['resposta'];
          $categoryQuestion = $commonQuestionItem['categoria']
          ?>
          <?php if ($categoryQuestion === 'atendimento') : ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $question; ?></p>
              <p class="accordion__text"><?php echo $answer; ?></p>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($commonQuestionsList) : ?>
      <div class="questions__accordion" data-tab-content="questions-7">
        <?php foreach ($commonQuestionsList as $commonQuestionItem) : ?>
          <?php
          $question = $commonQuestionItem['pergunta'];
          $answer = $commonQuestionItem['resposta'];
          $categoryQuestion = $commonQuestionItem['categoria']
          ?>
          <?php if ($categoryQuestion === 'metodologia') : ?>
            <div class="accordion__item">
              <p class="accordion__title"><?php echo $question; ?></p>
              <p class="accordion__text"><?php echo $answer; ?></p>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<style>
  div.questions__tabs > label.questions__tab{
    padding: 5px 20px;
    font-size: 20px;
    line-height: 20px;
  }
</style>