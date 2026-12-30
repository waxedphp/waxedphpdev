<?php
namespace Waxedphp\Waxedphpdev\Php\Builders;

use Waxedphp\Waxedphp\Php\Config;
use Waxedphp\Waxedphp\Waxed;

class Composer {

  private ?Config $config = null;

  public function __construct() {
    $this->config = new Config();
  }

  public function prepareProd() {
    $cmd = 'COMPOSER_MIRROR_PATH_REPOS=1 composer install --no-dev --classmap-authoritative --prefer-dist --no-interaction --no-progress';
    exec($cmd, $a);
    print_r($a);
  }

  public function prepareDev() {
    $cmd = 'composer update';
    exec($cmd, $a);
    print_r($a);
  }


}
