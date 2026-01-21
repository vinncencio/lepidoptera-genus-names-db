<?php
define('ROOT', dirname(__FILE__) . '/');
define('HOST', 'http://' . $_SERVER['HTTP_HOST'] . '/');

session_start();
return [
    'database' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'name' => 'LepDB',
        'charset' => 'utf8mb4'
    ],
    'pagination' => [
        'default_limit' => 10,
        'max_limit' => 100
    ]
];