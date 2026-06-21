<?php

require_once 'libs/router/router.php';
require_once 'app/controllers/products-api.controller.php';

// crea el router
$router = new Router();

// define la tabla de ruteo
$router->addRoute('productos', 'GET', 'ProductsApiController', 'getProducts');
$router->addRoute('productos/:id', 'GET', 'ProductsApiController', 'getProductById');
$router->addRoute('productos', 'POST', 'ProductsApiController', 'insertProduct');
$router->addRoute('productos/:id', 'PUT', 'ProductsApiController', 'updateProduct');

// rutea según recurso y método de la solicitud
$router->route($_GET["resource"], $_SERVER['REQUEST_METHOD']);