<?php

namespace Drupal\citizen_migrate\Plugin\migrate\process;

use Drupal\citizen_migrate\Plugin\migrate\CitizenMigration;
use Drupal\migrate\Annotation\MigrateProcessPlugin;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\Row;
use Drupal\migrate\ProcessPluginBase;

/**
 * Processes a filename to determine its MIME type.
 *
 * @MigrateProcessPlugin(
 *   id = "citizen_filemime"
 * )
 */
class CitizenFilemime extends ProcessPluginBase {

  use CitizenMigration;

  /**
   * Transforms the filename into a MIME type.
   *
   * @param mixed $value
   *   The filename or filepath from the migration source.
   * @param \Drupal\migrate\MigrateExecutableInterface $migrate_executable
   *   The migrate executable.
   * @param \Drupal\migrate\Row $row
   *   The current migration row.
   * @param string $destination_property
   *   The destination property for the migration process.
   *
   * @return string|null
   *   The MIME type if it can be resolved, or NULL if it cannot.
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    // Validate the input value.
    if (!is_string($value) || empty($value)) {
      return NULL;
    }

    // Use the file MIME type guesser service to resolve the MIME type.
    /** @var \Drupal\Core\File\MimeType\ExtensionMimeTypeGuesser $mime_type_guesser */
    $mime_type_guesser = \Drupal::service('file.mime_type.guesser.extension');

    // Guess the MIME type using the actual filename.
    $mime_type = $mime_type_guesser->guessMimeType($value);

    // Return the MIME type, or NULL if it could not be determined.
    return $mime_type ?: NULL;
  }

}
