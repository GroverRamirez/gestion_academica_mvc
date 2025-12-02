<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-list-ul me-2"></i>
        Lista de Registros Académicos
    </h4>
    <a href="index.php?controller=registro&action=create" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Nuevo Registro
    </a>
</div>

<?php if(isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<!-- TODO - TAREA 1: Completar la tabla para mostrar los registros -->
<!-- 
    Tarea: Mostrar todos los registros académicos en una tabla HTML
    Columnas: N°, Estudiante, Materia, Nota Final, Acciones (Editar)
    
    Pista: Usar un foreach sobre $registros
    Pista: Usar clases de Bootstrap para la tabla: table, table-striped, etc.
    Pista: Para editar, usar: index.php?controller=registro&action=edit&id=<?php echo $registro['id']; ?>
-->

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>N°</th>
                <th>Estudiante</th>
                <th>Materia</th>
                <th>Nota Final</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
                
                <?php if(isset($registros) && !empty($registros)): ?>
                    <?php foreach($registros as $index => $registro): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($registro['estudiante']); ?></td>
                            <td><?php echo htmlspecialchars($registro['materia']); ?></td>
                            <td><?php echo htmlspecialchars($registro['nota_final']); ?></td>
                            <td class="text-center">
                                <a href="index.php?controller=registro&action=edit&id=<?php echo $registro['id']; ?>" 
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            <i class="bi bi-inbox me-2"></i>
                            No hay registros académicos disponibles.
                        </td>
                    </tr>
                <?php endif; ?>
        </tbody>
    </table>
</div>

