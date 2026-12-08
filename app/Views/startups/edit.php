<?= $this->include('layouts/dashboard_header') ?>

<style>
    body.dashboard-body {
        background: #F0FDF4;
    }
</style>


<!-- ==========================================
     EDIT STARTUP PAGE
     Update existing startup information.
========================================== -->

<div class="page-header">

    <div>

        <h1 class="page-title">
            ✏️ Edit Startup
        </h1>

        <p class="page-subtitle">
            Update your startup information.
        </p>

    </div>

</div>

<div class="glass-card">

<form
method="post"
action="<?= base_url('startups/update/'.$startup['id']) ?>"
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
            value="<?= esc($startup['startup_name']) ?>"
            required>

    </div>

    <!-- Current Logo -->
    <div class="mb-3">

        <label class="form-label">

            Current Logo

        </label>

        <br>

        <?php if(!empty($startup['startup_logo'])): ?>

            <img
                src="<?= base_url('uploads/startups/'.$startup['startup_logo']) ?>"
                width="120"
                class="rounded shadow mb-3">

        <?php else: ?>

            <p class="text-muted">

                No logo uploaded.

            </p>

        <?php endif; ?>

    </div>

    <!-- Upload New Logo -->
    <div class="mb-3">

        <label class="form-label">

            Change Logo

        </label>

        <input
            type="file"
            name="startup_logo"
            class="form-control"
            accept="image/*">

    </div>

    <!-- Category -->
    <div class="mb-3">

        <label class="form-label">

            Category

        </label>

        <select
            name="category"
            class="form-select">

            <?php

            $categories=[
                "Education",
                "Healthcare",
                "Food & Beverage",
                "Environmental Technology",
                "Agriculture",
                "Artificial Intelligence",
                "Cyber Security",
                "E-Commerce",
                "IoT",
                "FinTech"
            ];

            foreach($categories as $category):

            ?>

            <option
                value="<?= $category ?>"
                <?= ($startup['category']==$category)?'selected':'' ?>>

                <?= $category ?>

            </option>

            <?php endforeach; ?>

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

            <?php

            $stages=[
                "Idea",
                "Prototype",
                "MVP",
                "Growth",
                "Scaling"
            ];

            foreach($stages as $stage):

            ?>

            <option
                value="<?= $stage ?>"
                <?= ($startup['stage']==$stage)?'selected':'' ?>>

                <?= $stage ?>

            </option>

            <?php endforeach; ?>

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
            class="form-control"
            value="<?= $startup['team_size'] ?>"
            min="1"
            max="100">

    </div>

    <!-- Description -->
    <div class="mb-4">

        <label class="form-label">

            Description

        </label>

        <textarea
            rows="6"
            name="description"
            class="form-control"><?= esc($startup['description']) ?></textarea>

    </div>

    <!-- Status -->
    <div class="mb-4">

        <label class="form-label">

            Current Status

        </label>

        <input
            type="text"
            class="form-control"
            value="<?= $startup['status'] ?>"
            readonly>

        <small class="text-muted">

            Status can only be changed by the Admin.

        </small>

    </div>

    <!-- Buttons -->
    <div class="d-flex gap-3">

        <button
            class="btn btn-primary">

            <i class="bi bi-save-fill"></i>

            Save Changes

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