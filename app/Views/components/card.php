<div class="p-4 bg-white shadow rounded mb-4">
    <?php if (!empty($title)): ?>
        <h3 class="font-semibold mb-2"><?= htmlspecialchars($title) ?></h3>
    <?php endif; ?>
    <div>
        <?= $slot ?? '<p>No content provided</p>' ?>
    </div>
</div>