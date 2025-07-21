<?php

/**
 * @file
 * Contains controller to display a simple "Hello, World!" page.
 */
namespace Drupal\custom_module\Controller;

use Drupal\Core\Controller\ControllerBase;

class CustomPage extends ControllerBase {

  public function content() {
    $user_name = $this->currentUser()->getDisplayName();
    return [
      '#title' => $this->t('Routing task Custom Page'),
      '#markup' => $this->t('Custom Page for routing tasks'),
    ];
  }

}
