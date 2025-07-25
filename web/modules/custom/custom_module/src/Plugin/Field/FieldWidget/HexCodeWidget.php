<?php

declare(strict_types=1);

namespace Drupal\custom_module\Plugin\Field\FieldWidget;

use Drupal\Core\Field\Attribute\FieldWidget;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Defines the 'custom_module_hex_code' field widget.
 */
#[FieldWidget(
  id: 'custom_module_hex_code',
  label: new TranslatableMarkup('Hex Color Code'),
  field_types: ['custom_module_color'],
)]
final class HexCodeWidget extends WidgetBase {

  /**
   * {@inheritdoc}
   */
  public function formElement(FieldItemListInterface $items, $delta, array $element, array &$form, FormStateInterface $form_state): array {
    $element['value'] =[
      '#type' => 'textfield',
      '#default_value' => $items[$delta]->value ?? '#000000',
      '#title' => $this->t('Hex Color Code'),
      '#description' => $this->t('Enter a hex color code (e.g., #ff0000 for red).'),
      '#maxlength' => 7,
      '#size' => 7,
      '#required' => $element['#required'] ?? FALSE,
      '#element_validate' => [[static::class, 'validateHexColor']],
    ];
    return $element;
  }

  public static function validateHexColor(array &$element, FormStateInterface $form_state, array &$complete_form): void {
    $value = $element['#value'];
    if (!preg_match('/^#([0-9a-fA-F]{6}|[0-9a-fA-F]{3})$/', $value)) {
      $form_state->setError($element, new TranslatableMarkup('The value %value is not a valid hex color code.', ['%value' => $value]));
    }
  }

}
