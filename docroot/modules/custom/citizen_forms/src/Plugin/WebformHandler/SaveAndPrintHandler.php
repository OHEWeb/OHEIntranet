<?php

namespace Drupal\citizen_forms\Plugin\WebformHandler;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\PageCache\ResponsePolicy\KillSwitch;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\entity_print\Plugin\EntityPrintPluginManager;
use Drupal\entity_print\PrintBuilderInterface;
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
   * @var \Symfony\Component\Routing\Generator\UrlGenerator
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
   * @param \Symfony\Component\Routing\Generator\UrlGenerator $url_generator
   *   The route provider service.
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
    UrlGeneratorInterface $url_generator,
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
    // Get the triggered button value.
    $triggering_element = $form_state->getTriggeringElement();
    $button_id = $triggering_element['#id'];
    // Update the submission data.
    $this->updateSubmissionData($webform_submission);

//    // If the button id is 'edit-actions-submit', process the PDF generation.
//    if ($button_id === 'edit-actions-submit') {
//      // Add the `pdfDownloadUrl` to `drupalSettings` for this request.
//      $form['#attached']['drupalSettings']['citizenForms'] = [
//        'pdfDownloadUrl' => $this->urlGenerator->generate(
//          'citizen_forms.pdf_download',
//          [
//            'webform_submission' => $webform_submission->id(),
//          ]
//        ),
//      ];
//    }
    // Set as draft.
    $webform_submission->set('in_draft', TRUE);
    // Save the draft.
    $webform_submission->getWebform()->save();

//    // Get the submission ID.
//    $submission_id = $webform_submission->id();

//    // Generate the Webform Entity Print route for PDF download.
//    $pdf_url = $this->urlGenerator->generateFromRoute(
//      'entity_print.view',
//      [
//        'export_type' => 'pdf',
//        'entity_type' => 'webform_submission',
//        'entity_id' => $submission_id,
//      ],
//      ['absolute' => TRUE]
//    );
//
//    // Pass the URL to drupalSettings for JavaScript.
//    $form['#attached']['drupalSettings']['citizenForms'] = [
//      'pdfDownloadUrl' => $pdf_url,
//    ];

  }

  /**
   * Updates the webform submission data with the school name and FICE code.
   *
   * @param \Drupal\webform\WebformSubmissionInterface $webform_submission
   *   The webform submission.
   */
  protected function updateSubmissionData(WebformSubmissionInterface $webform_submission): void {
    $data = $webform_submission->getData();

    // Check if the submission belongs to the target webform.
    if ($webform_submission->getWebform()->id() === 'end_of_year_return' && !empty($data['school_name'])) {
      $query = \Drupal::entityTypeManager()
        ->getStorage('node')
        ->getQuery()
      // Ensure this matches the Institution content type.
        ->condition('type', 'institution')
      // Only include published nodes.
        ->condition('status', 1)
        ->condition('field_include_in_fa_forms', 1)
        ->condition('title', $data['school_name'])
      // Enforce access permissions.
        ->accessCheck(TRUE);

      $nid = $query->execute();
      if (!empty($nid)) {
        // Load the Institution node associated with the school_name selection.
        $node = $this->entityTypeManager
          ->getStorage('node')
          ->load(reset($nid));

        if ($node) {
          // Add the FICE code to the submission data.
          $fice_code = $node->get('field_fice_code')->value;
          if ($fice_code) {
            $data['fice_code'] = $fice_code;
          }
        }
        // Save the updated data back to the submission.
        $webform_submission->setData($data);
      }
    }
  }

}
