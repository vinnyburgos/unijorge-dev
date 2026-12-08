<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <?php
    $groupBanner = get_field('banner');
    $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerDesktopAltText = $groupBanner['banner_desktop']['alt'];
    $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
  ?>
  <picture class="template__banner">
    <source media="(max-width:900px)" srcset="<?php echo $bannerDesktopUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerMobileUrl;?>">
    <img src="<?php echo $bannerDesktopUrl;?>" alt="<?php echo $bannerDesktopAltText;?>">
  </picture>

  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>

    <?php the_field('conteudo');?>
    <?php
      $tableTaxServicesPresential = get_field('tabela_taxa_de_servico');
      $headTableTaxServicesPresential = $tableTaxServicesPresential['header'];
      $bodyTableTaxServicesPresential = $tableTaxServicesPresential['body'];
    ?>
    <div class="template__flex">
      <div class="template__table">
        <table style="width: 381px">
          <tr>
            <?php foreach($headTableTaxServicesPresential as $headTableTaxServicesPresentialItem) : ?>
            <?php
              $text = $headTableTaxServicesPresentialItem['c'];
            ?>
            <th><?php echo $text;?></th>
            <?php endforeach; ?>
          </tr>
          <?php foreach($bodyTableTaxServicesPresential as $bodyTableTaxServicesPresentialItem) : ?>
          <tr>
            <?php foreach($bodyTableTaxServicesPresentialItem as $bodyTableTaxServicesPresentialItem2) : ?>
            <?php
              $text = $bodyTableTaxServicesPresentialItem2['c'];
            ?>
            <td><?php echo $text;?></td>
            <?php endforeach;?>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
      <?php
        $tableDigitalDocuments = get_field('tabela_documentos_digitais');
        $headTableDigitalDocuments = $tableDigitalDocuments['header'];
        $bodyTableDigitalDocuments = $tableDigitalDocuments['body'];
      ?>
      <div class="template__table">
        <table style="width: 381px">
          <tr>
            <?php foreach($headTableDigitalDocuments as $headTableDigitalDocumentsItem) : ?>
            <?php
              $text = $headTableDigitalDocumentsItem['c'];
            ?>
            <th><?php echo $text;?></th>
            <?php endforeach; ?>
          </tr>
          <?php foreach($bodyTableDigitalDocuments as $bodyTableDigitalDocumentsItem) : ?>
          <tr>
            <?php foreach($bodyTableDigitalDocumentsItem as $bodyTableDigitalDocumentsItem2) : ?>
            <?php
              $text = $bodyTableDigitalDocumentsItem2['c'];
            ?>
            <td><?php echo $text;?></td>
            <?php endforeach;?>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </div>
</section>