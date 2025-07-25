<?php

declare(strict_types=1);

namespace Drupal\movie_manager\Entity;

use Drupal\Core\Config\Entity\ConfigEntityBase;
use Drupal\Core\Entity\Attribute\ConfigEntityType;
use Drupal\Core\Entity\EntityDeleteForm;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\movie_manager\AwardWinningMoviesInterface;
use Drupal\movie_manager\AwardWinningMoviesListBuilder;
use Drupal\movie_manager\Form\AwardWinningMoviesForm;

/**
 * Defines the award winning movies entity type.
 */
#[ConfigEntityType(
  id: 'award_winning_movies',
  label: new TranslatableMarkup('Award winning movies'),
  label_collection: new TranslatableMarkup('Award winning movies'),
  label_singular: new TranslatableMarkup('award winning movie'),
  label_plural: new TranslatableMarkup('award winning movies'),
  config_prefix: 'award_winning_movies',
  entity_keys: [
    'id' => 'id',
    'label' => 'label',
    'uuid' => 'uuid',
  ],
  handlers: [
    'list_builder' => AwardWinningMoviesListBuilder::class,
    'form' => [
      'add' => AwardWinningMoviesForm::class,
      'edit' => AwardWinningMoviesForm::class,
      'delete' => EntityDeleteForm::class,
    ],
  ],
  links: [
    'collection' => '/admin/structure/award-winning-movies',
    'add-form' => '/admin/structure/award-winning-movies/add',
    'edit-form' => '/admin/structure/award-winning-movies/{award_winning_movies}',
    'delete-form' => '/admin/structure/award-winning-movies/{award_winning_movies}/delete',
  ],
  admin_permission: 'administer award_winning_movies',
  label_count: [
    'singular' => '@count award winning movie',
    'plural' => '@count award winning movies',
  ],
  config_export: [
    'id',
    'label',
    'year',
    'award_name',
    'movie',
  ],
)]
final class AwardWinningMovies extends ConfigEntityBase implements AwardWinningMoviesInterface
{

  /**
   * The example ID.
   */
  protected string $id;

  /**
   * The example label.
   */
  protected string $label;

  /**
   * The year the movie won the award.
   */
  protected int $year;

  /**
   * The awards won by the movie.
   */
  protected string $award_name;

  /**
   * The movie entity.
   */
  protected $movie;

  /**
   * Gets the award name.
   */
  public function getAwardName(): string
  {
    return $this->award_name;
  }

  /**
   * Sets the award name.
   */
  public function setAwardName(string $award_name): static
  {
    $this->award_name = $award_name;
    return $this;
  }

  /**
   * Gets the movie node ID.
   */
  public function getMovie(): ?int
  {
    return $this->get('movie')?->target_id ?? null;
  }

  /**
   * Sets the movie node ID.
   */
  public function setMovie(int $nid): static
  {
    $this->movie = \Drupal::entityTypeManager()->getStorage('node')->load($nid);
    return $this;
  }

  /**
   * Gets the award year.
   */
  public function getYear(): int
  {
    return $this->year;
  }

  /**
   * Sets the award year.
   */
  public function setYear(int $year): static
  {
    $this->year = $year;
    return $this;
  }

}
