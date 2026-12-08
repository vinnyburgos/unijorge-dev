<?php
  $idPage = get_post();
  $homeId = 17;
  $newsList = wp_get_recent_posts(array('post_type'=>'lista-de-noticias', 'numberposts' => 5, 'post_status' => 'publish'));
  $mainNews = $newsList[0];
  $otherNotices = array_slice($newsList, 1);

?>
<section class="events-happens-at-unijorge">
  <div class="events-happens-at-unijorge__content-left">
    <h2 class="events-happens-at-unijorge__content-left__title title-section">
      acontece na unijorge
    </h2>
    <!--article class="events-happens-at-unijorge__content-left__last-noticie">
      <-?php
        $mainNewsImageDesktop = get_field('noticia_imagem_destaque', $mainNews['ID']);
        $mainNewsDescription = get_field('noticia_resumo', $mainNews['ID']);
        $mainNewsTitle = $mainNews['post_title'];
        $mainNewsLink = get_permalink($mainNews['ID']);
      ?>
      <div class="events-happens-at-unijorge__content-left__last-noticie__image desktop">
        <img class="lazyload" src="<-?php echo $mainNewsImageDesktop; ?>" alt="">
      </div>

      <div class="events-happens-at-unijorge__content-left__last-noticie__image mobile">
        <img class="lazyload" src="<-?php echo $mainNewsImageDesktop; ?>" alt="Última Notícia">
      </div>

      <div class="events-happens-at-unijorge__content-left__last-noticie__content">
        <h3 class="events-happens-at-unijorge__content-left__last-noticie__content__title">
          <-?php echo $mainNewsTitle; ?>
        </h3>
        <p class="events-happens-at-unijorge__content-left__last-noticie__content__short-description">
          <-?php echo $mainNewsDescription; ?>
        </p>
      </div>
      <a target="_blank" class="events-happens-at-unijorge__content-left__last-noticie__link btn btn--white-transparent"
        href="<-?php echo $mainNewsLink;?>">
        Ver notícias completas
      </a>
    </article-->

    <div class="events-happens-at-unijorge__news">
      <?php foreach($otherNotices as $otherNoticeItem) : ?>
      <?php
        $otherNoticeImageDesktop = get_field('noticia_imagem_destaque', $otherNoticeItem['ID']);
        $otherNoticeDescription = get_field('noticia_resumo', $otherNoticeItem['ID']);
        $otherNoticeTitle = $otherNoticeItem['post_title'];
        $otherNoticeLink = get_permalink($otherNoticeItem['ID']);
      ?>
      <div class="news__item">
        <img class="item__image desktop-only lazyload" src="<?php echo $otherNoticeImageDesktop;?>" alt="Notícia">
        <img class="item__image mobile-only lazyload" src="<?php echo $otherNoticeImageDesktop; ?>" alt="Notícia">
        <div class="item__content">
          <p class="item__title">
            <?php echo $otherNoticeTitle; ?>
          </p>
          <a target="_blank" class="item__link" href="<?php echo $otherNoticeLink;?>">
            Ver notícia completa
          </a>
        </div>
      </div>
      <?php endforeach; ?>
      <?php
        $pageNoticesData = get_page_by_path('noticias');
        $linkPageNotices = get_permalink($pageNoticesData->ID);
      ?>
      <a target="_blank" class="news__link" href="<?php echo $linkPageNotices;?>">
        Ver todas as notícias</a>
    </div>
  </div>
  <div class="events-happens-at-unijorge__content-right">
    <?php
      // URL da API
      $url = "https://www.even3.com.br/api/v1/CustomClient/Events";

      // Headers
      $headers = array(
          "Authorization-App: WP3C0759O5SMLGZ6OFX9ICO55IRMB",
          "Authorization-Token: zR5WV2YTOkI="
      );

      // Inicializar a sessão cURL
      $curl = curl_init();

      // Definir as opções da requisição
      curl_setopt($curl, CURLOPT_URL, $url);
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

      // Executar a requisição
      $response = curl_exec($curl);

      // Verificar por erros
      if ($response === false) {
          $error = curl_error($curl);
          // Tratar o erro de acordo com suas necessidades
          die("Erro na requisição: " . $error);
      }

      // Fechar a sessão cURL
      curl_close($curl);

      // Processar a resposta
      $data = json_decode($response, true);

      $events = [];

      for ($i = 0; $i < 3; $i++) {
        $url2 = "https://www.even3.com.br/api/v1/event";

        $headers2 = array(
          "Authorization-Token: " . $data['data'][$i]['token']
        );

        $curl2 = curl_init();

        curl_setopt($curl2, CURLOPT_URL, $url2);
        curl_setopt($curl2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl2, CURLOPT_HTTPHEADER, $headers2);

        // Executar a requisição
        $response2 = curl_exec($curl2);

        // Verificar por erros
        if ($response2 === false) {
            $error2 = curl_error($curl2);
            // Tratar o erro de acordo com suas necessidades
            die("Erro na requisição: " . $error2);
        }

        // Fechar a sessão cURL
        curl_close($curl2);

        // Processar a resposta
        $data2 = json_decode($response2, true);
        $events[] = $data2;
      }
      // echo print_r($events[1]['data'][0]['start_date']);
    ?>
    <ul class="events-happens-at-unijorge__content-right__event-list">
      <h2 class="events-happens-at-unijorge__content-right__event-list__title">
        Eventos
      </h2>
      <?php for ($j = 0; $j < 3; $j++) : ?>
        <a class="events-happens-at-unijorge__content-right__event-list__link" href="https://eventos.unijorge.edu.br/<?php echo $data['data'][$j]['url']; ?>" target="_blank">
          <li class="events-happens-at-unijorge__content-right__event-list__item">
            <div class="events-happens-at-unijorge__content-right__event-list__item__date">
            <?php
                $dateEvent = $events[$j]['data'][0]['start_date'];
                $day = substr($dateEvent, 8, 2);
                $month = substr($dateEvent, 5, 2);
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
              <span class="events-happens-at-unijorge__content-right__event-list__item__date__day">
                <?php echo $day;?>
              </span>
              <span class="events-happens-at-unijorge__content-right__event-list__item__date__month">
                <?php echo $monthName; ?>
              </span>
            </div>
            <div class="events-happens-at-unijorge__content-right__event-list__item__content">
              <h3 class="events-happens-at-unijorge__content-right__event-list__item__content__title">
              <?php echo substr($events[$j]['data'][0]['title'], 0, 50) . '...';?>
              </h3>
              <div class="events-happens-at-unijorge__content-right__event-list__item__content__info-event">
                <!-- <span class="events-happens-at-unijorge__content-right__event-list__item__content__info-event__hour">
                  19:00
                </span> -->
                <span class="events-happens-at-unijorge__content-right__event-list__item__content__info-event__local">
                  <?php
                    echo $events[$j]['data'][0]['venue']; if(!is_null($events[$j]['data'][0]['city'])) {echo ' - '. $events[$j]['data'][0]['city'];} if(!is_null($events[$j]['data'][0]['state'])){ echo ' - '. $events[$j]['data'][0]['state'];};
                  ?>
                </span>
              </div>
            </div>
          </li>
        <a>
      <?php endfor;?>
      <?php if(empty($events)) : ?>
        <p class="events-happens-at-unijorge__content-right__event-list__empty">Não há eventos disponíveis.</p>
      <?php endif; ?>
      <a class="events-happens-at-unijorge__content-right__event-list__view-all-events btn btn--pink"
        href="https://eventos.unijorge.com.br/eventos/" target="_blank">
        Ver todos os eventos</a>
    </ul>
  </div>
</section>

<style>
.events-happens-at-unijorge-right__event-list__item__content {
    background: #004B78;
    background: #004B78;
    padding: 10px 9px 0px;
    margin-right: -48px;
    margin-left: 0px;
  }

  .events-happens-at-unijorge-right__event-list__item__content__title {
    color: #004B78;
  }

  .events-happens-at-unijorge-right__event-list__item__date {
    background-color: #FFD000 !important;
    color: #004B78 !important;
  }

  .events-happens-at-unijorge-right__last-noticies-list {
    left: 61%;
    scale: 0.85;
    border: none;

  }

  .events-happens-at-unijorge-right__event-list__item {
    margin-bottom: -22px;
  }

  .events-happens-at-unijorge-right {
    background-color: #fff;
    margin-bottom: 136px !important;
    margin-top: -221px !important;
    padding-bottom: 81px;
    background-color: #fff;

  }

  .sem_evento {
    margin-top: 497px;
    font-size: 19px;
    margin-left: -15%;
    color: #004b78;
  }

  .sem_evento_2 {
    margin-top: 536px;
    font-size: 15px;
    margin-left: -67px;
    font-weight: 500;
  }

  .events-happens-at-unijorge__content-left__title {
    color: #004b78;
  }

  .events-happens-at-unijorge__content-left__title {
    padding: 0;
    margin: 0 0 15px;
    font-size: 2.2rem;
  }

  .events-happens-at-unijorge__content-right__event-list__title {
    color: #004B78;
    margin: 0 0 15px;
    font-size: 2.2rem;
  }

  .events-happens-at-unijorge {
    background: transparent;
    padding: 0;
  }

  .events-happens-at-unijorge__content-right {
    background-color: transparent;
  }

  .events-happens-at-unijorge__content-left__last-noticie__image {
    width: 45%;
    height: 45%;
  }

  .events-happens-at-unijorge__content-right__event-list__link {
    background: #004b78;
  }

  .events-happens-at-unijorge__content-right__event-list__item__content__title {
    color: #fff;
  }

  .events-happens-at-unijorge__content-right__event-list__item__content {
    padding: 10px;
    margin: 0;
  }

  .hr-events {
    width: 75%;
    background: #fff;
    margin-bottom: 8px;
    height: 3px;
    border: none;
  }

  .events-happens-at-unijorge__content-right__event-list__item__date {
    height: 100%;
  }

  .events-happens-at-unijorge__content-right__event-list__item__date__day {
    color: #004B78;
    height: 45%;
  }

  .events-happens-at-unijorge__content-right__event-list__item__date__month {
    height: 20%;
    margin-top: 10px;
    color: #004B78;
  }

  .events-happens-at-unijorge__content-right__event-list__view-all-events {
    margin-top: 50px;
    width: 100%;
  }

  .events-happens-at-unijorge__content-right__event-list__item__content__info-event {
    margin-top: 10px;
  }

  .events-happens-at-unijorge__content-right__event-list__item__content__info-event__local::before {
    content: '';
    display: block;
    width: 1px;
    background: #fff;
    height: 100%;
    margin-right: 15px;
    opacity: 1;
  }

  .events-happens-at-unijorge__content-right__event-list__item__content__info-event__hour::after {
    display: none;
  }

  .events-happens-at-unijorge__content-left__last-noticie {
    padding: 0;
  }

  .events-happens-at-unijorge__content-left__last-noticie__image::before {
    width: 45%;
  }

  .events-happens-at-unijorge__content-left__last-noticie__image::after {
    width: 45%;
  }

  .events-happens-at-unijorge__news .item__content p {
    color: #2C4D81;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 4;
    overflow: hidden;
  }

  .events-happens-at-unijorge__news .item__content {
    background: #70BEC9;
  }

  .news__item {
    padding: 10px;
  }

  .events-happens-at-unijorge__news img, .events-happens-at-unijorge__news picture, .events-happens-at-unijorge__news source {
    object-fit: cover;
    width: 200px;
    height: auto;
    display: block;
  }

  .events-happens-at-unijorge__news .news__item {
    display: flex;
    width: 100%;
  }

  .events-happens-at-unijorge__news {
    display: grid;
    grid-template-columns: 1fr 1fr;

  }

  .events-happens-at-unijorge__news .item__content p {
    color: #2C4D81;
  }

  .events-happens-at-unijorge__news .item__content {
    background: #70BEC9;
  }

  .news__item {
    padding: 10px;
  }

  .events-happens-at-unijorge__news img {
    min-height: 158px;
    max-height: 158px;
  }

  .events-happens-at-unijorge__news .news__item {
    display: flex;
    width: 100%;
  }

  .events-happens-at-unijorge__news {
    display: grid;
    grid-template-columns: 1fr 1fr;

  }

  @media (min-width: 900px) {
    .events-happens-at-unijorge__content-right__event-list__item {
      border: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }
    .events-happens-at-unijorge__content-left__last-noticie .desktop {
      background: #70BEC9;
      width: 470px;

    }
  }

  @media (max-width: 900px) {
    .events-happens-at-unijorge-right__last-noticies-list {
      scale: 1.1;
      border: none;
    }

    .sem_evento {
      font-size: 34px !important;
      margin-left: -59% !important;
      margin-top: 329px !important;
    }

    .sem_evento_2 {
      margin-top: -5px !important;
      margin-left: -158px !important;
      margin-bottom: -111px !important;
    }

    .news__item {
      display: flex;
    }

    .events-happens-at-unijorge__news {
      display: block;
    }

    .events-happens-at-unijorge__news .item__content {
      height: 158px;
    }

    .events-happens-at-unijorge__content-right {
      margin-top: 45px;
    }

    .events-happens-at-unijorge__content-right__event-list {
      padding: 25px;
    }

    .events-happens-at-unijorge__content-right__event-list__link {
      width: 100%;
    }

    .events-happens-at-unijorge__content-right__event-list__item {
      padding-bottom: 0;
      margin-bottom: 0;
    }

    .events-happens-at-unijorge__content-right__event-list__item__content__info-event__hour {
      padding-right: 25px;
    }

    .events-happens-at-unijorge__content-left__last-noticie__image {
      width: 100%;
      height: 100%;
    }

    .events-happens-at-unijorge__content-left__last-noticie {
      padding: 15px;
    }

    .events-happens-at-unijorge__content-left__last-noticie__image::after {
      width: 100%;
    }

    .events-happens-at-unijorge__content-left__last-noticie__image::before {
      width: 100%;
    }
  }
</style>