<?php require_once __DIR__ . '/header.php'; ?>

<div class="container py-4">
    <h2 class="mb-4"><?php echo __('profile_title'); ?></h2>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="card col-md-6">
        <div class="card-body">
            <p><strong><?php echo __('profile_name'); ?>:</strong> <?php echo htmlspecialchars($_SESSION['user_nombre']); ?></p>
            <p><strong><?php echo __('profile_email'); ?>:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
            
            <hr>
            
            <h5><?php echo __('profile_language'); ?></h5>
            <form method="POST" action="index.php?controller=vehiculos&action=perfil">
                <div class="mb-3">
                    <select class="form-select" name="idioma">
                        <option value="es" <?php echo ($_SESSION['user_idioma'] ?? 'es') === 'es' ? 'selected' : ''; ?>>
                            <?php echo __('profile_language_es'); ?>
                        </option>
                        <option value="en" <?php echo ($_SESSION['user_idioma'] ?? 'es') === 'en' ? 'selected' : ''; ?>>
                            <?php echo __('profile_language_en'); ?>
                        </option>
                    </select>
                </div>
                <button type="submit" name="cambiar_idioma" class="btn btn-primary">
                    <?php echo __('profile_language_change'); ?>
                </button>
            </form>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="index.php?controller=vehiculos&action=index" class="btn btn-secondary">
            <?php echo __('common_back'); ?>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>