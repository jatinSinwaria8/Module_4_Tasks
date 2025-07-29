<?php

declare(strict_types=1);

namespace Drupal\movie_manager;

use Drupal\Core\Config\Entity\ConfigEntityInterface;

/**
 * Provides an interface defining an award winning movies entity type.
 */
interface AwardWinningMoviesInterface extends ConfigEntityInterface
{

  /**
   * Gets the award name.
   */
  public function getAwardName(): string;

  /**
   * Sets the award name.
   */
  public function setAwardName(string $award_name): static;

  /**
   * Gets the movie node ID.
   */
  public function getMovie(): ?int;

  /**
   * Sets the movie node ID.
   */
  public function setMovie(int $nid): static;

  /**
   * Gets the award year.
   */
  public function getYear(): int;

  /**
   * Sets the award year.
   */
  public function setYear(int $year): static;

}
