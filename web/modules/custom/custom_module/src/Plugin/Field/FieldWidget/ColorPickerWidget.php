<?php

declare(strict_types=1);

namespace Drupal\custom_module\Plugin\Field\FieldWidget;

use Drupal\Core\Field\Attribute\FieldWidget;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Defines the 'custom_module_color_picker' field widget.
 */
#[FieldWidget(
  id: 'custom_module_color_picker',
  label: new TranslatableMarkup('Color Picker'),
  field_types: ['custom_module_color'],
)]
final class ColorPickerWidget extends WidgetBase {

  /**
   * {@inheritdoc}
   */
  public function formElement(FieldItemListInterface $items, $delta, array $element, array &$form, FormStateInterface $form_state): array {
    $element['value'] = [
      '#type' => 'color',
      '#default_value' => $items[$delta]->value ?? '#000000',
      '#title' => $this->t('Select Color'),
      '#description' => $this->t('Choose a color for this field.'),
    ];
    return $element;
  }

}
