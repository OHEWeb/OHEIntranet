<?php

namespace Drupal\citizen_forms\Plugin\WebformHandler;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\PageCache\ResponsePolicy\KillSwitch;
use Drupal\entity_print\Plugin\EntityPrintPluginManager;
use Drupal\entity_print\PrintBuilderInterface;
use Drupal\webform\Annotation\WebformHandler;
use Drupal\webform\Plugin\WebformHandlerBase;
use Drupal\webform\WebformSubmissionInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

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
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    PrintBuilderInterface $print_builder,
    EntityPrintPluginManager $print_plugin_manager,
    KillSwitch $kill_switch,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->printBuilder = $print_builder;
    $this->printPluginManager = $print_plugin_manager;
    $this->killSwitch = $kill_switch;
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
      $container->get('page_cache_kill_switch')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state, WebformSubmissionInterface $webform_submission): void {
    // Prepare the entities for printing.
    $entities = [$webform_submission];

    // Load the default print engine (e.g., dompdf).
    /** @var \Drupal\entity_print\Plugin\PrintEngineInterface $print_engine */
    $print_engine = $this->printPluginManager->createInstance('dompdf');

    // Deliver the printable PDF.
    $this->printBuilder->deliverPrintable($entities, $print_engine, TRUE);

    // Prevent further processing after sending the response.
    $this->killSwitch->trigger();
    exit;
  }

}
