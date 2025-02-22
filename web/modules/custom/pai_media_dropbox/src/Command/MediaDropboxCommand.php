<?php

namespace Drupal\pai_media_dropbox\Command;

use Drupal\pai_media_dropbox\Service\MediaDropboxService;
use Drush\Attributes as CLI;
use Drush\Commands\DrushCommands;

class MediaDropboxCommand extends DrushCommands {

  protected $scannerService;

  public function __construct(MediaDropboxService $scannerService) {
    parent::__construct();
    $this->scannerService = $scannerService;
  }

  /**
   * Scan the configured media dropbox directory.
   */
  #[CLI\Command(name: 'pai_media_dropbox:scan')]
  #[CLI\Help(description: 'Scans the configured media dropbox directory recursively.')]
  public function scanDirectory() {
    try {
      $files = $this->scannerService->scanDirectory();
      $this->output()->writeln("Files found:");
      foreach ($files as $file) {
        $this->output()->writeln($file);
      }
    }
    catch (\Exception $e) {
      $this->output()->writeln("<error>{$e->getMessage()}</error>");
    }
  }

}
