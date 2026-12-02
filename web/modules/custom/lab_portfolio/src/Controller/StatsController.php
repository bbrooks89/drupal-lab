<?php

declare(strict_types=1);

namespace Drupal\lab_portfolio\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\lab_portfolio\PortfolioStats;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Builds the /portfolio/stats page.
 */
class StatsController extends ControllerBase {

  public function __construct(
    protected PortfolioStats $stats,
  ) {}

  /**
   * Dependency injection: pull our service out of the container.
   */
  public static function create(ContainerInterface $container): static {
    return new static($container->get('lab_portfolio.stats'));
  }

  /**
   * Returns a render array; Twig turns it into HTML.
   */
  public function page(): array {
    return [
      '#theme' => 'lab_portfolio_stats',
      '#heading' => $this->config('lab_portfolio.settings')->get('heading'),
      '#counts' => $this->stats->countByType(),
      '#cache' => [
        // Rebuild when any node changes or the heading is edited.
        'tags' => ['node_list', 'config:lab_portfolio.settings'],
        'contexts' => ['user.permissions'],
      ],
    ];
  }

}
