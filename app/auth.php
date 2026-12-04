<?php
// app/auth.php

function require_login(): void {
  if (empty($_SESSION['user_id'])) {
    header("Location: /login_form.php");
    exit;
  }
}

function current_user_role(): int {
  return (int)($_SESSION['role'] ?? 0);
}

function require_admin(): void {
  require_login();
  if (current_user_role() !== 1) {
    http_response_code(403);
    header("Location: /unauthorized.php");
    exit;
  }
}
