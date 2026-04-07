<!DOCTYPE html>
<html lang="<?php echo $_SESSION['idioma'] ?? 'es'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("Editar Vehículo"); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">✏️ <?php echo __("Editar Vehículo"); ?></a>
            <a href="index.php?c=vehiculos&accion=index" class="btn btn-secondary">← <?php echo __("Volver"); ?></a>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo __($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">🏭 <?php echo __("Marca"); ?></label>
                                <input type="text" name="marca" class="form-control" required 
                                       value="<?php echo htmlspecialchars($vehiculo['marca']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">🚘 <?php echo __("Modelo"); ?></label>
                                <input type="text" name="modelo" class="form-control" required
                                       value="<?php echo htmlspecialchars($vehiculo['modelo']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">📅 <?php echo __("Año"); ?></label>
                                <input type="number" name="año" class="form-control" required
                                       min="1900" max="<?php echo date('Y'); ?>"
                                       value="<?php echo $vehiculo['año']; ?>">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">💾 <?php echo __("Actualizar Vehículo"); ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>