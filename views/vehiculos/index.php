<!DOCTYPE html>
<html lang="<?php echo $_SESSION['idioma'] ?? 'es'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("Mis Vehículos"); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">🚗 <?php echo __("Sistema de Gestión de Vehículos"); ?></a>
            <div class="d-flex">
                <span class="navbar-text me-3">
                    👋 <?php echo $_SESSION['user_name']; ?>
                </span>
                <a href="index.php?c=auth&accion=logout" class="btn btn-danger btn-sm">🚪 <?php echo __("Cerrar Sesión"); ?></a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><?php echo __("Mis Vehículos"); ?></h1>
            <a href="index.php?c=vehiculos&accion=crear" class="btn btn-success">
                ➕ <?php echo __("Agregar Vehículo"); ?>
            </a>
        </div>
        
        <?php if (isset($_GET['mensaje'])): ?>
            <?php if ($_GET['mensaje'] == 'creado'): ?>
                <div class="alert alert-success">✅ <?php echo __("Vehículo creado exitosamente"); ?></div>
            <?php elseif ($_GET['mensaje'] == 'actualizado'): ?>
                <div class="alert alert-success">✏️ <?php echo __("Vehículo actualizado exitosamente"); ?></div>
            <?php elseif ($_GET['mensaje'] == 'eliminado'): ?>
                <div class="alert alert-success">🗑️ <?php echo __("Vehículo eliminado exitosamente"); ?></div>
            <?php endif; ?>
        <?php endif; ?>
        
        <!-- Buscador -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="c" value="vehiculos">
                    <input type="hidden" name="accion" value="index">
                    <div class="col-md-10">
                        <input type="text" name="buscar" class="form-control" 
                               placeholder="<?php echo __("Buscar por marca, modelo o año..."); ?>"
                               value="<?php echo $_GET['buscar'] ?? ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">🔍 <?php echo __("Buscar"); ?></button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tabla de vehículos -->
        <div class="card">
            <div class="card-body">
                <?php if (count($vehiculos) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th><?php echo __("Marca"); ?></th>
                                    <th><?php echo __("Modelo"); ?></th>
                                    <th><?php echo __("Año"); ?></th>
                                    <th><?php echo __("Fecha Registro"); ?></th>
                                    <th><?php echo __("Acciones"); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($vehiculos as $index => $v): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><strong><?php echo htmlspecialchars($v['marca']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($v['modelo']); ?></td>
                                    <td><?php echo $v['año']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($v['creado_en'])); ?></td>
                                    <td>
                                        <a href="index.php?c=vehiculos&accion=editar&id=<?php echo $v['id']; ?>" 
                                           class="btn btn-warning btn-sm">✏️ <?php echo __("Editar"); ?></a>
                                        <a href="index.php?c=vehiculos&accion=eliminar&id=<?php echo $v['id']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('<?php echo __("¿Estás seguro de eliminar este vehículo?"); ?>')">
                                            🗑️ <?php echo __("Eliminar"); ?>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        🚫 <?php echo __("No tienes vehículos registrados. ¡Agrega uno!"); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>