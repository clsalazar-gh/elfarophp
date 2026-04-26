<?php

// Clase que representa un mensaje de contacto
class Contacto {

    // Atributos del mensaje
    public $nombre;
    public $mensaje;

    // Constructor para inicializar los datos del contacto
    public function __construct($nombre, $mensaje) {
        $this->nombre = $nombre;
        $this->mensaje = $mensaje;
    }

    // Método que retorna el nombre del contacto
    public function getNombre() {
        return $this->nombre;
    }

    // Método que retorna el mensaje enviado
    public function getMensaje() {
        return $this->mensaje;
    }
}

?>