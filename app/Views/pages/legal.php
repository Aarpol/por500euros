<?php
/** @var array<string, mixed> $page */
$sections = array_values(array_filter($page['blocks'], static fn (array $block): bool => isset($block['h2'])));
?>
<section class="legal">
    <div class="container">
        <nav class="breadcrumb" aria-label="Migas de pan">
            <a href="/">Inicio</a><span>/</span><span aria-current="page"><?= e($page['title']) ?></span>
        </nav>

        <header class="legal__head">
            <p class="eyebrow">Información legal</p>
            <h1><?= e($page['title']) ?><span class="accent-dot">.</span></h1>
            <p class="legal__updated">Última actualización: <?= e($page['updated']) ?></p>
        </header>

        <div class="legal__layout">
            <aside class="legal__toc" aria-label="Índice de la página">
                <p class="eyebrow">En esta página</p>
                <ol>
                    <?php foreach ($sections as $section): ?>
                        <?php $anchor = slugify((string) $section['h2']); ?>
                        <li><a href="#<?= e($anchor) ?>"><?= e($section['h2']) ?></a></li>
                    <?php endforeach; ?>
                </ol>
            </aside>

            <div class="legal__content">
                <?php foreach ($page['blocks'] as $block): ?>
                    <?php if (isset($block['h2'])): ?>
                        <h2 id="<?= e(slugify((string) $block['h2'])) ?>"><?= e($block['h2']) ?></h2>
                    <?php elseif (isset($block['p'])): ?>
                        <p><?= e($block['p']) ?></p>
                    <?php elseif (isset($block['ul'])): ?>
                        <ul>
                            <?php foreach ($block['ul'] as $item): ?>
                                <li><?= e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                <?php endforeach; ?>

                <!-- COMPLETAR ANTES DE PUBLICAR: datos fiscales en .env (COMPANY_NAME, COMPANY_NIF, COMPANY_ADDRESS, BANK_IBAN). -->
                <div class="legal__contact">
                    <p>¿Alguna duda sobre esta página?</p>
                    <a class="link-arrow" href="mailto:<?= e(config('contact_email')) ?>"><?= e(config('contact_email')) ?> <?= icon('arrow-up-right', 16) ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
