<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("Registro"); ?> - Sistema de Vehículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .card { border-radius: 1rem; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">📝 <?php echo __("Crear Cuenta"); ?></h2>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo __($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">👤 <?php echo __("Nombre completo"); ?></label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">📧 <?php echo __("Email"); ?></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">🔒 <?php echo __("Contraseña"); ?></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">🌐 <?php echo __("Idioma preferido"); ?></label>
                                <select name="idioma" class="form-control">
                                    <option value="es">🇪🇸 Español</option>
                                    <option value="en">🇺🇸 English</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2"><?php echo __("Registrarse"); ?></button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="index.php?c=auth&accion=login"><?php echo __("¿Ya tienes cuenta? Inicia sesión"); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>