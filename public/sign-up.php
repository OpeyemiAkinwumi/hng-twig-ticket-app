<?php
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/auth.php';

$twig = getTwig();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirm = $_POST['confirm_password'];

  if ($password !== $confirm) {
    $message = "Passwords do not match.";
  } else {
    $result = registerUser($name, $email, $password);
    $message = $result === true ? "Account created successfully!" : $result;
  }
}

echo $twig->render('sign_up.html.twig', ['message' => $message]);
