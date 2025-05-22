<?php

namespace Drupal\citizen_migrate\EventSubscriber;

use Drupal\citizen_migrate\Services\CitizenMigrateTools;
use Drupal\Core\TempStore\PrivateTempStoreFactory;
use Drupal\migrate\Event\MigrateEvents;
use Drupal\migrate\Event\MigrateMapSaveEvent;
use Drupal\migrate\Event\MigratePostRowSaveEvent;
use Drupal\migrate\Row;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Logs tag data after the row is saved which includes the destination ID.
 */
class CitizenDataLogger implements EventSubscriberInterface {

  /**
   * The storage from which we will get the tag data for logging.
   *
   * @var \Drupal\Core\TempStore\PrivateTempStoreFactory
   */
  protected $tempstore;

  /**
   * The Citizen Migrate Tools service.
   *
   * @var \Drupal\citizen_migrate\Services\CitizenMigrateTools
   */
  protected $migrate_tools;

  /**
   * Holds the migration configuration data.
   *
   * @var \Drupal\migrate\Plugin\MigrationInterface
   */
  protected $migration;

  /**
   * Holds the complete data set for each row.
   *
   * @var \Drupal\Migrate\Row
   */
  protected $row;

  /**
   * @inheritDoc
   */

  public function __construct(CitizenMigrateTools $migrationTools, PrivateTempStoreFactory $tempstore) {
    $this->migrate_tools = $migrationTools;
    $this->tempstore = $tempstore;
  }

  /**
   * @inheritDoc
   */
  public static function getSubscribedEvents() {
    $events = [];
    $events[MigrateEvents::POST_ROW_SAVE] = ['setMigrationData'];
    $events[MigrateEvents::MAP_SAVE] = ['logData'];
    return $events;
  }

  /**
   * Set the migration and row properties once the row has been saved.
   *
   * @param \Drupal\migrate\Event\MigratePostRowSaveEvent $event
   *
   * @return void
   * @throws \Drupal\migrate\MigrateException
   */
  public function setMigrationData (MigratePostRowSaveEvent $event)  {
    // Set the migration and row properties.
    $this->migration = $event->getMigration();
    $this->row = $event->getRow();
  }

  /**
   * With the migrate_map data saved, log the migration data to CSV.
   *
   * @param \Drupal\migrate\Event\MigrateMapSaveEvent $event
   *
   * @return void
   * @throws \Drupal\migrate\MigrateException
   */
  public function logData(MigrateMapSaveEvent $event) {
    $map = $event->getFields();

    // Get the log_data value from the source configuration.
    if ($this->migration) {
      $source_config = $this->migration->getSourceConfiguration();
      $log_data = $source_config['log_data'] ?? FALSE;

      if ($log_data) {
        // Log tag processing data.
        $this->logTagData($map);
        // Log node migration data.
        $this->logEntityData($map);
        // Log any source data created for other imports.
        $this->logSourceData($map);
      }
    }
  }

  /**
   * Iteratively collapses arrays into $key: $value strings.
   * $value strings have a max-length of 50 characters.
   *
   * @param array $array
   * @param string $string
   *
   * @return string
   */
  public function arrayKeyValToString(array $array, string &$string = ''): string {
    foreach ($array as $key => $value) {
      if (is_array($value) && count($value) > 0) {
        $this->arrayKeyValToString($array[$key], $string);
      }
      else {
        // Return only the first 50 characters of the value.
        $value = is_string($value) ? substr($value, 0, 500) : $value;
        $string .= empty($value) ? "$key: null" : "$key: $value";
        $string .= ' | ';
      }
    }
    // Return the value but remove the trailing ' | '.
    return substr($string, 0, -3);
  }

  /**
   * Log node-migration data to a file.
   *
   * @param array $map
   *
   * @return void
   * @throws \Drupal\migrate\MigrateException
   */
  public function logEntityData(array $map) {
    // Get the objects containing the data.
    $source = $this->row->getSource();
    $destination = $this->row->getDestination();

    // Create the data array for this row.
    $data['src_bundle'] = $source['type'] ?? '';
    $data['src_id'] = $map['sourceid1'] ?? '';
    $data['dst_bundle'] = $this->migration->getDestinationConfiguration()['default_bundle'] ?? '';
    $data['dst_id'] = $map['destid1'] ?? '';
    $data['title'] = $source['title'] ?? '';

    // Iterate over each field and add to the data array.
    foreach ($destination as $key => $value) {
      if (empty($value)) {
        $data[$key] = 'null';
        continue;
      }
      $data[$key] = is_array($value) ? $this->arrayKeyValToString($value) : $value;
    }

    // Log the data array to a file named for the content (or entity) type.
    // If the destination bundle is empty, retrieve the entity type.
    if (empty($data['dst_bundle'])) {
      $dest_entity = $this->migration->getDestinationPlugin()->getPluginDefinition()['provider'];
      $data['dst_bundle'] = $dest_entity;
    }
    $log_file = "migration-logs/{$data['dst_bundle']}_data.csv";
    $this->migrate_tools->logToCsv($log_file, $data, '');

  }

  /**
   * Log data from tag processing/transformation to file.
   *
   * @param array $map
   *
   * @return void
   * @throws \Drupal\migrate\MigrateException
   */
  public function logTagData(array $map) {
    // Get the objects containing migration data.
    $source = $this->row->getSource();

    // Get the temporary data store.
    $storage = $this->tempstore->get('citizen_migrate');
    // Get the array of row tags data.
    $row_tags = $storage->get('row_tags');

    if ($row_tags) {

      foreach ($row_tags as $tag_data) {
        // Update any placeholders.
        $tag_data['d7_nid'] = $map['sourceid1'] ?? '';
        $tag_data['d9_nid'] = $map['destid1'] ?? '';
        $tag_data['node_title'] = $source['title'] ?? '';

        // Retrieve these values to use in the log function.
        $log_message = $storage->get('log_to_console') ?
          "{$tag_data['d7_nid']}/{$tag_data['d9_nid']} {$tag_data['tag']} {$tag_data['status']}: {$tag_data['error']}" : '';
        $log_file = !empty($tag_data['log_file']) ? "{$storage->get('log_dir')}/{$tag_data['log_file']}" : NULL;

        // Remove info we don't need to log to the file.
        unset($tag_data['log_file']);
        unset($tag_data['log_message']);

        // Log the data.
        if ($log_file) {
          $this->migrate_tools->logToCsv(
            $log_file,
            $tag_data,
            $log_message
          );
        }
      }
      // Clear the data to prevent values persisting to the next row.
      $storage->delete('row_tags');
    }

  }

  public function logSourceData(array $map) {
    // Get the temporary data store.
    $storage = $this->tempstore->get('citizen_migrate');
    // Get the array of row tags data.
    $source_data = $storage->get('source_data');
    // Abort if there isn't any source data to log.
    if (empty($source_data)) {
      return;
    }
    // The complete log file path.
    $log_file = "modules/custom/citizen_migrate/source_data/{$source_data['log_file_name']}";


    foreach($source_data as $row) {
      // Add the destination node ID.
      $row['destId'] = $map['destid1'] ?? 'n/a';
      // Add the row to the log file.
      $this->migrate_tools->logToCsv($log_file, $row, '');
    }
    // Clear the data to prevent values persisting to the next row.
    $storage->delete('source_data');
  }

  /**
   * Logs to a file showing the destination: source field map.
   *
   * @return void
   * @throws \Drupal\migrate\MigrateException
   */
  public function logFieldMap() {
    $source = $this->row->getSource();
    $process_plugin = $this->migration->getPluginDefinition()['process'];
    $map = [];

    foreach ($process_plugin as $field_name => $config) {
      $map[$field_name] = $config[0]['source'];
    }

    $log_file = "public://migration-logs/{$source['type']}_field_map.csv";
    $this->migrate_tools->logToCsv($log_file, $map, '');
  }

}
