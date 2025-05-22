<?php

namespace Drupal\citizen_migrate\Plugin\migrate\process;

use Drupal\citizen_migrate\Plugin\migrate\CitizenMigration;
use Drupal\migrate\Annotation\MigrateProcessPlugin;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;

/**
 * @MigrateProcessPlugin(
 *   id = "citizen_vid_lookup",
 * )
 */
class CitizenVidLookup extends \Drupal\migrate\ProcessPluginBase {

  use CitizenMigration;

  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $db = \Drupal::database();
    // Use the $value to look up the revision ID in the node_field_data table.
    $query = $db->select('node_field_data', 'nfd')
      ->fields('nfd', ['vid'])
      ->condition('nfd.nid', $value)
      ->execute();
    return $query->fetchField();
  }


}
