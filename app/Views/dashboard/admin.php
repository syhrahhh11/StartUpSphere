<?= $this->include('layouts/dashboard_header') ?>

<!-- ================= HERO ================= -->

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>
            👑 Admin Dashboard
        </h1>

        <p>
            Manage founders, mentors, startups, consultations and monitor platform activities from one place.
        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Admin Dashboard">

    </div>

</section>

<!-- ======================================================
MAIN DASHBOARD STATISTICS
====================================================== -->

<div class="row g-4 mt-4 mb-5">

    <div class="col-lg-2">

        <div class="dashboard-card blue">

            <small>Total Users</small>

            <h2><?= $totalUsers ?></h2>

        </div>

    </div>

    <div class="col-lg-2">

        <div class="dashboard-card purple">

            <small>Startups</small>

            <h2><?= $totalStartup ?></h2>

        </div>

    </div>

    <div class="col-lg-2">

        <div class="dashboard-card orange">

            <small>Pending</small>

            <h2><?= $pendingStartup ?></h2>

        </div>

    </div>

    <div class="col-lg-2">

        <div class="dashboard-card green">

            <small>Approved</small>

            <h2><?= $approvedStartup ?></h2>

        </div>

    </div>

    <div class="col-lg-2">

        <div class="dashboard-card pink">

            <small>Requests</small>

            <h2><?= $mentorRequest ?></h2>

        </div>

    </div>

    <div class="col-lg-2">

        <div class="dashboard-card cyan">

            <small>Feedback</small>

            <h2><?= $totalFeedback ?></h2>

        </div>

    </div>

</div>

<!-- ======================================================
LATEST STARTUPS
====================================================== -->

<div class="glass-card">

    <div class="table-header d-flex justify-content-between align-items-center">

        <h4>

        🚀 Latest Startup Submission

        </h4>

        <p class="text-muted mb-0">

        Recently submitted startups waiting for review.

        </p>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

            <tr>

                <th>ID</th>

                <th>Founder</th>

                <th>Startup</th>

                <th>Category</th>

                <th>Status</th>

            </tr>

            </thead>

            <tbody>

            <?php if(!empty($latestStartup)): ?>

                <?php foreach($latestStartup as $row): ?>

                <tr>

                    <td>

                        #<?= $row['id'] ?>

                    </td>

                    <td>

                        <?= esc($row['fullname']) ?>

                    </td>

                    <td>

                        <?= esc($row['startup_name']) ?>

                    </td>

                    <td>

                        <?= esc($row['category']) ?>

                    </td>

                    <td>

                        <?php

                        $badge='warning';

                        if($row['status']=="Approved")

                            $badge='success';

                        elseif($row['status']=="Rejected")

                            $badge='danger';

                        ?>

                        <span class="badge bg-<?= $badge ?>">

                            <?= esc($row['status']) ?>

                        </span>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="5" class="text-center">

                        No startup found.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<div class="glass-card mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h4>

    👥 Latest Registered Users

    </h4>

    <p class="text-muted mb-0">

    Newest founders, mentors and administrators.

    </p>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Role</th>

                </tr>

            </thead>

            <tbody>

            <?php if(!empty($latestUsers)): ?>

                <?php foreach($latestUsers as $user): ?>

                <tr>

                    <td>

                        #<?= $user['id'] ?>

                    </td>

                    <td>

                        <?= esc($user['fullname']) ?>

                    </td>

                    <td>

                        <?= esc($user['email']) ?>

                    </td>

                    <td>

                        <span class="badge bg-primary">

                            <?= ucfirst($user['role']) ?>

                        </span>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="4" class="text-center">

                        No user found.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<div class="glass-card mt-5">

    <h4 class="mb-4">

        ⏳ Pending Startup Approval

    </h4>

    <div class="table-responsive">

        <table class="table table-hover">

            <thead>

                <tr>

                    <th>Founder</th>

                    <th>Startup</th>

                    <th>Category</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach($pendingList as $row): ?>

                <tr>

                    <td>

                        <?= esc($row['fullname']) ?>

                    </td>

                    <td>

                        <?= esc($row['startup_name']) ?>

                    </td>

                    <td>

                        <?= esc($row['category']) ?>

                    </td>

                    <td>

                        <a
                        href="<?= base_url('admin/startups/approve/'.$row['id']) ?>"
                        class="btn btn-success btn-sm">

                            Approve

                        </a>

                        <a
                        href="<?= base_url('admin/startups/reject/'.$row['id']) ?>"
                        class="btn btn-danger btn-sm">

                            Reject

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>