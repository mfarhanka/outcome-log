<?php
$topbarTitle = $topbarTitle ?? 'Outcome Log';
$topbarSubtitle = $topbarSubtitle ?? 'Track task progress with a clean layout-first prototype.';
?>
<header class="topbar">
    <div>
        <button class="btn topbar-toggle d-lg-none" type="button" data-sidebar-toggle>
            Menu
        </button>
        <p class="eyebrow mb-1">Work Progress System</p>
        <h2><?php echo htmlspecialchars($topbarTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="topbar-subtitle mb-0"><?php echo htmlspecialchars($topbarSubtitle, ENT_QUOTES, 'UTF-8'); ?></p>
    </div>

    <div class="topbar-actions">
        <a class="btn btn-outline-primary" href="task-detail.php">View Task</a>
        <button class="btn btn-primary" type="button">Static Demo Mode</button>
    </div>
</header>