<?php
require_once __DIR__ . "/../functions.php";
require 'Validator.php';

$config = require('config.php');
$db = new Database($config['database']);

if ($_SERVER['REQUEST_METHOD'] === "POST"){
    $errors = [];

    if (! Validator::string($_POST['name'], 1, 100)){
        $errors['name'] = 'A name of no more than 100 characters is required';
    }

    if (! Validator::integer($_POST['quantity'], 1, 100)){
        $errors['quantity'] = 'Quantity must be between 1 and 100';
    }

    if (! Validator::decimal($_POST['price'], 1, 1000)){
        $errors['price'] = 'Enter a valid price';
    }

    if (empty($errors)){
        $db->query("INSERT INTO groceries(name, quantity, price) VALUES(:name, :quantity, :price)", [
            'name' => $_POST['name'],
            'quantity' => $_POST['quantity'],
            'price' => $_POST['price']
        ]);
        
        header('Location: /'); //Na het klikken op save weer terug naar homepagina
        exit();
    }
    

}

require __DIR__ . "/../views/create.view.php";