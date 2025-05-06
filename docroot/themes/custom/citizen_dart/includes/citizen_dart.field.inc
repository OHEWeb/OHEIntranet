<?php

use \Drupal\system\Entity\Menu;

/**
 * @file
 * Includes all preprocess and alter hooks related to fields.
 */

/**
 * Implements hook_preprocess_field().
 */
function citizen_dart_preprocess_field(&$variables) {
  $entity = $variables['element']['#object'];
  switch ($variables['element']['#field_name']) {
    case 'field_dates':
      if (isset($variables['element']['#date_delta'])) {
        // Only render the delta stored from the view results.
        $delta = $variables['element']['#date_delta'];
        $date = $variables['items'][$delta];
        $variables['items'] = [$date];
      }
      break;

    case 'field_button':
      // Add basic button class.
      if (!isset($variables['items'][0]['content']['#attributes'])) {
        $variables['items'][0]['content']['#attributes'] = [];
      }
      if (!isset($variables['items'][0]['content']['#attributes']['class'])) {
        $variables['items'][0]['content']['#attributes']['class'] = [];
      }
      $variables['items'][0]['content']['#attributes']['class'][] = 'button';
      // Add button type if that field exists on the parent entity.
      if ($entity->hasField('field_button_type') &&
        $entity->get('field_button_type') &&
        isset($variables['items'][0]['content']) &&
        $type = $entity->get('field_button_type')->first()
      ) {
        $variables['items'][0]['content']['#attributes']['class'][] = 'button--' . $type->value;
      }

      break;

    case 'field_address':
      // Clear out Address values if they only hold a Country value, so empty
      // address fields don't render.
      if (isset($variables['items']) && is_array($variables['items'])) {
        foreach ($variables['items'] as $item_key => $item) {
          foreach ($item['content'] as $render_key => $render_item) {
            $empty_item = TRUE;
            if (strpos($render_key, '#') === FALSE && $render_key !== "country" && $render_item['#value'] !== "") {
              $empty_item = FALSE;
              break;
            }
          }
          if ($empty_item) {
            unset($variables['items'][$item_key]);
          }
        }
      }

      break;

    case 'field_menu':
      // Replace the selected menu field with a rendered version of all top-
      // level links from that menu.
      if ($option_value = $variables['element']['#items']->first()) {
        // There should be two options: "competitive_grants" and
        // "grants_scholarships", which both align with their respective menus:
        // "competitive-grants-menu" and "grants-scholarships menu".
        // If the menu this tries to load does not exist, getCurrentRouteMenuTree
        $menu_name = str_replace("_", "-", $option_value->getValue()['value']) . "-menu";

        // Be sure to ask Menu if this menu even exists.
        if (Menu::load($menu_name) !== null) {
          // Then we use Menu Tree to render it out and do access checks.
          // By default, this version doesn't render more than top-level, which
          // is what we want.
          $menu_tree = \Drupal::menuTree();
          $tree = $menu_tree->load($menu_name, $menu_tree->getCurrentRouteMenuTreeParameters($menu_name));
          // Make sure the tree is sorted by weight and blocks user access.
          $tree = $menu_tree->transform($tree, [
            ['callable' => 'menu.default_tree_manipulators:checkNodeAccess'],
            ['callable' => 'menu.default_tree_manipulators:checkAccess'],
            ['callable' => 'menu.default_tree_manipulators:generateIndexAndSort'],
          ]);
          $menu = $menu_tree->build($tree);
          if (isset($variables['items'][0]['content'])) {
            $variables['items'][0]['content']['#markup'] = \Drupal::service('renderer')->render($menu);
          }
        }
      };

      break;

  }

  // Remove HTML tags from summary/trimmed WYSIWYG fields.
  if (isset($variables['element']['#formatter']) && $variables['element']['#formatter'] == 'text_summary_or_trimmed') {
    foreach ($variables['items'] as &$item) {
      $item['content']['#text'] = strip_tags($item['content']['#text']);
    }
  }
}

/**
 * Implements hook_theme_suggestions_field_alter().
 */
function citizen_dart_theme_suggestions_field_alter(array &$suggestions, array $variables) {
  // Field suggestions based on node view modes.
  if (isset($variables['element']['#view_mode'])) {
    if (isset($variables['element']['#bundle'])) {
      $suggestions[] = 'field__' . $variables['element']['#field_name'] . '__' . $variables['element']['#bundle'] . '__' . $variables['element']['#view_mode'];
    }
    $suggestions[] = 'field__' . $variables['element']['#field_name'] . '__' . $variables['element']['#view_mode'];
  }
}
