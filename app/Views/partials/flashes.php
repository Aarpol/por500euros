<?php
$items = flashes();
if ($items === []) {
    return;
}
?>
<div class="flash-stack" aria-live="polite">
    <?php foreach ($items as $flash): ?>
        <div class="flash flash--<?= e($flash['type']) ?>" role="status">
            <span class="flash__dot" aria-hidden="true"></span>
            <p><?= e($flash['message']) ?></p>
            <button type="button" class="flash__close" data-dismiss-flash aria-label="Cerrar aviso"><?= icon('close', 16) ?></button>
        </div>
    <?php endforeach; ?>
</div>
