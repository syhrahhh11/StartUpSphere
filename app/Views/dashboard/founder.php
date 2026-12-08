<?= $this->include('layouts/dashboard_header') ?>

<div class="dashboard-page-container">

    <section class="dashboard-hero">

        <div class="hero-left">

            <h1>
                Welcome back,<br>
                <span><?= esc(session()->get('fullname')) ?></span> 👋
            </h1>

            <p>
                Manage your startup, connect with mentors and monitor your progress.
            </p>

        </div>

        <div class="hero-right">
            <img src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>" alt="Founder Dashboard Banner">
        </div>

    </section>

    

    <div class="row g-4 mt-4">

        <div class="col-12 col-md-6 col-xl-3">
            <div class="dashboard-card card-purple">
                <i class="bi bi-rocket-takeoff-fill"></i>
                <h3><?= esc($totalStartup) ?></h3>
                <p>My Startups</p>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="dashboard-card card-blue">
                <i class="bi bi-person-check-fill"></i>
                <h3><?= esc($acceptedMentor) ?></h3>
                <p>Mentors</p>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="dashboard-card card-green">
                <i class="bi bi-clock-history"></i>
                <h3><?= esc($pendingRequest) ?></h3>
                <p>Pending</p>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="dashboard-card card-orange">
                <i class="bi bi-chat-heart-fill"></i>
                <h3><?= esc($totalFeedback) ?></h3>
                <p>Feedback</p>
            </div>
        </div>

    </div>

    <div class="glass-card mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Recent Startup</h3>

            <a href="<?= base_url('startups') ?>" class="btn btn-primary">
                View All
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Startup</th>
                        <th>Category</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($startup)): ?>

                        <?php foreach ($startup as $row): ?>

                            <?php
                                $status = strtolower($row['status']);
                                $statusClass = 'status-' . $status;
                            ?>

                            <tr>
                                <td><?= esc($row['id']) ?></td>

                                <td><?= esc($row['startup_name']) ?></td>

                                <td><?= esc($row['category']) ?></td>

                                <td>
                                    <span class="status-badge <?= esc($statusClass) ?>">
                                        <?= ucfirst(esc($row['status'])) ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No startup found yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>