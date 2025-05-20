<?php

namespace Drupal\citizen_custom\EventSubscriber;

use Drupal\Core\Config\ConfigEvents;
use Drupal\Core\Config\ConfigImporterEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Drupal\Core\State\StateInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\scheduler\Form\SchedulerCronForm;

/**
 * Resets Scheduler lightweight‐cron access key on every configuration import.
 *
 * This EventSubscriber ensures that the state-stored access key used by
 * Scheduler's lightweight cron is always reset to a known value during a
 * config import. It also resets a custom 'key_changed' config flag to FALSE
 * to clear any UI-modified state. If the key needs to be changed, it needs
 * to be changed both here and in the Acquia Scheduled Jobs config.
 */
class ConfigImportSubscriber implements EventSubscriberInterface {
  /**
   * The lightweight-cron access key.
   *
   * @var string
   */
  protected const string LIGHTWEIGHT_CRON_ACCESS_KEY = 'ba7999fd9a7bfca368e2';

  /**
   * The State service.
   *
   * @var \Drupal\Core\State\StateInterface
   */
  protected StateInterface $state;

  /**
   * The Config factory service.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected ConfigFactoryInterface $configFactory;

  /**
   * Constructs the subscriber.
   */
  public function __construct(StateInterface $state, ConfigFactoryInterface $configFactory) {
    $this->state = $state;
    $this->configFactory = $configFactory;
  }

  /**
   * Fires on ConfigEvents::IMPORT to reseed the Scheduler cron key in state.
   */
  public function onConfigImport(ConfigImporterEvent $event): void {
    // Reset the Scheduler access key.
    $this->state->set(
      SchedulerCronForm::CRON_ACCESS_KEY,
      self::LIGHTWEIGHT_CRON_ACCESS_KEY
    );

    // Reset the key_changed flag in scheduler.settings.
    $this->configFactory
      ->getEditable('scheduler.settings')
      ->set('key_changed', FALSE)
      ->save();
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
