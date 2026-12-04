<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold text-mishi mb-3"><?= $cat ? 'Editar Gato' : 'Registrar Gato' ?></h2>
                <form action="index.php?route=cats_save" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $cat?->getId() ?? '' ?>">
                    <input type="hidden" name="current_photo" value="<?= htmlspecialchars($cat?->getPhoto() ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($cat?->getName() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Raza</label>
                        <input type="text" name="breed" class="form-control" required value="<?= htmlspecialchars($cat?->getBreed() ?? '') ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Edad (meses)</label>
                            <input type="number" name="age_months" min="1" class="form-control" required value="<?= $cat?->getAgeMonths() ?? 1 ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sexo</label>
                            <select name="gender" class="form-select">
                                <option value="Macho" <?= ($cat?->getGender() === 'Macho') ? 'selected' : '' ?>>Macho</option>
                                <option value="Hembra" <?= ($cat?->getGender() === 'Hembra') ? 'selected' : '' ?>>Hembra</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <option value="Disponible" <?= ($cat?->getStatus() === 'Disponible') ? 'selected' : '' ?>>Disponible</option>
                            <option value="En Tratamiento" <?= ($cat?->getStatus() === 'En Tratamiento') ? 'selected' : '' ?>>En Tratamiento</option>
                            <option value="Adoptado" <?= ($cat?->getStatus() === 'Adoptado') ? 'selected' : '' ?>>Adoptado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto del gato (JPG, PNG, WebP o GIF)</label>
                        <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                        <?php if ($cat?->getPhoto()): ?>
                            <div class="mt-2 cat-preview-wrap bg-mishi-soft rounded-3 border p-2">
                                <img src="<?= htmlspecialchars($cat->getPhotoUrl()) ?>"
                                     alt="Foto actual"
                                     class="w-100 h-100 object-fit-contain"
                                     onerror="this.onerror=null;this.src='resources/img/default-cat.svg';">
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" rows="3" class="form-control"><?= htmlspecialchars($cat?->getDescription() ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mishi">Guardar</button>
                        <a href="index.php?route=cats" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
