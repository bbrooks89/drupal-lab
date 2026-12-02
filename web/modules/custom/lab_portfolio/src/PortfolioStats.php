<?php

declare(strict_types=1);

namespace Drupal\lab_portfolio;

use Drupal\Core\Entity\EntityTypeManagerInterface;

/**
 * Counts published nodes per content type.
 *
 * Registered as the "lab_portfolio.stats" service in lab_portfolio.services.yml.
 */
class PortfolioStats {

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {}

  /**
   * Returns ['project' => ['label' => 'Project', 'count' => 3], ...].
   */
  public function countByType(): array {
    $types = $this->entityTypeManager->getStorage('node_type')->loadMultiple();
    $storage = $this->entityTypeManager->getStorage('node');

    $counts = [];
    foreach ($types as $id => $type) {
      $counts[$id] = [
        'label' => $type->label(),
        'count' => (int) $storage->getQuery()
          ->accessCheck(TRUE)
          ->condition('type', $id)
          ->condition('status', 1)
          ->count()
          ->execute(),
      ];
    }
    return $counts;
  }

}
