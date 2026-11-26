<?php
require_once "functions.php";
require_once "Database.php";
require_once "router.php";

$config = require('config.php');

$db = new Database($config['database']);
$products = $db->query("SELECT * FROM groceries;")->fetchAll(PDO::FETCH_ASSOC); //fetch for one result, fetchAll for multiple