<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold text-mishi">Solicitudes de Adopción</h1>
    <a href="index.php?route=adoptions_create" class="btn btn-mishi">+ Nueva Solicitud</a>
</div>
<div class="table-responsive bg-white rounded-4 shadow-sm p-3">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Gato</th>
                <th>Adoptante</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Notas</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($adoptions as $ad): ?>
                <?php
                $badge = match ($ad->getStatus()) {
                    'Completada' => 'bg-success',
                    'Aprobada' => 'bg-primary',
                    'Rechazada' => 'bg-danger',
                    default => 'bg-warning text-dark',
                };
                ?>
                <tr>
                    <td><?= $ad->getId() ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($ad->getCatName()) ?></td>
                    <td><?= htmlspecialchars($ad->getAdopterName()) ?></td>
                    <td><?= htmlspecialchars($ad->getAdoptionDate()) ?></td>
                    <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($ad->getStatus()) ?></span></td>
                    <td class="small"><?= htmlspecialchars($ad->getNotes()) ?></td>
                    <td class="text-end">
                        <a href="index.php?route=adoptions_edit&id=<?= $ad->getId() ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <a href="index.php?route=adoptions_delete&id=<?= $ad->getId() ?>" class="btn btn-sm btn-outline-danger btn-delete">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
