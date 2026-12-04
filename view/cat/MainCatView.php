<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold text-mishi">Administración de Gatos</h1>
    <a href="index.php?route=cats_create" class="btn btn-mishi">+ Registrar Gato</a>
</div>
<div class="table-responsive bg-white rounded-4 shadow-sm p-3">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Raza</th>
                <th>Edad (meses)</th>
                <th>Sexo</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cats as $cat): ?>
                <tr>
                    <td><?= $cat->getId() ?></td>
                    <td>
                        <div class="cat-thumb-wrap bg-mishi-soft rounded-3 border p-1">
                            <img src="<?= htmlspecialchars($cat->getPhotoUrl()) ?>"
                                 alt="<?= htmlspecialchars($cat->getName()) ?>"
                                 class="w-100 h-100 object-fit-contain"
                                 onerror="this.onerror=null;this.src='resources/img/default-cat.svg';">
                        </div>
                    </td>
                    <td class="fw-semibold"><?= htmlspecialchars($cat->getName()) ?></td>
                    <td><?= htmlspecialchars($cat->getBreed()) ?></td>
                    <td><?= $cat->getAgeMonths() ?></td>
                    <td><?= htmlspecialchars($cat->getGender()) ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($cat->getStatus()) ?></span></td>
                    <td class="text-end">
                        <a href="index.php?route=cats_edit&id=<?= $cat->getId() ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <a href="index.php?route=cats_delete&id=<?= $cat->getId() ?>" class="btn btn-sm btn-outline-danger btn-delete">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
