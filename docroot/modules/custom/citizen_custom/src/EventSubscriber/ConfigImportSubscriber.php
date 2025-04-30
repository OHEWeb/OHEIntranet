<?php

namespace Drupal\citizen_custom\EventSubscriber;

use Drupal\Core\Config\ConfigEvents;
use Drupal\Core\Config\ConfigImporterEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Drupal\Core\State\StateInterface;
use Drupal\scheduler\Form\SchedulerCronForm;

/**
 * Resets Scheduler lightweight‐cron access key on every configuration import.
 *
 * This EventSubscriber listens for Drupal’s CONFIG_IMPORT event and, whenever
 * configuration is synchronized (e.g. via `drush cim`), writes the
 * predefined cron access key into the State API under the key name that
 * Scheduler expects. That guarantees that any manual UI changes to the
 * lightweight‐cron key are immediately reverted on the next deploy.
 * If the key needs to be changed, it needs to be changed both here and
 * in the Acquia Scheduled Jobs config.
 */
class ConfigImportSubscriber implements EventSubscriberInterface {
  /**
   * The lightweight-cron access key used by Scheduler.
   *
   * @var string
   */
  protected const LIGHTWEIGHT_CRON_ACCESS_KEY = 'ba7999fd9a7bfca368e2';

  /**
   * The State service.
   *
   * @var \Drupal\Core\State\StateInterface
   */
  protected StateInterface $state;

  /**
   * Constructs the subscriber.
   *
   * @param \Drupal\Core\State\StateInterface $state
   *   The State service.
   */
  public function __construct(StateInterface $state) {
    $this->state = $state;
  }

  /**
   * Fires on ConfigEvents::IMPORT to reseed the Scheduler cron key in state.
   */
  public function onConfigImport(ConfigImporterEvent $event): void {
    $this->state->set(
      SchedulerCronForm::CRON_ACCESS_KEY,
      self::LIGHTWEIGHT_CRON_ACCESS_KEY
    );
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [
      ConfigEvents::IMPORT => 'onConfigImport',
    ];
  }

}
