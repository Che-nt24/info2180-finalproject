<?php
return ['user' => 'yourname', 'pass' => 'yourpassword'];

$config = [
    'dsn'  => 'mysql:host=localhost;dbname=dolphin_crm;charset=utf8mb4',
    'user' => 'root',
    'pass' => '',
];

if (file_exists(__DIR__ . '/config.local.php')) {
    $config = array_merge($config, require __DIR__ . '/config.local.php');
}

return $config;
