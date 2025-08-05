<?php

declare(strict_types=1);

namespace Drupal\event_manager\Plugin\views\relationship;

use Drupal\views\Attribute\ViewsRelationship;
use Drupal\views\Plugin\views\relationship\RelationshipPluginBase;

/**
 * Joins Venue nodes to their referenced Event.
 */
#[ViewsRelationship("event_manager_venue_event_relationship")]
final class VenueEventRelationship extends RelationshipPluginBase {

  public function query(): void {
    $this->ensureMyTable();
    $join = [
      'table'       => 'node_field_data',                // Event base table
      'field'       => 'nid',                            // Event.nid
      'left_table'  => $this->tableAlias,                // Venue table alias
      'left_field'  => 'field_event_name_target_id',     // Venue→Event ID column
      'type'        => 'LEFT',
    ];
    $this->alias = $this->query->addRelationship(
      $this->relationship,
      $join,
      'node_field_data'
    );
  }
}
