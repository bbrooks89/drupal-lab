<?php

declare(strict_types=1);

namespace Drupal\lab_portfolio\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Settings form at /admin/config/system/lab-portfolio.
 */
class SettingsForm extends ConfigFormBase {

  public function getFormId(): string {
    return 'lab_portfolio_settings';
  }

  protected function getEditableConfigNames(): array {
    return ['lab_portfolio.settings'];
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['heading'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Stats page heading'),
      '#default_value' => $this->config('lab_portfolio.settings')->get('heading'),
      '#required' => TRUE,
      '#maxlength' => 128,
    ];
    return parent::buildForm($form, $form_state);
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if (mb_strlen(trim($form_state->getValue('heading'))) < 3) {
      $form_state->setErrorByName('heading', $this->t('The heading must be at least 3 characters.'));
    }
    parent::validateForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('lab_portfolio.settings')
      ->set('heading', trim($form_state->getValue('heading')))
      ->save();
    parent::submitForm($form, $form_state);
  }

}
