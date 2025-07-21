<?php

declare(strict_types=1);

namespace Drupal\custom_module\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Plugin implementation of the 'text with background color' formatter.
 */
#[FieldFormatter(
  id: 'custom_module_text_with_background_color',
  label: new TranslatableMarkup('Text with background color'),
  field_types: ['custom_module_color'],
)]
class TextWithBackgroundColorFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode): array {
    $element = [];
    foreach ($items as $delta => $item) {
      $invertedColor = $this->invertColor($item->value);
      $element[$delta] = [
        '#type' => 'html_tag',
        '#tag' => 'span',
        '#attributes' => [
          'style' => 'background-color: ' . $item->value . '; color: ' . $invertedColor . '; padding: 10px 20px; border-radius: 5px;',
        ],
        '#value' => $item->value,

      ];
    }
    return $element;
  }
  /**
   * Inverts a hex color.
   *
   * @param string $hexColor
   *   The hex color to invert.
   *
   * @return string
   *   The inverted hex color.
   */
  public function invertColor(string $hexColor): string {
    // Remove the '#' character if present
    $hexColor = ltrim($hexColor, '#');

    // Convert the hex color to RGB
    $r = hexdec(substr($hexColor, 0, 2));
    $g = hexdec(substr($hexColor, 2, 2));
    $b = hexdec(substr($hexColor, 4, 2));

    // Invert the RGB values
    $r = 255 - $r;
    $g = 255 - $g;
    $b = 255 - $b;

    // Convert the inverted RGB values back to hex
    return sprintf('#%02x%02x%02x', $r, $g, $b);
  }


}
