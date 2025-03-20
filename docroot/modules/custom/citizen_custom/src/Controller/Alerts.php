<?php

namespace Drupal\citizen_custom\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Datetime\DrupalDateTime;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles AJAX calls for a list of active alerts nodes.
 */
class Alerts extends ControllerBase {

  /**
   * The public ajax endpoint for retrieving active alerts.
   */
  public function ajax() {
    // Return a Symfony Response to cut out the entire bootstrap.
    $response = new Response();

    // Load all active alerts and render the alerts block.
    $build = [
      '#theme' => 'alerts_ajax',
      '#nids' => $this->getCurrentAlertsNids(),
    ];

    $html = \Drupal::service('renderer')->renderRoot($build);
    $response->setContent($html);

    return $response;
  }

  /**
   * Returns an array of alert node ids to display for the current datetime.
   */
  private function getCurrentAlertsNids() {
    $query = \Drupal::entityQuery('node');

    $query->accessCheck(FALSE);

    // Current timestamp in the right timezone and format for an entity query.
    $now = new DrupalDateTime('now');
    $now = $now->format('U');

    $date_range_condition = $query->andConditionGroup()
      ->condition('field_date.value', $now, '<=')
      ->condition('field_date.end_value', $now, '>=');

    $query->condition('type', 'alert')
      ->condition('status', 1)
      ->condition($date_range_condition)
      ->sort('field_date.value', 'DESC');

    // Render arrays expect 0-indexed arrays, while entityQuery returns an array
    // index on revision ID. array_values() replaces the original indices with
    // numerical values.
    return array_values($query->execute());
  }

}
