<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold text-mishi mb-3"><?= $adoption ? 'Editar Solicitud de Adopción' : 'Nueva Solicitud de Adopción' ?></h2>
                <form action="index.php?route=adoptions_save" method="POST">
                    <input type="hidden" name="id" value="<?= $adoption?->getId() ?? '' ?>">
                    <div class="mb-3">
                        <label class="form-label">Gato</label>
                        <select name="cat_id" class="form-select" required>
                            <?php foreach ($cats as $c): ?>
                                <option value="<?= $c->getId() ?>" <?= ($adoption && $adoption->getCatId() === $c->getId()) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c->getName()) ?> (<?= htmlspecialchars($c->getStatus()) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adoptante</label>
                        <select name="adopter_id" class="form-select" required>
                            <?php foreach ($adopters as $a): ?>
                                <option value="<?= $a->getId() ?>" <?= ($adoption && $adoption->getAdopterId() === $a->getId()) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($a->getFullName()) ?> (<?= htmlspecialchars($a->getEmail()) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha de Solicitud</label>
                        <input type="date" name="adoption_date" class="form-control" required value="<?= htmlspecialchars($adoption?->getAdoptionDate() ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <?php foreach (['Pendiente', 'Aprobada', 'Completada', 'Rechazada'] as $st): ?>
                                <option value="<?= $st ?>" <?= ($adoption && $adoption->getStatus() === $st) ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="notes" rows="3" class="form-control"><?= htmlspecialchars($adoption?->getNotes() ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mishi">Guardar</button>
                        <a href="index.php?route=adoptions" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
