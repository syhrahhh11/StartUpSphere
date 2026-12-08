<?= $this->include('layouts/dashboard_header') ?>

<div class="page-header">

    <div>

        <h1 class="page-title">
            ✏️ Edit Profile
        </h1>

        <p class="page-subtitle">
            Update your personal information.
        </p>

    </div>

</div>

<div class="glass-card">

<form
    action="<?= base_url('profile/update') ?>"
    method="post"
    enctype="multipart/form-data">

<div class="row">

    <!-- Left Side -->

    <div class="col-lg-4 text-center">

        <?php if(!empty($user['profile_picture'])): ?>

            <img
                src="<?= base_url('uploads/profile/'.$user['profile_picture']) ?>"
                class="profile-big mb-3">

        <?php else: ?>

            <img
                src="<?= base_url('assets/images/default-user.png') ?>"
                class="profile-big mb-3">

        <?php endif; ?>

        <input
            type="file"
            name="profile_picture"
            class="form-control">

    </div>

    <!-- Right Side -->

    <div class="col-lg-8">

        <div class="mb-3">

            <label class="form-label">

                Full Name

            </label>

            <input
                type="text"
                name="fullname"
                class="form-control"
                value="<?= esc($user['fullname']) ?>"
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">

                Email

            </label>

            <input

                type="email"

                name="email"

                value="<?= esc($user['email']) ?>"

                class="form-control"

                readonly>

        </div>

        <div class="mb-4">

            <label class="form-label">

                Role

            </label>

            <input
                type="text"
                class="form-control"
                value="<?= ucfirst($user['role']) ?>"
                readonly>

        </div>

        <button
            class="btn btn-primary">

            <i class="bi bi-check-circle-fill"></i>

            Save Changes

        </button>

        <a
            href="<?= base_url('profile') ?>"
            class="btn btn-secondary">

            Cancel

        </a>

    </div>

</div>

</form>

</div>

<?= $this->include('layouts/dashboard_footer') ?>