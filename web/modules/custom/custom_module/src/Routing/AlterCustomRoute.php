<?php

/**
 * @file
 * Contains \Drupal\custom_module\Routing\AlterCustomRoute.
 * This file alters the routing for the custom page.
 */

namespace Drupal\custom_module\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

class AlterCustomRoute extends RouteSubscriberBase {

  /**
   * {@inheritdoc}
   */
  protected function alterRoutes(RouteCollection $collection) {

    if ($route = $collection->get('custom_module.custom_page_route')) {
      $route->setRequirement('_role', 'administrator');
    }
  }

}
