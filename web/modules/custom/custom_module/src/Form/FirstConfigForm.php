<?php

/**
 * @file
 * Contains custom config form.
 */
namespace Drupal\custom_module\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

class FirstConfigForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['custom_module.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'first_config_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('custom_module.settings');

    //name
    $form['full_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Full Name'),
      '#description' => $this->t('Please enter your full name.'),
    ];

    //phone number
    $form['phone_number'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Phone Number'),
      '#description' => $this->t('Please enter your phone number.'),
    ];

    //email
    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Email'),
      '#description' => $this->t('Please enter your email address.'),
    ];

    //gender
    $form['gender'] = [
      '#type' => 'radios',
      '#title' => $this->t('Gender'),
      '#options' => [
        'male' => $this->t('Male'),
        'female' => $this->t('Female'),
      ],
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    $phone = $form_state->getValue('phone_number');
    $email = $form_state->getValue('email');

    // Validate phone number.
   if (!preg_match('/^\+91[6-9]\d{9}$/', $phone)) {
    $form_state->setErrorByName('phone_number', $this->t('Phone number must start with +91 and be a valid 10-digit Indian number.'));
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $form_state->setErrorByName('email', $this->t('Enter a valid email address.'));
    } else {
      $allowed_domains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com'];
      $domain = strtolower(substr(strrchr($email, "@"), 1));

      if (!in_array($domain, $allowed_domains)) {
        $form_state->setErrorByName('email', $this->t('Only public email domains like Gmail, Yahoo, Outlook are allowed.'));
      }

      if (!str_ends_with($email, '.com')) {
        $form_state->setErrorByName('email', $this->t('Only ".com" email addresses are allowed.'));
      }
    }

    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $config = $this->config('custom_module.settings');
    $config->set('full_name', $form_state->getValue('full_name'))
      ->set('phone_number', $form_state->getValue('phone_number'))
      ->set('email', $form_state->getValue('email'))
      ->save();
    $this->messenger()->addMessage($this->t('Your Form is submitted successfully.'));
    parent::submitForm($form, $form_state);
  }

}
