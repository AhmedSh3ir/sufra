<?php
/** رسائل صفحة التواصل */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$admin_active = 'messages';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)post('id');
    if (post('action') == 'delete') {
        mysqli_query($conn, "DELETE FROM messages WHERE id = $id");
        flash('success', t('Message deleted.', 'الرسالة اتحذفت.'));
    } else {
        mysqli_query($conn, "UPDATE messages SET is_read = 1 - is_read WHERE id = $id");
    }
    redirect('admin/messages.php');
}

$messages = array();
$result = mysqli_query($conn, "SELECT * FROM messages ORDER BY is_read ASC, id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
}

$page_title = t('Messages', 'الرسائل');
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><?= t('Messages', 'الرسائل') ?></h1>
        <p class="text-secondary mb-0"><?= count($messages) ?> <?= t('messages', 'رسالة') ?></p>
    </div>
</div>

<?php if (!$messages): ?>
    <div class="panel"><div class="empty-state">
        <i class="bi bi-chat-dots d-block mb-3"></i>
        <p class="mb-0"><?= t('No messages yet.', 'مفيش رسائل لسه.') ?></p>
    </div></div>
<?php endif; ?>

<?php foreach ($messages as $message): ?>
    <div class="panel mb-3">
        <div class="panel-head">
            <div>
                <div class="fw-bold">
                    <?php if ($message['is_read'] == 0): ?><span class="badge text-bg-danger me-1"><?= t('new', 'جديد') ?></span><?php endif; ?>
                    <?= e($message['subject']) ?>
                </div>
                <div class="small text-secondary">
                    <?= e($message['name']) ?> &middot; <span dir="ltr"><?= e($message['email']) ?></span>
                    <?php if ($message['phone']): ?> &middot; <span dir="ltr"><?= e($message['phone']) ?></span><?php endif; ?>
                    &middot; <?= nice_date($message['created_at']) ?>
                </div>
            </div>
            <div class="d-flex gap-1">
                <form method="post">
                    <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                    <button class="btn btn-sm btn-ghost"><?= $message['is_read'] == 1 ? t('Mark unread', 'خليها غير مقروءة') : t('Mark read', 'خليها مقروءة') ?></button>
                </form>
                <form method="post" onsubmit="return confirm('<?= t('Delete this message?', 'تحذف الرسالة؟') ?>')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                    <button class="btn btn-sm btn-ghost text-danger"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
        <div class="panel-body">
            <p class="mb-2"><?= nl2br(e($message['body'])) ?></p>
            <a class="btn btn-sm btn-outline-brand" href="mailto:<?= e($message['email']) ?>"><i class="bi bi-reply me-1"></i><?= t('Reply by email', 'رد بالإيميل') ?></a>
        </div>
    </div>
<?php endforeach; ?>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
