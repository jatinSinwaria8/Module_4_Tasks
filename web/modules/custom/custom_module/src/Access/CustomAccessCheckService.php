<?php

namespace Drupal\custom_module\Access;

use Drupal\Core\Session\AccountProxyInterface;
use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessCheckInterface;
use Symfony\Component\Routing\Route;
use Drupal\Core\Session\AccountInterface;

class CustomAccessCheckService implements AccessCheckInterface {

  protected $currentUser;

  /**
   * Constructor.
   * Initializes the service with the current user account.
   */
  public function __construct(AccountProxyInterface $current_user) {
    $this->currentUser = $current_user;
  }

  /**
   * Access check: allow only UID 1.
   */
  public function access(Route $route, AccountInterface $account) {

    \Drupal::logger('debug')->debug('DI User: ' . $this->currentUser->id());
    \Drupal::logger('debug')->debug('Access Param User: ' . $account->id());

    // Allow only if current user's ID is 0.
    if ($account->id() == 1) {
      return AccessResult::allowed()->cachePerUser();
    }
    return AccessResult::forbidden();
  }

  /**
   * This access check applies only to routes with _custom_access.
   */
 public function applies(Route $route) {
  $requirement = $route->getRequirement('_custom_access');
  return is_string($requirement) && str_contains($requirement, 'custom_access_check_service::access');
}

}
