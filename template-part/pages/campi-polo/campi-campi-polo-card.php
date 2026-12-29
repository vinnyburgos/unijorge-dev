<?php
  $campiPoloFeaturedImageData = get_field('foto_de_destaque');
  $campiPoloFeaturedImageDataDefault = get_template_directory_uri() . '/dist/images/header_logo.svg';
  $campiPoloName = $post->post_title;
  $campiPoloAddress = get_field('endereco');
  $type = function_exists('uj_campi_polo_type_label') ? uj_campi_polo_type_label(get_the_ID()) : get_field('tipo');
  $campiPoloContactList = get_field('contato');
  $campiPoloLinkGoogleMaps = get_field('link_no_google_maps');
  $structureArchive = get_field('arquivo_de_estrutura');
?>
<div class="campi__item">
  <?php if($campiPoloFeaturedImageData) : ?>
  <div class="item__image ">
    <img src="<?php echo $campiPoloFeaturedImageData['url'];?>" alt="<?php echo $campiPoloName;?>">
  </div>
  <?php endif; ?>
  <?php if(!$campiPoloFeaturedImageData) : ?>
  <!-- <div class="item__image item__image item__image--default">
    <img src="// echo $campiPoloFeaturedImageDataDefault;?>" alt="// echo $campiPoloName;?>">
  </div> -->
  <?php endif; ?>
  <!-- <a href="#" class="item__link">Ver fotos</a> -->


  <p class="item__name">
    <span class="item__name__type"><?php echo  ucwords($type);?></span><br>
    <span class="item__name__name"><?php echo $campiPoloName;?></span>
    <h4 style="display: none;"><?php echo $campiPoloName;?></h4>
  </p>

  <div class="item__info item__info--address">
    <p class="info__title">Endereço:</p>
    <p class="info__text"><?php echo $campiPoloAddress;?></p>
  </div>

  <div class="item__info item__info--contact">
    <p class="info__title">Contato:</p>
    <p class="info__text">
      <?php $countNumbers = 0; ?>
      <?php foreach($campiPoloContactList as $campiPoloContact) : ?>
      <?php foreach($campiPoloContact as $contactText) : ?>
      <?php $numberContacts = count($campiPoloContactList); ?>
      <?php $countNumbers++;?>
      <?php echo $contactText;?>
      <?php echo $countNumbers >= $numberContacts ? ' ' : ' | '; ?>
      <?php endforeach;?>
      <?php endforeach;?>
    </p>
  </div>

  <div class="item__buttons">
    <?php if($structureArchive):?>
    <a class="item__structure-archive" download href="<?php echo $structureArchive['url'];?>">Ver estrutura</a>
    <?php endif; ?>
    <!-- <a target="_blank" href=" echo $campiPoloLinkGoogleMaps;?>" class="item__map">Ver no mapa</a> -->
    <a href="#informacoes" rel="modal:open" class="item__button btn btn--newBlue">Solicitar informações</a>
  </div>
</div>
