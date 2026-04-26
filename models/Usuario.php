<?php

// Clase que representa a un usuario del sitio
class Usuario {

    // Atributos del usuario
    public $nombre;
    public $apellido;
    public $correo;
    public $clave;
    public $tipoUsuario;

    // Constructor para inicializar los datos del usuario
    public function __construct($nombre, $apellido, $correo, $clave, $tipoUsuario) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->correo = $correo;
        $this->clave = $clave;
        $this->tipoUsuario = $tipoUsuario;
    }

    // Método que retorna el nombre completo del usuario
    public function getNombreCompleto() {
        return $this->nombre . " " . $this->apellido;
    }

    // Método que retorna el correo del usuario
    public function getCorreo() {
        return $this->correo;
    }

    // Método que retorna el tipo de usuario
    public function getTipoUsuario() {
        return $this->tipoUsuario;
    }
}

?>