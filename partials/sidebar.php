<?php
$activePage = $activePage ?? 'overview';
$navItems = [
    'overview' => ['label' => 'Overview', 'href' => 'index.php'],
    'employee' => ['label' => 'Employee Dashboard', 'href' => 'employee-dashboard.php'],
    'boss' => ['label' => 'Boss Dashboard', 'href' => 'boss-dashboard.php'],
    'task' => ['label' => 'Task Detail', 'href' => 'task-detail.php'],
];
?>
<aside class="app-sidebar" id="appSidebar">
    <div>
        <div class="brand-mark">OL</div>
        <div class="brand-copy">
            <p class="eyebrow mb-1">Progress Tracker</p>
            <h1>Outcome Log</h1>
            <p class="brand-text">A shared space for employees to report progress and for managers to review work at a glance.</p>
        </div>
    </div>

    <nav class="nav flex-column gap-2">
        <?php foreach ($navItems as $key => $item): ?>
            <a class="nav-link <?php echo $activePage === $key ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-card mt-auto">
        <p class="eyebrow">Prototype Scope</p>
        <h2>Layout only</h2>
        <p>This version uses static content to validate the workflow before backend, login, uploads, and reporting are added.</p>
    </div>
</aside>

<div class="app-content">