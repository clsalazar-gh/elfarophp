<?php

// Incluye modelo Contacto
require_once "models/Contacto.php";

// Clase controladora de contacto
class ContactoController {

    // Método que procesa mensaje
    public function enviar() {

        // Captura datos POST
        $nombre = $_POST["nombre-contacto"];
        $mensaje = $_POST["mensaje-contacto"];

        // Crea objeto contacto
        $contacto = new Contacto($nombre, $mensaje);

        // Formato de línea a guardar
        $linea =
        "Nombre: " . $contacto->getNombre() .
        " | Mensaje: " . $contacto->getMensaje() .
        " | Fecha: " . date("d-m-Y H:i:s") . PHP_EOL;

        // Guarda en TXT
        file_put_contents("data/contactos.txt", $linea, FILE_APPEND);

        // Carga vista respuesta
        require "views/respuesta_contacto.php";
    }
}

?>