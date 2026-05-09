<?php require_once 'views/layouts/header.php'; ?>

<div class="container my-5">
    <div class="mx-auto shadow p-4 bg-white rounded" style="max-width: 600px;">
        <h2 class="text-center mb-4 fw-800">Editar Propiedad</h2>

        <form action="index.php?action=actualizar" method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="id" value="<?= $inmueble['id'] ?>">
            <input type="hidden" name="tipo_inmueble" value="<?= $inmueble['tipo_inmueble'] ?>">

            <div class="mb-4 text-center">
                <label class="form-label d-block fw-bold">Imagen de la propiedad</label>
                <?php 
                    $rutaFoto = !empty($inmueble['imagen']) ? 'assets/img/propiedades/' . $inmueble['imagen'] : 'assets/img/no-image.png'; 
                ?>
                <img src="<?= $rutaFoto ?>" alt="Imagen actual" class="img-thumbnail mb-2 shadow-sm" style="max-height: 200px;">
                
                <input type="hidden" name="imagen_actual" value="<?= $inmueble['imagen'] ?>">
                <input type="file" name="imagen" class="form-control mt-2" accept="image/*">
                <div class="form-text small">Deja este campo vacío si no quieres cambiar la foto.</div>
            </div>

            <hr>

            <div class="mb-3">
                <label class="form-label fw-bold">Título</label>
                <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($inmueble['titulo']) ?>" required>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label class="form-label fw-bold">Precio (€)</label>
                    <input type="number" name="precio" class="form-control" value="<?= $inmueble['precio'] ?>" required>
                </div>
                <div class="col">
                    <label class="form-label fw-bold">Metros (m²)</label>
                    <input type="number" name="metros_cuadrados" class="form-control" value="<?= $inmueble['metros_cuadrados'] ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Dirección</label>
                <input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($inmueble['direccion']) ?>" required>
            </div>

            <?php if ($inmueble['tipo_inmueble'] === 'piso'): ?>
                <div class="p-3 bg-light border rounded mb-3">
                    <h5 class="small fw-bold border-bottom pb-2 mb-3">Detalles del Piso</h5>
                    <div class="mb-3">
                        <label class="form-label">Planta</label>
                        <input type="number" name="planta" class="form-control" value="<?= $inmueble['planta'] ?? 0 ?>">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="ascensor" class="form-check-input" id="asc" value="1" <?= ($inmueble['tiene_ascensor'] == 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="asc">Tiene Ascensor</label>
                    </div>
                </div>

            <?php else: ?>
                <div class="p-3 bg-light border rounded mb-3">
                    <h5 class="small fw-bold border-bottom pb-2 mb-3">Detalles de la Casa</h5>
                    <div class="mb-3">
                        <label class="form-label">Metros de Jardín (m²)</label>
                        <input type="number" name="jardin" class="form-control" value="<?= $inmueble['metros_jardin'] ?? 0 ?>">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="piscina" class="form-check-input" id="pis" value="1" <?= ($inmueble['tiene_piscina'] == 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="pis">Tiene Piscina</label>
                    </div>
                </div>
            <?php endif; ?>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary fw-bold py-2 shadow-sm">
                    <i class="fas fa-save me-1"></i> GUARDAR CAMBIOS
                </button>
                <a href="index.php?action=listar" class="btn btn-outline-secondary py-2">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>