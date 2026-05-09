<?php require_once 'views/layouts/header.php'; ?>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold"><?php echo $lang['catalogo'] ?? 'Catálogo'; ?></h1>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="index.php?action=crear" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-1"></i> <?php echo $lang['publicar'] ?? 'Publicar'; ?>
            </a>
        <?php endif; ?>
    </div>

    <div class="table-responsive shadow-sm rounded bg-white">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4"><?php echo $lang['imagen'] ?? 'Imagen'; ?></th>
                    <th><?php echo $lang['titulo'] ?? 'Título'; ?></th>
                    <th><?php echo $lang['precio'] ?? 'Precio'; ?></th>
                    <th class="text-end pe-4"><?php echo $lang['acciones'] ?? 'Acciones'; ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($inmuebles)): ?>
                    <?php foreach ($inmuebles as $i): ?>
                    <tr>
                        <td class="ps-4">
                            <?php $foto = !empty($i['imagen']) ? 'assets/img/propiedades/' . $i['imagen'] : 'assets/img/no-image.png'; ?>
                            <img src="<?php echo $foto; ?>" class="rounded shadow-sm" style="width: 80px; height: 60px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($i['titulo']); ?></div>
                            <small class="text-muted"><?php echo htmlspecialchars($i['direccion']); ?></small>
                        </td>
                        <td><span class="badge bg-success fs-6"><?php echo number_format($i['precio'], 0, ',', '.'); ?> €</span></td>
                        <td class="text-end pe-4">
    <button class="btn btn-sm btn-info text-white me-2 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#detalles-<?php echo $i['id']; ?>">
        <i class="fas fa-eye"></i> <?php echo $lang['detalles'] ?? 'Detalles'; ?>
    </button>
    
    <div class="btn-group shadow-sm">
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="index.php?action=editar&id=<?php echo $i['id']; ?>" class="btn btn-sm btn-outline-dark">
                <i class="fas fa-edit"></i>
            </a>
            <a href="index.php?action=borrar&id=<?php echo $i['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('<?php echo $lang['confirmar_borrar'] ?? '¿Seguro?'; ?>')">
                <i class="fas fa-trash"></i>
            </a>
        <?php endif; ?>
    </div>
</td>
                    </tr>
                    
                    <tr class="collapse" id="detalles-<?php echo $i['id']; ?>">
                        <td colspan="4" class="bg-light p-4">
                            <div class="row">
                                <div class="col-md-3">
                                    <img src="<?php echo $foto; ?>" class="img-fluid rounded shadow-sm border">
                                </div>
                                <div class="col-md-9">
                                    <h5 class="fw-bold border-bottom pb-2 text-primary"><?php echo strtoupper($i['tipo_inmueble']); ?></h5>
                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <p><strong><i class="fas fa-ruler-combined me-2"></i><?php echo $lang['metros'] ?? 'Metros'; ?>:</strong> <?php echo $i['metros_cuadrados']; ?> m²</p>
                                            
                                            <?php if ($i['tipo_inmueble'] === 'piso'): ?>
                                                <p><strong><i class="fas fa-layer-group me-2"></i><?php echo $lang['f_planta'] ?? 'Planta'; ?>:</strong> <?php echo $i['planta']; ?></p>
                                                <p><strong><i class="fas fa-elevator me-2"></i><?php echo $lang['f_ascensor'] ?? 'Ascensor'; ?>:</strong> <?php echo ($i['tiene_ascensor']) ? $lang['si'] : $lang['no']; ?></p>
                                            <?php else: ?>
                                                <p><strong><i class="fas fa-tree me-2"></i><?php echo $lang['f_jardin'] ?? 'Jardín'; ?>:</strong> <?php echo $i['metros_jardin']; ?> m²</p>
                                                <p><strong><i class="fas fa-swimming-pool me-2"></i><?php echo $lang['f_piscina'] ?? 'Piscina'; ?>:</strong> <?php echo ($i['tiene_piscina']) ? $lang['si'] : $lang['no']; ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-sm-6">
                                            <p><strong><i class="fas fa-map-marker-alt me-2"></i><?php echo $lang['direccion'] ?? 'Dirección'; ?>:</strong> <?php echo htmlspecialchars($i['direccion']); ?></p>
                                            <p><strong><i class="fas fa-tag me-2"></i><?php echo $lang['precio'] ?? 'Precio'; ?>:</strong> <?php echo number_format($i['precio'], 2, ',', '.'); ?> €</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center p-4 text-muted"><?php echo $lang['no_propiedades'] ?? 'No hay propiedades.'; ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'views/layouts/footer.php'; ?>