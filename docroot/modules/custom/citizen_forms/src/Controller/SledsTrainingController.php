<?php

namespace Drupal\citizen_forms\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\node\Entity\Node;
use Drupal\Core\Path\CurrentPathStack;
use Drupal\path_alias\AliasManagerInterface;

/**
 * Controller for the SLEDS Network Training Resources page.
 */
class SledsTrainingController extends ControllerBase {

  protected $requestStack;
  protected $currentPath;
  protected $aliasManager;

  public function __construct(RequestStack $request_stack, CurrentPathStack $current_path, AliasManagerInterface $alias_manager) {
    $this->requestStack = $request_stack;
    $this->currentPath = $current_path;
    $this->aliasManager = $alias_manager;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('request_stack'),
      $container->get('path.current'),
      $container->get('path_alias.manager')
    );
  }

  /**
   * Returns the protected content or the password form.
   */
  public function content() {
    $session = $this->requestStack->getCurrentRequest()->getSession();

    // Get the current URL path.
    $current_path = $this->currentPath->getPath();
    $path_alias = $this->aliasManager->getPathByAlias($current_path);

    // Extract node ID from the internal system path.
    $nid = NULL;
    if (preg_match('/node\/(\d+)/', $path_alias, $matches)) {
      $nid = $matches[1];
    }

    if ($nid) {
      // Check if the user has entered the correct password.
      if ($session->get('content_unlocked')) {
        $node = Node::load($nid);
        if ($node) {
          return [
            '#theme' => 'node',
            '#node' => $node,
          ];
        }
      }
    }

    // If the password is not entered or the node is not found, show the password form.
    return \Drupal::formBuilder()->getForm('Drupal\citizen_forms\Form\SledsPasswordForm');
  }
}
