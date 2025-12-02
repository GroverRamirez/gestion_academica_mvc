<?php
/**
 * CONTROLADOR - RegistroController.php
 * Maneja la lógica de negocio y coordina Modelo-Vista para registros académicos
 * 
 * TAREA DEL ESTUDIANTE: Implementar los métodos marcados con TODO
 */

class RegistroController{
    // Propiedad privada para almacenar la instancia del modelo
    private $modelo;
    
    /**
     * CONSTRUCTOR
     * Inicializa el modelo
     */
    public function __construct(){
        // Creamos una instancia del modelo RegistroAcademico
        $this->modelo = new RegistroAcademico();
    }

    /**
     * MÉTODO: index()
     * 
     * TODO - TAREA 1: Implementar este método
     * 
     * ¿Qué debe hacer?
     * - Obtener todos los registros académicos usando $this->modelo->getAll()
     * - Cargar la vista views/registros/index.php
     * - Pasar el array de registros a la vista usando $this->cargarVista()
     * 
     * Pista: Usa $this->cargarVista('registros/index', ['registros' => $registros])
     */
    public function index(){
        $registros = $this->modelo->getAll();
        // Asegurar que siempre sea un array
        if(!is_array($registros)){
            $registros = [];
        }
        
        // Obtener mensajes de éxito o error desde la URL
        $datos = ['registros' => $registros];
        if(isset($_GET['success'])){
            $datos['success'] = $_GET['success'];
        }
        if(isset($_GET['error'])){
            $datos['error'] = $_GET['error'];
        }
        
        $this->cargarVista('registros/index', $datos);
    }

    /**
     * MÉTODO: create()
     * 
     * TODO - TAREA 2: Implementar este método
     * 
     * ¿Qué debe hacer?
     * - Cargar la vista del formulario para crear un nuevo registro
     * - No necesita datos, solo cargar la vista del formulario vacío
     * 
     * Pista: Usa $this->cargarVista('registros/Create', [])
     */
    public function create(){
        // TODO: Cargar la vista del formulario (views/registros/Create.php)
        
        // Código de ejemplo (borrar y reemplazar):
        // $this->cargarVista('registros/Create', []);
        
        $this->cargarVista('registros/Create', []);
    }

    /**
     * MÉTODO: store()
     * 
     * TODO - TAREA 2: Implementar este método
     * 
     * ¿Qué debe hacer?
     * 1. Verificar que la petición sea POST: if($_SERVER['REQUEST_METHOD'] === 'POST')
     * 2. Leer y limpiar datos de $_POST (estudiante, materia, nota_final)
     * 3. Validar:
     *    - estudiante y materia no vacíos
     *    - nota_final numérico entre 0 y 100
     * 4. Si validación OK:
     *    - Preparar array $data con los datos
     *    - Llamar a $this->modelo->create($data)
     *    - Redirigir a index.php?controller=registro&action=index
     * 5. Si hay errores:
     *    - Cargar el formulario nuevamente con mensajes de error
     *    - Mantener los datos escritos (no vaciar completamente)
     * 
     * Pista para validación: if(empty($estudiante) || empty($materia)) { mostrar error }
     * Pista para redirección: header('Location: index.php?controller=registro&action=index'); exit;
     */
    public function store(){
        // TODO: Verificar que sea POST
        // TODO: Obtener y limpiar datos de $_POST
        // TODO: Validar datos
        // TODO: Si todo está bien, crear el registro y redirigir
        // TODO: Si hay errores, mostrar mensajes y recargar el formulario
        
        // Código de ejemplo (borrar y reemplazar):
        // if($_SERVER['REQUEST_METHOD'] === 'POST'){
        //     $estudiante = trim($_POST['estudiante'] ?? '');
        //     $materia = trim($_POST['materia'] ?? '');
        //     $nota_final = intval($_POST['nota_final'] ?? 0);
        //     
        //     // Validaciones
        //     if(empty($estudiante) || empty($materia)){
        //         $this->cargarVista('registros/Create', [
        //             'error' => 'Por favor, completa todos los campos.',
        //             'datos' => $_POST
        //         ]);
        //         return;
        //     }
        //     
        //     if($nota_final < 0 || $nota_final > 100){
        //         $this->cargarVista('registros/Create', [
        //             'error' => 'La nota final debe estar entre 0 y 100.',
        //             'datos' => $_POST
        //         ]);
        //         return;
        //     }
        //     
        //     // Crear el registro
        //     $data = [
        //         'estudiante' => $estudiante,
        //         'materia' => $materia,
        //         'nota_final' => $nota_final
        //     ];
        //     
        //     if($this->modelo->create($data)){
        //         header('Location: index.php?controller=registro&action=index');
        //         exit;
        //     } else {
        //         $this->cargarVista('registros/Create', [
        //             'error' => 'Error al guardar el registro.',
        //             'datos' => $_POST
        //         ]);
        //     }
        // } else {
        //     // Si no es POST, redirigir a create
        //     header('Location: index.php?controller=registro&action=create');
        //     exit;
        // }
        
        $this->cargarVista('registros/Create', []);
    }

    /**
     * MÉTODO: edit()
     * 
     * TODO - TAREA 3: Implementar este método
     * 
     * ¿Qué debe hacer?
     * 1. Obtener el ID desde $_GET['id']
     * 2. Validar que el ID existe
     * 3. Obtener el registro usando $this->modelo->find($id)
     * 4. Verificar que el registro existe
     * 5. Cargar la vista del formulario con los datos del registro
     * 
     * Pista: Pasar el registro a la vista: ['registro' => $registro]
     */
    public function edit(){
        // TODO: Obtener id desde $_GET
        // TODO: Validar que el id existe
        // TODO: Obtener el registro usando $this->modelo->find($id)
        // TODO: Verificar que el registro existe
        // TODO: Cargar el formulario con los datos del registro
        
        // Código de ejemplo (borrar y reemplazar):
        // $id = $_GET['id'] ?? null;
        // 
        // if(!$id){
        //     header('Location: index.php?controller=registro&action=index');
        //     exit;
        // }
        // 
        // $registro = $this->modelo->find($id);
        // 
        // if(!$registro){
        //     header('Location: index.php?controller=registro&action=index');
        //     exit;
        // }
        // 
        // $this->cargarVista('registros/Edit', ['registro' => $registro]);
        
        $this->cargarVista('registros/Edit', []);
    }

    /**
     * MÉTODO: update()
     * 
     * TODO - TAREA 3: Implementar este método
     * 
     * ¿Qué debe hacer?
     * 1. Verificar que la petición sea POST
     * 2. Obtener el ID desde $_POST['id']
     * 3. Leer y limpiar datos de $_POST (estudiante, materia, nota_final)
     * 4. Validar igual que en store():
     *    - estudiante y materia no vacíos
     *    - nota_final numérico entre 0 y 100
     * 5. Si validación OK:
     *    - Preparar array $data con los datos
     *    - Llamar a $this->modelo->update($id, $data)
     *    - Redirigir al listado
     * 6. Si hay errores:
     *    - Cargar el formulario con los datos y mensajes de error
     * 
     * Es muy similar a store(), pero usa update() en vez de create()
     */
    public function update(){
        // TODO: Verificar que sea POST
        // TODO: Obtener id desde $_POST
        // TODO: Obtener y limpiar datos de $_POST
        // TODO: Validar datos (igual que en store)
        // TODO: Si todo está bien, actualizar y redirigir
        // TODO: Si hay errores, mostrar mensajes y recargar el formulario
        
        // Código de ejemplo (borrar y reemplazar):
        // if($_SERVER['REQUEST_METHOD'] === 'POST'){
        //     $id = $_POST['id'] ?? null;
        //     
        //     if(!$id){
        //         header('Location: index.php?controller=registro&action=index');
        //         exit;
        //     }
        //     
        //     $estudiante = trim($_POST['estudiante'] ?? '');
        //     $materia = trim($_POST['materia'] ?? '');
        //     $nota_final = intval($_POST['nota_final'] ?? 0);
        //     
        //     // Validaciones (igual que en store)
        //     if(empty($estudiante) || empty($materia)){
        //         $registro = $this->modelo->find($id);
        //         $this->cargarVista('registros/Edit', [
        //             'error' => 'Por favor, completa todos los campos.',
        //             'registro' => array_merge($registro ?: [], $_POST)
        //         ]);
        //         return;
        //     }
        //     
        //     if($nota_final < 0 || $nota_final > 100){
        //         $registro = $this->modelo->find($id);
        //         $this->cargarVista('registros/Edit', [
        //             'error' => 'La nota final debe estar entre 0 y 100.',
        //             'registro' => array_merge($registro ?: [], $_POST)
        //         ]);
        //         return;
        //     }
        //     
        //     // Actualizar el registro
        //     $data = [
        //         'estudiante' => $estudiante,
        //         'materia' => $materia,
        //         'nota_final' => $nota_final
        //     ];
        //     
        //     if($this->modelo->update($id, $data)){
        //         header('Location: index.php?controller=registro&action=index');
        //         exit;
        //     } else {
        //         $registro = $this->modelo->find($id);
        //         $this->cargarVista('registros/Edit', [
        //             'error' => 'Error al actualizar el registro.',
        //             'registro' => array_merge($registro ?: [], $_POST)
        //         ]);
        //     }
        // } else {
        //     header('Location: index.php?controller=registro&action=index');
        //     exit;
        // }
        
        $this->cargarVista('registros/Edit', []);
    }

    /**
     * MÉTODO PRIVADO: cargarVista()
     * 
     * Este método ya está implementado - NO modificar
     * Se encarga de cargar la vista con el layout
     */
    private function cargarVista($vista, $datos = []){
        // extract() convierte: ['registros' => $array] → $registros = $array
        extract($datos);

        // Capturar el contenido de la vista en una variable
        ob_start();
        include "views/{$vista}.php";
        $contenido = ob_get_clean();

        // Incluir el layout que contiene Bootstrap y la estructura HTML
        include "views/layout.php";
    }
}
?>

