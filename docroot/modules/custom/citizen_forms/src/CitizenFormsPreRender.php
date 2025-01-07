<?php
//
//namespace Drupal\citizen_forms;
//
//use Drupal\Core\Render\Element;
//use Drupal\Core\Security\TrustedCallbackInterface;
//
///**
// *
// */
//class CitizenFormsPreRender implements TrustedCallbackInterface {
//
//  /**
//   * Pre-render callback to move buttons into table rows.
//   */
//  public static function preRenderStudentData(array $form) {
//    foreach (Element::children($form['student_data_buttons']) as $button_key) {
//      // Extract row index from button key.
//      if (preg_match('/(edit|delete)_row_(\d+)/', $button_key, $matches)) {
//        // "edit" or "delete".
//        $action = $matches[1];
//        // Row index.
//        $index = $matches[2];
//
//        // Place the button into the table row.
//        $form['student_data_table']['#rows'][$index]['data'][7]['data'][$action] = $form['student_data_buttons'][$button_key];
//        // Remove from original location.
//        unset($form['student_data_buttons'][$button_key]);
//      }
//    }
//    \Drupal::logger('citizen_forms')->info('Pre-render function executed.');
//    // Existing pre-render logic.
//    return $form;
//  }
//
//  /**
//   * {@inheritdoc}
//   */
//  public static function trustedCallbacks() {
//    return ['preRenderStudentData'];
//  }
//
//}
