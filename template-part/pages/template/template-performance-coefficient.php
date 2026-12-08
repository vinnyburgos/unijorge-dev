<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="template">
  <?php
    $groupBanner = get_field('banner');
    $bannerImageDesktopUrl = $groupBanner['banner_desktop']['url'];
    $bannerImageDesktopAlt = $groupBanner['banner_desktop']['alt'];
    $bannerImageMobileUrl = $groupBanner['banner_mobile']['url'];
    $bannerImageMobileAlt = $groupBanner['banner_mobile']['alt'];
  ?>
  <picture class="template__banner">
    <source media="(max-width:899px)" srcset="<?php echo $bannerImageMobileUrl;?>">
    <source media="(min-width:900px)" srcset="<?php echo $bannerImageDesktopUrl;?>">
    <img src="<?php echo $bannerImageDesktopUrl;?>" alt="<?php echo $bannerImageDesktopAlt;?>">
  </picture>

  <div class="template__body">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <div class="template-wisiwig">
      <?php the_field('primeiro_conteudo'); ?>
    </div>
    <?php
      $firstTable = get_field('primeira_tabela');
      $tableHead = $firstTable['header'];
      $tableBody = $firstTable['body'];
    ?>
    <div class="template__table">
      <table style="width: 482px">
        <tr>
          <?php foreach($tableHead as $tableHeadItem) : ?>
          <th style="width: 250px"><?php echo $tableHeadItem['c'];?></th>
          <?php endforeach; ?>
        </tr>
        <?php foreach($tableBody as $tableBodyItem) : ?>
        <tr>
          <?php foreach($tableBodyItem as $tableBodyItemLine): ?>
          <td><?php echo $tableBodyItemLine['c'];?></td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach;?>
      </table>
    </div>

    <p class="template__paragraph template__paragraph--small">
      <?php the_field('observacoes_sobre_a_tabela'); ?>
    </p>

    <div class="template-wisiwig">
      <?php the_field('segundo_conteudo'); ?>
    </div>

    <?php
      $secondTable = get_field('tabela');
      $secondTableHead = $secondTable['header'];
      $secondTableBody = $secondTable['body'];
    ?>
    <div class="template__table">
      <table style="width: 942px">
        <tr>
          <?php
            $count = 0;
            foreach($secondTableHead as $secondTableHeadItem) :
          ?>
          <?php if($count >= 1) : ?>
          <th><?php echo $secondTableHeadItem['c'];?></th>
          <?php endif; ?>
          <?php if($count <= 0) : ?>
          <th style="width: 142px"><?php echo $secondTableHeadItem['c'];?></th>
          <?php endif;?>
          <?php $count++; ?>
          <?php endforeach;?>
        </tr>
        <?php foreach($secondTableBody as $secondTableBodyItem) : ?>
        <tr>
          <?php foreach($secondTableBodyItem as $secondTableBodyItemLine): ?>
          <td><?php echo $secondTableBodyItemLine['c'];?></td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach;?>
      </table>
    </div>

    <?php
      $thirdTable = get_field('terceira_tabela');
      $thirdTableHead = $thirdTable['header'];
      $thirdTableBody = $thirdTable['body'];
    ?>
    <div class="template__table">
      <table style="width: 942px">
        <tr>
          <?php
            $count = 0;
            foreach($thirdTableHead as $thirdTableHeadItem) :
          ?>
          <?php if($count >= 1) : ?>
          <th><?php echo $thirdTableHeadItem['c'];?></th>
          <?php endif; ?>
          <?php if($count <= 0) : ?>
          <th style="width: 142px"><?php echo $thirdTableHeadItem['c'];?></th>
          <?php endif;?>
          <?php $count++; ?>
          <?php endforeach;?>
        </tr>
        <?php foreach($thirdTableBody as $thirdTableBodyItem) : ?>
        <tr>
          <?php foreach($thirdTableBodyItem as $thirdTableBodyItemLine): ?>
          <td><?php echo $thirdTableBodyItemLine['c'];?></td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach;?>
      </table>
    </div>
    <br> <br>
    <div class="template-wisiwig">
      <?php the_field('terceiro_conteudo');?>
    </div>
  </div>
</section>