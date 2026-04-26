<?php

// Incluye el modelo Usuario
require_once "models/Usuario.php";

// Clase controladora para procesar registros de usuario
class UsuarioController {

    // Método que procesa el formulario de registro
    public function registrar() {

    // Captura datos enviados por POST
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $correo = $_POST["correo"];
    $clave = $_POST["clave"];
    $tipoUsuario = $_POST["tipo_usuario"];

    // Crea objeto Usuario
    $usuario = new Usuario($nombre, $apellido, $correo, $clave, $tipoUsuario);

    // Línea para guardar en TXT
    $linea =
    "Nombre: " . $usuario->getNombreCompleto() .
    " | Correo: " . $usuario->getCorreo() .
    " | Tipo: " . $usuario->getTipoUsuario() .
    " | Fecha: " . date("d-m-Y H:i:s") . PHP_EOL;

    // Guarda archivo
    file_put_contents("data/usuarios.txt", $linea, FILE_APPEND);

    // Carga vista respuesta
    require "views/respuesta_registro.php";
}
}

?>