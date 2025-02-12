<?php

namespace Drupal\citizen_forms\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a password protection form.
 */
class SledsPasswordForm extends FormBase {

  protected $requestStack;

  public function __construct(RequestStack $request_stack) {
    $this->requestStack = $request_stack;
  }

  /**
   *
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('request_stack')
    );
  }

  /**
   *
   */
  public function getFormId() {
    return 'sleds_password_form';
  }

  /**
   *
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['password'] = [
      '#type' => 'password',
      '#theme' => 'sleds_password',
      '#title' => $this->t('Enter Password'),
      '#size' => 12,
      '#required' => TRUE,
      '#description' => '',
      '#attributes' => [
        'autocomplete' => 'off',
      ],
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    return $form;
  }

  /**
   *
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $input_password = $form_state->getValue('password');
    $stored_password = \Drupal::config('citizen_forms.settings')->get('sleds_password');

    if ($input_password === $stored_password) {
      // Store session variable to unlock content.
      $this->requestStack->getCurrentRequest()->getSession()->set('sleds_unlocked', TRUE);
      $this->requestStack->getCurrentRequest()->getSession()->set('sleds_unlocked_time', time());

      // Reload the page.
      $form_state->setRedirect('<current>');
    }
    else {
      \Drupal::messenger()->addError($this->t('Invalid password.'));
    }
  }

}
