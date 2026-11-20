<?php
require __DIR__ . "/../config.php";

//Berekenen van totaal:
$totalAmount = array_reduce($products, function ($carry, $product) {
    return $carry + ($product["price"] * $product["quantity"]); }, 0 ); //Carry is variabele waarin resultaat wordt opgeslagen, 0 is de initiele waarde van carry

require_once __DIR__ . "/../functions.php";
require __DIR__ . "/../views/index.view.php";



