<?= $this->include('layouts/dashboard_header') ?>

<div class="page-header">

    <div>

        <h1 class="page-title">
            🚀 Startup Details
        </h1>

        <p class="page-subtitle">
            View complete startup information.
        </p>

    </div>

</div>

<div class="glass-card">

<div class="row">

    <!-- Startup Logo -->

    <div class="col-lg-4 text-center">

        <?php if(!empty($startup['startup_logo'])): ?>

            <img
            src="<?= base_url('uploads/startups/'.$startup['startup_logo']) ?>"
            class="img-fluid rounded-4 shadow"
            style="max-height:220px;object-fit:cover;">

        <?php else: ?>

            <img
            src="<?= base_url('assets/images/default-startup.png') ?>"
            class="img-fluid rounded-4 shadow"
            style="max-height:220px;">

        <?php endif; ?>

    </div>

    <!-- Startup Info -->

    <div class="col-lg-8">

        <table class="table">

            <tr>

                <th width="220">
                    Founder
                </th>

                <td>
                    <?= esc($startup['fullname']) ?>
                </td>

            </tr>

            <tr>

                <th>
                    Email
                </th>

                <td>
                    <?= esc($startup['email']) ?>
                </td>

            </tr>

            <tr>

                <th>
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
                    Stage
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
                    <?= esc($startup['team_size']) ?>
                </td>

            </tr>

            <tr>

                <th>
                    Status
                </th>

                <td>

                    <?php

                    $badge='secondary';
                    $icon='bi-clock-fill';

                    switch($startup['status'])
                    {
                        case 'Approved':
                            $badge='success';
                            $icon='bi-check-circle-fill';
                            break;

                        case 'Rejected':
                            $badge='danger';
                            $icon='bi-x-circle-fill';
                            break;

                        default:
                            $badge='warning';
                            $icon='bi-hourglass-split';
                    }

                    ?>

                    <span class="badge bg-<?= $badge ?> fs-6">

                    <i class="bi <?= $icon ?>"></i>

                    <?= esc($startup['status']) ?>

                    </span>

                </td>

            </tr>

            <tr>

                <th>
                    Description
                </th>

                <td>
                    <?= nl2br(esc($startup['description'])) ?>
                </td>

            </tr>

        </table>

        <div class="mt-4 d-flex gap-2 flex-wrap">

            <?php if($startup['status']=="Pending"): ?>

            <a
            href="<?= base_url('admin/startups/approve/'.$startup['id']) ?>"
            class="btn btn-success"
            onclick="return confirm('Approve this startup?')">

            <i class="bi bi-check-circle-fill"></i>

            Approve Startup

            </a>

            <a
            href="<?= base_url('admin/startups/reject/'.$startup['id']) ?>"
            class="btn btn-warning"
            onclick="return confirm('Reject this startup?')">

            <i class="bi bi-x-circle-fill"></i>

            Reject Startup

            </a>

            <?php endif; ?>

            <a
            href="<?= base_url('admin/startups/delete/'.$startup['id']) ?>"
            class="btn btn-danger"
            onclick="return confirm('Delete this startup permanently?')">

            <i class="bi bi-trash-fill"></i>

            Delete

            </a>

            <a
            href="<?= base_url('admin/startups') ?>"
            class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Back

            </a>

        </div>

    </div>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>