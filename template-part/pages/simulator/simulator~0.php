<?php
   $groupBanner = get_field('banner');
   $imagemDesktopUrl = $groupBanner['banner_desktop']['url'];
   $imagemDesktopAlt = $groupBanner['banner_desktop']['alt'];
   $imagemMobileUrl = $groupBanner['banner_mobile']['url'];
   $imagemMobileAlt = $groupBanner['banner_mobile']['alt'];
?>
<section class="banner">
  <img class="banner__image desktop-only" src="<?php echo $imagemDesktopUrl; ?>"
    alt="<?php echo $imagemDesktopAlt; ?>" />
  <img class="banner__image mobile-only" src="<?php echo $imagemMobileUrl; ?>" alt="<?php echo $imagemMobileAlt; ?>" />
</section>

<section class="simulator">
  <?php
    $groupIntro = get_field("introducao");
    $titleIntro = $groupIntro['titulo_intro'];
    $textIntro = $groupIntro['texto_intro'];
  ?>
  <div class="simulator__body">
    <div>
      <h1 class="simulator__title">
        <?php echo $titleIntro; ?>
      </h1>

      <p class="simulator__paragraph">
        <?php echo $textIntro; ?>
      </p>
    </div>

    <?php
      $groupForm = get_field("textos_formulario");
      $titleForm = $groupForm['titulo_formulario'];
      $subtitleForm = $groupForm['subtitulo_formulario'];
    ?>
    <div class="simulator__simule">
      <!-- <form class="simulator__form" name="simulator">
        <p class="form__title">
          <?php // echo $titleForm; ?>
        </p>
        <p class="form__paragraph">
          <?php // echo $subtitleForm; ?>
        </p>
        <div class="simulator__form-flex">
          <div>
            <select required name="simulator-modality">
              <option>Modalidade</option>
            </select>
          </div>

          <div>
            <select required>
              <option>Tipos de Programa</option>
            </select>
          </div>

          <div>
            <select required name="simulator-campus">
              <option>Campus</option>
            </select>
          </div>

          <div>
            <select required name="simulator-turn">
              <option>Turno</option>
            </select>
          </div>

          <div>
            <select required>
              <option>Curso de Interesse</option>
            </select>
          </div>

          <div>
            <select required>
              <option>Forma de ingresso</option>
            </select>
          </div>

          <div>
            <input required type="text" placeholder="Nome Completo">
          </div>

          <div>
            <input required type="email" placeholder="E-mail">
          </div>

          <div>
            <input required type="text" placeholder="CPF">
          </div>

          <div>
            <input required type="tel" placeholder="Celular">
          </div>
        </div>

        <div class="simulator__check">
          <input required type="checkbox" id="simulator-check" />
          <label for="simulator-check">Li e aceito os <a href="#">termos de uso e política de dados</a> da Unijorge.</label>
        </div>

        <button class="simulator__button btn btn--newBlue" name="simulator-submit" >Descobrir meu desconto</button>
      </form> -->
      <div id="my-div">
        <iframe src="https://web.unijorge.edu.br/simuladordedesconto/" id="my-iframe" scrolling="no"></iframe>
      </div>
    </div>

    <div class="simulator__sucess">
      <div class="sucess__wrapper">
        <p class="sucess__title">Parabéns!</p>
        <p class="sucess__text">Com a sua aprovação (Forma de Inscrição), você pode estudar (Curso escolhido) no (Campus
          Escolhido e Turno), com um desconto esclusivo:</p>

        <div class="box">
          <!-- <div class="box__item">
            <p class="box__number">
              <span>R$</span>99
            </p>

            <p class="box__text">Na primeira mensalidade</p>
          </div> -->

          <div class="box__item">
            <p class="box__number">90%<span>Na 1°<br />mensalidade</span></p>

            <p class="box__text">
              Valor da mensalidade com desconto: R$ 0000,00
            </p>
          </div>

          <div class="box__item ">
            <p class="box__number box__number--diff">40%<span>Nas<br />demais</span></p>

            <p class="box__text">
              Valor da mensalidade com desconto: R$ 0000,00
            </p>
          </div>
        </div>

        <div class="box__links">
          <a href="#" class="box__link btn btn--newBlue">Fazer minha inscrição</a>
        </div>

      </div>
    </div>
  </div>

  <?php get_template_part('course-suggestions-simulator')?>

</section>