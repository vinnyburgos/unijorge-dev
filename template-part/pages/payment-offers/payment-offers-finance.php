<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<section class="payment-offers">
  <div class="banner">
    <?php
      $groupBanner = get_field('banner');
      $bannerDesktopUrl = is_array($groupBanner) ? ($groupBanner['banner_desktop']['url'] ?? '') : '';
      $bannerDesktopAltText = is_array($groupBanner) ? ($groupBanner['banner_desktop']['alt'] ?? '') : '';
      $bannerMobileUrl = is_array($groupBanner) ? ($groupBanner['banner_mobile']['url'] ?? '') : '';
    ?>

    <picture class="banner__image">
      <source media="(max-width:900px)" srcset="<?php echo esc_url($bannerMobileUrl); ?>">
      <source media="(min-width:900px)" srcset="<?php echo esc_url($bannerDesktopUrl); ?>">
      <img src="<?php echo esc_url($bannerDesktopUrl); ?>" alt="<?php echo esc_attr($bannerDesktopAltText); ?>">
    </picture>
  </div>

  <div class="payment-offers__body">
    <div class="template-wisiwig">
      <?php the_field('conteudo'); ?>
    </div>
  </div>

  <?php
    $tabs = function_exists('uj_fin_tabs_for_render') ? uj_fin_tabs_for_render() : array();
    $preparedTabs = array();
    $usedIds = array();

    foreach ($tabs as $tabIndex => $tab) {
      if (!is_array($tab)) {
        continue;
      }
      $title = function_exists('uj_fin_text') ? uj_fin_text($tab['titulo_aba'] ?? '') : (string) ($tab['titulo_aba'] ?? '');
      if ($title === '') {
        continue;
      }
      if (function_exists('uj_fin_tab_has_content') && !uj_fin_tab_has_content($tab)) {
        continue;
      }
      $rawId = function_exists('uj_fin_text') ? uj_fin_text($tab['identificador'] ?? '') : (string) ($tab['identificador'] ?? '');
      $baseId = function_exists('uj_fin_slug') ? uj_fin_slug($rawId !== '' ? $rawId : $title, 'aba-' . ($tabIndex + 1)) : sanitize_title($title);
      $tabId = $baseId;
      if ($tabIndex === 0 && $baseId === 'fies') {
        $tabId = 'fies';
      }
      $suffix = 2;
      while (in_array($tabId, $usedIds, true)) {
        $tabId = $baseId . '-' . $suffix;
        $suffix++;
      }
      $usedIds[] = $tabId;
      $preparedTabs[] = array(
        'id'    => $tabId,
        'title' => $title,
        'data'  => $tab,
      );
    }

    if (!empty($preparedTabs)) :
      $firstTabId = $preparedTabs[0]['id'];
  ?>
  <div class="payment-offers__box">
    <div class="payment-offers__tabs" data-active-tab="<?php echo esc_attr($firstTabId); ?>">
      <?php foreach ($preparedTabs as $tabIndex => $prepared) : ?>
        <input type="radio" name="payment-offers-finance" id="<?php echo esc_attr($prepared['id']); ?>" <?php echo $tabIndex === 0 ? 'checked' : ''; ?> />
        <label class="payment-offers__tab" for="<?php echo esc_attr($prepared['id']); ?>"><?php echo esc_html($prepared['title']); ?></label>
        <h3 style="display: none;"><?php echo esc_html($prepared['title']); ?></h3>
      <?php endforeach; ?>
    </div>

    <?php foreach ($preparedTabs as $tabIndex => $prepared) : ?>
      <?php
        if (function_exists('uj_fin_render_tab_content')) {
          uj_fin_render_tab_content($prepared['data'], $prepared['id'], $tabIndex === 0);
        }
      ?>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
