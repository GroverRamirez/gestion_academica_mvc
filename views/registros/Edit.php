<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-pencil me-2"></i>
        Editar Registro Académico
    </h4>
    <a href="index.php?controller=registro&action=index" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Volver
    </a>
</div>

<!-- TODO - TAREA 4: Mostrar mensajes de error si existen -->
<!-- 
    Tarea: Si existe la variable $error, mostrar un div con clase alert alert-danger
    Pista: Usar isset($error) para verificar
    Pista: Usar htmlspecialchars() para escapar el mensaje
    Ejemplo:
    <?php if(isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
-->

<!-- Formulario -->
<form method="POST" action="index.php?controller=registro&action=update">
    
    <!-- Campo oculto para el ID -->
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($registro['id'] ?? ''); ?>">
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="estudiante" class="form-label">
                <i class="bi bi-person me-1"></i>
                Estudiante <span class="text-danger">*</span>
            </label>
            <input type="text" 
                   class="form-control" 
                   id="estudiante" 
                   name="estudiante" 
                   placeholder="Nombre completo del estudiante"
                   value="<?php echo htmlspecialchars($registro['estudiante'] ?? ''); ?>"
                   required>
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="materia" class="form-label">
                <i class="bi bi-book me-1"></i>
                Materia <span class="text-danger">*</span>
            </label>
            <input type="text" 
                   class="form-control" 
                   id="materia" 
                   name="materia" 
                   placeholder="Nombre de la materia"
                   value="<?php echo htmlspecialchars($registro['materia'] ?? ''); ?>"
                   required>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nota_final" class="form-label">
                <i class="bi bi-star me-1"></i>
                Nota Final <span class="text-danger">*</span>
            </label>
            <input type="number" 
                   class="form-control" 
                   id="nota_final" 
                   name="nota_final" 
                   placeholder="0-100"
                   min="0" 
                   max="100"
                   value="<?php echo htmlspecialchars($registro['nota_final'] ?? ''); ?>"
                   required>
            <div class="form-text">La nota debe estar entre 0 y 100.</div>
        </div>
    </div>
    
    <div class="mt-4">
        <button type="submit" class="btn btn-primary me-2">
            <i class="bi bi-save me-1"></i>
            Actualizar
        </button>
        <a href="index.php?controller=registro&action=index" class="btn btn-secondary">
            <i class="bi bi-x-circle me-1"></i>
            Cancelar
        </a>
    </div>
</form>

<!-- Nota para el estudiante -->
<div class="alert alert-info mt-3">
    <small>
        <i class="bi bi-info-circle me-1"></i>
        <strong>Nota:</strong> Los campos marcados con <span class="text-danger">*</span> son obligatorios.
        La validación completa se debe realizar en el controlador.
    </small>
</div>

