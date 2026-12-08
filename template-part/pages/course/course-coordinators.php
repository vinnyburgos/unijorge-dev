<?php
$fieldsModality = $args['fieldsModality'];
$coordinator = $fieldsModality['coordenadores'];
$pathToImages = get_template_directory_uri() . '/dist/images/';
?>
<div class="course-coordinators">
  <div class="course-coordinators__item">
    <p class="item__label">coordenação</p>
    <?php if($coordinator['campipolo_do_coordenador']) : ?>
    <p class="item__title"><?php echo $coordinator['campipolo_do_coordenador'];?></p>
    <?php endif; ?>
    <?php if($coordinator['foto_do_coordenador']) : ?>
    <img class="item__image" src="<?php echo $coordinator['foto_do_coordenador']['url'];?>"
      alt="<?php echo $coordinator['nome_do_coordenador'];?>">
    <?php endif; ?>
    <?php if(!$coordinator['foto_do_coordenador']) : ?>
    <img class="item__image" src="<?php echo $pathToImages . 'placeholder-images/coordenador.jpg';?>"
      alt="<?php echo $coordinator['nome_do_coordenador'];?>">
    <?php endif; ?>
    <div class="item__infos">
      <?php if($coordinator['nome_do_coordenador']) : ?>
      <div class="item__info">
        <span>Professor(a):</span>
        <p><?php echo $coordinator['nome_do_coordenador'];?></p>
      </div>
      <?php endif; ?>
      <?php if($coordinator['email_do_coordenador']) : ?>
      <div class="item__info">
        <span>E-mail:</span>
        <a href="mailto:<?php echo $coordinator['email_do_coordenador'];?>">
          <?php echo $coordinator['email_do_coordenador'];?>
        </a>
      </div>
      <?php endif;?>
      <?php if($coordinator['horario_de_atendimento']) : ?>
      <div class="item__info">
        <span>Horário de atendimento:</span>
        <p><?php echo $coordinator['horario_de_atendimento'];?></p>
      </div>
      <?php endif;?>
    </div>
  </div>
</div>

<style>
  @media (min-width: 900px) {
    .course-coordinators__item .item__image img {
        width: 100%;
        max-width: 232px;
        max-height: 370px;
        height: auto;
        object-fit: cover;
    }
}
</style>