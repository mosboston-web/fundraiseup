<?php

namespace Drupal\fundraiseup\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure Fundraise Up integration settings for this site.
 */
class SettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'fundraiseup_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['fundraiseup.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['account_id'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Account ID'),
      '#description' => $this->t(
        "The Fundraise Up organization account ID. To find this value, log in to your Fundraise Up dashboard and look for the 8 digit code in all the URLs. For instance, <code>https://dashboard.fundraiseup.com/ABCDEXYZ/campaigns</code> indicates an account ID of <strong>ABCDEXYZ</strong>."
      ),
      '#default_value' => $this->config('fundraiseup.settings')->get('account_id'),
      '#required' => TRUE,
      '#size' => 12,
      '#maxlength' => 32,
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $account_id = trim($form_state->getValue('account_id'));
    $form_state->setValue('account_id', $account_id);
    if (!ctype_alnum($account_id)) {
      $form_state->setErrorByName('account_id', $this->t('The account ID may only contain letters and numbers.'));
    }
    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('fundraiseup.settings')
      ->set('account_id', $form_state->getValue('account_id'))
      ->save();
    parent::submitForm($form, $form_state);
  }

}
