<?= $this->include('layouts/dashboard_header') ?>

<div class="page-header">

    <div>

        <h1 class="page-title">
            👤 My Profile
        </h1>

        <p class="page-subtitle">
            Manage your personal information.
        </p>

    </div>

</div>

<div class="glass-card">

    <div class="row">

        <div class="col-lg-4 text-center">

            <?php if(!empty($user['profile_picture'])): ?>

                <img
                    src="<?= base_url('uploads/profile/'.$user['profile_picture']) ?>"
                    class="profile-big">

            <?php else: ?>

                <img
                    src="<?= base_url('assets/images/default-user.png') ?>"
                    class="profile-big">

            <?php endif; ?>

            <h3 class="mt-3">

                <?= esc($user['fullname']) ?>

            </h3>

            <p class="text-muted">

                <?= ucfirst($user['role']) ?>

            </p>

        </div>

        <div class="col-lg-8">

            <table class="table">

                <tr>

                    <th width="180">Full Name</th>

                    <td><?= esc($user['fullname']) ?></td>

                </tr>

                <tr>

                    <th>Email</th>

                    <td><?= esc($user['email']) ?></td>

                </tr>

                <tr>

                    <th>Role</th>

                    <td><?= ucfirst($user['role']) ?></td>

                </tr>

            </table>

            <a
                href="<?= base_url('profile/edit') ?>"
                class="btn btn-primary">

                <i class="bi bi-pencil-square"></i>

                Edit Profile

            </a>

            <a
                href="<?= base_url('profile/password') ?>"
                class="btn btn-warning">

                <i class="bi bi-key-fill"></i>

                Change Password

            </a>

        </div>

    </div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>