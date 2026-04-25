<?php
require 'app/Config/Paths.php';
$config = new Config\Paths();
require rtrim($config->systemDirectory, '\\/ ') . DIRECTORY_SEPARATOR . 'bootstrap.php';

$db = \Config\Database::connect();
$tables = $db->listTables();
print_r($tables);
