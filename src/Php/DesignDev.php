<?php
namespace Waxedphp\Waxedphpdev\Php;

use Waxedphp\Waxedphp\Php\Config;
use Waxedphp\Waxedphp\Php\Design;
use Waxedphp\Waxedphp\Php\Utils;


class DesignDev extends Design {

  /**
  * load
  *
  * @param string $type
  * @param array<string> $route
  * @return string
  */
  protected function load(string $type, array $route): string {
    $p = [$this->path];
    $p = array_merge($p, $route);
    $p = implode(DIRECTORY_SEPARATOR, $p);
    $p .= '.' . $this->mode;
    $pp = Utils::resolvePath($p);
    if (!$pp) $pp = '';
    //if (!$this->isInsideDesignPath($pp)) {
    if (!Utils::pathIsFileInsidePath($pp, $this->path)) {
      return $this->errorMessage("DEV! Invalid path: " . htmlspecialchars($pp, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . " (".$this->path.")");
    };
    if (file_exists($pp)) {
      return (String)file_get_contents($pp);
    };
    return htmlspecialchars($p, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '<div class="jsonviewer" data-collapsed="false" ></div>';
  }

  /**
  * load html
  *
  * @param string $type
  * @param array<string> $route
  * @return string
  */
  protected function loadHTML(string $type, array $route): string {
    $p = [$this->path];
    $p = array_merge($p, $route);
    $p = implode(DIRECTORY_SEPARATOR, $p);
    $p .= '.' . $this->mode;
    $pp = Utils::resolvePath($p);
    if (!$pp) $pp = '';
    //if (!$this->isInsideDesignPath($pp)) {
    if (!Utils::pathIsFileInsidePath($pp, $this->path)) {
      return $this->errorMessage("DEV! Invalid path: " . htmlspecialchars($p, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . " (".$this->path.")");
    };

    if (!$pp) {
      $pp = 'NULL';
    } else if (file_exists($pp)) {
      return (String)file_get_contents($pp);
    };

    return htmlspecialchars($pp, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '<div class="jsonviewer" data-collapsed="false" ></div>';
  }


}

