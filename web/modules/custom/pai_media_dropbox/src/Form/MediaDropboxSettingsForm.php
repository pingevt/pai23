<?php

namespace Drupal\pai_media_dropbox\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 *
 */
class MediaDropboxSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['pai_media_dropbox.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'pai_media_dropbox_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('pai_media_dropbox.settings');

    $form['directory_path'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Directory Path'),
      '#description' => $this->t('Enter the absolute path where media files will be scanned.'),
      '#default_value' => $config->get('directory_path') ?? 'public://media_dropbox',
      '#required' => TRUE,
    ];

    $form['allowed_extensions'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Allowed File Extensions'),
      '#description' => $this->t('Enter comma-separated file extensions (e.g., jpg,png,gif,mp4).'),
      '#default_value' => $config->get('allowed_extensions') ?? 'jpg,png,gif,mp4,mov',
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('pai_media_dropbox.settings')
      ->set('directory_path', $form_state->getValue('directory_path'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
