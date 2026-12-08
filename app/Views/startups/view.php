<?= $this->include('layouts/dashboard_header') ?>

<!-- ================= HERO ================= -->

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>
            🚀 <?= esc($startup['startup_name']) ?>
        </h1>

        <p>
            View your startup information and current approval status.
        </p>

        <div class="mt-4">

            <a href="<?= base_url('startups') ?>" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i>
                Back
            </a>

            <a href="<?= base_url('startups/edit/'.$startup['id']) ?>" class="btn btn-primary">
                <i class="bi bi-pencil-square"></i>
                Edit Startup
            </a>

        </div>

    </div>

    <div class="hero-right">

        <?php if(!empty($startup['startup_logo'])): ?>

            <img
                src="<?= base_url('uploads/startups/'.$startup['startup_logo']) ?>"
                alt="Startup Logo"
                style="width:220px;height:220px;object-fit:contain;">

        <?php else: ?>

            <img
                src="<?= base_url('assets/images/default-startup.png') ?>"
                alt="Startup"
                style="width:220px;">

        <?php endif; ?>

    </div>

</section>

<!-- ================= STATISTICS ================= -->

<div class="row g-4 mt-4">

    <div class="col-md-3">

        <div class="dashboard-card card-purple">

            <i class="bi bi-grid-fill"></i>

            <h3><?= esc($startup['category']) ?></h3>

            <p>Category</p>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-card card-blue">

            <i class="bi bi-bar-chart-fill"></i>

            <h3><?= esc($startup['stage']) ?></h3>

            <p>Stage</p>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-card card-green">

            <i class="bi bi-people-fill"></i>

            <h3><?= esc($startup['team_size']) ?></h3>

            <p>Team Members</p>

        </div>

    </div>

    <div class="col-md-3">

        <?php

        $statusColor = 'card-orange';

        if($startup['status']=="Approved")
            $statusColor='card-green';

        if($startup['status']=="Rejected")
            $statusColor='card-red';

        ?>

        <div class="dashboard-card <?= $statusColor ?>">

            <i class="bi bi-patch-check-fill"></i>

            <h3><?= esc($startup['status']) ?></h3>

            <p>Approval Status</p>

        </div>

    </div>

</div>

<!-- ================= DETAILS ================= -->

<div class="glass-card mt-5">

    <h3 class="mb-4">
        Startup Information
    </h3>

    <table class="table table-borderless align-middle">

        <tr>

            <th width="250">
                Startup Name
            </th>

            <td>
                <?= esc($startup['startup_name']) ?>
            </td>

        </tr>

        <tr>

            <th>
                Category
            </th>

            <td>
                <?= esc($startup['category']) ?>
            </td>

        </tr>

        <tr>

            <th>
                Startup Stage
            </th>

            <td>
                <?= esc($startup['stage']) ?>
            </td>

        </tr>

        <tr>

            <th>
                Team Size
            </th>

            <td>
                <?= esc($startup['team_size']) ?> Members
            </td>

        </tr>

        <tr>

            <th>
                Current Status
            </th>

            <td>

                <?php

                $badge='warning';

                if($startup['status']=="Approved")
                    $badge='success';

                if($startup['status']=="Rejected")
                    $badge='danger';

                ?>

                <span class="badge bg-<?= $badge ?>">
                    <?= esc($startup['status']) ?>
                </span>

            </td>

        </tr>

        <tr>

            <th>
                Created At
            </th>

            <td>

                <?= date('d M Y',strtotime($startup['created_at'])) ?>

            </td>

        </tr>

    </table>

</div>

<!-- ================= DESCRIPTION ================= -->

<div class="glass-card mt-4">

    <h3 class="mb-4">
        Startup Description
    </h3>

    <p style="white-space:pre-line;line-height:2;">

        <?= esc($startup['description']) ?>

    </p>

</div>

<?= $this->include('layouts/dashboard_footer') ?>