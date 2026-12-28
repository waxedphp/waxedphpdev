<?php

namespace Waxedphp\Waxedphpdev\Php;

use Waxedphp\Waxedphp\Php\Dependency;

class DependencyDev extends Dependency {

  public function getInstallScript(): ?string {
    if (!$this->packagePath) return null;
    $f = $this->packagePath . DIRECTORY_SEPARATOR . 'install.sh';
    if (!is_file($f)) return null;
    return file_get_contents($f);
  }

  public function doInstallScript(): ?string {
    if (!$this->packagePath) return null;
    $f = $this->packagePath . DIRECTORY_SEPARATOR . 'install.sh';
    echo "\n$f\n";
    if (!is_file($f)) return null;
    $re = [];
    exec(escapeshellarg($f), $re);
    print_r($re);
    return file_get_contents($f);
  }

}
