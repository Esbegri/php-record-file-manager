<?php
// app/auth.php

function require_login(): void {
  if (empty($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit;
  }
}

function current_user_role(): int {
  return (int)($_SESSION['role'] ?? 0);
}

function current_username(): string {
  return (string)($_SESSION['user'] ?? '');
}

function is_admin(): bool {
  return current_user_role() === 1;
}

function require_admin(): void {
  require_login();
  if (!is_admin()) {
    http_response_code(403);
    header("Location: unauthorized.php");
    exit;
  }
}

function require_post(): void {
  if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    die('Invalid request method.');
  }
  csrf_verify();
}
