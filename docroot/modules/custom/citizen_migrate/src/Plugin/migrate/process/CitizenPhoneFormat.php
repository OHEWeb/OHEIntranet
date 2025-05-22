<?php

namespace Drupal\citizen_migrate\Plugin\migrate\process;

use Drupal\citizen_migrate\Plugin\migrate\CitizenMigration;
use Drupal\migrate\Annotation\MigrateProcessPlugin;
use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\Row;

/**
 * @MigrateProcessPlugin(
 *   id = "citizen_phone_format"
 * )
 */
class CitizenPhoneFormat extends ProcessPluginBase {
  use CitizenMigration;

  /**
   * {@inheritDoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    if (is_array($value)) {
      return "($value[0]) $value[1]";
    }
    else {
      return $this->formatPhoneNumber($value);
    }
  }

  /**
   * Formats a phone number into (123) 456-7890 format.
   *
   * @param string $phone
   *   The input phone number.
   *
   * @return string|null
   *   The formatted phone number or null if invalid.
   */
  public function formatPhoneNumber($phone) {
    // Remove all non-numeric characters.
    $digits = preg_replace('/\D/', '', $phone);

    // Ensure it has exactly 10 digits.
    if (strlen($digits) === 10) {
      return sprintf("(%s) %s-%s",
        substr($digits, 0, 3),
        substr($digits, 3, 3),
        substr($digits, 6)
      );
    }

    // Return null if the number is not 10 digits.
    return '';
  }

}
