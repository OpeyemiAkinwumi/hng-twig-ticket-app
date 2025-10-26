<?php
require_once __DIR__ . '/../vendor/autoload.php';

function getTwig() {
  $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
  $twig = new \Twig\Environment($loader, [
    'cache' => false,
  ]);
  return $twig;
}
