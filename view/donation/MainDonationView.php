<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold text-mishi">Gestión de Donaciones y Suministros</h1>
    <a href="index.php?route=donations_create" class="btn btn-mishi">+ Registrar Donación</a>
</div>
<div class="table-responsive bg-white rounded-4 shadow-sm p-3">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Donante</th>
                <th>Tipo</th>
                <th>Monto / Valor</th>
                <th>Fecha</th>
                <th>Descripción</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($donations as $d): ?>
                <tr>
                    <td><?= $d->getId() ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($d->getDonorName()) ?></td>
                    <td><span class="badge bg-mishi-soft text-mishi"><?= htmlspecialchars($d->getDonationType()) ?></span></td>
                    <td>$<?= number_format($d->getAmount(), 2) ?></td>
                    <td><?= htmlspecialchars($d->getDonationDate()) ?></td>
                    <td class="small"><?= htmlspecialchars($d->getDescription()) ?></td>
                    <td class="text-end">
                        <a href="index.php?route=donations_edit&id=<?= $d->getId() ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                        <a href="index.php?route=donations_delete&id=<?= $d->getId() ?>" class="btn btn-sm btn-outline-danger btn-delete">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
