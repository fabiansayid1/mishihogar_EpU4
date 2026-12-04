<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold text-mishi">Gestión de Usuarios</h1>
    <a href="index.php?route=users_create" class="btn btn-mishi">+ Nuevo Usuario</a>
</div>
<div class="table-responsive bg-white rounded shadow-sm p-3">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u->getId() ?></td>
                    <td><?= htmlspecialchars($u->getName()) ?></td>
                    <td><?= htmlspecialchars($u->getEmail()) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($u->getRole()) ?></span></td>
                    <td class="text-end">
                        <a href="index.php?route=users_edit&id=<?= $u->getId() ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <a href="index.php?route=users_delete&id=<?= $u->getId() ?>" class="btn btn-sm btn-outline-danger btn-delete">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
