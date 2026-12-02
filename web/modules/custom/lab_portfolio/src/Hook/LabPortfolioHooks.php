<?php

declare(strict_types=1);

namespace Drupal\lab_portfolio\Hook;

use Drupal\Core\Form\FormStateInterface;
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
   * Implements hook_node_presave(): cleans up a Project before it is saved.
   *
   * Runs for every node save, just before the database write, so changes
   * made to $node here are what gets stored.
   */
  #[Hook('node_presave')]
  public function nodePresave(NodeInterface $node): void {
    if ($node->bundle() !== 'project') {
      return;
    }

    // Remove stray spaces around the title.
    $node->setTitle(trim((string) $node->getTitle()));

    // Store repository links as https.
    if (!$node->get('field_repo_url')->isEmpty()) {
      $uri = $node->get('field_repo_url')->uri;
      if (str_starts_with($uri, 'http://')) {
        $node->get('field_repo_url')->uri = 'https://' . substr($uri, 7);
      }
    }
  }

  /**
   * Implements hook_form_alter(): customizes the Project add and edit forms.
   */
  #[Hook('form_alter')]
  public function formAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
    if (!in_array($form_id, ['node_project_form', 'node_project_edit_form'], TRUE)) {
      return;
    }

    // Help text and placeholder on the repository field.
    if (isset($form['field_repo_url']['widget'][0]['uri'])) {
      $form['field_repo_url']['widget'][0]['uri']['#description'] = $this->t('Link to the GitHub repository, for example https://github.com/bbrooks89/drupal-lab.');
      $form['field_repo_url']['widget'][0]['uri']['#attributes']['placeholder'] = 'https://github.com/...';
    }

    // Add our own validation step after Drupal's built-in checks.
    $form['#validate'][] = [static::class, 'validateRepoUrl'];
  }

  /**
   * Form validation callback: the repository link must point to GitHub.
   */
  public static function validateRepoUrl(array &$form, FormStateInterface $form_state): void {
    $uri = trim((string) $form_state->getValue(['field_repo_url', 0, 'uri']));
    if ($uri === '') {
      return;
    }
    // Accept links typed without http:// or https://.
    if (!preg_match('#^[a-z][a-z0-9+.-]*://#i', $uri)) {
      $uri = 'https://' . $uri;
    }
    $host = strtolower((string) parse_url($uri, PHP_URL_HOST));
    if (!in_array($host, ['github.com', 'www.github.com'], TRUE)) {
      $form_state->setErrorByName('field_repo_url][0][uri', t('The repository link must be a github.com URL.'));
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
