<?php

declare(strict_types=1);

namespace Drupal\custom_module\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides an user_hello_block block.
 */
#[Block(
  id: 'custom_module_user_hello_block',
  admin_label: new TranslatableMarkup('user_hello_block'),
  category: new TranslatableMarkup('Custom'),
)]
final class UserHelloBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * Constructs the plugin instance.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    private readonly AccountProxyInterface $currentUser,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): self {
    return new self(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('current_user'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {

    $current_user_role = $this->currentUser->getRoles()[0] ?? 'anonymous';

    $build['content'] = [
      '#markup' => $this->t('Welcome, @role user!', ['@role' => $current_user_role]),
    ];
    return $build;
  }

}
