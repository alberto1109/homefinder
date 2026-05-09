<?php require_once 'views/layouts/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <h2 class="fw-bold text-center mb-4" style="color: var(--primary);">
                        <?= $lang['registro_usuario'] ?? 'Registro de Usuario' ?>
                    </h2>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?action=registrar" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small"><?= $lang['nombre'] ?? 'Nombre Completo' ?></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" name="nombre" class="form-control border-start-0 bg-light" placeholder="Juan Pérez" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small"><?= $lang['email'] ?? 'Correo Electrónico' ?></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 bg-light" placeholder="ejemplo@correo.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small"><?= $lang['password'] ?? 'Contraseña' ?></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 bg-light" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm mb-3">
                            <?= $lang['btn_registro'] ?? 'CREAR CUENTA' ?>
                        </button>

                        <div class="text-center">
                            <a href="index.php?action=login" class="text-decoration-none small fw-bold">
                                <?= $lang['ya_cuenta'] ?? '¿Ya tienes cuenta? Entra aquí' ?>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>