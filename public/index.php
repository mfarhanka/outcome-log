<?php
$pageTitle = 'Outcome Log | Overview';
$activePage = 'overview';
$topbarTitle = 'Prototype Overview';
$topbarSubtitle = 'Use this layout-first prototype to review the information flow before any working features are implemented.';

require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/sidebar.php';
require __DIR__ . '/../partials/topbar.php';
?>

<section class="hero-panel mb-4">
    <div>
        <p class="eyebrow">Phase 1</p>
        <h3>Shared layout for employee reporting and boss review</h3>
        <p class="mb-0">This prototype focuses on clear status visibility, progress tracking, daily logs, proof attachments, and manager feedback. Every screen below is static and ready for workflow review.</p>
    </div>
    <div class="hero-actions">
        <a class="btn btn-light" href="employee-dashboard.php">Open Employee View</a>
        <a class="btn btn-outline-light" href="boss-dashboard.php">Open Boss View</a>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <article class="metric-card accent-teal">
            <span class="metric-label">Tracked Tasks</span>
            <h3>28</h3>
            <p>Combined active and recently completed tasks visible to employees and managers.</p>
        </article>
    </div>
    <div class="col-md-6 col-xl-3">
        <article class="metric-card accent-amber">
            <span class="metric-label">Needs Review</span>
            <h3>6</h3>
            <p>Items waiting for feedback, approval, or clarification from the boss.</p>
        </article>
    </div>
    <div class="col-md-6 col-xl-3">
        <article class="metric-card accent-slate">
            <span class="metric-label">Overdue</span>
            <h3>3</h3>
            <p>Tasks that passed the target date and should appear in risk-focused sections.</p>
        </article>
    </div>
    <div class="col-md-6 col-xl-3">
        <article class="metric-card accent-coral">
            <span class="metric-label">Team Members</span>
            <h3>8</h3>
            <p>Sample employee list for boss-side monitoring, assignment, and accountability.</p>
        </article>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-xl-7">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Included Screens</p>
                    <h3>What the first prototype covers</h3>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="feature-tile">
                        <h4>Employee dashboard</h4>
                        <p>Shows personal workload, task progress, daily notes, proof links, and boss feedback in one place.</p>
                        <a href="employee-dashboard.php">Review layout</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-tile">
                        <h4>Boss dashboard</h4>
                        <p>Highlights team progress, overdue work, review queue, and recent updates for fast oversight.</p>
                        <a href="boss-dashboard.php">Review layout</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-tile">
                        <h4>Task detail</h4>
                        <p>Combines status, percent complete, logs, attachments, and comments in a single task view.</p>
                        <a href="task-detail.php">Review layout</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-tile">
                        <h4>Shared shell</h4>
                        <p>Reusable sidebar, topbar, styling tokens, and component classes for later backend integration.</p>
                        <span class="tile-note">No functionality yet</span>
                    </div>
                </div>
            </div>
        </article>
    </div>
    <div class="col-xl-5">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Data Visibility</p>
                    <h3>Fields covered in the UI</h3>
                </div>
            </div>
            <div class="stack-list">
                <div class="stack-item">
                    <strong>Status and progress</strong>
                    <span>Ready for badges, completion bars, and approval state markers.</span>
                </div>
                <div class="stack-item">
                    <strong>Deadline and priority</strong>
                    <span>Visible in summary cards, task tables, and detail panels.</span>
                </div>
                <div class="stack-item">
                    <strong>Daily logs and notes</strong>
                    <span>Structured as timeline items for review and audit trails later.</span>
                </div>
                <div class="stack-item">
                    <strong>Proof attachments and comments</strong>
                    <span>Displayed as chips and threaded discussion blocks to support accountability.</span>
                </div>
                <div class="stack-item">
                    <strong>Assignee visibility</strong>
                    <span>Boss-side cards and tables are prepared for team-level tracking.</span>
                </div>
            </div>
        </article>
    </div>
</section>

<section class="content-card">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Next Build Phases</p>
            <h3>Suggested order after layout approval</h3>
        </div>
    </div>
    <div class="timeline-grid">
        <div class="timeline-step">
            <span>1</span>
            <h4>Authentication and roles</h4>
            <p>Separate employee and boss access with protected pages and role-based navigation.</p>
        </div>
        <div class="timeline-step">
            <span>2</span>
            <h4>Task CRUD and logs</h4>
            <p>Add real task creation, assignment, progress updates, and daily work log submission.</p>
        </div>
        <div class="timeline-step">
            <span>3</span>
            <h4>Comments and attachments</h4>
            <p>Support proof uploads, manager comments, and approval or revision requests.</p>
        </div>
        <div class="timeline-step">
            <span>4</span>
            <h4>Reports and alerts</h4>
            <p>Show overdue warnings, completion trends, and exportable performance summaries.</p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>