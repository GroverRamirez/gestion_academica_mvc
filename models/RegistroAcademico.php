<?php
/**
 * MODELO - RegistroAcademico.php
 * Maneja el acceso a la base de datos para los registros académicos
 * 
 * TAREA DEL ESTUDIANTE: Implementar los métodos marcados con TODO
 */

class RegistroAcademico{
    // Propiedad privada para almacenar la conexión a la base de datos
    private $db;
    
    /**
     * CONSTRUCTOR
     * Se ejecuta cuando se crea una instancia del modelo
     * Aquí establecemos la conexión a la base de datos
     */
    public function __construct(){
        // getDB() es una función definida en config/database.php
        // que nos devuelve la conexión a la base de datos
        $this->db = getDB();  
    }

    /**
     * MÉTODO: getAll()
     * 
     * TODO - TAREA 1: Implementar este método
     * 
     * ¿Qué debe hacer?
     * - Ejecutar una consulta SELECT para obtener todos los registros académicos
     * - Ordenar por ID descendente (los más recientes primero)
     * - Devolver un array con todos los registros
     * 
     * Pista: Usa $this->db->query() o prepare() + execute()
     * Pista: Devuelve $stmt->fetchAll(PDO::FETCH_ASSOC)
     * 
     * @return array Array con todos los registros académicos
     */
    public function getAll(){
        $sql = "SELECT * FROM registros_academicos ORDER BY id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [];
    }

    /**
     * MÉTODO: find($id)
     * 
     * TODO - TAREA 3: Implementar este método
     * 
     * ¿Qué debe hacer?
     * - Buscar un registro académico por su ID
     * - Devolver un solo registro (o false si no existe)
     * 
     * IMPORTANTE: Usar consultas preparadas para seguridad
     * 
     * @param int $id ID del registro a buscar
     * @return array|false Array con el registro o false si no existe
     */
    public function find($id){
        // TODO: Implementar consulta SQL con WHERE id = ?
        // TODO: Usar prepare() y execute() con el parámetro $id
        // TODO: Devolver un solo resultado con fetch()
        
        // Código de ejemplo (borrar y reemplazar):
        // $sql = "SELECT * FROM registros_academicos WHERE id = :id";
        // $stmt = $this->db->prepare($sql);
        // $stmt->execute([':id' => $id]);
        // return $stmt->fetch(PDO::FETCH_ASSOC);
        
        return false;
    }

    /**
     * MÉTODO: create($data)
     * 
     * TODO - TAREA 2: Implementar este método
     * 
     * ¿Qué debe hacer?
     * - Insertar un nuevo registro académico en la base de datos
     * - Usar consultas preparadas para seguridad (NO concatenar datos en SQL)
     * - Devolver true si se insertó correctamente, false si hubo error
     * 
     * IMPORTANTE: Usar placeholders (:estudiante, :materia, :nota_final)
     * 
     * @param array $data Array con los datos: ['estudiante' => '', 'materia' => '', 'nota_final' => '']
     * @return bool True si se insertó correctamente, false en caso contrario
     */
    public function create($data){
        // TODO: Definir consulta SQL INSERT con placeholders
        // TODO: Usar prepare() y execute() con el array $data
        // TODO: Devolver true/false según el resultado
        
        // Código de ejemplo (borrar y reemplazar):
        // $sql = "INSERT INTO registros_academicos (estudiante, materia, nota_final)
        //         VALUES (:estudiante, :materia, :nota_final)";
        // $stmt = $this->db->prepare($sql);
        // return $stmt->execute([
        //     ':estudiante' => $data['estudiante'],
        //     ':materia' => $data['materia'],
        //     ':nota_final' => $data['nota_final'],
        // ]);
        
        return false;
    }

    /**
     * MÉTODO: update($id, $data)
     * 
     * TODO - TAREA 3: Implementar este método
     * 
     * ¿Qué debe hacer?
     * - Actualizar un registro académico existente
     * - Usar consultas preparadas para seguridad
     * - Devolver true si se actualizó correctamente, false si hubo error
     * 
     * IMPORTANTE: Usar placeholders en la consulta SQL
     * 
     * @param int $id ID del registro a actualizar
     * @param array $data Array con los nuevos datos: ['estudiante' => '', 'materia' => '', 'nota_final' => '']
     * @return bool True si se actualizó correctamente, false en caso contrario
     */
    public function update($id, $data){
        // TODO: Definir consulta SQL UPDATE con placeholders
        // TODO: Actualizar estudiante, materia, nota_final
        // TODO: Usar WHERE id = :id
        // TODO: Usar prepare() y execute() con $data + $id
        // TODO: Devolver true/false según el resultado
        
        // Código de ejemplo (borrar y reemplazar):
        // $sql = "UPDATE registros_academicos
        //         SET estudiante = :estudiante,
        //             materia = :materia,
        //             nota_final = :nota_final
        //         WHERE id = :id";
        // $stmt = $this->db->prepare($sql);
        // return $stmt->execute([
        //     ':estudiante' => $data['estudiante'],
        //     ':materia' => $data['materia'],
        //     ':nota_final' => $data['nota_final'],
        //     ':id' => $id,
        // ]);
        
        return false;
    }
}
?>

