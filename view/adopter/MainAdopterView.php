<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold text-mishi">Gestión de Adoptantes</h1>
    <a href="index.php?route=adopters_create" class="btn btn-mishi">+ Nuevo Adoptante</a>
</div>
<div class="table-responsive bg-white rounded-4 shadow-sm p-3">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Vivienda</th>
                <th>Dirección</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($adopters as $a): ?>
                <tr>
                    <td><?= $a->getId() ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($a->getFullName()) ?></td>
                    <td><?= htmlspecialchars($a->getEmail()) ?></td>
                    <td><?= htmlspecialchars($a->getPhone()) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($a->getHousingType()) ?></span></td>
                    <td class="small"><?= htmlspecialchars($a->getAddress()) ?></td>
                    <td class="text-end">
                        <a href="index.php?route=adopters_edit&id=<?= $a->getId() ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <a href="index.php?route=adopters_delete&id=<?= $a->getId() ?>" class="btn btn-sm btn-outline-danger btn-delete">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
