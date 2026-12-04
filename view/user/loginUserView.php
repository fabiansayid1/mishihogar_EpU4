<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="h4 text-center fw-bold text-mishi mb-3">Iniciar Sesión</h2>
                <form action="index.php?route=authenticate" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" name="email" id="email" class="form-control" required placeholder="admin@mishihogar.com">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-mishi w-100">Entrar</button>
                </form>
                <div class="text-center mt-3 small">
                    ¿No tienes cuenta? <a href="index.php?route=register">Regístrate aquí</a>
                </div>
            </div>
        </div>
    </div>
</div>
