<?php

namespace Drupal\citizen_migrate\Plugin\migrate\process;

use Drupal\citizen_migrate\Plugin\migrate\CitizenMigration;
use Drupal\migrate\Annotation\MigrateProcessPlugin;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\Row;

/**
 * @MigrateProcessPlugin(
 *   id = "citizen_uri_format"
 * )
 */
class CitizenUriFormat extends ProcessPluginBase {

  use CitizenMigration;

  /**
   * {@inheritDoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    // Trim spaces from the URL.
    $value = trim($value);

    // If the value is empty, return NULL.
    if (empty($value)) {
      return NULL;
    }

    // Remove unwanted characters except necessary URL characters.
    // This preserves ':/?.=&-' which are essential for valid URLs.
    $value = preg_replace('/[^a-zA-Z0-9\:\/\?\.\=\&\-\_]/', '', $value);

    // Check if the URL already has a valid scheme.
    if (preg_match('/^https?:\/\//', $value)) {
      return $value;
    }

    // If it's missing a scheme, assume "https://" as a default.
    return 'https://' . $value;

  }

}
