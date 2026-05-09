<?php require_once 'views/layouts/header.php'; ?>

<div class="container my-5">
    <div class="form-container mx-auto" style="max-width: 600px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
        <h2 class="fw-bold text-center mb-4" style="color: var(--primary);">
            <?= $lang['añadir_propiedad'] ?? 'Nueva Propiedad' ?>
        </h2>

        <form action="index.php?action=guardar" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-bold small"><?= $lang['titulo'] ?? 'Título' ?></label>
                <input type="text" name="titulo" class="form-control" placeholder="<?= $lang['ej_titulo'] ?? 'Ej: Ático luminoso en el centro' ?>" required>
            </div>

            <div class="row mb-3 g-3">
                <div class="col-6">
                    <label class="form-label fw-bold small"><?= $lang['precio'] ?? 'Precio (€)' ?></label>
                    <input type="number" name="precio" step="0.01" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label fw-bold small"><?= $lang['metros'] ?? 'Metros (m²)' ?></label>
                    <input type="number" name="metros_cuadrados" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small"><?= $lang['direccion'] ?? 'Dirección' ?></label>
                <input type="text" name="direccion" class="form-control" placeholder="<?= $lang['ej_direccion'] ?? 'Calle, Número, Ciudad' ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small"><?= $lang['tipo_inmueble'] ?? 'Tipo de Inmueble' ?></label>
                <select name="tipo_inmueble" id="tipo_select" class="form-select" onchange="mostrarCampos()">
                    <option value="piso"><?= $lang['opcion_piso'] ?? 'Piso' ?></option>
                    <option value="casa"><?= $lang['opcion_casa'] ?? 'Casa' ?></option>
                </select>
            </div>

            <div id="campos_piso" class="p-3 bg-light rounded mb-3 border">
                <div class="mb-3">
                    <label class="form-label fw-bold small"><?= $lang['f_planta'] ?? 'Planta' ?></label>
                    <input type="number" name="planta" class="form-control" value="0">
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="ascensor" value="1" id="asc">
                    <label class="form-check-label small" for="asc"><?= $lang['tiene_ascensor'] ?? 'Tiene Ascensor' ?></label>
                </div>
            </div>

            <div id="campos_casa" style="display: none;" class="p-3 bg-light rounded mb-3 border">
                <div class="mb-3">
                    <label class="form-label fw-bold small"><?= $lang['metros_jardin'] ?? 'Metros de Jardín (m²)' ?></label>
                    <input type="number" name="jardin" class="form-control" value="0">
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="piscina" value="1" id="pis">
                    <label class="form-check-label small" for="pis"><?= $lang['tiene_piscina'] ?? 'Tiene Piscina' ?></label>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold"><?= $lang['imagen'] ?? 'Imagen de la Propiedad' ?></label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mt-3 shadow-sm">
                <?= $lang['btn_guardar'] ?? 'CREAR PROPIEDAD' ?>
            </button>
        </form>
    </div>
</div>

<script>
function mostrarCampos() {
    const tipo = document.getElementById('tipo_select').value;
    document.getElementById('campos_piso').style.display = (tipo === 'piso') ? 'block' : 'none';
    document.getElementById('campos_casa').style.display = (tipo === 'casa') ? 'block' : 'none';
}
</script>

<?php require_once 'views/layouts/footer.php'; ?>