<?php
$pageTitle = 'Outcome Log | Employee Dashboard';
$activePage = 'employee';
$topbarTitle = 'Employee Dashboard';
$topbarSubtitle = 'A static view for reporting daily progress, tracking deadlines, and keeping proof of work visible.';

require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/sidebar.php';
require __DIR__ . '/../partials/topbar.php';
?>

<section class="row g-4 mb-4">
    <div class="col-lg-8">
        <article class="hero-panel compact h-100">
            <div>
                <p class="eyebrow">Assigned to Farhan K.</p>
                <h3>Website Content Refresh Sprint</h3>
                <p class="mb-3">This sample task group shows how an employee can view priorities, deadlines, progress, and boss comments in one dashboard.</p>
                <div class="hero-chips">
                    <span class="badge text-bg-light">4 Active Tasks</span>
                    <span class="badge badge-soft-warning">1 Waiting Review</span>
                    <span class="badge badge-soft-success">2 On Track</span>
                </div>
            </div>
            <div class="hero-side-stat">
                <span>Overall Progress</span>
                <strong>72%</strong>
                <small>Weekly target: 80%</small>
            </div>
        </article>
    </div>
    <div class="col-sm-6 col-lg-2">
        <article class="metric-card mini accent-teal">
            <span class="metric-label">Due This Week</span>
            <h3>3</h3>
            <p>Two are on track, one needs manager review.</p>
        </article>
    </div>
    <div class="col-sm-6 col-lg-2">
        <article class="metric-card mini accent-coral">
            <span class="metric-label">Boss Notes</span>
            <h3>5</h3>
            <p>Unread comments on recent progress submissions.</p>
        </article>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-xl-8">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Current Tasks</p>
                    <h3>Track work in progress</h3>
                </div>
                <button class="btn btn-outline-primary btn-sm" type="button">Add Daily Update</button>
            </div>
            <div class="table-responsive">
                <table class="table task-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Status</th>
                            <th>Deadline</th>
                            <th>Priority</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>Homepage copy update</strong>
                                <span>Rewrite hero, features, and CTA sections.</span>
                            </td>
                            <td><span class="badge badge-soft-success">On Track</span></td>
                            <td>Apr 03, 2026</td>
                            <td><span class="badge badge-soft-danger">High</span></td>
                            <td>
                                <div class="progress slim"><div class="progress-bar bg-success" style="width: 85%"></div></div>
                                <small>85%</small>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Upload product screenshots</strong>
                                <span>Collect approved images and organize proof links.</span>
                            </td>
                            <td><span class="badge badge-soft-warning">Waiting Review</span></td>
                            <td>Apr 02, 2026</td>
                            <td><span class="badge badge-soft-warning">Medium</span></td>
                            <td>
                                <div class="progress slim"><div class="progress-bar bg-warning" style="width: 60%"></div></div>
                                <small>60%</small>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Fix FAQ formatting</strong>
                                <span>Adjust spacing, headings, and links across the FAQ page.</span>
                            </td>
                            <td><span class="badge badge-soft-danger">At Risk</span></td>
                            <td>Apr 01, 2026</td>
                            <td><span class="badge badge-soft-danger">High</span></td>
                            <td>
                                <div class="progress slim"><div class="progress-bar bg-danger" style="width: 40%"></div></div>
                                <small>40%</small>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Team report visual polish</strong>
                                <span>Prepare layout improvements for the internal report page.</span>
                            </td>
                            <td><span class="badge badge-soft-secondary">Planned</span></td>
                            <td>Apr 05, 2026</td>
                            <td><span class="badge badge-soft-info">Low</span></td>
                            <td>
                                <div class="progress slim"><div class="progress-bar bg-info" style="width: 20%"></div></div>
                                <small>20%</small>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </article>
    </div>
    <div class="col-xl-4">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Upcoming Deadlines</p>
                    <h3>What needs attention first</h3>
                </div>
            </div>
            <div class="deadline-list">
                <div class="deadline-item urgent">
                    <strong>FAQ formatting</strong>
                    <span>Due today</span>
                    <small>Blocked by missing content approval.</small>
                </div>
                <div class="deadline-item">
                    <strong>Screenshot upload</strong>
                    <span>Due tomorrow</span>
                    <small>Waiting for final boss confirmation.</small>
                </div>
                <div class="deadline-item">
                    <strong>Homepage copy</strong>
                    <span>Due in 2 days</span>
                    <small>Last revision in progress.</small>
                </div>
            </div>
        </article>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-xl-7">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Daily Work Log</p>
                    <h3>Recent updates</h3>
                </div>
            </div>
            <div class="timeline-list">
                <div class="timeline-item">
                    <span class="timeline-date">Apr 01</span>
                    <div>
                        <h4>Homepage copy updated to 85%</h4>
                        <p>Completed hero headline revision, CTA section rewrite, and sent the draft for content review.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <span class="timeline-date">Mar 31</span>
                    <div>
                        <h4>Uploaded draft screenshot list</h4>
                        <p>Prepared the asset folder and linked three screenshot references for validation.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <span class="timeline-date">Mar 30</span>
                    <div>
                        <h4>FAQ formatting issue found</h4>
                        <p>Noted spacing inconsistencies and asked for final content approval before finishing the fix.</p>
                    </div>
                </div>
            </div>
        </article>
    </div>
    <div class="col-xl-5">
        <article class="content-card h-100 mb-4 mb-xl-0">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Proof of Work</p>
                    <h3>Attachments and links</h3>
                </div>
            </div>
            <div class="chip-wrap mb-4">
                <span class="proof-chip">draft-homepage-copy.docx</span>
                <span class="proof-chip">drive link: screenshot-batch-a</span>
                <span class="proof-chip">preview-faq-before-after.png</span>
                <span class="proof-chip">content-review-notes.pdf</span>
            </div>
            <div class="section-heading mb-3">
                <div>
                    <p class="eyebrow">Boss Feedback</p>
                    <h3>Latest comments</h3>
                </div>
            </div>
            <div class="comment-card">
                <strong>Boss</strong>
                <p class="mb-1">Please make the homepage CTA shorter and attach final screenshots before requesting approval.</p>
                <small>20 minutes ago</small>
            </div>
            <div class="comment-card muted">
                <strong>You</strong>
                <p class="mb-1">CTA revision is in progress. Screenshot batch will be attached after product confirmation.</p>
                <small>Yesterday</small>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>