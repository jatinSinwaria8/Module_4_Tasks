<?php

declare(strict_types=1);

namespace Drupal\event_manager\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\Connection;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Returns responses for event_manager routes.
 */
final class EventsDashboardController extends ControllerBase
{

  /**
   * The controller constructor.
   */
  public function __construct(
    private readonly Connection $connection,
  ) {
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): self
  {
    return new self(
      $container->get('database'),
    );
  }

  /**
   * Builds the response with tables.
   */
  public function __invoke(): array
  {
    $yearly_events = $this->getYearlyEventsCount();
    $quarterly_events = $this->getQuarterlyEventsCount();
    $events_by_type = $this->getEventsCountByType();

    $yearly_table = [
      '#type' => 'table',
      '#header' => [
        $this->t('Year'),
        $this->t('Event Count'),
      ],
      '#rows' => [],
      '#caption' => $this->t('Events Count by Year'),
    ];
    foreach ($yearly_events as $row) {
      $yearly_table['#rows'][] = [
        $row->event_year,
        $row->event_count,
      ];
    }

    $quarterly_table = [
      '#type' => 'table',
      '#header' => [
        $this->t('Year'),
        $this->t('Quarter'),
        $this->t('Event Count'),
      ],
      '#rows' => [],
      '#caption' => $this->t('Events Count by Quarter'),
    ];
    foreach ($quarterly_events as $row) {
      $quarterly_table['#rows'][] = [
        $row->event_year,
        'Q' . $row->event_quarter,
        $row->event_count,
      ];
    }

    $type_table = [
      '#type' => 'table',
      '#header' => [
        $this->t('Event Type'),
        $this->t('Event Count'),
      ],
      '#rows' => [],
      '#caption' => $this->t('Events Count by Type'),
    ];
    foreach ($events_by_type as $row) {
      $type_table['#rows'][] = [
        $row->event_type,
        $row->event_count,
      ];
    }

    return [
      '#type' => 'container',
      'yearly' => $yearly_table,
      'quarterly' => $quarterly_table,
      'type' => $type_table,
    ];
  }

  private function getYearlyEventsCount()
  {
    $query = $this->connection->select('node__field_event_date', 'ed');
    $query->addExpression('YEAR(ed.field_event_date_value)', 'event_year');
    $query->addExpression('COUNT(ed.field_event_date_value)', 'event_count');
    $query->groupBy('event_year');
    $query->orderBy('event_year', 'DESC');
    return $query->execute()->fetchAll();
  }

  private function getQuarterlyEventsCount(): array
  {
    $query = $this->connection->select('node__field_event_date', 'ed');
    $query->addExpression('YEAR(ed.field_event_date_value)', 'event_year');
    $query->addExpression('QUARTER(ed.field_event_date_value)', 'event_quarter');
    $query->addExpression('COUNT(ed.field_event_date_value)', 'event_count');
    $query->groupBy('event_year');
    $query->groupBy('event_quarter');
    $query->orderBy('event_year', 'DESC');
    $query->orderBy('event_quarter', 'ASC');
    return $query->execute()->fetchAll();
  }

  private function getEventsCountByType(): array
  {
    $query = $this->connection->select('node__field_event_type', 'et');
    $query->addField('et', 'field_event_type_value', 'event_type');
    $query->addExpression('COUNT(et.entity_id)', 'event_count');
    $query->groupBy('event_type');
    $query->orderBy('event_count', 'DESC');
    return $query->execute()->fetchAll();
  }

}
