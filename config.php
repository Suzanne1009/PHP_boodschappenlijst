<?php
require __DIR__ . "/Database.php";
$db = new Database();
$products = $db->query("SELECT * FROM groceries;")->fetchAll(PDO::FETCH_ASSOC);