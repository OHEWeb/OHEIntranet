<?php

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

    case 'field_primary_attachment':
    case 'field_related_attachments':
      // Ensure entities linked in attachment fields are displayed as the title
      // of the linked File (if it is set).
      foreach ($variables['items'] as &$item) {
        $media_entity = $item['content']['#entity'];
        if ($media_entity->hasField('field_media_file') && $file = $media_entity->get('field_media_file')->first()) {
          $item['content']['#title'] = $file->get('description')->getString();
        }
      }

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
