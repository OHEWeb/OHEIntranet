<?php

namespace Drupal\citizen_custom\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * Provides the "Alerts" block.
 *
 * @Block(
 *   id = "alerts",
 *   admin_label = @Translation("Alerts"),
 *   category = @Translation("Alerts"),
 * )
 */
class AlertsBlock extends BlockBase {

  /**
   * {@inheritdoc}
   *
   * This block only outputs an empty div, which is then filled via
   * /js/alerts-ajax.js using src/Controller/Alerts to get all alert nodes.
   */
  public function build() {
    return [
      '#theme' => 'alerts_block',
    ];
  }

}
