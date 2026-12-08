<div class="course-coordinators">
  <?php for ($i=1; $i <=4 ; $i++) { ?>
    <div class="course-coordinators__item">
      <p class="item__label">coordenação</p>
      <p class="item__title">Paralela</p>

      <img class="item__image" src="<?php echo $pathToImages . 'course-mock/coordinator.png'?>" alt="Coordenador(a) Imagem">

      <div class="item__infos">
        <div class="item__info">
          <span>Professor:</span>
          <p>Me. Patrícia Lordello</p>
        </div>

        <div class="item__info">
          <span>E-mail:</span>
          <a href="#">Me. Patrícia Lordello</a>
        </div>

        <div class="item__info">
          <span>Horário de atendimento:</span>
          <p>Quarta-feira: 10h às 12h</p>
        </div>
      </div>
    </div>
  <?php } ?>
</div>
