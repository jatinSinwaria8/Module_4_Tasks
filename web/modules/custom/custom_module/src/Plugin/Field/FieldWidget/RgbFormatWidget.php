<?php

declare(strict_types=1);

namespace Drupal\custom_module\Plugin\Field\FieldWidget;

use Drupal\Core\Field\Attribute\FieldWidget;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Defines the 'custom_module_rgb_format' field widget.
 */
#[FieldWidget(
  id: 'custom_module_rgb_format',
  label: new TranslatableMarkup('RGB Format'),
  field_types: ['custom_module_color'],
)]
final class RgbFormatWidget extends WidgetBase {

  /**
   * {@inheritdoc}
   */
  public function formElement(FieldItemListInterface $items, $delta, array $element, array &$form, FormStateInterface $form_state): array {

    $color_value = $items[$delta]->value ?? '#000000';

    $element['r']= [
      '#type' => 'number',
      '#default_value' => hexdec(substr($color_value, 1, 2)),
      '#title' => $this->t('Red'),
      '#min' => 0,
      '#max' => 255,
      '#required' => TRUE,
    ];

    $element['g'] = [
      '#type' => 'number',
      '#default_value' => hexdec(substr($color_value, 3, 2)),
      '#title' => $this->t('Green'),
      '#min' => 0,
      '#max' => 255,
      '#required' => TRUE,
    ];

    $element['b'] = [
      '#type' => 'number',
      '#default_value' => hexdec(substr($color_value, 5, 2)),
      '#title' => $this->t('Blue'),
      '#min' => 0,
      '#max' => 255,
      '#required' => TRUE,
    ];


    return $element;
  }

  /**
   * {@inheritdoc}
   */
  public function massageFormValues(array $values, array $form, FormStateInterface $form_state)
  {
    foreach ($values as &$value) {
      $r = $value['r'] ?? 0;
      $g = $value['g'] ?? 0;
      $b = $value['b'] ?? 0;
      $value = sprintf('#%02x%02x%02x', $r, $g, $b);
    }
    return $values;
  }

}
