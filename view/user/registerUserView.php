<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h4 text-center fw-bold text-mishi mb-3">Crear Cuenta</h2>
                <form action="index.php?route=register_save" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre completo</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña (mín. 6 caracteres)</label>
                        <input type="password" name="password" id="password" class="form-control" minlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-mishi w-100">Registrarse</button>
                </form>
            </div>
        </div>
    </div>
</div>
