<?php
// config/config.example.php
// Copy this file to config/config.php and fill in your own values.
// config/config.php is ignored by git so your credentials stay local.
return [
  'db' => [
    'host' => 'localhost',
    'name' => 'belge',
    'user' => 'your_db_user',
    'pass' => 'your_db_password',
    'charset' => 'utf8mb4',
  ],
  'upload' => [
    'max_bytes' => 10 * 1024 * 1024, // 10MB
    'allowed_ext' => ['pdf','jpg','jpeg','png','doc','docx','xls','xlsx'],
  ]
];
