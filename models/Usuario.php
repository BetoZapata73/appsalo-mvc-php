<?php

    namespace Model;

use LDAP\Result;

    class Usuario extends ActiveRecord {
        // Base de Datos

        protected static $tabla = 'usuarios';
        protected static $columnasDB = ['id','nombre','apellido','email','password','telefono','admin','confirmado','token'];

        public $id;
        public $nombre;
        public $apellido;
        public $email;
        public $password;
        public $telefono;
        public $admin;
        public $confirmado;
        public $token;

        public function __construct($args = []) {
            $this->id = $args['id'] ?? null;
            $this->nombre = $args['nombre'] ?? '';
            $this->apellido = $args['apellido'] ?? '';
            $this->email = $args['email'] ?? '';
            $this->password = $args['password'] ?? '';
            $this->telefono = $args['telefono'] ?? '';
            $this->admin = $args['admin'] ?? '0';
            $this->confirmado = $args['confirmado'] ?? '0' ;
            $this->token = $args['token'] ?? '';

        }

        // Mensajes de Validacion para la creación de una cuenta
        public function validarNuevaCuenta() {
            if (!$this->nombre) {
                self::$alertas['error'][] = "El Nombre del Cliente es Obligatorio";
            }
        
            if (!$this->apellido) {
                self::$alertas['error'][] = "El Apellido del Cliente es Obligatorio";
            }

            $patron = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
            //$this->email = mysqli_real_escape_string(self::$db, filter_var($this->email, FILTER_VALIDATE_EMAIL));
            if ( !$this->email || !preg_match($patron,$this->email)) {
                self::$alertas['error'][] = "El Email es Obligatorio o no es Valido";
             }

            $patron = '/^\d{10}$/'; // '/[0-9]/{10}'
            if ( !$this->telefono || !preg_match($patron,$this->telefono) ) {
                self::$alertas['error'][] = "El Teléfono es Obligatorio o Formato No valido";
            }
            
            if ( !$this->password || strlen($this->password) < 6) {
                self::$alertas['error'][] = "El Password Es Obligatorio y Debe Contener al Menos 6 Caracteres";
            }
            return self::$alertas;
         }

         public function validarLogin() {
            $patron = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
            if ( !$this->email || !preg_match($patron,$this->email)) {
                self::$alertas['error'][] = "El Email es Obligatorio o no es Valido";
             }

             if ( !$this->password) {
                self::$alertas['error'][] = "El Password Es Obligatorio";
            }
            return self::$alertas;
         }

         // Validar Email
         public function validarEmail() {
            $patron = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
            if ( !$this->email || !preg_match($patron,$this->email)) {
                self::$alertas['error'][] = "El Email es Obligatorio o no es Valido";
             }
             return self::$alertas;
         }

         // Validar Password
         public function validarPassword() {
            if ( !$this->password || strlen($this->password) < 6) {
                self::$alertas['error'][] = "El Password Es Obligatorio y Debe Contener al Menos 6 Caracteres";
            }
            return self::$alertas;
         }

         // Revisa si el usuario existe
         public function existeUsuario() {
            $query = "SELECT * FROM " . self::$tabla . " WHERE email = '" . $this->email . "' LIMIT 1";
            $resultado = self::$db->query($query);
            if($resultado->num_rows) {
                self::$alertas['error'][] = 'El Usuario ya Esta Registrado';
            }
            return $resultado;
         }

         public function hashPassword() {
            $this->password = password_hash($this->password,PASSWORD_BCRYPT);
         }

         public function crearToken() {
            $this->token = uniqid();
         }

         public function comprobarPasswordAndVerificado($password) {
            $resultado = password_verify($password,$this->password);
            if(!$resultado || !$this->confirmado) {
                self::$alertas['error'][] = 'Password Incorrecto o tu Cuenta No Ha Sido Confirmada';
            } else { return true; }
         }
    }

 ?>