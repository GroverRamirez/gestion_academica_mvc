<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluación DPWII -Gestión Académica</title>
    
    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap-5.3.8-dist/bootstrap.min.css" rel="stylesheet">
    <link href="assets/bootstrap-icons-1.13.1/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">
                                <i class="bi bi-book me-2"></i>
                                Evaluación DPWII - Gestión Académica - Registro de Notas
                            </h3>
                            <a href="index.php?controller=registro&action=index" class="btn btn-light btn-sm">
                                <i class="bi bi-house me-1"></i>Inicio
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <?php if (isset($contenido)): ?>
                            <?php echo $contenido; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div> 
    </div>

    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap-5.3.8-dist/bootstrap.bundle.min.js"></script>
</body>
</html>

