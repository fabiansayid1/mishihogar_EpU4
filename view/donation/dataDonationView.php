<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold text-mishi mb-3"><?= $donation ? 'Editar Donación' : 'Registrar Donación' ?></h2>
                <form action="index.php?route=donations_save" method="POST">
                    <input type="hidden" name="id" value="<?= $donation?->getId() ?? '' ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Donante</label>
                        <input type="text" name="donor_name" class="form-control" required value="<?= htmlspecialchars($donation?->getDonorName() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo de Donación</label>
                        <select name="donation_type" class="form-select">
                            <?php foreach (['Efectivo', 'Alimento', 'Medicamento', 'Accesorios'] as $dt): ?>
                                <option value="<?= $dt ?>" <?= ($donation && $donation->getDonationType() === $dt) ? 'selected' : '' ?>><?= $dt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Monto o Valor Estimado (MXN)</label>
                        <input type="number" step="0.01" min="0" name="amount" class="form-control" required value="<?= htmlspecialchars((string)($donation?->getAmount() ?? '0.00')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha de Donación</label>
                        <input type="date" name="donation_date" class="form-control" required value="<?= htmlspecialchars($donation?->getDonationDate() ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción / Detalle</label>
                        <textarea name="description" rows="3" class="form-control"><?= htmlspecialchars($donation?->getDescription() ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mishi">Guardar</button>
                        <a href="index.php?route=donations" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
