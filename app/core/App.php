<?php
require_once(__DIR__."/../models/ProductModel.php");
require_once(__DIR__."/../controllers/ProductController.php");
require_once(__DIR__."/Router.php");

const ROOT_APP_PATH = "localhost:8080/";

class App{
    public static function start(){

        $uri = $_SERVER["REQUEST_URI"];
        $uri_elements = explode("/",$uri);

        $controllerName = $uri_elements[1] ?? "";
        $methodName = $uri_elements[2] ?? "";
        $params = array_splice($uri_elements,3);

        $controller = Router::getController($controllerName);

        $controller->view($methodName,$params);
    }
}