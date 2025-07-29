<?php

declare(strict_types=1);

namespace Drupal\event_manager\Form;

use Drupal\Core\Database\Connection;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a taxonomy lookup form with dependency injection.
 */
final class TaxonomyLookUpForm extends FormBase
{

  /**
   * The entity type manager service.
   */
  protected EntityTypeManagerInterface $entityTypeManager;

  /**
   * The database connection service.
   */
  protected Connection $database;

  /**
   * The messenger service.
   */
  protected $messenger;

  /**
   * Constructs the form class.
   */
  public function __construct(
    EntityTypeManagerInterface $entityTypeManager,
    Connection $database,
    MessengerInterface $messenger
  ) {
    $this->entityTypeManager = $entityTypeManager;
    $this->database = $database;
    $this->messenger = $messenger;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self
  {
    return new self(
      $container->get('entity_type.manager'),
      $container->get('database'),
      $container->get('messenger')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'event_manager_taxonomy_look_up';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array
  {

    $form['#title'] = $this->t('Taxonomy Lookup');

    $form['term_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Taxonomy term name'),
      '#required' => TRUE,
      '#description' => $this->t('Enter the name of the taxonomy term to look up.'),
      '#autocomplete_route_name' => 'system.entity_autocomplete',
      '#autocomplete_route_parameters' => [
        'target_type' => 'taxonomy_term',
        'match_operator' => 'CONTAINS',
        'selection_handler' => 'default',
        'selection_settings_key' => 'default::taxonomy_term',
      ],
    ];

    $form['actions'] = [
      '#type' => 'actions',
      'submit' => [
        '#type' => 'submit',
        '#value' => $this->t('Search'),
        '#ajax' => [
          'callback' => '::ajaxSubmit', // fixed name
          'wrapper' => 'taxonomy-result-wrapper',
          'effect' => 'fade',
        ],
      ],
    ];

    $form['results'] = [ // fixed key name
      '#type' => 'container',
      '#attributes' => ['id' => 'taxonomy-result-wrapper'],
    ];

    // If form submitted, display results
    if ($term_name = $form_state->get('searched_term')) {
      $form['results'] += $this->getResults($term_name);
    }

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void
  {
    $form_state->setRebuild(TRUE);
    $form_state->set('searched_term', $form_state->getValue('term_name'));
    $this->messenger->addStatus($this->t('Search completed.'));
  }

  /**
   * Ajax callback.
   */
  public function ajaxSubmit(array &$form, FormStateInterface $form_state): array
  {
    return $form['results'];
  }

  /**
   * Fetch and build result array.
   */
  private function getResults(string $term_name): array
  {
    $output = [];

    // Load term by name
    $terms = $this->entityTypeManager
      ->getStorage('taxonomy_term')
      ->loadByProperties(['name' => $term_name]);

    if (empty($terms)) {
      return [
        '#markup' => $this->t('No taxonomy term found with this name.'),
      ];
    }

    $term = reset($terms);
    $output['term_info'] = [
      '#markup' => "<p><strong>Term ID:</strong> {$term->id()}<br><strong>UUID:</strong> {$term->uuid()}</p>",
    ];

    // Load nodes referencing this term
    $query = $this->database->select('taxonomy_index', 'ti');
    $query->join('node_field_data', 'n', 'ti.nid = n.nid');
    $query->fields('n', ['nid', 'title']);
    $query->condition('ti.tid', $term->id());
    $nodes = $query->execute()->fetchAll();

    if (empty($nodes)) {
      $output['nodes'] = ['#markup' => '<p>No nodes found for this term.</p>'];
      return $output;
    }

    $rows = [];
    foreach ($nodes as $node) {
      $url = Url::fromRoute('entity.node.canonical', ['node' => $node->nid])->toString();
      $rows[] = [
        'title' => $node->title,
        'url' => $url,
      ];
    }

    $header = [$this->t('Node Title'), $this->t('Node URL')];
    $table_rows = [];
    foreach ($rows as $row) {
      $table_rows[] = [
        'data' => [
          $row['title'],
          $row['url'],
        ],
      ];
    }

    $output['nodes'] = [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $table_rows,
      '#empty' => $this->t('No nodes available for this term.'),
    ];

    return $output;
  }

}
