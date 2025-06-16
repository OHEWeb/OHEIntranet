<?php

/**
 * @file
 * Includes all preprocess and alter hooks related to forms.
 */

use Drupal\Core\Form\FormStateInterface;
use Drupal\webform\Entity\Webform;

/**
 * Implements hook_preprocess_webform().
 *
 * Adds form titles as twig variables.
 */
function citizen_dart_preprocess_webform(&$variables) {
  $webform_id = $variables["element"]["#webform_id"];
  $webform = Webform::load($webform_id);
  if ($webform->get('webform_placer')) {
    $variables['webform_placer'] = TRUE;
  }
  if ($webform->get('show_placer_title')) {
    $variables['show_placer_title'] = TRUE;
  }
  $variables['title'] = $webform->label();
}

/**
 * Implements hook_form_alter().
 */
function citizen_dart_form_alter(&$form, FormStateInterface $form_state, $form_id) {
  if ($form['#id'] == 'site-search-form') {
    $form['actions']['submit']['#suffix'] = '<span class="material-icons">search</span>';
  }
  if (strpos($form_id, 'views_exposed_form') === 0) {
    if (isset($form['actions']['submit'])) {
      $form['actions']['submit']['#attributes']['class'][] = 'views-submit';
    }
    if (isset($form['actions']['reset'])) {
      $form['actions']['reset']['#attributes']['class'][] = 'views-reset';
    }
  }

  // Set the exposed field_programs filter to use dropdown widget showing all
  // Financial Program nodes that Report nodes reference.
  if ($form['#id'] == 'views-exposed-form-reports-all-reports') {
    $nids = [];

    $storage = Drupal::getContainer()->get('entity_type.manager')->getStorage('node');

    // First, get a list of all field values for "field_program" from the Report
    // content type.
    $connection = \Drupal::database();
    $used_reports = $connection->select('node__field_program', 'f')
      ->fields('f', ['field_program_target_id'])
      ->distinct(TRUE)
      ->condition('bundle', 'report')
      ->execute()->fetchCol();

    if (!empty($used_reports)) {
      // Now gather the actual nodes referenced by field_program.
      $program_query = $storage->getQuery();
      $nids = $program_query->condition('type', 'financial_program')
        ->condition('status', 1)
        ->condition('nid', $used_reports, 'IN')
        ->sort('title')
        ->accessCheck(TRUE)
        ->execute();
    }

    if (!empty($nids)) {
      // We found Programs, so replace the text search field with a select list
      // version. The original field wanted node IDs, so the field is keyed by
      // nid.
      $options = [
        'All' => t('- Any -'),
      ];
      foreach ($storage->loadMultiple($nids) as $nid => $node) {
        $options[$nid] = $node->getTitle();
      }

      $form['field_program']['#type'] = 'select';
      $form['field_program']['#multiple'] = FALSE;
      $form['field_program']['#options'] = $options;
      unset($form['field_program']['#size']);
      $form['#validate'][] = '_citizen_dart_views_exposed_form_reports_all_reports_validate';
    }
    else {
      // Without any valid programs, this field is useless.
      unset($form['field_program']);
    }
  }
}

/**
 * Custom form validator for the Programs field of the All Reports view.
 */
function _citizen_dart_views_exposed_form_reports_all_reports_validate($form, &$form_state) {
  $errors = $form_state->getErrors();
  if ($form_state->getValue("field_program") === '' && $errors['field_program']) {
    // This is just the error complaining about the submitted value not
    // matching any of the values in the selectbox, which we actually expect.
    $form_state->clearErrors();
  }

  if ($form_state->getValue("field_program") === 'All') {
    $form_state->setValue("field_program", "");
    $input = $form_state->getUserInput();
    $input['field_program'] = '';
    $form_state->setUserInput($input);

    if (isset($errors['field_program'])) {
      // Just in case the "All" value still was invalid.
      $form_state->clearErrors();
    }
  }
}

/**
 * Implements hook_theme_suggestions_HOOK_alter() for form templates.
 */
function citizen_dart_theme_suggestions_form_alter(array &$suggestions, array $variables) {
  if (!empty($variables['element']['#form_id'])) {
    $suggestions[] = 'form__' . $variables['element']['#form_id'];
  }
}

/**
 * Implements hook_preprocess_form_element_label().
 *
 * Add an ID to the label.
 */
function citizen_dart_preprocess_form_element_label(&$variables) {
  if (!isset($variables['attributes'])) {
    $variables['attributes'] = [];
  }
  if ($variables['element']['#id']) {
    $variables['attributes']['id'] = $variables['element']['#id'] . '-label';
  }
}
