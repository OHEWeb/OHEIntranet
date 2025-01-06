<?php

namespace Drupal\citizen_forms\Plugin\WebformHandler;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\PageCache\ResponsePolicy\KillSwitch;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\entity_print\Plugin\EntityPrintPluginManager;
use Drupal\entity_print\PrintBuilderInterface;
use Drupal\webform\Annotation\WebformHandler;
use Drupal\webform\Plugin\WebformHandlerBase;
use Drupal\webform\WebformSubmissionInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * Webform submit handler to print pdf file.
 *
 * @WebformHandler(
 *   id = "save_and_print",
 *   label = @Translation("Save and Print (PDF)"),
 *   category = @Translation("Custom"),
 *   description = @Translation("Generates a PDF immediately upon submission."),
 *   cardinality = \Drupal\webform\Plugin\WebformHandlerInterface::CARDINALITY_SINGLE,
 *   results = \Drupal\webform\Plugin\WebformHandlerInterface::RESULTS_PROCESSED,
 * )
 */
class SaveAndPrintHandler extends WebformHandlerBase {
  use StringTranslationTrait;

  /**
   * The Entity Print builder service.
   *
   * @var \Drupal\entity_print\PrintBuilderInterface
   */
  protected PrintBuilderInterface $printBuilder;

  /**
   * The Entity Print plugin manager.
   *
   * @var \Drupal\entity_print\Plugin\EntityPrintPluginManager
   */
  protected EntityPrintPluginManager $printPluginManager;

  /**
   * The Page Cache Kill Switch service.
   *
   * @var \Drupal\Core\PageCache\ResponsePolicy\KillSwitch
   */
  protected KillSwitch $killSwitch;

  /**
   * The Entity Type Manager service.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * The Messenger service.
   *
   * @var \Drupal\Core\Messenger\MessengerInterface
   */
  protected $messenger;

  /**
   * The URL Generator service.
   *
   * @var \Symfony\Component\Routing\Generator\UrlGeneratorInterface
   */
  protected UrlGeneratorInterface $urlGenerator;

  /**
   * Constructs the SaveAndPrintHandler.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin ID for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Drupal\entity_print\PrintBuilderInterface $print_builder
   *   The Entity Print builder service.
   * @param \Drupal\entity_print\Plugin\EntityPrintPluginManager $print_plugin_manager
   *   The Entity Print plugin manager.
   * @param \Drupal\Core\PageCache\ResponsePolicy\KillSwitch $kill_switch
   *   The Page Cache Kill Switch service.
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The Entity Type Manager service.
   * @param \Drupal\Core\Messenger\MessengerInterface $messenger
   *   The Messenger service.
   * @param \Symfony\Component\Routing\Generator\UrlGeneratorInterface $url_generator
   *   The URL Generator service.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    PrintBuilderInterface $print_builder,
    EntityPrintPluginManager $print_plugin_manager,
    KillSwitch $kill_switch,
    EntityTypeManagerInterface $entity_type_manager,
    MessengerInterface $messenger,
    UrlGeneratorInterface $url_generator
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->printBuilder = $print_builder;
    $this->printPluginManager = $print_plugin_manager;
    $this->killSwitch = $kill_switch;
    $this->entityTypeManager = $entity_type_manager;
    $this->messenger = $messenger;
    $this->urlGenerator = $url_generator;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('entity_print.print_builder'),
      $container->get('plugin.manager.entity_print.print_engine'),
      $container->get('page_cache_kill_switch'),
      $container->get('entity_type.manager'),
      $container->get('messenger'),
      $container->get('url_generator'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state, WebformSubmissionInterface $webform_submission): void {
    // Update submission data for both forms.
    $this->updateSubmissionData($form, $form_state, $webform_submission);

    $webform_id = $webform_submission->getWebform()->id();

    if ($webform_id === 'end_of_year_return') {
      $this->handleEndOfYearReturn($form, $form_state, $webform_submission);
    }
    elseif ($webform_id === 'student_refund') {
      $this->handleStudentRefund($form, $form_state, $webform_submission);
    }
  }

  /**
   * Handles the End of Year Return form-specific logic.
   */
  protected function handleEndOfYearReturn(array &$form, FormStateInterface $form_state, WebformSubmissionInterface $webform_submission): void {
    // Logic specific to End of Year Return form.
    $webform_submission->set('in_draft', TRUE);
//    $webform = $webform_submission->getWebform();
//    $webform->save();
//    $webform_submission->save();
  }

  /**
   * Handles the Student Refund form-specific logic.
   */
  protected function handleStudentRefund(array &$form, FormStateInterface $form_state, WebformSubmissionInterface $webform_submission): void {
    // Ensure students data is available.
    $data = $webform_submission->getData();
//    if (empty($data['students'])) {
//      $this->messenger->addError($this->t('No students have been added to the refund. Please add at least one student.'));
//      $form_state->setRebuild();
//      return;
//    }

    // Validate the total amount matches the sum of student amounts.
    // todo uncomment and fix after callback works
//    $total_amount = array_sum(array_column($data['students'], 'amount'));
//    if ($total_amount != $data['amount']) {
//      $this->messenger->addError($this->t('The total student amount does not match the refund amount.'));
//      $form_state->setRebuild();
//      return;
//    }

    // Save the form as a draft.
    $webform_submission->set('in_draft', TRUE);
//    $webform = $webform_submission->getWebform();
//    $webform->save();
    if ($form_state->getTriggeringElement()['#value'] == 'Submit') {
      $webform_submission->save();
    }


//    $trigger = $form_state->getValue('ajax_trigger');
//
//    if ($trigger === 'save_and_add_students') {
//      // Handle "Save and Add Students" specific logic.
//      $this->messenger->addStatus($this->t('Form saved and student data input fields displayed.'));
//    }

  }

  /**
   * Updates the webform submission data with additional information.
   */
  protected function updateSubmissionData(array &$form, FormStateInterface $form_state, WebformSubmissionInterface $webform_submission): void {
    $data = $webform_submission->getData();

    // Check if the submission belongs to the target webforms.
    $webform_id = $webform_submission->getWebform()->id();
    if (in_array($webform_id, ['end_of_year_return', 'student_refund'], TRUE) && !empty($data['school_name'])) {
      $query = $this->entityTypeManager
        ->getStorage('node')
        ->getQuery()
        ->condition('type', 'institution')
        ->condition('status', 1)
        ->condition('field_include_in_fa_forms', 1)
        ->condition('title', $data['school_name'])
        ->accessCheck(TRUE);

      $nid = $query->execute();
      if (!empty($nid)) {
        $node = $this->entityTypeManager
          ->getStorage('node')
          ->load(reset($nid));

        if ($node) {
          $fice_code = $node->get('field_fice_code')->value;
          if ($fice_code) {
            $data['fice_code'] = $fice_code;
          }
        }

        if ($webform_id === 'student_refund') {
          // Extract student data from the form state.
          $submitted_data = $form_state->getValues();
          $submitted_student_data = [
            'student_name' => $submitted_data['student_name'] ?? '',
            'mnaid_id_or_ssn' => $submitted_data['mnaid_id_or_ssn'] ?? '',
            'student_amount' => $submitted_data['student_amount'] ?? '',
            'term' => $submitted_data['term'] ?? '',
            'reason' => $submitted_data['reason'] ?? '',
            'disbursement_enrollment_level' => $submitted_data['disbursement_enrollment_level'] ?? '',
            'current_enrollment_level' => $submitted_data['current_enrollment_level'] ?? '',
          ];

          $user_input = $form_state->getUserInput();

          if ((!empty($submitted_student_data['student_name']) && !empty($submitted_student_data['student_amount']))) {
            // Check if we are editing an existing row.

            $editing_row_index = $user_input['editing_row_index'];
//            $editing_row_index = $form_state->getValue('editing_row_index');

            // Merge the new student data into the student_data_json.
            $existing_students = !empty($data['student_data_json']) ? json_decode($data['student_data_json'], TRUE) : [];

            if (is_numeric($editing_row_index) && isset($existing_students[$editing_row_index])) {
              // Update the specific row in the JSON.
              $existing_students[$editing_row_index] = $submitted_student_data;
            } else {
              // Add a new row to the JSON.
              $existing_students[] = $submitted_student_data;
            }

            // Update the 'student_data_json' and 'students' fields.
            $data['student_data_json'] = json_encode($existing_students);
//            $data['students'] = $existing_students;
          }

          // Check if we are deleting an existing row.
//          $deleting_row_index = $form_state->getValue('deleting_row_index');
          $deleting_row_index = $user_input['deleting_row_index'];

          if (is_numeric($deleting_row_index)) {
            $existing_students = !empty($data['student_data_json']) ? json_decode($data['student_data_json'], TRUE) : [];
            if (isset($existing_students[$deleting_row_index])) {
              // Delete the specific row in the JSON.
              unset($existing_students[$deleting_row_index]);
              $existing_students = array_values($existing_students);
              $data['student_data_json'] = json_encode($existing_students);
              $form_state->setValue('deleting_row_index', '');
              $form['deleting_row_index']['#value'] = '';
              $user_input = $form_state->getUserInput();
              $user_input['deleting_row_index'] = '';
              $form_state->setUserInput($user_input);
            }
          }
        }
        // Save the updated data back to the submission.
        $webform_submission->setData($data);
      }
    }
  }
}
