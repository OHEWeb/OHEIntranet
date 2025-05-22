<?php

namespace Drupal\citizen_migrate\Plugin\migrate;

use Drupal\Core\Database\Connection;
use Drupal\citizen_migrate\Services\CitizenMigrateTools;
use Drupal\migrate\ProcessPluginBase;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides an abstract base class for custom process plugins.
 */
class CitizenProcessBase extends ProcessPluginBase {

  /**
   * The citizen migrate tools service.
   *
   * @var \Drupal\citizen_migrate\Services\CitizenMigrateTools
   */
  protected $citizenMigrateTools;

  /**
   * The database connection service.
   *
   * @var \Drupal\Core\Database\Connection
   */
  protected $database;

  /**
   * CitizenProcessBase constructor.
   *
   * @param array $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   * @param \Drupal\citizen_migrate\Services\CitizenMigrateTools $citizen_migrate_tools
   *   The citizen migrate tools service.
   * @param \Drupal\Core\Database\Connection $database
   *   The database connection.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    CitizenMigrateTools $citizen_migrate_tools,
    Connection $database,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->citizenMigrateTools = $citizen_migrate_tools;
    $this->database = $database;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('citizen_migrate.tools'),
      $container->get('database'),
    );
  }

}
