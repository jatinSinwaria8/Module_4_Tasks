<?php

declare(strict_types=1);

namespace Drupal\custom_module\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Plugin implementation of the 'color_text_only' formatter.
 */
#[FieldFormatter(
  id: 'custom_module_color_text_only',
  label: new TranslatableMarkup('Text Only'),
  field_types: ['custom_module_color'],
)]
class ColorTextOnlyFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode): array {
    $element = [];
    foreach ($items as $delta => $item) {
      $element[$delta] = [
        '#markup' => $item->value,
      ];
    }
    return $element;
  }

}
