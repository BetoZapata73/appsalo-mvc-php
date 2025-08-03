<?php
namespace Controllers;

use MVC\Router;

class CitaController {
    public static function index(Router $router) {

        session_start();
        
        isAuth(); // Verifica si esta autenticado y si no lo manda a la pagina principal

        $router->render('cita/index',[
            'nombre'=>$_SESSION['nombre'],
            'id'=>$_SESSION['id']
        ]);
    }
}

?>