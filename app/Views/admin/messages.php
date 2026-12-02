<header class="admin-page-head">
    <div>
        <p class="eyebrow">Bandeja de entrada</p>
        <h1>Mensajes <span class="admin-count"><?= (int) $unread ?> sin leer</span></h1>
    </div>
</header>

<div class="admin-messages-grid">
    <section class="admin-card">
        <header class="admin-card__head">
            <h2>Formulario de contacto</h2>
            <span class="admin-muted"><?= count($messages) ?> mensajes</span>
        </header>

        <?php if ($messages === []): ?>
            <p class="admin-empty">Todavía no hay mensajes.</p>
        <?php else: ?>
            <ul class="message-list">
                <?php foreach ($messages as $message): ?>
                    <li class="message <?= (int) $message['is_read'] === 0 ? 'is-unread' : '' ?>">
                        <div class="message__head">
                            <div>
                                <p class="message__subject"><?= e($message['subject'] ?: 'Sin asunto') ?></p>
                                <p class="admin-muted"><?= e($message['name']) ?> · <a class="admin-link" href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a> · <?= e(date('d/m/Y H:i', strtotime($message['created_at']))) ?></p>
                            </div>
                            <?php if ((int) $message['is_read'] === 0): ?><span class="message__dot" title="Sin leer"></span><?php endif; ?>
                        </div>
                        <p class="message__body"><?= nl2br(e($message['body'])) ?></p>
                        <div class="message__actions">
                            <a class="btn btn--outline btn--small" href="mailto:<?= e($message['email']) ?>?subject=Re: <?= e(rawurlencode($message['subject'] ?: 'Tu mensaje a por500euros')) ?>">Responder</a>
                            <form action="/admin/mensajes/<?= (int) $message['id'] ?>/leido" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="read" value="<?= (int) $message['is_read'] === 0 ? '1' : '0' ?>">
                                <button type="submit" class="link-muted"><?= (int) $message['is_read'] === 0 ? 'Marcar como leído' : 'Marcar como no leído' ?></button>
                            </form>
                            <form action="/admin/mensajes/<?= (int) $message['id'] ?>/eliminar" method="post" data-confirm="¿Eliminar este mensaje definitivamente?">
                                <?= csrf_field() ?>
                                <button type="submit" class="link-muted link-muted--danger"><?= icon('trash', 15) ?> Eliminar</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <aside class="admin-card">
        <header class="admin-card__head">
            <h2>Suscriptores</h2>
            <span class="admin-muted"><?= count($subscribers) ?></span>
        </header>
        <?php if ($subscribers === []): ?>
            <p class="admin-empty">Nadie se ha suscrito todavía.</p>
        <?php else: ?>
            <ul class="subscriber-list">
                <?php foreach ($subscribers as $subscriber): ?>
                    <li>
                        <a class="admin-link" href="mailto:<?= e($subscriber['email']) ?>"><?= e($subscriber['email']) ?></a>
                        <span class="admin-muted"><?= e(date('d/m/Y', strtotime($subscriber['created_at']))) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>
</div>
