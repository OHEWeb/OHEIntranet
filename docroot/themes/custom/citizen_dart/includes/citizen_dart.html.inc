<?php

/**
 * @file
 * Includes all preprocess and alter hooks related to HTML and pages.
 */

/**
 * Implements hook_preprocess_html().
 */
function citizen_dart_preprocess_html(&$variables) {
  $node = \Drupal::routeMatch()->getParameter('node');
  $node_revision = \Drupal::routeMatch()->getParameter('node_revision');
  if (isset($node_revision)) {
    $vid = $node_revision->getRevisionId();
  }
  if ($node) {
    if ((!$node instanceof NodeInterface) && (isset($vid))) {
      $node = \Drupal::entityTypeManager()->getStorage('node')->loadRevision($vid);
    }
    // Set published or unpublished.
    if ($node->status[0]->value == '1') {
      $variables['attributes']['class'][] = 'published';
    }
    else {
      $variables['attributes']['class'][] = 'unpublished';
    }
    // Check for main image.
    if (!empty($node->field_image[0])) {
      $variables['attributes']['class'][] = 'has-main-image';
    }
    if ((!empty($node->field_hide_section_menu[0])) && ($node->field_hide_section_menu[0]->value == '1')) {
      $variables['attributes']['class'][] = 'hide-section-menu';
    }
    if (!empty($node->field_microsite[0])) {
      $variables['micrositeTID'] = $node->field_microsite[0]->target_id;
      $variables['attributes']['class'][] = 'microsite-' . $node->field_microsite[0]->target_id;

    }
  }
  // Get the mtime of the critical.css file for cache-busting.
  $variables['critical_css_mtime'] = filemtime(DRUPAL_ROOT . '/themes/custom/citizen_dart/dist/critical.css');

  // Set production env for GTM loading on prod only in html.html.twig
  $config = \Drupal::config('system.performance');

  // Set a variable in the Twig template if the environment is production.
  $variables['is_production'] = ($config->get('environment') === 'production');

}

/**
 * Implements hook_theme_suggestions_page_alter().
 */
function citizen_dart_theme_suggestions_page_alter(array &$suggestions, array $variables, $hook) {
  // Try to get the node, so we can check if we're on the node page.
  $node = Drupal::request()->attributes->get('node');
  $node_revision = \Drupal::routeMatch()->getParameter('node_revision');
  if ($node_revision) {
    $vid = $node_revision->getRevisionId();
  }
  if ($node) {
    if ((!$node instanceof NodeInterface) && (isset($vid))) {
      $node = \Drupal::entityTypeManager()->getStorage('node')->loadRevision($vid);
    }
    $suggestions[] = 'page__' . $node->getType();
  }
  if (\Drupal::routeMatch()->getRouteName() == 'entity.taxonomy_term.canonical' && $tid = \Drupal::routeMatch()->getRawParameter('taxonomy_term')) {
    $term = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($tid);
    $suggestions[] = 'page__taxonomy__' . $term->bundle();
  }
}
