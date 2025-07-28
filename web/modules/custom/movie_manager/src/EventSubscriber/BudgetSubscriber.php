<?php

declare(strict_types=1);

namespace Drupal\movie_manager\EventSubscriber;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\node\NodeInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Displays a message on movie nodes based on budget.
 */
final class BudgetSubscriber implements EventSubscriberInterface
{

  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
    private readonly MessengerInterface $messenger,
  ) {
  }

  public static function getSubscribedEvents(): array
  {
    return [
      KernelEvents::CONTROLLER => 'onKernelController',
    ];
  }

  /**
   * Detects movie node and adds budget message before rendering.
   */
  public function onKernelController(ControllerEvent $event): void
  {
    $request = $event->getRequest();

    if ($request->attributes->get('_route') === 'entity.node.canonical') {
      $node = $request->attributes->get('node');
      if ($node instanceof NodeInterface && $node->bundle() === 'movie') {
        $budget_amount = (float) $this->configFactory
          ->get('movie_manager.settings')
          ->get('budget_amount');

        $movie_price = (float) $node->get('field_movie_price')->value;

        if ($budget_amount > $movie_price) {
          $this->messenger->addStatus('The movie is under budget.');
        } elseif ($budget_amount < $movie_price) {
          $this->messenger->addWarning('The movie is over budget.');
        } else {
          $this->messenger->addMessage('The movie is within budget.');
        }
      }
    }
  }
}
