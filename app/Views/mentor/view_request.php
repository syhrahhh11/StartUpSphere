<?= $this->include('layouts/dashboard_header') ?>

<!-- ================= HERO ================= -->

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>
            📄 Mentor Request Details
        </h1>

        <p>
            Review the startup information before accepting or rejecting the consultation request.
        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Mentor Request">

    </div>

</section>

<!-- ================= BACK BUTTON ================= -->

<div class="mt-4 mb-4">

    <a
        href="<?= base_url('mentor') ?>"
        class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i>

        Back to Dashboard

    </a>

</div>

<!-- ================= CONTENT ================= -->

<div class="glass-card">

<div class="row align-items-start">

    <!-- ================= LEFT ================= -->

    <div class="col-lg-4 text-center">

        <?php if(!empty($request['startup_logo'])): ?>

            <img
                src="<?= base_url('uploads/startups/'.$request['startup_logo']) ?>"
                class="img-fluid rounded-4 shadow"
                style="height:220px;width:220px;object-fit:cover;">

        <?php else: ?>

            <img
                src="<?= base_url('assets/images/default-startup.png') ?>"
                class="img-fluid rounded-4 shadow"
                style="height:220px;width:220px;object-fit:cover;">

        <?php endif; ?>

        <div class="mt-4">

            <h3>

                <?= esc($request['startup_name']) ?>

            </h3>

            <p class="text-muted">

                <?= esc($request['category']) ?>

            </p>

            <?php

            $badge = 'warning';

            if($request['status']=="Accepted")
            {
                $badge='success';
            }
            elseif($request['status']=="Rejected")
            {
                $badge='danger';
            }

            ?>

            <span class="badge bg-<?= $badge ?> px-3 py-2">

                <?= esc($request['status']) ?>

            </span>

        </div>

    </div>

    <!-- ================= RIGHT ================= -->

    <div class="col-lg-8">

        <h3 class="mb-4">

            Startup Information

        </h3>

        <table class="table table-borderless align-middle">

            <tr>

                <th width="220">Founder</th>

                <td><?= esc($request['founder_name']) ?></td>

            </tr>

            <tr>

                <th>Email</th>

                <td><?= esc($request['email']) ?></td>

            </tr>

            <tr>

                <th>Startup</th>

                <td><?= esc($request['startup_name']) ?></td>

            </tr>

            <tr>

                <th>Category</th>

                <td><?= esc($request['category']) ?></td>

            </tr>

            <tr>

                <th>Stage</th>

                <td><?= esc($request['stage']) ?></td>

            </tr>

            <tr>

                <th>Team Size</th>

                <td><?= esc($request['team_size']) ?></td>

            </tr>

            <tr>

                <th>Description</th>

                <td><?= nl2br(esc($request['description'])) ?></td>

            </tr>

            <tr>

                <th>Founder Message</th>

                <td><?= nl2br(esc($request['message'])) ?></td>

            </tr>

        </table>

        <hr>

        <?php if($request['status']=="Pending"): ?>

        <div class="d-flex gap-3 mt-4">

            <a
                href="<?= base_url('mentor/accept/'.$request['id']) ?>"
                class="btn btn-success">

                <i class="bi bi-check-circle-fill"></i>

                Accept Request

            </a>

            <a
                href="<?= base_url('mentor/reject/'.$request['id']) ?>"
                class="btn btn-danger">

                <i class="bi bi-x-circle-fill"></i>

                Reject Request

            </a>

        </div>

        <?php else: ?>

        <div class="alert alert-info mt-4">

            <strong>Current Status:</strong>

            <?= esc($request['status']) ?>

        </div>

        <?php endif; ?>

    </div>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>