<?php

/**
 * @file
 * Includes all preprocess and alter hooks related to blocks.
 */

use Drupal\block\Entity\Block;
use Drupal\file\Entity\File;
use Drupal\media\Entity\Media;
use Drupal\paragraphs\Entity\Paragraph;

/**
 * Implements hook_theme_suggestions_block_alter().
 */
function citizen_dart_theme_suggestions_block_alter(array &$suggestions, array $variables) {
  // Block suggestions for custom block bundles.
  if (isset($variables['elements']['content']['#block_content'])) {
    $block_name = str_replace(' ', '_', strtolower($variables['elements']['content']['#block_content']->label()));
    array_splice($suggestions, 1, 0, 'block__' . $variables['elements']['content']['#block_content']->bundle());
    array_splice($suggestions, 2, 0, 'block__' . $block_name);
    array_splice($suggestions, 3, 0, 'block__' . $variables['elements']['content']['#block_content']->id());
  }
}

/**
 * Implements hook_preprocess_block().
 */
function citizen_dart_preprocess_block(&$variables) {
  $node = \Drupal::routeMatch()->getParameter('node');

  if (isset($variables['base_plugin_id'])) {
    switch ($variables['base_plugin_id']) {
      case 'block_content':
        // Store the name of the block into an accessible variable, since otherwise
        // it can't be reached by templates.
        if (isset($variables['content']['#block_content'])) {
          $info = $variables['content']['#block_content']->get('info');
          if ($info->count() > 0 && $value = $info->first()) {
            $variables['title'] = $value->view();
          }

          if ($id = $variables['content']['#block_content']->id()) {

            switch ($id) {

              case "46": // "Apply for Financial Aid" block.
                // Remove this block if the institution it is on is closed.
                if ($node && $node->hasField('field_closed_date') && $node->get('field_closed_date')->first() && strtotime($node->get('field_closed_date')->first()->value) < time()) {

                  $variables['content'] = $variables['elements']['content'] = [];
                  $variables['elements']['#contextual_links'] = [];
                  $variables['elements']['#configuration'] = [];
                  $variables['title'] = [];
                  $variables['label'] = '';
                }

                break;
            }
          }
        }

        break;

      case 'views_block':
        // If a views block has no results (and no "no results" text), hide the
        // title.
        if (isset($variables['content']['#view'])) {
          $view = $variables['content']['#view'];
          if (empty($view->result) && empty($view->empty)) {
            unset($variables['label']);
          }
        }

      case 'field_block':
        switch ($variables['elements']['#plugin_id']) {
          case 'field_block:node:institution:field_financial_aid':
            // Remove this field block if the institution it is on is closed.
            if ($node && $node->hasField('field_closed_date') && $node->get('field_closed_date')->first() && strtotime($node->get('field_closed_date')->first()->value) < time()) {
              $variables['content'] = $variables['elements']['content'] = [];
              $variables['title'] = [];
              $variables['label'] = '';
            }

            break;
        }

        break;

    }

  }

  if (isset($variables['elements']['#id'])) {
    $block_id = $variables['elements']['#id'];
    $block = Block::load($block_id);
    if ($block) {
      $region = $block->getRegion();
      if ($region && $region == 'header') {
        if (isset($variables['elements']['#contextual_links'])) {
          unset($variables['elements']['#contextual_links']);
        }
        if (isset($variables['attributes']['class'][0])) {
          unset($variables['attributes']['class'][0]);
        }
      }
    }

    // Do custom preprocessing based on block ID.
    switch ($block_id) {

      case 'citizen_dart_branding':
        // Get the current route and see if the entity we're on has
        // field_microsite.
        $node = \Drupal::routeMatch()->getParameter('node');
        if ($node && $node->hasField('field_microsite')) {
          $term_field = $node->get('field_microsite');
          if ($term_field && $term_field->first()) {
            $microsite_id = $term_field->first()->target_id;
            // Load the term so we can get the name, URL, and logo.
            if ($term = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($microsite_id)) {
              $media_field = $term->get('field_image')->first();
              if ($media_field) {
                $media = Media::load($media_field->target_id);
                $fid = $media->field_media_image->target_id;
                $file = File::load($fid);
                $variables['site_logo'] = $file->createFileUrl();
                // Alt is a required field, but we should still check for it in
                // case that changes in the future.
                if (isset($media->field_media_image->alt)) {
                  $variables['logo_alt'] = $media->field_media_image->alt;
                }
                else {
                  $variables['logo_alt'] = $term->name->value;
                }
              }
              else {
                unset($variables['site_logo']);
                $variables['microsite_name'] = $term->name->value;
              }
              $variables['site_link'] = '/' . $term->field_base_url->value;
            }
          }
        }

        break;

    }
  }

  if (($variables['elements']['#plugin_id'] == "field_block:node:landing_page:nid" && $variables['content'][0]) || ($variables['elements']['#plugin_id'] == "field_block:node:report:nid" && $variables['content'][0])) {
    $node = $variables['content'][0]['#object'];
    if ($node && $node->hasField('field_paragraphs')) {
      // Make list of anchors to put into the Table of Contents.
      // @see templates/block/landing-pages/block--field-block--node--landing-page--nid.
      // @see templates/block/report/block--field-block--node--report--nid.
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
  }

  // Add custom variable to field blocks if they are empty.
  if (!$variables['in_preview'] && isset($variables['elements']['#base_plugin_id']) && $variables['elements']['#base_plugin_id'] === 'field_block') {
    // There are a few boolean fields we want to hide if they're set to
    // FALSE.
    $hidden_booleans = [
      'field_housing',
      'field_online_only',
      'field_has_online_courses',
      'field_licensed_career_school',
      'field_evening_weekend',
      'field_self_loan',
    ];
    $has_content = FALSE;
    foreach ($variables['elements']['content'] as $item_key => $values) {
      if (is_int($item_key)) {
        if (isset($values['#field_name']) && in_array($values['#field_name'], $hidden_booleans) && $values[0]['#markup'] == 'Off') {
          continue;
        }
        foreach ($values as $render_key => $render_item) {
          // Empty blocks still get a "#cache" render array value, so if there's
          // anything other than that, we can assume there is actual content in
          // this field.
          if ($render_key !== "#cache") {
            $has_content = TRUE;
            break;
          }
        }
      }
      if ($has_content) {
        break;
      }
    }
    if (!$has_content) {
      $variables['empty_block'] = TRUE;
    }
  }
}
