<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

include 'views/layout/header.php';
include 'views/layout/navbar.php';

switch ($page) {
    case 'deportes':
        include 'views/deportes.php';
        break;

    case 'negocios':
        include 'views/negocios.php';
        break;

    case 'contacto':
        include 'views/contacto.php';
        break;

    case 'registro':
        include 'views/registro.php';
        break;

    case 'home':
    default:
        include 'views/home.php';
        break;
	
	case 'editor':
    include 'views/editor.php';
        break;
		
    case 'procesar_registro':
    require_once 'controllers/UsuarioController.php';

    $controlador = new UsuarioController();
    $controlador->registrar();

        break;

    case 'procesar_contacto':
    require_once 'controllers/ContactoController.php';

    $controlador = new ContactoController();
    $controlador->enviar();

        break;
	
}

include 'views/layout/footer.php';
?>