<?php

declare(strict_types=1);

namespace Drupal\movie_manager\Form;

use Drupal\Core\Entity\EntityForm;
use Drupal\Core\Form\FormStateInterface;
use Drupal\movie_manager\Entity\AwardWinningMovies;

/**
 * Award winning movies form.
 */
final class AwardWinningMoviesForm extends EntityForm
{

  /**
   * {@inheritdoc}
   */
  public function form(array $form, FormStateInterface $form_state): array
  {

    $form = parent::form($form, $form_state);

    $form['label'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Label'),
      '#maxlength' => 255,
      '#default_value' => $this->entity->label(),
      '#required' => TRUE,
    ];

    $form['id'] = [
      '#type' => 'machine_name',
      '#default_value' => $this->entity->id(),
      '#machine_name' => [
        'exists' => [AwardWinningMovies::class, 'load'],
      ],
      '#disabled' => !$this->entity->isNew(),
    ];

    $form['status'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Enabled'),
      '#default_value' => $this->entity->status() ?: TRUE,
    ];

    $form['year'] = [
      '#type' => 'number',
      '#title' => $this->t('Award Year'),
      '#default_value' => $this->entity->get('year') ?: date('Y'),
      '#required' => TRUE,
    ];

    $form['award_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Award Name'),
      '#maxlength' => 255,
      '#default_value' => $this->entity->get('award_name') ?: '',
      '#required' => TRUE,
    ];

    $form['movie'] = [
      '#type' => 'entity_autocomplete',
      '#title' => $this->t('Movie'),
      '#target_type' => 'node',
      '#selection_handler' => 'default',
      '#selection_settings' => [
        'target_bundles' => ['movie'],
      ],
      '#default_value' => $this->entity->get('movie') ?: NULL,
      '#required' => TRUE,
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function save(array $form, FormStateInterface $form_state): int
  {
    $result = parent::save($form, $form_state);
    $message_args = ['%label' => $this->entity->label()];
    $this->messenger()->addStatus(
      match ($result) {
        \SAVED_NEW => $this->t('Created new example %label.', $message_args),
        \SAVED_UPDATED => $this->t('Updated example %label.', $message_args),
      }
    );
    $form_state->setRedirectUrl($this->entity->toUrl('collection'));
    return $result;
  }

}
