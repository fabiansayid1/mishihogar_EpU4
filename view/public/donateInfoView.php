<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <h1 class="h3 fw-bold text-mishi mb-3">Apoya al Refugio MishiHogar</h1>
    <p class="text-secondary">
        Cada donación nos ayuda a cubrir alimento, arena, vacunas y esterilizaciones para los gatitos rescatados.
        Puedes apoyar con aportaciones económicas o en especie (croquetas, medicamentos y accesorios).
    </p>
</div>

<div class="bg-white rounded-4 shadow-sm p-4">
    <h2 class="h5 fw-bold text-mishi mb-3">Transparencia: Donaciones Recientes</h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Donante</th>
                    <th>Tipo</th>
                    <th>Valor Estimado</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donations as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d->getDonationDate()) ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($d->getDonorName()) ?></td>
                        <td><span class="badge bg-mishi-soft text-mishi"><?= htmlspecialchars($d->getDonationType()) ?></span></td>
                        <td>$<?= number_format($d->getAmount(), 2) ?> MXN</td>
                        <td class="small text-muted"><?= htmlspecialchars($d->getDescription()) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
