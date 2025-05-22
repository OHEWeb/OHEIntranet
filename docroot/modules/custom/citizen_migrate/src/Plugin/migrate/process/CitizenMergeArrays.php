<?php

namespace Drupal\citizen_migrate\Plugin\migrate\process;

use Drupal\citizen_migrate\Plugin\migrate\CitizenMigration;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\Row;

/**
 * @MigrateProcessPlugin(
 *   id = "citizen_merge_arrays"
 * )
 */
class CitizenMergeArrays extends ProcessPluginBase {

  use CitizenMigration;

  /**
   * {@inheritDoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    // Ensure the source value is an array before processing.
    if (!is_array($value)) {
      return $value;
    }

    // Use a helper function to recursively flatten the array.
    return $this->flattenNestedArray($value);
  }

  /**
   * Helper function to recursively flatten nested arrays of 2-value pairs.
   *
   * @param array $input
   *   The input array to be flattened.
   *
   * @return array
   *   The flattened array of two-value pairs.
   */
  private function flattenNestedArray(array $input) {
    $flattened = [];

    foreach ($input as $item) {
      if (is_array($item) && isset($item[0]) && isset($item[1]) && count($item) == 2) {
        // If the current item is a valid 2-value array, add it to the result.
        $flattened[] = $item;
      }
      elseif (is_array($item)) {
        // Recursively flatten any nested arrays.
        $flattened = array_merge($flattened, $this->flattenNestedArray($item));
      }
    }

    return $flattened;
  }

}
