# Evaluación Práctica – Desarrollo de Aplicación Web MVC con PHP y MySQL

**Proyecto:** Gestión Académica – Registro de Notas (3 datos)

**Tiempo:** 2 horas

**Modalidad:** Individual

**Tecnologías:** PHP, MySQL, PDO, patrón MVC simple, Bootstrap

---

## Contexto

Se le entrega un proyecto base en MVC llamado `gestion_academica_mvc`, que incluye:

- ✅ Conexión a base de datos (`config/database.php`)
- ✅ Front Controller (`index.php`) con routing simple por `controller` y `action`
- ✅ Plantilla HTML básica (`views/layout.php` con Bootstrap)
- ✅ Estructura de carpetas `models/`, `controllers/`, `views/`
- ✅ Base de datos con la tabla `registros_academicos` ya creada

**La base de datos contiene la siguiente tabla:**

```sql
CREATE TABLE registros_academicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante VARCHAR(100) NOT NULL,
    materia   VARCHAR(100) NOT NULL,
    nota_final INT NOT NULL
);
```

**Su tarea es completar la funcionalidad MVC para gestionar los registros académicos (CRUD básico).**

---

## Tareas del Examen

### TAREA 1: Listar registros académicos (INDEX) – 15 puntos

**Objetivo:** Mostrar todos los registros en una tabla usando Modelo + Controlador + Vista.

#### Lo que debe hacer:

**1. Modelo `RegistroAcademico`**

Implementar el método `getAll()` en `models/RegistroAcademico.php`:

```php
public function getAll() {
    $sql = "SELECT * FROM registros_academicos ORDER BY id DESC";
    $stmt = $this->db->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
```

**2. Controlador `RegistroController`**

Implementar método `index()` en `controllers/RegistroController.php`:

- Llama a `$this->modelo->getAll()` para obtener los registros.
- Carga la vista `views/registros/index.php` enviando el arreglo `$registros`.
- Usa: `$this->cargarVista('registros/index', ['registros' => $registros]);`

**3. Vista `views/registros/index.php`**

Completar la tabla HTML para mostrar los registros:

- **Columnas:** N°, Estudiante, Materia, Nota Final, Acciones (Editar)
- Usar un `foreach` para recorrer `$registros`.
- Mostrar un mensaje si no hay registros.
- Botón "Editar" que apunte a: `index.php?controller=registro&action=edit&id=<?php echo $registro['id']; ?>`

#### Criterios de evaluación:

- ✅ **(6 pts)** Modelo devuelve correctamente todos los registros.
- ✅ **(6 pts)** Controlador obtiene datos y los pasa a la vista.
- ✅ **(3 pts)** Vista muestra la tabla sin errores de PHP.

---

### TAREA 2: Registrar un nuevo registro académico (CREATE + STORE) – 25 puntos

**Objetivo:** Implementar el alta de registros usando MVC.

#### Lo que debe hacer:

**1. Vista de formulario (`views/registros/Create.php`)**

El formulario ya está creado, pero debe asegurarse de que:
- Método POST
- Campos: `estudiante`, `materia`, `nota_final`
- Acción del form: `index.php?controller=registro&action=store`
- Botón "Guardar"

**2. Controlador `RegistroController`**

**Método `create()`:**
- Carga la vista del formulario vacío: `$this->cargarVista('registros/Create', []);`

**Método `store()`:**
1. Verificar que la petición sea POST: `if($_SERVER['REQUEST_METHOD'] === 'POST')`
2. Leer y limpiar datos de `$_POST`:
   ```php
   $estudiante = trim($_POST['estudiante'] ?? '');
   $materia = trim($_POST['materia'] ?? '');
   $nota_final = intval($_POST['nota_final'] ?? 0);
   ```
3. **Validar:**
   - `estudiante` y `materia` no vacíos.
   - `nota_final` numérico entre 0 y 100.
4. **Si validación OK:**
   - Preparar array: `$data = ['estudiante' => ..., 'materia' => ..., 'nota_final' => ...];`
   - Llamar a `$this->modelo->create($data);`
   - Redirigir: `header('Location: index.php?controller=registro&action=index'); exit;`
5. **Si hay errores:**
   - Volver a cargar el formulario mostrando mensajes de error.
   - Mantener los datos escritos (pasar `$_POST` como `$datos` a la vista).
   - Usar: `$this->cargarVista('registros/Create', ['error' => '...', 'datos' => $_POST]);`

**3. Modelo `RegistroAcademico`**

Implementar `create($data)` con PDO y sentencia preparada:

```php
public function create($data) {
    $sql = "INSERT INTO registros_academicos (estudiante, materia, nota_final)
            VALUES (:estudiante, :materia, :nota_final)";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':estudiante' => $data['estudiante'],
        ':materia' => $data['materia'],
        ':nota_final' => $data['nota_final'],
    ]);
}
```

**⚠️ IMPORTANTE:** Usar placeholders (`:estudiante`, `:materia`, etc.) - NO concatenar `$_POST` directamente en SQL.

#### Criterios de evaluación:

- ✅ **(7 pts)** Formulario funcional y bien estructurado.
- ✅ **(11 pts)** Controlador recibe, valida y llama al modelo correctamente.
- ✅ **(7 pts)** Modelo inserta usando sentencia preparada (sin concatenar datos en SQL).

---

### TAREA 3: Editar y actualizar un registro académico (EDIT + UPDATE) – 20 puntos

**Objetivo:** Completar el flujo de edición.

#### Lo que debe hacer:

**1. Modelo `RegistroAcademico`**

Implementar dos métodos:

**`find($id)` - Buscar por ID:**
```php
public function find($id) {
    $sql = "SELECT * FROM registros_academicos WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
```

**`update($id, $data)` - Actualizar:**
```php
public function update($id, $data) {
    $sql = "UPDATE registros_academicos
            SET estudiante = :estudiante,
                materia = :materia,
                nota_final = :nota_final
            WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':estudiante' => $data['estudiante'],
        ':materia' => $data['materia'],
        ':nota_final' => $data['nota_final'],
        ':id' => $id,
    ]);
}
```

**2. Controlador `RegistroController`**

**Método `edit()`:**
1. Recibir `id` por `$_GET['id']`.
2. Validar que el ID existe.
3. Llamar a `$this->modelo->find($id)` para obtener el registro.
4. Verificar que el registro existe.
5. Cargar el formulario con los datos: `$this->cargarVista('registros/Edit', ['registro' => $registro]);`

**Método `update()`:**
1. Verificar que sea POST.
2. Recibir datos editados (`$_POST`).
3. Obtener `id` desde `$_POST['id']`.
4. Validar igual que en `store()` (campos no vacíos, nota entre 0-100).
5. Si validación OK:
   - Llamar a `$this->modelo->update($id, $data);`
   - Redirigir al listado.
6. Si hay errores:
   - Volver a cargar el formulario con mensajes y datos.

**3. Vista `views/registros/Edit.php`**

El formulario de edición está separado del de creación:
- Recibe `$registro` con los datos del registro a editar.
- Muestra valores por defecto en los inputs desde `$registro`.
- Acción del form: `index.php?controller=registro&action=update`.
- Incluye campo oculto con el `id` del registro.

#### Criterios de evaluación:

- ✅ **(7 pts)** `find` y `update` correctos en el modelo.
- ✅ **(7 pts)** Controlador edita y actualiza respetando validaciones.
- ✅ **(6 pt)** Vista Edit.php muestra correctamente los datos del registro a editar.

---

### TAREA 4: Validación y mensajes de error (VISIBLE) – 10 puntos

**Objetivo:** Que el alumno no ignore la experiencia de usuario.

#### Lo que debe hacer:

**Cuando la validación falle** (por ejemplo, `nota_final` fuera de rango 0-100):

1. **Mostrar un mensaje claro en la vista:**
   - Usar un `div` con clase `alert alert-danger` de Bootstrap.
   - El mensaje debe aparecer arriba del formulario.

2. **Mantener los datos escritos:**
   - NO vaciar el formulario completamente.
   - Los campos deben conservar los valores que el usuario escribió.
   - Usar `value="<?php echo htmlspecialchars(...); ?>"` en los inputs.

**Ejemplo en `views/registros/Create.php` o `views/registros/Edit.php`:**

```php
<?php if(isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
```

**En el controlador (`store()` o `update()`):**

Si hay error, pasar el mensaje y los datos a la vista:

**Para `store()` (crear):**
```php
$this->cargarVista('registros/Create', [
    'error' => 'La nota final debe estar entre 0 y 100.',
    'datos' => $_POST
]);
```

**Para `update()` (editar):**
```php
$registro = $this->modelo->find($id);
$this->cargarVista('registros/Edit', [
    'error' => 'La nota final debe estar entre 0 y 100.',
    'registro' => array_merge($registro ?: [], $_POST)
]);
```

#### Criterios de evaluación:

- ✅ **(5 pt)** Mensaje de error visible en la vista.
- ✅ **(5 pt)** No se pierden todos los datos del form al fallar la validación.

---

## Resumen de Puntos

| Tarea | Puntos |
|-------|--------|
| 1. Listar registros (INDEX) | 15 |
| 2. Registrar nuevo (CREATE + STORE) | 25 |
| 3. Editar y actualizar (EDIT + UPDATE) | 20 |
| 4. Validación y mensajes | 10 |
| **TOTAL** | **70 puntos** |

---

## Instrucciones Generales

1. **No modificar** los archivos de configuración (`config/database.php`, `index.php`, `views/layout.php`).
2. **Usar consultas preparadas** en todas las operaciones de BD (NO concatenar datos en SQL).
3. **Validar** todos los datos antes de guardar.
4. **Usar `htmlspecialchars()`** al mostrar datos en las vistas (prevención XSS).
5. **Mantener el código limpio** y comentado donde sea necesario.

---

## Archivos que DEBE modificar/completar

- ✅ `models/RegistroAcademico.php` - Implementar métodos `getAll()`, `find()`, `create()`, `update()`
- ✅ `controllers/RegistroController.php` - Implementar métodos `index()`, `create()`, `store()`, `edit()`, `update()`
- ✅ `views/registros/index.php` - Completar la tabla con `foreach`
- ✅ `views/registros/Create.php` - Agregar mensajes de error (TAREA 4)
- ✅ `views/registros/Edit.php` - Agregar mensajes de error (TAREA 4)

**Nota:** Los formularios están separados en dos archivos:
- `Create.php` - Para crear nuevos registros (acción `store`)
- `Edit.php` - Para editar registros existentes (acción `update`)

---

## Verificación Final

Antes de entregar, verifique que:

- ✅ La aplicación lista todos los registros sin errores.
- ✅ Puede crear un nuevo registro académico.
- ✅ Puede editar un registro existente.
- ✅ Las validaciones funcionan y muestran mensajes de error.
- ✅ Los datos no se pierden si hay error de validación.
- ✅ No hay errores de PHP en pantalla.
- ✅ Las consultas usan sentencias preparadas (no concatenación).

---

## Tiempo Estimado por Tarea

- **TAREA 1:** ~25 minutos
- **TAREA 2:** ~35 minutos
- **TAREA 3:** ~25 minutos
- **TAREA 4:** ~15 minutos

**Total:** ~2 horas

---

**¡Buena suerte! 🚀**

