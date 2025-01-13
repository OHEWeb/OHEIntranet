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
      if ($node && $node->hasField('field_microsite')) {
        $term_field = $node->get('field_microsite');
        // Check if the current node has a microsite set.
        if (!$term_field || !$term_field->first()) {
          // We're not on a microsite; find the link to the Home page and remove
          // it, since we only want it to appear when the user is on a
          // microsite.
          foreach ($variables['items'] as $item_key => $menu_item) {
            if ($menu_item['url']->getRouteName() === '<front>') {
              unset($variables['items'][$item_key]);
            }
          }
        }
        else {
          // Remove the "About Us" link as it should only appear on the main
          // site.
          foreach ($variables['items'] as $item_key => $menu_item) {
            if ($menu_item['title'] === 'About Us') {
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
    if ($item['url']->getRouteName() === '<nolink>') {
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
