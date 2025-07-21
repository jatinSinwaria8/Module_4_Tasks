<?php

/**
 * @file
 * Contains controller to display a simple "Hello, World!" page.
 */
namespace Drupal\custom_module\Controller;

use Drupal\Core\Controller\ControllerBase;

class HelloPage extends ControllerBase {

  public function content() {
    $user_name = $this->currentUser()->getDisplayName();
    return [
      '#title' => $this->t('Hello Page'),
      '#markup' => $this->t('Hello, @name!', ['@name' => $user_name]),
    ];
  }

}
