<?php

namespace Drupal\pai_media_dropbox\Service;

use Drupal\Core\Config\ConfigFactoryInterface;

class MediaDropboxService {

  protected $configFactory;

  public function __construct(ConfigFactoryInterface $configFactory) {
    $this->configFactory = $configFactory;
  }

  /**
   * Recursively scan the media dropbox directory.
   */
  public function scanDirectory($directory = NULL) {
    if (!$directory) {
      $directory = $this->configFactory->get('pai_media_dropbox.settings')->get('directory_path');
    }

    if (!is_dir($directory)) {
      throw new \Exception("The provided path is not a valid directory: $directory");
    }

    return $this->scan($directory);
  }

  /**
   * Helper function to recursively scan a directory.
   */
  private function scan($directory) {
    $files = [];
    $items = scandir($directory);
    $allowed_extensions = $this->configFactory->get('pai_media_dropbox.settings')->get('allowed_extensions');
    $allowed_extensions = array_map('trim', explode(',', strtolower($allowed_extensions)));

    foreach ($items as $item) {
      if ($item === '.' || $item === '..') {
        continue;
      }

      $path = $directory . DIRECTORY_SEPARATOR . $item;
      if (is_dir($path)) {
        $files = array_merge($files, $this->scan($path));
      }
      else {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (empty($allowed_extensions) || in_array($extension, $allowed_extensions)) {
          $files[] = $path;
        }
      }
    }

    return $files;
  }

}
