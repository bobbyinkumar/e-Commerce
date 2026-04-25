<?php
require 'app/Config/Paths.php';
$config = new Config\Paths();
require rtrim($config->systemDirectory, '\\/ ') . DIRECTORY_SEPARATOR . 'bootstrap.php';

$db = \Config\Database::connect();
$query = $db->query("SELECT name, image FROM categories");
print_r($query->getResultArray());
