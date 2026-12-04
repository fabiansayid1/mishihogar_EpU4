<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold text-mishi mb-3"><?= $adopter ? 'Editar Adoptante' : 'Nuevo Adoptante' ?></h2>
                <form action="index.php?route=adopters_save" method="POST">
                    <input type="hidden" name="id" value="<?= $adopter?->getId() ?? '' ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($adopter?->getFullName() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($adopter?->getEmail() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="phone" class="form-control" required value="<?= htmlspecialchars($adopter?->getPhone() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo de Vivienda</label>
                        <select name="housing_type" class="form-select">
                            <?php foreach (['Casa', 'Departamento', 'Otro'] as $type): ?>
                                <option value="<?= $type ?>" <?= ($adopter && $adopter->getHousingType() === $type) ? 'selected' : '' ?>><?= $type ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="address" class="form-control" required value="<?= htmlspecialchars($adopter?->getAddress() ?? '') ?>">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mishi">Guardar</button>
                        <a href="index.php?route=adopters" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
