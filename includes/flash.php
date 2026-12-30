<?php
declare(strict_types=1);
$flash = get_flash();
if ($flash !== null):
    $allowedTypes = ['success', 'error', 'warning', 'info'];
    $flashType = in_array($flash['type'] ?? '', $allowedTypes, true) ? $flash['type'] : 'info';
?>
<div class="alert alert-<?php echo e($flashType); ?>" role="alert">
    <span><?php echo e((string) ($flash['message'] ?? '')); ?></span>
    <button type="button" class="alert-close" aria-label="Dismiss notification">&times;</button>
</div>
<?php endif; ?>
