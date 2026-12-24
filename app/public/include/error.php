<?php
/** @var array $data */

$message = $data['message'] ?? 'Page not found';
?>

<div class="center error-page">
    <div class="message_error">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>