<?php

/**
 * @file
 * event_manager.views.inc
 */

/**
 * Implements hook_views_data_alter().
 */
function event_manager_views_data_alter(array &$data): void
{
  // Attach to the *field storage* table for the entity reference.
  $data['node__field_event_name']['event_manager_venue_event_relationship'] = [
    'title' => t('Related Event'),
    'help' => t('Join each Venue node to its referenced Event node.'),
    'relationship' => [
      'id' => 'standard',                         // use Drupal's standard handler
      'base' => 'node_field_data',                  // the Event base table
      'base field' => 'nid',                              // Event.nid
      'relationship field' => 'field_event_name_target_id',       // column on node__field_event_name
      'label' => t('Related Event'),
    ],
  ];
}
