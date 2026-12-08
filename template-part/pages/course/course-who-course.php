<?php
  $fieldPresential = $args['fieldsModality'];
  $texts = $args['fieldsModality']['texto_sobre_diferenciais_e_mercado_de_trabalho'];
?>
<?php if($texts): ?>
<div class="differentials <?php echo $fieldPresential['inscricoes_abertas'] ? '': 'mt-1';?>">
  <?php if($texts) : ?>
  <?php foreach ($texts as $text) : ?>
  <div class="differentials__block">
    <p class="differentials__title"><?php echo $text['titulo'];?></p>

    <div class="differentials__content">
      <?php if($text['possui_iconeimagem']) : ?>
      <img class="differentials__image <?php echo $text['alinhado_a'] === 'direita' ? 'right bottom' : 'left top';?>"
        src="<?php echo $text['imagem']['url'];?>" alt="<?php echo $text['imagem']['alt'];?>">
      <?php endif; ?>

      <p class="differentials__text <?php echo strlen($text['descricao']) >= 220 ? 'differentials__text--fade' : '';?>">
        <?php echo $text['descricao'];?>
        <?php if(strlen($text['descricao']) >= 220) : ?>
        <span>Leia mais +</span>
        <?php endif;?>
      </p>
    </div>
  </div>

  <?php endforeach; ?>
  <?php endif;?>
</div>
<?php endif;?>