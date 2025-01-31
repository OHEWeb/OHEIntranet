<?php

namespace Drupal\citizen_forms\Access;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Routing\Access\AccessInterface;
use Symfony\Component\Routing\Route;
use Symfony\Component\HttpFoundation\RequestStack;
use Drupal\Core\Session\AccountInterface;

/**
 * Determines access for SLEDS Network Training page.
 */
class SledsAccessCheck implements AccessInterface {

  protected $requestStack;

  public function __construct(RequestStack $request_stack) {
    $this->requestStack = $request_stack;
  }

  /**
   *
   */
  public function access(Route $route, AccountInterface $account) {
    // Get the current path.
    $current_path = $this->requestStack->getCurrentRequest()->getPathInfo();

    // Only override access for the SLEDS Training page.
    if ($current_path === '/sleds-network-training-resources') {
      return AccessResult::allowed();
    }

    return AccessResult::neutral();
  }

}
