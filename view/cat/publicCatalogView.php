<div class="mb-4">
    <h1 class="h3 fw-bold text-mishi">Catálogo de Gatos en Adopción</h1>
    <p class="text-muted">Conoce a los gatitos registrados en nuestro refugio MishiHogar.</p>
</div>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php foreach ($cats as $cat): ?>
        <div class="col">
            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden cat-card">
                <div class="ratio ratio-4x3 bg-mishi-soft border-bottom">
                    <img src="<?= htmlspecialchars($cat->getPhotoUrl()) ?>"
                         class="w-100 h-100 object-fit-contain p-2"
                         alt="<?= htmlspecialchars($cat->getName()) ?>"
                         onerror="this.onerror=null;this.src='resources/img/default-cat.svg';">
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <h3 class="h5 fw-bold text-mishi mb-0"><?= htmlspecialchars($cat->getName()) ?></h3>
                        <span class="badge rounded-pill <?= $cat->getStatus() === 'Disponible' ? 'bg-success' : ($cat->getStatus() === 'Adoptado' ? 'bg-secondary' : 'bg-warning text-dark') ?>">
                            <?= htmlspecialchars($cat->getStatus()) ?>
                        </span>
                    </div>
                    <p class="small text-muted mb-2">
                        <strong>Raza:</strong> <?= htmlspecialchars($cat->getBreed()) ?> |
                        <strong>Edad:</strong> <?= $cat->getAgeMonths() ?> meses |
                        <strong>Sexo:</strong> <?= htmlspecialchars($cat->getGender()) ?>
                    </p>
                    <p class="card-text small text-secondary mb-0 mt-auto"><?= htmlspecialchars($cat->getDescription()) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
