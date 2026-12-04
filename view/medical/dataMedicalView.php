<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold text-mishi mb-3"><?= $record ? 'Editar Control Médico' : 'Nuevo Control Médico' ?></h2>
                <form action="index.php?route=medical_save" method="POST">
                    <input type="hidden" name="id" value="<?= $record?->getId() ?? '' ?>">
                    <div class="mb-3">
                        <label class="form-label">Gato</label>
                        <select name="cat_id" class="form-select" required>
                            <?php foreach ($cats as $c): ?>
                                <option value="<?= $c->getId() ?>" <?= ($record && $record->getCatId() === $c->getId()) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c->getName()) ?> (<?= htmlspecialchars($c->getBreed()) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vacuna o Tratamiento</label>
                        <input type="text" name="treatment_type" class="form-control" required value="<?= htmlspecialchars($record?->getTreatmentType() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha de visita</label>
                        <input type="date" name="visit_date" class="form-control" required value="<?= htmlspecialchars($record?->getVisitDate() ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Veterinario</label>
                        <input type="text" name="veterinarian" class="form-control" required value="<?= htmlspecialchars($record?->getVeterinarian() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="notes" rows="3" class="form-control"><?= htmlspecialchars($record?->getNotes() ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mishi">Guardar</button>
                        <a href="index.php?route=medical" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
