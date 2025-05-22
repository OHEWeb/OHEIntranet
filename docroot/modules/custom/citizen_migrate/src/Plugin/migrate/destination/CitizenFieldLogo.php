<?php

namespace Drupal\citizen_migrate\Plugin\migrate\destination;

use Drupal\migrate\Annotation\MigrateDestination;
use Drupal\migrate\Plugin\MigrationInterface;
use Drupal\migrate\Plugin\migrate\destination\DestinationBase;
use Drupal\migrate\Row;
use Drupal\Core\Database\Connection;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;

/**
 * Provides a destination plugin for the node__field_logo table.
 *
 * @MigrateDestination(
 *   id = "citizen_field_logo"
 * )
 */
class CitizenFieldLogo extends DestinationBase implements ContainerFactoryPluginInterface {

  /**
   * The database connection.
   *
   * @var \Drupal\Core\Database\Connection
   */
  protected $connection;

  /**
   * Constructs a CitizenFieldLogo object.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, MigrationInterface $migration, Connection $connection) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $migration);
    $this->connection = $connection;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition, MigrationInterface $migration = NULL) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $migration,
      $container->get('database')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getIds() {
    return [
      'entity_id' => ['type' => 'integer'],
      'langcode' => ['type' => 'string'],
      'delta' => ['type' => 'integer'],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function fields() {
    return [
      'bundle' => $this->t('Content type'),
      'deleted' => $this->t('Deleted flag'),
      'entity_id' => $this->t('Entity ID'),
      'revision_id' => $this->t('Revision ID'),
      'langcode' => $this->t('Language code'),
      'delta' => $this->t('Delta'),
      'field_logo_target_id' => $this->t('Field logo target ID'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function import(Row $row, array $old_destination_id_values = []) {
    // Collect and sanitize data.
    $data = [
      'bundle' => (string) $row->getDestinationProperty('bundle'),
      'deleted' => (int) $row->getDestinationProperty('deleted'),
      'entity_id' => (int) $row->getDestinationProperty('entity_id'),
      'revision_id' => (int) $row->getDestinationProperty('revision_id'),
      'langcode' => (string) $row->getDestinationProperty('langcode'),
      'delta' => (int) $row->getDestinationProperty('delta'),
      'field_logo_target_id' => (int) $row->getDestinationProperty('field_logo_target_id'),
    ];

    // Create merge query.
    $merge = $this->connection->merge('node__field_logo')
      ->key('deleted', $data['deleted'])
      ->key('entity_id', $data['entity_id'])
      ->key('langcode', $data['langcode'])
      ->key('delta', $data['delta']);

    // Remove the key values from the fields array.
    unset($data['entity_id'], $data['langcode'], $data['delta']);

    // Set fields and execute.
    $merge->fields($data)->execute();

    return [
      $row->getDestinationProperty('entity_id'),
      $row->getDestinationProperty('langcode'),
      $row->getDestinationProperty('delta'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function rollback(array $destination_identifier) {
    $this->connection->delete('node__field_logo')
      ->condition('entity_id', $destination_identifier['entity_id'])
      ->condition('langcode', $destination_identifier['langcode'])
      ->condition('delta', $destination_identifier['delta'])
      ->execute();
  }

}
