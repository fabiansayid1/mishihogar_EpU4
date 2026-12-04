<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold text-mishi">Controles Médicos y Vacunas</h1>
    <a href="index.php?route=medical_create" class="btn btn-mishi">+ Nuevo Control</a>
</div>
<div class="table-responsive bg-white rounded shadow-sm p-3">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Gato</th>
                <th>Tratamiento / Vacuna</th>
                <th>Fecha</th>
                <th>Veterinario</th>
                <th>Notas</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($records as $r): ?>
                <tr>
                    <td><?= $r->getId() ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($r->getCatName()) ?></td>
                    <td><?= htmlspecialchars($r->getTreatmentType()) ?></td>
                    <td><?= htmlspecialchars($r->getVisitDate()) ?></td>
                    <td><?= htmlspecialchars($r->getVeterinarian()) ?></td>
                    <td class="small"><?= htmlspecialchars($r->getNotes()) ?></td>
                    <td class="text-end">
                        <a href="index.php?route=medical_edit&id=<?= $r->getId() ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <a href="index.php?route=medical_delete&id=<?= $r->getId() ?>" class="btn btn-sm btn-outline-danger btn-delete">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
