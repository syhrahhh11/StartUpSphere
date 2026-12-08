<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>
            👤 User Details
        </h1>

        <p>
            View user information and account details.
        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/startup-banner.png') ?>"
            alt="User">

    </div>

</section>

<div class="glass-card mt-4">

<div class="row">

    <div class="col-lg-4 text-center">

        <?php if(!empty($user['profile_picture'])): ?>

            <img
                src="<?= base_url('uploads/profile/'.$user['profile_picture']) ?>"
                class="rounded-circle shadow"
                style="width:180px;height:180px;object-fit:cover;">

        <?php else: ?>

            <img
                src="<?= base_url('assets/images/default-user.png') ?>"
                class="rounded-circle shadow"
                style="width:180px;height:180px;">

        <?php endif; ?>

        <h3 class="mt-4">

            <?= esc($user['fullname']) ?>

        </h3>

        <span class="badge bg-primary fs-6">

            <?= ucfirst($user['role']) ?>

        </span>

    </div>

    <div class="col-lg-8">

        <table class="table table-borderless">

            <tr>

                <th width="220">

                    Full Name

                </th>

                <td>

                    <?= esc($user['fullname']) ?>

                </td>

            </tr>

            <tr>

                <th>

                    Email

                </th>

                <td>

                    <?= esc($user['email']) ?>

                </td>

            </tr>

            <tr>

                <th>

                    Role

                </th>

                <td>

                    <?= ucfirst($user['role']) ?>

                </td>

            </tr>

            <tr>

                <th>

                    User ID

                </th>

                <td>

                    #<?= $user['id'] ?>

                </td>

            </tr>

        </table>

        <div class="mt-4">

            <a
                href="<?= base_url('users') ?>"
                class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>

                Back

            </a>

            <a
                href="<?= base_url('users/delete/'.$user['id']) ?>"
                class="btn btn-danger"
                onclick="return confirm('Delete this user permanently?')">

                <i class="bi bi-trash-fill"></i>

                Delete User

            </a>

        </div>

    </div>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>