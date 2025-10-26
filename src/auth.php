<?php
session_start();

function registerUser($name, $email, $password) {
  $users = json_decode(file_get_contents(__DIR__ . '/../data/users.json'), true) ?? [];

  foreach ($users as $u) {
    if ($u['email'] === $email) {
      return "User already exists.";
    }
  }

  $users[] = [
    'name' => $name,
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT),
  ];

  file_put_contents(__DIR__ . '/../data/users.json', json_encode($users, JSON_PRETTY_PRINT));
  return true;
}

function loginUser($email, $password) {
  $users = json_decode(file_get_contents(__DIR__ . '/../data/users.json'), true) ?? [];

  foreach ($users as $u) {
    if ($u['email'] === $email && password_verify($password, $u['password'])) {
      $_SESSION['user'] = $u;
      return true;
    }
  }

  return false;
}

function logoutUser() {
  session_destroy();
}
