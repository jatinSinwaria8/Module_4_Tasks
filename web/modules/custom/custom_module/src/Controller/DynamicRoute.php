<?php

/**
 * @file
 * Contains \Drupal\custom_module\Controller\DynamicRoute.
 * This file defines a controller for handling dynamic routes in the custom module.
 */

namespace Drupal\custom_module\Controller;

use Drupal\Core\Controller\ControllerBase;

class DynamicRoute extends ControllerBase {

  /**
   * Returns a render array for the dynamic route.
   *
   * @return array
   *   A render array containing the content for the dynamic route.
   */
  public function content($dynamic_value) {
    return [
      '#title' => $this->t('Dynamic Route Example'),
      '#markup' => $this->t('This is an example of a dynamic route in a custom module. The dynamic value is: @value', ['@value' => $dynamic_value]),
    ];
  }

}
