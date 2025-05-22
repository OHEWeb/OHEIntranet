<?php

namespace Drupal\citizen_migrate\Plugin\migrate\process;

use Drupal\citizen_migrate\Plugin\migrate\CitizenMigration;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\taxonomy\Entity\Term;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\migrate\Annotation\MigrateProcessPlugin;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\Row;

/**
 * @MigrateProcessPlugin(
 *   id = "citizen_area_of_study"
 * )
 */
class CitizenAreaOfStudy extends ProcessPluginBase implements ContainerFactoryPluginInterface{

  use CitizenMigration;

  /**
   * The entity type manager service.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * Constructs a CitizenMigrateProcess object.
   *
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager service.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, EntityTypeManagerInterface $entity_type_manager) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->entityTypeManager = $entity_type_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('entity_type.manager')
    );
  }


  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {

    // Turn the string lowercase for comparison.
    $value = strtolower($value);
    // Load the "Area of Study" taxonomy terms.
//    $this->entityTypeManager = \Drupal::entityTypeManager();
    $storage = $this->entityTypeManager->getStorage('taxonomy_term');

    $query = $storage->getQuery()
      ->condition('vid', 'areas_study')
      ->condition('status', 1)
      ->accessCheck(FALSE)
      ->sort('name', 'ASC');

    $tids = $query->execute();
    // Iterate through the list to find a match.
    foreach ($tids as $tid) {
      $term = Term::load($tid);
      if ($value == strtolower($term->getName())) {
        return (int) $tid;
      }
    }
  }

}
