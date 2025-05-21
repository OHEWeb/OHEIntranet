<?php

namespace Drupal\citizen_link_referrer\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure Citizen Link Referrer settings.
 */
class SettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['citizen_link_referrer.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'citizen_link_referrer_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('citizen_link_referrer.settings');

    $form['path_prefix'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Path prefix'),
      '#description' => $this->t('Specify the beginning of the path to capture query parameters (e.g., /self-loan). Link referrers will be applied to all traffic under this path.'),
      '#default_value' => $config->get('path_prefix') ?: '/self-loan',
      '#required' => TRUE,
    ];

    $form['whitelist'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Whitelisted query parameters'),
      '#description' => $this->t('Enter one parameter key per line (e.g., ref, campaign, gclid). This is a list of whitelisted parameters that determines which parameters will be added to outgoing query strings.' ),
      '#default_value' => implode("\n", $config->get('whitelist') ?: []),
      '#required' => TRUE,
    ];

    $form['target_domains'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Target domains'),
      '#description' => $this->t('Enter one domain per line (without protocol). All outgoing links to the domains listed here will be appended the relevant parameters.'),
      '#default_value' => implode("\n", $config->get('target_domains') ?: []),
      '#required' => TRUE,
    ];
    // Hosts or sub-domains on which to capture query parameters.
    $form['capture_hosts'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Capture hosts / sub-domains'),
      '#description' => $this->t('Enter one host or sub-domain per line (e.g. example.com, foo.example.com). Ensure that this will work on the following subdomains (optional.)'),
      '#default_value' => implode("\n", $config->get('capture_hosts') ?: []),
    ];

    return parent::buildForm($form, $form_state) + $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    $whitelist = $form_state->getValue('whitelist');
    $keys = array_filter(array_map('trim', preg_split('/\r\n|[\r\n]/', $whitelist)));
    if (!in_array('ref', $keys, TRUE)) {
      $form_state->setErrorByName('whitelist', $this->t('The "ref" parameter must be included in the whitelist.'));
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $path_prefix = trim($form_state->getValue('path_prefix'));
    $whitelist = array_filter(array_map('trim', preg_split('/\r\n|[\r\n]/', $form_state->getValue('whitelist'))));
    $domains = array_filter(array_map('trim', preg_split('/\r\n|[\r\n]/', $form_state->getValue('target_domains'))));
    $hosts = array_filter(array_map('trim', preg_split('/\r\n|[\r\n]/', $form_state->getValue('capture_hosts'))));

    $this->config('citizen_link_referrer.settings')
      ->set('path_prefix', $path_prefix)
      ->set('whitelist', $whitelist)
      ->set('target_domains', $domains)
      ->set('capture_hosts', $hosts)
      ->save();

    parent::submitForm($form, $form_state);
  }

}
