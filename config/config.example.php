<?php
// config/config.example.php
// Copy this file to config/config.php and set your own database credentials.
// config/config.php is git-ignored, so your credentials stay local.
return [
  'db' => [
    'host'     => 'localhost',
    'dbname'   => 'belge',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
  ],
  'upload' => [
    'max_bytes'   => 10 * 1024 * 1024, // 10MB
    'allowed_ext' => ['pdf','jpg','jpeg','png','doc','docx','xls','xlsx'],
  ],
];
