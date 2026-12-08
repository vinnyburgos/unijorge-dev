<section class="payment-offers">
  <div class="banner">
    <?php
    $groupBanner = get_field('banner');
    $bannerDesktop = $groupBanner['banner_desktop'];
    $bannerDesktopUrl = $bannerDesktop['url'];
    $bannerDesktopAlt = $bannerDesktop['alt'];
    $bannerMobile = $groupBanner['banner_mobile'];
    $bannerMobileUrl = $bannerMobile['url'];
    $bannerMobileAlt = $bannerMobile['alt'];
    ?>
    <picture class="banner__image">
      <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl; ?>">
      <img src="<?php echo $bannerMobileUrl; ?>" alt="<?php echo $bannerMobileAlt; ?>">
    </picture>
  </div>

  <div class="payment-offers__body">
    <div>
      <?php $title = get_field('titulo'); ?>
      <h1 class="payment-offers__title"><?php echo $title; ?></h1>
    </div>
  </div>

  <div class="payment-offers__box">
    <div class="payment-offers__tabs payment-offers__tabs--scroll"
      data-active-tab="payments-offers-atendimento-virtual">

      <input type="radio" name="payment-offers-attendance" id="payments-offers-telefones-e-ramais" checked />
      <label class="payment-offers__tab" for="payments-offers-telefones-e-ramais">Telefones<br />e Ramais</label>
      <h3 style="display: none;">Telefones e Ramais</h3>

      <input type="radio" name="payment-offers-attendance" id="payments-offers-central-de-atendimento" />
      <label class="payment-offers__tab" for="payments-offers-central-de-atendimento">Central
        de<br />Atendimento</label>
      <h3 style="display: none;">Central de Atendimento</h3>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-telefones-e-ramais">
      <?php
      $groupTelephonesBranches = get_field('aba_telefones_e_ramais');
      $campusList = $groupTelephonesBranches['campus'];
      ?>
      <div class="payment-offers__accordion">
        <?php foreach ($campusList as $campusItem) : ?>
          <div class="accordion__item">
            <?php
            $campusName = $campusItem['nome_do_campus'];
            $campusContactList = $campusItem['contato'];
            ?>
            <p class="accordion__title"><?php echo $campusName; ?></p>

            <div class="accordion__content">
              <div class="payment-offers__numbers">
                <?php foreach ($campusContactList as $campusContactItem) : ?>
                  <?php
                  $localCampusName = $campusContactItem['local'];
                  $localCampusNumbersList = $campusContactItem['numero'];
                  ?>
                  <div class="numbers__item">
                    <p class="payment-offers__paragraph"><?php echo $localCampusName; ?></p>
                    <?php foreach ($localCampusNumbersList as $campusNumber) : ?>
                      <?php $number = $campusNumber['texto']; ?>
                      <p class="payment-offers__paragraph"><b class="low"><?php echo $number; ?></b></p>
                    <?php endforeach; ?>
                  </div>
                <?php endforeach; ?>

              </div>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    </div>

    <div class="payment-offers__content" data-tab-content="payments-offers-central-de-atendimento">
      <div class="full">
        <?php
        $groupCallCenter = get_field('aba_central_de_atendimento');
        $contentCallCenter = $groupCallCenter['conteudo'];
        ?>
        <?php echo $contentCallCenter; ?>

        <?php
        $btnCallCenter = $groupCallCenter['botao'];
        $btnCallCenterText = $btnCallCenter['texto'];
        $btnCallCenterUrl = $btnCallCenter['link'];
        ?>
        <a href="<?php echo $btnCallCenterUrl; ?>" target="_blank"
          class="payment-offers__button btn btn--newBlue"><?php echo $btnCallCenterText; ?></a>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const box = document.querySelector('.payment-offers__box');
  if (!box) return;

  const name = 'payment-offers-attendance';
  const radios = box.querySelectorAll('input[name="' + name + '"]');
  const panes  = box.querySelectorAll('.payment-offers__content');

  function showFor(radio) {
    // Esconde todos os panes
    panes.forEach(p => p.classList.add('hide'));
    // Mostra apenas o pane correspondente ao radio.id
    const pane = box.querySelector('.payment-offers__content[data-tab-content="' + radio.id + '"]');
    if (pane) pane.classList.remove('hide');
  }

  // Inicializa: usa a aba já marcada, ou a primeira se nenhuma estiver marcada
  const checked = box.querySelector('input[name="' + name + '"]:checked') || radios[0];
  if (checked) {
    // roda no próximo frame para garantir que qualquer script que esconda tudo rode antes
    requestAnimationFrame(() => showFor(checked));
  }

  // Troca de abas: sempre mantém só um pane visível
  radios.forEach(radio => {
    radio.addEventListener('change', () => showFor(radio));
  });
});
</script>

