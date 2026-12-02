<?php

declare(strict_types=1);

namespace Drupal\lab_portfolio\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\node\NodeInterface;

/**
 * Hook implementations (Drupal 11.1+ object-oriented hooks).
 *
 * Classes in src/Hook are found automatically and autowired as services.
 */
class LabPortfolioHooks {

  use StringTranslationTrait;

  public function __construct(
    protected LoggerChannelFactoryInterface $loggerFactory,
  ) {}

  /**
   * Implements hook_theme(): registers the lab_portfolio_stats template.
   */
  #[Hook('theme')]
  public function theme(): array {
    return [
      'lab_portfolio_stats' => [
        'variables' => ['heading' => NULL, 'counts' => []],
      ],
    ];
  }

  /**
   * Implements hook_node_insert(): logs every new Project.
   */
  #[Hook('node_insert')]
  public function nodeInsert(NodeInterface $node): void {
    if ($node->bundle() === 'project') {
      $this->loggerFactory->get('lab_portfolio')->info('New project created: @title (nid @nid)', [
        '@title' => $node->label(),
        '@nid' => $node->id(),
      ]);
    }
  }

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name === 'help.page.lab_portfolio') {
      return '<p>' . $this->t('Adds a portfolio stats page, a Latest projects block and a settings form.') . '</p>';
    }
    return NULL;
  }

}
