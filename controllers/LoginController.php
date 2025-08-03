<?php
    namespace Controllers;

    use Classes\Email;
    use Model\Usuario;
    use MVC\Router;

    class LoginController {

        public static function crear(Router $router) {
            $usuario = new Usuario;
            $alertas = [];
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                $usuario->sincronizar($_POST); 
                $alertas = $usuario->validarNuevaCuenta();
                // Revisar que alertas este vacio
                if(empty($alertas)) {
                    // Verificar que el Usuario no Este Registrado
                    $resultado = $usuario->existeUsuario();
                    if($resultado->num_rows) {
                        $alertas = Usuario::getAlertas();
                    } else {
                        // Hashear el Password
                        $usuario->hashPassword();

                        // Generar un Token Unico
                        $usuario->crearToken();

                        // Enviar el Email
                        $email = new Email($usuario->email,$usuario->nombre,$usuario->token);
                        $email->enviarConfirmacion();

                        // Crear el Usuario
                        $resultado = $usuario->guardar();
                        if ($resultado) {
                            header('Location: /mensaje');
                        }
                    }
                }
            }
            $router->render('auth/crear-cuenta', [
                'usuario'=>$usuario,
                'alertas'=>$alertas
            ]);
        }
        
        public static function login(Router $router) {
            $alertas = [];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $auth = new Usuario($_POST);
                $alertas = $auth->validarLogin();
        
                if(empty($alertas)) {
                    // Comprobar que exista el usuario
                    $usuario = Usuario::where('RTRIM(LTRIM(email))', $auth->email);
                    if($usuario) {
                        // Verificamos el password
                        if($usuario->comprobarPasswordAndVerificado($auth->password)) {
                            // Autenticar al Usuario
                            session_start();
                            $_SESSION['id'] = $usuario->id ;
                            $_SESSION['nombre'] = $usuario->nombre . " " . $usuario->apellido;
                            $_SESSION['email'] = $usuario->email;
                            $_SESSION['login'] = true ;

                            // Redireccionar
                            if($usuario->admin) {
                                $_SESSION['admin'] = $usuario->admin ?? null;
                                header('Location: /admin');
                            } else { header('Location: /cita'); }
                        }
                    }                 
                } else  {
                            Usuario::setAlerta('error','Usuario No Encontrado');
                        }
            } 
            $alertas = Usuario::getAlertas();

            $router->render('auth/login',[
                'alertas' => $alertas
            ]);
        }

        public static function logout() {
            session_start();
            $_SESSION = [];
            header('Location: /');
        }

        public static function olvide(Router $router) {
            $alertas = [];
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                $auth = new Usuario($_POST);
                $alertas = $auth->validarEmail();
                if(empty($alertas)) {
                    $usuario = Usuario::where('email',$auth->email);
                    if($usuario && $usuario->confirmado === "1") {
                        $usuario->crearToken();
                        $usuario->guardar();
                        // TODO Enviar el Email.
                        $email = new Email($usuario->email,$usuario->nombre,$usuario->token);
                        $email->enviarInstrucciones();
                        // Alerta de Exito
                        Usuario::setAlerta('exito','Revisa Tu Email');
                    } else { Usuario::setAlerta('error ','El Usuario No Existe o No Esta Confirmado'); 
                            }
                }
            }
            $alertas = Usuario::getAlertas();
            $router->render('auth/olvide-password', [
                'alertas' => $alertas
            ]);
        }

        public static function recuperar(Router $router) {
            $alertas = [];
            $error = false;

            $token = s($_GET['token']);

            // Buscar Usuario por su Token
            $usuario =  Usuario::where('RTRIM(LTRIM(token))',$token);
            if(empty($usuario)) {
                Usuario::setAlerta('error','Token No Válido');
                $error = true;
            }

            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Leer el Nuevo Password y Guardarlo
                $password = new Usuario($_POST);
                $alertas = $password->validarPassword();

                if(empty($alertas)) {
                    $usuario->password = null;
                    $usuario->password = $password->password;
                    $usuario->hashPassword();
                    $usuario->token = null;

                    $resultado = $usuario->guardar();
                    if($resultado) {
                        header('Location: /');
                    }
                    debuguear($usuario);
                }
            }

            $alertas = Usuario::getAlertas(); 
            $router->render('auth/recuperar-password',[
                'alertas' => $alertas,
                'error' => $error
            ]);
        }

        public static function mensaje(Router $router) {
            $router->render('auth/mensaje');
        }

        public static function confirmar(Router $router) {
            $alertas = [];

            $token = s($_GET['token']);
            $usuario = Usuario::where('RTRIM(LTRIM(token))',$token);
            if (empty($usuario)) {
                // Mostrar Mensaje de Error
                Usuario::setAlerta('error','Token No Valido');
            } else {
                // Modificar a Usuario Confirmado
                $usuario->confirmado = '1';
                $usuario->token = '';
                $usuario->guardar();
                Usuario::setAlerta('exito','Cuenta Comprobada Correctamente');
            }
            $alertas = Usuario::getAlertas();
            $router->render('auth/confirmar-cuenta', [
                'alertas' => $alertas
            ]);
        }
    }
?>