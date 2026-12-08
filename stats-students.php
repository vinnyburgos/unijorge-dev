<?php
  $tileSliderPrincipal = get_field('tile_slider_principal');
?>
<?php if($tileSliderPrincipal) : ?>
<section class="modal-warning">
  <div class="box">
    <div class="box__title"><?php echo $tileSliderPrincipal['titulo'];?></div>
    <div class="box__description"><?php echo $tileSliderPrincipal['descricao'];?></div>
    <div class="box__button"><a href="<?php echo $tileSliderPrincipal['link'];?>" target="_blank">Saiba mais</a></div>
  </div>
</section>
<?php endif;?>

<!-- <section class="stats stats--students">
  <div class="stats__events-slides">
    <div class="swiper swiper3">
      <div class="swiper-wrapper">
        <div class="stats__events-slides__item swiper-slide">
          <div class="stats__calendar">
            <p class="calendar__title">Calendário acadêmico 2021.02</p>
            <p class="calendar__date">01/junho</p>
            <p class="calendar__text">
              Início do período do limite de entrega de trabalhos/atividades referentes à avaliação A3
            <p>
          </div>

          <div class="points">
            <div class="left swiper-button-prev swiper-button-prev2"></div>
            <div class="right swiper-button-next swiper-button-next2"></div>
          </div>
        </div>

        <div class="stats__events-slides__item swiper-slide">
          <div class="stats__calendar">
            <p class="calendar__title">Calendário acadêmico 2021.02</p>
            <p class="calendar__date">05/junho</p>
            <p class="calendar__text">
              Prazo final de entrega do estágio e TCC | Término para a entrega das Atividades Complementares, somente para os prováveis
              formandos 2021.1
            <p>
          </div>

          <div class="points">
            <div class="left swiper-button-prev swiper-button-prev2"></div>
            <div class="right swiper-button-next swiper-button-next2"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->