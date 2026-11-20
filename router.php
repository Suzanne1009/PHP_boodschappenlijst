<?php

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];


$routes = [
    "/" => "controllers/index.php",
    "/create" => "controllers/create.php"
];

function abort($code = 404){
    require "views/{$code}.php";
    http_response_code($code);
    die();
}


function routeToController($key, $array){
    if (array_key_exists($key, $array)) {
        require $array[$key];
    } else {
        abort();
    }
}

routeToController($uri, $routes);
