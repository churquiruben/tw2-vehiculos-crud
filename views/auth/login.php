<!DOCTYPE html>
<html lang="<?php echo $_SESSION['idioma'] ?? 'es'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __("Iniciar Sesión"); ?> - Sistema de Vehículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .card { border-radius: 1rem; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-2px); transition: all 0.3s; }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">🚗 <?php echo __("Sistema de Vehículos"); ?></h2>
                        <h4 class="text-center mb-4"><?php echo __("Iniciar Sesión"); ?></h4>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo __($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">📧 <?php echo __("Email"); ?></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">🔒 <?php echo __("Contraseña"); ?></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2"><?php echo __("Ingresar"); ?></button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="index.php?c=auth&accion=register"><?php echo __("¿No tienes cuenta? Regístrate"); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>