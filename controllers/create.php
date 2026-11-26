<?php
require_once __DIR__ . "/../functions.php";


$config = require('config.php');
$db = new Database($config['database']);

if ($_SERVER['REQUEST_METHOD'] === "POST"){
    $db->query("INSERT INTO groceries(name, quantity, price) VALUES(:name, :quantity, :price)", [
        'name' => $_POST['name'],
        'quantity' => $_POST['quantity'],
        'price' => $_POST['price']
    ]);

    header('Location: /'); //Na het klikken op save weer terug naar homepagina
    exit();
}

require __DIR__ . "/../views/create.view.php";