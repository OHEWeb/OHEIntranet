<?php

namespace Drupal\citizen_migrate\Plugin\migrate\process;

use Drupal\citizen_migrate\Plugin\migrate\CitizenMigration;
use Drupal\migrate\Annotation\MigrateProcessPlugin;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\Row;

/**
 * @MigrateProcessPlugin(
 *   id = "citizen_get_para_ids"
 * )
 */
class CitizenGetContentParaIds extends ProcessPluginBase {

  use CitizenMigration;

  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    // Path to the source CSV file.
    $source_file = $this->configuration['source_file'];

    // Array to store composite IDs.
    $composite_ids = [];

    // Open the CSV file.
    if (($handle = fopen($source_file, 'r')) !== FALSE) {
      $header = fgetcsv($handle);

      // Find the indices of relevant columns.
      $news_item_id_index = array_search('news_item_id', $header);
      $composite_id_index = array_search('composite_id', $header);

      while (($data = fgetcsv($handle)) !== FALSE) {
        // Match rows where `news_item_id` matches the current value.
        if ($data[$news_item_id_index] == $value) {
          $composite_ids[] = $data[$composite_id_index];
        }
      }
      fclose($handle);
    }

    // Return the aggregated composite IDs as an array.
    return $composite_ids;
  }

}
