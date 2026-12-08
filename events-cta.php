<?php
  $relatedEvents = $args['relatedEvents'];
?>
<?php if($relatedEvents) : ?>

<section class="events-cta">
  <h2 class="events-cta__title">Eventos</h2>

  <div class="events-cta__items">
    <?php foreach($relatedEvents as $relatedEventItem) : ?>
    <?php
      $groupSchedule = get_field('cronograma', $relatedEventItem->ID);
      $relatedEventItemId = $relatedEventItem->ID;
      $titleEvent = $relatedEventItem->post_title;
      $dateEvent = $groupSchedule['data_do_evento'];
      $firstHour = $dateEvent[0]['eventos_do_dia'][0]['horario_de_inicio'];
      $firstHourFormatted = substr($firstHour, 0, 5);
      $linkEvent = get_the_permalink($relatedEventItemId);
      $typeDateEvent = get_field('tipo_de_data_de_evento', $relatedEventItem->ID);
    ?>
    <?php if($typeDateEvent === 'single') : ?>
    <?php
          $dayEvent = get_field('dia_do_evento', $relatedEventItem->ID);
          $day = substr($dayEvent, 6, 2);
          $month = substr($dayEvent, 4, 2);
          $objectMonth = (object) [
            '01' => 'JAN',
            '02' => 'FEV',
            '03' => 'MAR',
            '04' => 'ABR',
            '05' => 'MAI',
            '06' => 'JUN',
            '07' => 'JUL',
            '08' => 'AGO',
            '09' => 'SET',
            '10' => 'OUT',
            '11' => 'NOV',
            '12' => 'DEZ'
          ];
          $monthName = $objectMonth->$month;
        ?>
    <a href="<?php echo $linkEvent;?>" class="events-cta__item">
      <div class="events-cta__date">
        <p class="date__day"><?php echo $day;?></p>
        <p class="date__month"><?php echo $monthName;?></p>
      </div>
      <div class="item__body">
        <p class="item__name"><?php echo substr($titleEvent, 0, 50) . '...';?></p>
        <div>
          <p class="item__hour"><?php echo $firstHourFormatted; ?></p>
          <?php
                  $typeEvent = get_field('tipo_de_evento', $relatedEventItem->ID);
                ?>
          <?php if($typeEvent === 'presential') : ?>
          <?php
                  $listCampus = get_field('local', $relatedEventItem->ID);
                  $firstCampusSelected = $listCampus['0']->post_title;
                ?>
          <p class="item__place"><?php echo $firstCampusSelected;?></p>
          <?php endif;?>
          <?php if($typeEvent === 'online') : ?>
          <?php
                  $transmission = get_field('transmissao', $relatedEventItem->ID);
                ?>
          <p class="item__place">
            Transmissão:
            <?php echo $transmission; ?>
          </p>
          <?php endif;?>
        </div>
      </div>
    </a>
    <?php endif; ?>
    <?php if($typeDateEvent === 'many') : ?>
    <a href="<?php echo $linkEvent;?>" class="events-cta__item events-cta__item--two-date">
      <?php
            $initialDayEvent = get_field('dia_do_evento', $relatedEventItem->ID);
            $initialDay = substr($initialDayEvent, 6, 2);
            $initialMonth = substr($initialDayEvent, 4, 2);
            $objectMonth = (object) [
              '01' => 'JAN',
              '02' => 'FEV',
              '03' => 'MAR',
              '04' => 'ABR',
              '05' => 'MAI',
              '06' => 'JUN',
              '07' => 'JUL',
              '08' => 'AGO',
              '09' => 'SET',
              '10' => 'OUT',
              '11' => 'NOV',
              '12' => 'DEZ'
            ];
            $initialMonthName = $objectMonth->$initialMonth;
            $finalDayEvent = get_field('termino_do_evento', $relatedEventItem->ID);
            $finalDay = substr($finalDayEvent, 6, 2);
            $finalMonth = substr($finalDayEvent, 4, 2);
            $finalMonthName = $objectMonth->$finalMonth;
          ?>
      <div class="events-cta__date events-cta__date--two-date">
        <p class="date__day date__day--two-date"><?php echo $initialDay;?></p>
        <p class="date__month date__month--two-date"><?php echo $initialMonthName;?></p>
      </div>
      <div class="events-cta__date events-cta__date--two-date">
        <p class="date__day date__day--two-date">
          <?php echo $finalDay;?>
        </p>
        <p class="date__month date__month--two-date">
          <?php echo $finalMonthName;?>
        </p>
      </div>
      <div class="item__body">
        <p class="item__name"><?php echo substr($titleEvent, 0, 50) . '...';?></p>
        <div>
          <p class="item__hour"><?php echo $firstHourFormatted; ?></p>
          <?php
                  $typeEvent = get_field('tipo_de_evento', $relatedEventItem->ID);
                ?>
          <?php if($typeEvent === 'presential') : ?>
          <?php
                  $listCampus = get_field('local', $relatedEventItem->ID);
                  $firstCampusSelected = $listCampus['0']->post_title;
                ?>
          <p class="item__place"><?php echo $firstCampusSelected;?></p>
          <?php endif;?>
          <?php if($typeEvent === 'online') : ?>
          <?php
                  $transmission = get_field('transmissao', $relatedEventItem->ID);
                ?>
          <p class="item__place">
            Transmissão:
            <?php echo $transmission; ?>
          </p>
          <?php endif;?>
        </div>
      </div>
    </a>
    <?php endif;?>

    <?php endforeach;?>
  </div>
  <?php
    $pageEventsData = get_page_by_path('eventos');
    $pageEventsUrl = get_permalink($pageEventsData->ID);
  ?>
  <a href="<?php echo $pageEventsUrl;?>" class="btn btn--newBlue">Ver todas eventos</a>
</section>
<?php endif; ?>
