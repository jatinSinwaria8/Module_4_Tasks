<?php

declare(strict_types=1);

namespace Drupal\movie_manager\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure movie_manager settings for this site.
 */
final class BudgetForm extends ConfigFormBase
{

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'movie_manager_budget';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array
  {
    return ['movie_manager.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array
  {
    $form['budget_amount'] = [
      '#type' => 'number',
      '#title' => $this->t('Budget Amount'),
      '#default_value' => $this->config('movie_manager.settings')->get('budget_amount'),
      '#description' => $this->t('Enter the budget amount for the movies.'),
      '#min' => 99,
      '#required' => TRUE,
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void
  {
    // validate budget amount
    $budget_amount = $form_state->getValue('budget_amount');
    if ($budget_amount < 0) {
      $form_state->setErrorByName('budget_amount', $this->t('The budget amount must be a positive number.'));
    }

    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void
  {
    $this->config('movie_manager.settings')
      ->set('budget_amount', $form_state->getValue('budget_amount'))
      ->save();
    parent::submitForm($form, $form_state);
  }

}
