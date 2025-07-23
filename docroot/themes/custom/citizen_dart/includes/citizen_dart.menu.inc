<?php

/**
 * @file
 * Includes all preprocess and alter hooks related to menus.
 */

/**
 * Implements template_preprocess_menu().
 */
function citizen_dart_preprocess_menu(&$variables) {
  switch ($variables['menu_name']) {
    case 'main':
    case 'gr-main':
    case 'mgc-main':
    case 'p20-main':
    case 'self-main':
      _menu_item_classes_recursive($variables['items']);

      break;

    case 'secondary':
      $node = \Drupal::routeMatch()->getParameter('node');
      $remove_home = TRUE;
      if ($node && $node->hasField('field_microsite')) {
        $term_field = $node->get('field_microsite');
        // Check if the current node has a microsite set.
        if ($term_field && $term_field->first()) {
          // Remove the "About Us" link as it should only appear on the main
          // site.
          $remove_home = FALSE;
          foreach ($variables['items'] as $item_key => $menu_item) {
            if ($menu_item['title'] === 'About Us') {
              unset($variables['items'][$item_key]);
            }
          }
        }
      }
      if ($remove_home) {
        $expected_home_url = 'https://ohe.mn.gov';

        foreach ($variables['items'] as $item_key => $menu_item) {
          if (isset($menu_item['url']) && ($menu_item['url'] instanceof \Drupal\Core\Url)) {

           $menu_item_absolute_url = $menu_item['url']->setAbsolute()->toString();
            $normalized_menu_url = rtrim($menu_item_absolute_url, '/');
            $normalized_expected_url = rtrim($expected_home_url, '/');

            if ($normalized_menu_url === $normalized_expected_url) {
              unset($variables['items'][$item_key]);
            }
          }
        }
      }

      break;
  }
}

/**
 * Recursively looks through menu tree and distributes identifying classes.
 *
 * @param array $items
 *   A Drupal array of menu items.
 */
function _menu_item_classes_recursive(array &$items) {
  foreach ($items as &$item) {
    $item['link_classes'] = [];
    if (!$item['url']->isExternal() && $item['url']->getRouteName() === '<nolink>') {
      $item['link_classes'][] = 'nolink';
    }
    if (!empty($item['below'])) {
      $item['link_classes'][] = 'menuparent';
      _menu_item_classes_recursive($item['below']);
    }
    if ($item['url']->toString() === \Drupal::request()->getRequestUri()) {
      $item['link_classes'][] = 'is-active';
    }
  }
}

/**
 * Implements template_preprocess_tb_megamenu().
 *
 * We override all megamenus to have the same ID ("tbm-main") in
 * @see templates/modules/tb-megamenu.html.twig
 * So we need to update the drupalSettings to make sure tbm-main is "registered"
 * with configuration variables. The only config it actually cares about in this
 * specific array is the "arrows" setting.
 */
function citizen_dart_preprocess_tb_megamenu(&$variables) {
  if (!isset($variables['#attached']['drupalSettings']['TBMegaMenu']['tbm-main'])) {
    $variables['#attached']['drupalSettings']['TBMegaMenu']['tbm-main'] = [
      'arrows' => $variables['block_config']['auto-arrow'],
    ];
  }
}
