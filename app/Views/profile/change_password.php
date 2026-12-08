<?= $this->include('layouts/dashboard_header') ?>

<div class="page-header">

    <div>

        <h1 class="page-title">
            🔒 Change Password
        </h1>

        <p class="page-subtitle">
            Update your account password securely.
        </p>

    </div>

</div>

<div class="glass-card">

<form
    action="<?= base_url('profile/changePassword') ?>"
    method="post">

    <!-- Current Password -->

    <div class="mb-3">

        <label class="form-label">

            Current Password

        </label>

        <input
            type="password"
            name="current_password"
            class="form-control"
            required>

    </div>

    <!-- New Password -->

    <div class="mb-3">

        <label class="form-label">

            New Password

        </label>

        <input
            type="password"
            name="new_password"
            class="form-control"
            required>

    </div>

    <!-- Confirm Password -->

    <div class="mb-4">

        <label class="form-label">

            Confirm New Password

        </label>

        <input
            type="password"
            name="confirm_password"
            class="form-control"
            required>

    </div>

    <button
        class="btn btn-primary">

        <i class="bi bi-key-fill"></i>

        Change Password

    </button>

    <a
        href="<?= base_url('profile') ?>"
        class="btn btn-secondary">

        Cancel

    </a>

</form>

</div>

<?= $this->include('layouts/dashboard_footer') ?>