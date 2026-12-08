<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            🤝 Mentor Requests 

        </h1>

        <p>

            Manage all your mentor requests in one place.

        </p>

        <a href="<?= base_url('mentor-request/create') ?>"
           class="btn btn-primary mt-3">

            <i class="bi bi-plus-circle-fill"></i>

            Request Mentor

        </a>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Mentor Request">

    </div>

</section>

<div class="glass-card mt-5 shadow-lg">

    <div class="table-responsive">

        <table class="table align-middle">

        <thead>

        <tr>

            <th>#</th>

            <th>Startup</th>

            <th>Mentor</th>

            <th>Status</th>

            <th>Date</th>

            <th width="180">Action</th>

        </tr>

        </thead>

        <tbody>

        <?php if(!empty($requests)): ?>

            <?php foreach($requests as $row): ?>

            <tr>

                <td>

                    <?= $row['id']; ?>

                </td>

                <td>

                    <div class="d-flex align-items-center">

                        <?php if(!empty($row['startup_logo'])): ?>

                            <img
                                src="<?= base_url('uploads/startups/'.$row['startup_logo']) ?>"
                                class="startup-logo"
                                alt="Startup Logo">

                        <?php else: ?>

                            <img
                                src="<?= base_url('assets/images/default-startup.png') ?>"
                                class="startup-logo"
                                alt="Default Logo">

                        <?php endif; ?>

                        <div class="ms-3">

                            <strong>

                                <?= esc($row['startup_name']) ?>

                            </strong>

                            <br>

                            <small class="text-muted">

                                <?= esc($row['category']) ?>

                            </small>

                        </div>

                    </div>

                </td>

                <td>

                    <div class="d-flex align-items-center">

                        <img
                        src="<?= base_url('assets/images/avatars/founder.png') ?>"
                        class="mentor-avatar me-2">

                        <?= $row['mentor_name'] ?>

                    </div>

                </td>

                <td>

                    <?php

                    if($row['status']=="Pending")

                        $badge="warning";

                    elseif($row['status']=="Accepted")

                        $badge="success";

                    else

                        $badge="danger";

                    ?>

                    <span class="badge bg-<?= $badge ?>">

                        <?= $row['status'] ?>

                    </span>

                </td>

                <td>

                    <?= date('d M Y',strtotime($row['created_at'])) ?>

                </td>

                <td>

                <?php if($row['status']=="Pending"): ?>

                    <span class="badge bg-warning mb-2">

                        Waiting for Mentor

                    </span>

                    <br>

                    <a
                        href="<?= base_url('mentor-request/cancel/'.$row['id']) ?>"
                        class="btn btn-danger btn-sm mt-2">

                        <i class="bi bi-x-circle-fill"></i>

                        Cancel

                    </a>

                <?php elseif($row['status']=="Accepted"): ?>

                    <a
                    href="<?= base_url('checkout/'.$row['id']) ?>"
                    class="btn btn-success btn-sm">

                    <i class="bi bi-credit-card-fill"></i>

                    Proceed to Payment

                    </a>

                <?php elseif($row['status']=="Rejected"): ?>

                    <span class="badge bg-danger">

                        Request Rejected

                    </span>

                <?php endif; ?>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="6" class="text-center">

                No mentor requests found.

            </td>

        </tr>

        <?php endif; ?>

        </tbody>

    </table>

    </div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>