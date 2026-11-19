<?php
$products = [
    [
        "name" => "Rijst",
        "price" => 1.00,
        "amount" => 3
    ],
    [            
        "name" => "Brocolli",
        "price" => 0.99,
        "amount" => 1
    ],
    [            
        "name" => "Koekjes",
        "price" => 1.20,
        "amount" => 2
    ],
    [            
        "name" => "Noten",
        "price" => 2.99,
        "amount" => 1
    ]
];
    
//Berekenen van totaal:
$totalAmount = array_reduce($products, function ($carry, $product) {
    return $carry + ($product["price"] * $product["amount"]); }, 0 ); //Carry is variabele waarin resultaat wordt opgeslagen, 0 is de initiele waarde van carry

require_once __DIR__ . "/../functions.php";
require __DIR__ . "/../views/index.view.php";



