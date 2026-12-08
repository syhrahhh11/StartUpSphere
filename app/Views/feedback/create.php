<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            ⭐ Consultation Feedback

        </h1>

        <p>

            Share your experience with your mentor after completing your consultation.

        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Feedback">

    </div>

</section>

<div class="mt-4"></div>

<?php if(session()->getFlashdata('error')): ?>

<div class="alert alert-danger">

    <?= session()->getFlashdata('error') ?>

</div>

<?php endif; ?>

<div class="glass-card">

<form action="<?= base_url('feedback/save') ?>" method="post">

    <!-- Hidden Values -->
    <input
        type="hidden"
        name="consultation_id"
        value="<?= $consultation['id'] ?>">

    <input
        type="hidden"
        name="startup_id"
        value="<?= $consultation['startup_id'] ?>">

    <input
        type="hidden"
        name="mentor_id"
        value="<?= $consultation['mentor_id'] ?>">

    <input
        type="hidden"
        name="feedback_for"
        value="mentor">

    <!-- Startup -->

    <div class="mb-3">

        <label class="form-label">

            Startup

        </label>

        <input
            type="text"
            class="form-control"
            value="<?= esc($consultation['startup_name']) ?>"
            readonly>

    </div>

    <!-- Mentor -->

    <div class="mb-3">

        <label class="form-label">

            Mentor

        </label>

        <input
            type="text"
            class="form-control"
            value="<?= esc($consultation['mentor_name']) ?>"
            readonly>

    </div>

    <!-- Rating -->

    <div class="mb-3">

        <label class="form-label">

            Rating

        </label>

        <select
            name="rating"
            class="form-select"
            required>

            <option value="">

                Choose Rating

            </option>

            <?php for($i=5;$i>=1;$i--): ?>

            <option value="<?= $i ?>">

                <?= str_repeat("⭐",$i) ?>

            </option>

            <?php endfor; ?>

        </select>

    </div>

    <!-- Comment -->

    <div class="mb-4">

        <label class="form-label">

            Your Review

        </label>

        <textarea

            name="comment"

            rows="6"

            class="form-control"

            placeholder="Share your mentoring experience..."

            required></textarea>

    </div>

    <div class="d-flex gap-3">

        <button

            class="btn btn-success">

            ⭐ Submit Review

        </button>

        <a

            href="<?= base_url('feedback') ?>"

            class="btn btn-secondary">

            Cancel

        </a>

    </div>

</form>

</div>

<?= $this->include('layouts/dashboard_footer') ?>