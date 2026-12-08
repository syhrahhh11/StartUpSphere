<?= $this->include('layouts/dashboard_header') ?>

<style>
    body.dashboard-body {
        background: #F0FDF4;
    }
</style>


<!-- =========================================
     CREATE STARTUP PAGE
     Founder submits a new startup proposal.
========================================= -->

<div class="page-header">

    <div>

        <h1 class="page-title">
            🚀 Create New Startup
        </h1>

        <p class="page-subtitle">
            Fill in your startup information below.
        </p>

    </div>

</div>

<div class="glass-card">

<form
method="post"
action="<?= base_url('startups/store') ?>"
enctype="multipart/form-data">

    <!-- Startup Name -->
    <div class="mb-3">

        <label class="form-label">

            Startup Name

        </label>

        <input
        type="text"
        name="startup_name"
        class="form-control"
        required>

    </div>

    <!-- Startup Logo -->
    <div class="mb-3">

        <label class="form-label">

            Startup Logo

        </label>

        <input
        type="file"
        name="startup_logo"
        class="form-control"
        accept=".jpg,.jpeg,.png">

    </div>

    <!-- Category -->
    <div class="mb-3">

        <label class="form-label">

            Category

        </label>

        <select
        name="category"
        class="form-select"
        required>

            <option value="">Choose Category</option>

            <option>Education</option>

            <option>Healthcare</option>

            <option>Food & Beverage</option>

            <option>Environmental Technology</option>

            <option>Agriculture</option>

            <option>Artificial Intelligence</option>

            <option>Cyber Security</option>

            <option>E-Commerce</option>

            <option>IoT</option>

            <option>FinTech</option>

        </select>

    </div>

    <!-- Stage -->
    <div class="mb-3">

        <label class="form-label">

            Startup Stage

        </label>

        <select
        name="stage"
        class="form-select">

            <option>Idea</option>

            <option>Prototype</option>

            <option>MVP</option>

            <option>Growth</option>

            <option>Scaling</option>

        </select>

    </div>

    <!-- Team Size -->
    <div class="mb-3">

        <label class="form-label">

            Team Size

        </label>

        <input
        type="number"
        name="team_size"
        min="1"
        max="100"
        class="form-control"
        required>

    </div>

    <!-- Description -->
    <div class="mb-4">

        <label class="form-label">

            Startup Description

        </label>

        <textarea
        rows="5"
        name="description"
        class="form-control"
        placeholder="Describe your startup..."
        required></textarea>

    </div>

    <!-- Buttons -->
    <div class="d-flex gap-3">

        <button
        class="btn btn-primary">

            <i class="bi bi-check-circle-fill"></i>

            Submit Startup

        </button>

        <a
        href="<?= base_url('startups') ?>"
        class="btn btn-secondary">

            Cancel

        </a>

    </div>

</form>

</div>

<?= $this->include('layouts/dashboard_footer') ?>