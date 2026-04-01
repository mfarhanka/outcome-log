<?php
$pageTitle = 'Outcome Log | Task Detail';
$activePage = 'task';
$topbarTitle = 'Task Detail';
$topbarSubtitle = 'A single-task layout combining metadata, progress history, proof links, and manager feedback.';

require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/sidebar.php';
require __DIR__ . '/../partials/topbar.php';
?>

<section class="row g-4 mb-4">
    <div class="col-xl-8">
        <article class="hero-panel compact h-100">
            <div>
                <p class="eyebrow">Task ID: T-024</p>
                <h3>Homepage Copy Revision</h3>
                <p class="mb-3">A sample detail page showing everything the employee and boss need to review progress without switching context.</p>
                <div class="hero-chips">
                    <span class="badge badge-soft-success">On Track</span>
                    <span class="badge badge-soft-danger">High Priority</span>
                    <span class="badge text-bg-light">Due Apr 03, 2026</span>
                </div>
            </div>
            <div class="hero-side-stat">
                <span>Completion</span>
                <strong>85%</strong>
                <small>Last updated today</small>
            </div>
        </article>
    </div>
    <div class="col-xl-4">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Task Metadata</p>
                    <h3>Quick overview</h3>
                </div>
            </div>
            <div class="meta-grid">
                <div><span>Assignee</span><strong>Farhan K.</strong></div>
                <div><span>Manager</span><strong>Boss Name</strong></div>
                <div><span>Priority</span><strong>High</strong></div>
                <div><span>Department</span><strong>Content Team</strong></div>
                <div><span>Created</span><strong>Mar 28, 2026</strong></div>
                <div><span>Review State</span><strong>Pending final sign-off</strong></div>
            </div>
        </article>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-xl-7">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Progress History</p>
                    <h3>Daily updates timeline</h3>
                </div>
            </div>
            <div class="timeline-list">
                <div class="timeline-item">
                    <span class="timeline-date">Apr 01</span>
                    <div>
                        <h4>Progress updated to 85%</h4>
                        <p>CTA shortened, feature copy revised, and proof document attached for final review.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <span class="timeline-date">Mar 31</span>
                    <div>
                        <h4>Progress updated to 70%</h4>
                        <p>Homepage section headings aligned with the latest marketing brief.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <span class="timeline-date">Mar 30</span>
                    <div>
                        <h4>Progress updated to 45%</h4>
                        <p>First revision uploaded and internal comments recorded.</p>
                    </div>
                </div>
            </div>
        </article>
    </div>
    <div class="col-xl-5">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Static Update Form</p>
                    <h3>Prepared for future interaction</h3>
                </div>
            </div>
            <form class="row g-3">
                <div class="col-12">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option>On Track</option>
                        <option>Waiting Review</option>
                        <option>Blocked</option>
                        <option>Completed</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Progress %</label>
                    <input class="form-control" type="text" value="85%">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Deadline</label>
                    <input class="form-control" type="text" value="Apr 03, 2026">
                </div>
                <div class="col-12">
                    <label class="form-label">Daily note</label>
                    <textarea class="form-control" rows="4">Updated CTA and attached the final copy draft for manager review.</textarea>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="button">Submit Update</button>
                    <button class="btn btn-outline-primary ms-2" type="button">Attach Proof</button>
                </div>
            </form>
        </article>
    </div>
</section>

<section class="row g-4 mb-4">
    <div class="col-xl-6">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Proof Attachments</p>
                    <h3>Files and references</h3>
                </div>
            </div>
            <div class="chip-wrap">
                <span class="proof-chip">homepage-copy-v3.docx</span>
                <span class="proof-chip">approval-request-email.pdf</span>
                <span class="proof-chip">before-after-copy-notes.png</span>
                <span class="proof-chip">shared drive link</span>
            </div>
        </article>
    </div>
    <div class="col-xl-6">
        <article class="content-card h-100">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Comment Thread</p>
                    <h3>Manager feedback and response</h3>
                </div>
            </div>
            <div class="comment-card">
                <strong>Boss</strong>
                <p class="mb-1">The structure is good. Please reduce the CTA length and keep the tone more direct.</p>
                <small>Today, 10:15 AM</small>
            </div>
            <div class="comment-card muted">
                <strong>Farhan K.</strong>
                <p class="mb-1">CTA revised and final draft attached. Ready for the last approval pass.</p>
                <small>Today, 11:00 AM</small>
            </div>
        </article>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>