<?php

namespace Drupal\citizen_forms\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\entity_print\Plugin\EntityPrintPluginManager;
use Drupal\entity_print\PrintBuilderInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Handles PDF generation and download.
 */
class PDFController extends ControllerBase {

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
   * The Entity Type Manager service.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * The Logger service.
   *
   * @var \Psr\Log\LoggerInterface
   */
  protected $logger;

  /**
   * Constructs a new PDFController object.
   *
   * @param \Drupal\entity_print\PrintBuilderInterface $print_builder
   *   The Entity Print builder service.
   * @param \Drupal\entity_print\Plugin\EntityPrintPluginManager $print_plugin_manager
   *   The Entity Print plugin manager.
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The Entity Type Manager service.
   * @param \Drupal\Core\Logger\LoggerChannelFactoryInterface $logger_factory
   *   The logger channel factory.
   */
  public function __construct(
    PrintBuilderInterface $print_builder,
    EntityPrintPluginManager $print_plugin_manager,
    EntityTypeManagerInterface $entity_type_manager,
    LoggerChannelFactoryInterface $logger_factory,
  ) {
    $this->printBuilder = $print_builder;
    $this->printPluginManager = $print_plugin_manager;
    $this->entityTypeManager = $entity_type_manager;
    $this->logger = $logger_factory->get('citizen_forms');
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('entity_print.print_builder'),
      $container->get('plugin.manager.entity_print.print_engine'),
      $container->get('entity_type.manager'),
      $container->get('logger.factory'),
    );
  }

  /**
   * Generates and delivers the PDF for a webform submission.
   *
   * @param int $webform_submission
   *   The ID of the webform submission.
   *
   * @return \Symfony\Component\HttpFoundation\Response
   *   The PDF response.
   */
  public function download($webform_submission) {
    // Load the webform submission entity.
    $submission = $this->entityTypeManager
      ->getStorage('webform_submission')
      ->load($webform_submission);

    if (!$submission) {
      throw new NotFoundHttpException('Webform submission not found.');
    }

    // Generate the print engine instance.
    $print_engine = $this->printPluginManager->createInstance('dompdf');

    // Generate and deliver the PDF.
    try {
      $response = $this->printBuilder->deliverPrintable([$submission], $print_engine, TRUE);
    }
    catch (\Exception $e) {
      // Log the exception and return a 500 error.
      $this->logger->error('PDF generation failed: @message', ['@message' => $e->getMessage()]);
      throw new HttpException(500, 'PDF generation failed.');
    }

    if (!$response instanceof Response) {
      // Log an error if the response is not valid.
      $this->logger->error('Failed to generate a valid PDF response.');
      throw new HttpException(500, 'Failed to generate PDF.');
    }

    return $response;
  }

}
