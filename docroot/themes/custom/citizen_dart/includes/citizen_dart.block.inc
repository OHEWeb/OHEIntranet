<?php

/**
 * @file
 * Includes all preprocess and alter hooks related to blocks.
 */

use Drupal\block\Entity\Block;
use Drupal\file\Entity\File;
use Drupal\media\Entity\Media;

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
  if (isset($variables['elements']['#id'])) {
    $block_id = $variables['elements']['#id'];
    $block = Block::load($block_id);
    $region = $block->getRegion();
    // Remove contextual links from header blocks.
    if ($region == 'header') {
      if (isset($variables['elements']['#contextual_links'])) {
        unset($variables['elements']['#contextual_links']);
      }
      if (isset($variables['attributes']['class'][0])) {
        unset($variables['attributes']['class'][0]);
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

  // Add custom variable to field blocks if they are empty.
  if (isset($variables['elements']['#base_plugin_id']) && $variables['elements']['#base_plugin_id'] === 'field_block') {
    $has_content = FALSE;
    foreach ($variables['elements']['content'] as $item_key => $values) {
      if (is_int($item_key)) {
        foreach (array_keys($values) as $render_key) {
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
