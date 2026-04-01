<?php
$pageTitle = 'Outcome Log | Boss Dashboard';
$activePage = 'boss';
$topbarTitle = 'Boss Dashboard';
$topbarSubtitle = 'A static monitoring view for team progress, overdue tasks, and review decisions.';

require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/sidebar.php';
require __DIR__ . '/../partials/topbar.php';
?>

<section class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <article class="metric-card accent-teal">
            <span class="metric-label">Team Completion</span>
            <h3>74%</h3>
            <p>Average completion across this week's active tasks.</p>
        </article>
    </div>
    <div class="col-md-6 col-xl-3">
        <article class="metric-card accent-amber">
            <span class="metric-label">Waiting Approval</span>
            <h3>6</h3>
            <p>Tasks submitted by employees and waiting for decision.</p>
        </article>
    </div>
    <div class="col-md-6 col-xl-3">
        <article class="metric-card accent-slate">
            <span class="metric-label">Overdue</span>
            <h3>3</h3>
            <p>Items that need intervention or deadline adjustment.</p>
        </article>
    </div>
    <div class="col-md-6 col-xl-3">
        <article class="metric-card accent-coral">
            <span class="metric-label">Active Employees</span>
            <h3>8</h3>
            <p>Sample team members visible in this prototype view.</p>
        </article>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-xl-7">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Review Queue</p>
                    <h3>Items waiting for a manager decision</h3>
                </div>
                <button class="btn btn-outline-primary btn-sm" type="button">Filter Layout</button>
            </div>
            <div class="review-grid">
                <div class="review-card">
                    <span class="badge badge-soft-warning">Waiting Review</span>
                    <h4>Screenshot upload batch</h4>
                    <p>Submitted by Farhan K. with 4 proof links and a 60% progress update.</p>
                    <div class="review-meta">
                        <span>Due Apr 02</span>
                        <span>Medium priority</span>
                    </div>
                </div>
                <div class="review-card">
                    <span class="badge badge-soft-danger">Needs Attention</span>
                    <h4>FAQ formatting fix</h4>
                    <p>Deadline is today and the task remains blocked by content approval.</p>
                    <div class="review-meta">
                        <span>Assigned to Nabila A.</span>
                        <span>High priority</span>
                    </div>
                </div>
                <div class="review-card">
                    <span class="badge badge-soft-success">Ready to Approve</span>
                    <h4>Homepage copy revision</h4>
                    <p>Employee uploaded the final draft and requested sign-off after copy review.</p>
                    <div class="review-meta">
                        <span>Progress 85%</span>
                        <span>Due Apr 03</span>
                    </div>
                </div>
            </div>
        </article>
    </div>
    <div class="col-xl-5">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Team Snapshot</p>
                    <h3>Progress by assignee</h3>
                </div>
            </div>
            <div class="member-list">
                <div class="member-row">
                    <div>
                        <strong>Farhan K.</strong>
                        <span>4 tasks active</span>
                    </div>
                    <div class="member-progress"><span>72%</span></div>
                </div>
                <div class="member-row">
                    <div>
                        <strong>Nabila A.</strong>
                        <span>3 tasks active</span>
                    </div>
                    <div class="member-progress risk"><span>49%</span></div>
                </div>
                <div class="member-row">
                    <div>
                        <strong>Rafi M.</strong>
                        <span>5 tasks active</span>
                    </div>
                    <div class="member-progress"><span>81%</span></div>
                </div>
                <div class="member-row">
                    <div>
                        <strong>Salsa D.</strong>
                        <span>2 tasks active</span>
                    </div>
                    <div class="member-progress review"><span>63%</span></div>
                </div>
            </div>
        </article>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-xl-8">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Risk Table</p>
                    <h3>Overdue and blocked work</h3>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table task-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Assignee</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>FAQ formatting fix</strong>
                                <span>Content approval still missing.</span>
                            </td>
                            <td>Nabila A.</td>
                            <td>Apr 01, 2026</td>
                            <td><span class="badge badge-soft-danger">Overdue</span></td>
                            <td>40%</td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Campaign banner replacement</strong>
                                <span>Asset request has not been completed.</span>
                            </td>
                            <td>Rafi M.</td>
                            <td>Mar 31, 2026</td>
                            <td><span class="badge badge-soft-danger">Blocked</span></td>
                            <td>55%</td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Support page translation</strong>
                                <span>Progress updated late and needs reassessment.</span>
                            </td>
                            <td>Salsa D.</td>
                            <td>Apr 01, 2026</td>
                            <td><span class="badge badge-soft-warning">At Risk</span></td>
                            <td>62%</td>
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
                    <p class="eyebrow">Recent Signals</p>
                    <h3>Latest team activity</h3>
                </div>
            </div>
            <div class="timeline-list compact">
                <div class="timeline-item">
                    <span class="timeline-date">11:10</span>
                    <div>
                        <h4>Farhan requested approval</h4>
                        <p>Homepage copy draft marked ready for sign-off.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <span class="timeline-date">10:40</span>
                    <div>
                        <h4>Nabila flagged a blocker</h4>
                        <p>FAQ fix cannot finish until content owner approves copy.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <span class="timeline-date">09:55</span>
                    <div>
                        <h4>Rafi uploaded design proof</h4>
                        <p>Campaign banner alternatives attached for review.</p>
                    </div>
                </div>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>