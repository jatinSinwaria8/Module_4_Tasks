<?php

declare(strict_types=1);

namespace Drupal\movie_manager;

use Drupal\Core\Config\Entity\ConfigEntityListBuilder;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\EntityStorageInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a listing of award winning movies.
 */
final class AwardWinningMoviesListBuilder extends ConfigEntityListBuilder
{

  protected EntityStorageInterface $nodeStorage;

  public function __construct(
    EntityTypeInterface $entity_type,
    EntityStorageInterface $storage,
    EntityStorageInterface $node_storage
  ) {
    parent::__construct($entity_type, $storage);
    $this->nodeStorage = $node_storage;
  }

  public static function createInstance(ContainerInterface $container, EntityTypeInterface $entity_type): self
  {
    return new static(
      $entity_type,
      $container->get('entity_type.manager')->getStorage($entity_type->id()),
      $container->get('entity_type.manager')->getStorage('node')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function buildHeader(): array
  {
    $header['label'] = $this->t('Label');
    $header['movie'] = $this->t('Movie');
    $header['award_name'] = $this->t('Award Name');
    $header['year'] = $this->t('Year');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity): array
  {
    /** @var \Drupal\movie_manager\AwardWinningMoviesInterface $entity */
    $movie_id = $entity->getMovie();
    $movie_name = '';
    if ($movie_id) {
      $movie_node = $this->nodeStorage->load($movie_id);
      $movie_name = $movie_node ? $movie_node->label() : $this->t('Missing Movie');
    } else {
      $movie_name = $this->t('Missing Movie');
    }

    $row['label'] = $entity->label();
    $row['movie'] = $movie_name;
    $row['award_name'] = $entity->getAwardName();
    $row['year'] = $entity->getYear();
    return $row + parent::buildRow($entity);
  }

}
