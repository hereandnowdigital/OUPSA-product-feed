<?php
  spl_autoload_register('OUPSAProductFeed_autoloader');
  function OUPSAProductFeed_autoloader($class) {
    $namespace = 'OUPSAFEED';
    $sub_dir = DIRECTORY_SEPARATOR . 'CLASSES' .  DIRECTORY_SEPARATOR;

    if ( ! str_starts_with( $class, $namespace ) ) {
      return;
    }

    $class = str_replace([$namespace, '\\', DIRECTORY_SEPARATOR], '', $class) . '.php';
    $path = __DIR__ . $sub_dir .  $class;

    if (file_exists($path))
      require_once($path);

  }
