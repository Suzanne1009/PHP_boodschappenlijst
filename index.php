<?php
require_once "functions.php";
require_once "router.php";
require_once "Database.php";

$config = require('config.php');

$db = new Database($config['database']);
$products = $db->query("SELECT * FROM groceries;")->fetchAll(PDO::FETCH_ASSOC);