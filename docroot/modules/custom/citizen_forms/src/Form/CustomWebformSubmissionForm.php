<?php
//
//namespace Drupal\citizen_forms\Form;
//
//use Drupal\Component\Datetime\TimeInterface;
//use Drupal\Core\Entity\EntityRepositoryInterface;
//use Drupal\Core\Entity\EntityTypeBundleInfoInterface;
//use Drupal\Core\Form\FormStateInterface;
//use Drupal\webform\WebformSubmissionForm;
//
///**
// * Custom Webform Submission Form for Citizen Forms.
// */
//class CustomWebformSubmissionForm extends WebformSubmissionForm {
//
//  /**
//   * Constructs a CustomWebformSubmissionForm object.
//   *
//   * @param \Drupal\Core\Entity\EntityRepositoryInterface $entity_repository
//   *   The entity repository.
//   * @param \Drupal\Core\Entity\EntityTypeBundleInfoInterface $entity_type_bundle_info
//   *   The entity type bundle info.
//   * @param \Drupal\Component\Datetime\TimeInterface $time
//   *   The time service.
//   */
//  public function __construct(EntityRepositoryInterface $entity_repository, EntityTypeBundleInfoInterface $entity_type_bundle_info, TimeInterface $time) {
//    parent::__construct($entity_repository, $entity_type_bundle_info, $time);
//  }
//
//  public function setEntity($entity) {
//    $this->entity = $entity;
//  }
//
//  public function getEntity() {
//    return $this->entity;
//  }
//
//  /**
//   * {@inheritdoc}
//   */
//  public function buildForm(array $form, FormStateInterface $form_state) {
//    // Build the parent form.
//    $form = parent::buildForm($form, $form_state);
//
//    // Add custom logic to modify the Webform.
//    $this->addStudentDataButtons($form, $form_state);
//
//    return $form;
//  }
//
//  /**
//   * Adds Edit and Delete buttons to the student data table.
//   */
//  protected function addStudentDataButtons(array &$form, FormStateInterface $form_state) {
//    if (!isset($form['student_data_table']['#rows'])) {
//      return;
//    }
//
//    foreach ($form['student_data_table']['#rows'] as $index => &$row) {
//      $row['actions'] = [
//        '#type' => 'actions',
//        'edit' => [
//          '#type' => 'submit',
//          '#value' => t('Edit'),
//          '#name' => "edit_row_$index",
//          '#attributes' => [
//            'class' => ['edit-student-row'],
//            'data-row-index' => $index,
//          ],
//          '#ajax' => [
//            'callback' => 'citizen_forms_edit_student_ajax_callback',
//            'wrapper' => 'student-data-table',
//          ],
//        ],
//        'delete' => [
//          '#type' => 'submit',
//          '#value' => t('Delete'),
//          '#name' => "delete_row_$index",
//          '#attributes' => [
//            'class' => ['delete-student-row'],
//            'data-row-index' => $index,
//          ],
//          '#ajax' => [
//            'callback' => 'citizen_forms_delete_student_ajax_callback',
//            'wrapper' => 'student-data-table',
//          ],
//        ],
//      ];
//    }
//  }
//
//}
