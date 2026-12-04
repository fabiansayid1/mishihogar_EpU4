<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold text-mishi mb-3"><?= $user ? 'Editar Usuario' : 'Nuevo Usuario' ?></h2>
                <form action="index.php?route=users_save" method="POST">
                    <input type="hidden" name="id" value="<?= $user?->getId() ?? '' ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($user?->getName() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($user?->getEmail() ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <select name="role" class="form-select">
                            <option value="voluntario" <?= ($user?->getRole() === 'voluntario') ? 'selected' : '' ?>>Voluntario</option>
                            <option value="admin" <?= ($user?->getRole() === 'admin') ? 'selected' : '' ?>>Administrador</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña <?= $user ? '(dejar vacío para no cambiar)' : '' ?></label>
                        <input type="password" name="password" class="form-control" <?= $user ? '' : 'required minlength="6"' ?>>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-mishi">Guardar</button>
                        <a href="index.php?route=users" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
