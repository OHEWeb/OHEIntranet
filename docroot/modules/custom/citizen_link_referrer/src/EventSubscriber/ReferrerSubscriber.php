<?php

namespace Drupal\citizen_link_referrer\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpFoundation\RequestStack;
use Drupal\Core\Config\ConfigFactoryInterface;

/**
 * Subscribes to the kernel request to capture query parameters.
 */
class ReferrerSubscriber implements EventSubscriberInterface {

  /**
   * The request stack.
   *
   * @var \Symfony\Component\HttpFoundation\RequestStack
   */
  protected $requestStack;

  /**
   * The config factory.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $configFactory;

  /**
   * Constructs a ReferrerSubscriber.
   *
   * @param \Symfony\Component\HttpFoundation\RequestStack $request_stack
   *   The request stack.
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The config factory.
   */
  public function __construct(RequestStack $request_stack, ConfigFactoryInterface $config_factory) {
    $this->requestStack = $request_stack;
    $this->configFactory = $config_factory;
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents() {
    $events[KernelEvents::REQUEST][] = ['onRequest', 0];
    return $events;
  }

  /**
   * Captures and stores whitelisted query parameters in session.
   *
   * @param \Symfony\Component\HttpKernel\Event\RequestEvent $event
   *   The request event.
   */
  public function onRequest(RequestEvent $event) {
    // Only proceed on the main (master) request.
    if (!$event->isMainRequest()) {
      return;
    }
    $request = $event->getRequest();
    // Load capture rules (path prefix and hosts) from configuration.
    $config = $this->configFactory->get('citizen_link_referrer.settings');
    $path_prefix = $config->get('path_prefix');
    $current_path = $request->getPathInfo();
    $hosts = $config->get('capture_hosts') ?: [];
    $host = $request->getHost();

    // Check if path prefix matches.
    $path_ok = (!empty($path_prefix) && strpos($current_path, $path_prefix) === 0);

    // Check if host matches (exact or sub-domain).
    $host_ok = FALSE;
    foreach ($hosts as $h) {
      if ($host === $h || substr($host, -strlen('.'.$h)) === '.'.$h) {
        $host_ok = TRUE;
        break;
      }
    }

    // If neither path nor host match, do not capture.
    if (!$path_ok && !$host_ok) {
      return;
    }
    $whitelist = $config->get('whitelist') ?: [];
    $query = $request->query->all();
    $filtered = [];
    foreach ($whitelist as $key) {
      if (isset($query[$key])) {
        $filtered[$key] = $query[$key];
      }
    }
    // Only store if 'ref' is present.
    if (!empty($filtered) && isset($filtered['ref'])) {
      $session = $request->getSession();
      $session->set('citizen_link_referrer_params', $filtered);
    }
  }

}
