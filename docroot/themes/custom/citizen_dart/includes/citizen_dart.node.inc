<?php

/**
 * @file
 * Includes all preprocess and alter hooks related to nodes.
 */

use Drupal\paragraphs\Entity\Paragraph;

/**
 * Implements hook_preprocess_node().
 */
function citizen_dart_preprocess_node(&$variables) {
  $node = $variables['node'];
  $node_type = $node->getType();

  if (isset($variables['elements']['#date_delta'])) {
    // Pass on stored date delta from views_view_unformatted.
    $variables['content']['field_dates']['#date_delta'] = $variables['elements']['#date_delta'];
  }

  switch ($variables['view_mode']) {

    case 'full':
      if ($node_type === 'landing_page') {
        if ($node->get('field_image')->first()) {
          $variables['attributes']['class'][] = 'has-image';
        }
        // Make list of anchors to put into the Table of Contents.
        // @see templates/content/node/landing-pages/node--landing-page--full.
        $paragraphs = $node->get('field_paragraphs');
        if (count($paragraphs) > 0) {
          $variables['toc'] = [];
          foreach ($paragraphs as $layout_section) {
            $paragraph = Paragraph::load($layout_section->target_id);
            if ($paragraph->hasField('field_anchor') && $anchor = $paragraph->get('field_anchor')->first()) {
              $variables['toc'][$layout_section->target_id] = $anchor->value;
            }
          }
        }
      }

      break;

    case 'teaser':
      if ($node_type === 'event' && $variables['content']['field_dates']) {
        // Pull the time out of the first Event date to display on the teaser.
        // If we later decide to display all times/dates, we need to loop
        // through $dates->get($i) and do the same, with a day attached.
        $time_format = 'g:i a';
        $dates = $variables['content']['field_dates']['#items'];
        $variables['date_times'] = [];
        if ($dates->count() >= 1) {
          $date = $dates->get(0);
          if ($start_time = $date->__get('value') && $end_time = $date->__get('end_value')) {
            $variables['date_times'][] = date($time_format, $start_time) . " - " . date($time_format, $end_time);
          }
        }
      }
  }
}
