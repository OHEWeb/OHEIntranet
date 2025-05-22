<?php

namespace Drupal\citizen_migrate\Plugin\migrate\process;

use Drupal\citizen_migrate\Plugin\migrate\CitizenMigration;
use Drupal\migrate\Annotation\MigrateProcessPlugin;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\Row;

/**
 * @MigrateProcessPlugin(
 *   id = "citizen_csv_lookup"
 * )
 */
class CitizenCsvLookup extends ProcessPluginBase {

  use CitizenMigration;

  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    $source_file = $this->configuration['source_file'];
    $source_field = $this->configuration['source_field'];
    $return_field = $this->configuration['return_field'];

    // Open the CSV file.
    if (($handle = fopen($source_file, 'r')) !== FALSE) {
      // Read the header row.
      $header = fgetcsv($handle);

      // Find the indices of the source and return fields.
      $source_index = array_search($source_field, $header);
      $return_index = array_search($return_field, $header);

      if ($source_index === FALSE || $return_index === FALSE) {
        throw new \Exception(sprintf("Columns '%s' or '%s' not found in %s", $source_field, $return_field, $source_file));
      }

      // Iterate through the rows to find the matching value.
      while (($data = fgetcsv($handle)) !== FALSE) {
        if ($data[$source_index] == $value) {
          fclose($handle);
          return $data[$return_index];
        }
      }
      fclose($handle);
    }

    // Return NULL if no match is found.
    return NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function multiple() {
    // This plugin does not support multiple values.
    return FALSE;
  }

}
