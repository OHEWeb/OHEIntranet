<?php

use Drupal\paragraphs\Entity\Paragraph;

/**
 * @file
 * Includes all preprocess and alter hooks related to nodes.
 */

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
      switch ($node_type) {
        case 'landing_page':
          if ($node->get('field_image')->first()) {
            $variables['attributes']['class'][] = 'has-image';
          }

          break;

        case 'grant_scholarship':
        case 'grant':
        case 'financial_program':
        case 'report';
          // If the first paragraph in the Grant's paragraphs field is a two-
          // column layout paragraph, add a class to the layout builder's first
          // section that makes it wide to fit the second column naturally.
          $add_class = FALSE;
          if ($paragraph_target = $node->get('field_paragraphs')->first()) {
            $paragraph = $paragraph_target->entity;
            if ($paragraph->type->first()->target_id === 'layout_section_simple' && $behaviors = $paragraph->getAllBehaviorSettings()) {
              if (isset($behaviors['layout_paragraphs']['layout']) && $behaviors['layout_paragraphs']['layout'] === 'layout_twocol_section') {
                $add_class = TRUE;
              }
            }
          }

          // We've determined that we are to add the class, so, if there is more
          // than one layout region, add our class to it.
          if ($add_class && isset($variables['content']['_layout_builder'][1])) {
            foreach ($variables['content']['_layout_builder'] as $key => &$layout_section) {
              if ($key > 0) {
                if (!isset($layout_section['#attributes'])) {
                  $layout_section['#attributes'] = [];
                }
                if (!isset($layout_section['#attributes']['class'])) {
                  $layout_section['#attributes']['class'] = [];
                }
                $layout_section['#attributes']['class'][] = 'layout--wide';
              }
            }
          }

          break;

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
        if ($dates->count() >= 1 && $date = $dates->get($variables['content']['field_dates']['#date_delta'])) {
          // Duration of 1439 means the event goes from 12:00am to 11:59pm, so
          // it's an all-day event.
          if ($date->__get("duration") == 1439) {
            $variables['date_times'][] = t("All Day");
          }
          elseif (($start_time = $date->__get('value')) && ($end_time = $date->__get('end_value'))) {
            $variables['date_times'][] = date($time_format, $start_time) . " - " . date($time_format, $end_time);
          }
        }
      }
  }
}

/**
 * Implements hook_preprocess_layout().
 */
function citizen_dart_preprocess_layout(&$variables) {
  // Add an extra class to a single-column layout if its first block is an Intro
  // Block custom block, so the styles get adjusted to fit the Intro Block.
  if ($variables['content']['#theme'] === "layout__onecol" && !empty($variables['content']['content'])) {
    foreach ($variables['content']['content'] as $key => $block) {
      if (isset($block['content']['#block_content']) && $block['content']['#block_content']->bundle() === "intro") {
        if (!isset($variables['region_attributes'])) {
          $variables['attributes'] = [];
        }
        if (!isset($variables['region_attributes']['content'])) {
          $variables['attributes']['content'] = [];
        }
        if (!isset($variables['region_attributes']['content']['class'])) {
          $variables['region_attributes']['content']['class'] = [];
        }
        $variables['region_attributes']['content']['class'][] = "has-intro";
      }
    }
  }
}
