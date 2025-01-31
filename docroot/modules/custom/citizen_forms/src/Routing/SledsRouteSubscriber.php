<?php

namespace Drupal\citizen_forms\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/**
 * Subscribes to modify the SLEDS Network Training Resources route.
 */
class SledsRouteSubscriber extends RouteSubscriberBase {

  /**
   * Alters existing routes.
   */
  protected function alterRoutes(RouteCollection $collection) {
    // Override the node route for the specific path alias.
    if ($route = $collection->get('entity.node.canonical')) {
      $route->setDefault('_controller', '\Drupal\citizen_forms\Controller\SledsTrainingController::content');
      $route->setRequirement('_custom_access', 'citizen_forms.access_check:access');
    }
  }
}
