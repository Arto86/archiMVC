<?php
class NotFoundController{
    public function view(string $method,array $params = []){
        try {
            call_user_func([$this,$method],$params);
        } catch (Error $e) {
            // Par défaut on éxecute la methode notfound
            call_user_func([$this,"notfound"],$params);
        }
    }
    
    public function notfound($params = []){
        require_once(__DIR__."/../views/404.php");
    }
}