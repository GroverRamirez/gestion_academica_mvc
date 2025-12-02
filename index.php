<?php
/**
 * FRONT CONTROLLER - Punto de entrada del proyecto MVC
 * Este archivo maneja el enrutamiento simple usando parámetros GET
 * 
 * Uso: index.php?controller=registro&action=index
 */

// 1. Incluir la configuración de base de datos
require_once 'config/database.php';

// 2. Incluir el modelo
require_once 'models/RegistroAcademico.php';

// 3. Incluir el controlador
require_once 'controllers/RegistroController.php';

// 4. Obtener el controlador desde la URL (por defecto: 'registro')
$controllerName = $_GET['controller'] ?? 'registro';

// 5. Obtener la acción desde la URL (por defecto: 'index')
$action = $_GET['action'] ?? 'index';

// 6. Validar que el controlador solicitado existe
if($controllerName === 'registro'){
    $controller = new RegistroController();
    
    // Verificar que el método existe en el controlador
    if(method_exists($controller, $action)){
        // Ejecutar la acción solicitada
        $controller->$action();
    } else {
        die("Error: La acción '$action' no existe en el controlador.");
    }
} else {
    die("Error: Controlador no encontrado.");
}
?>

