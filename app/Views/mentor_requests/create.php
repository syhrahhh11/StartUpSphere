<?= $this->include('layouts/dashboard_header') ?>

<!-- =====================================================
     Request Mentor
===================================================== -->

<div class="page-header">

    <div>

        <h1 class="page-title">
            🤝 Request Mentor
        </h1>

        <p class="page-subtitle">
            Choose your startup and hire the most suitable mentor.
        </p>

    </div>

</div>

<form
action="<?= base_url('mentor-request/store') ?>"
method="POST">

<!-- ===========================================
     Startup Selection
=========================================== -->

<div class="glass-card mb-4">

    <h4 class="mb-3">

        🚀 Select Startup

    </h4>

    <select
    name="startup_id"
    class="form-select"
    required>

        <option value="">

            Choose Startup

        </option>

        <?php foreach($startups as $startup): ?>

            <option value="<?= $startup['id']; ?>">

                <?= esc($startup['startup_name']); ?>

            </option>

        <?php endforeach; ?>

    </select>

</div>


<!-- ===========================================
     Mentor Marketplace
=========================================== -->

<div class="glass-card mb-4">

    <h4 class="mb-4">

        👨‍🏫 Available Mentors

    </h4>

    <div class="row">

        <?php foreach($mentors as $mentor): ?>

        <div class="col-lg-4 mb-4">

            <div class="card h-100 shadow border-0 rounded-4">

                <div class="card-body text-center">

                    <?php if(!empty($mentor['profile_picture'])): ?>

                        <img
                        src="<?= base_url('uploads/profile/'.$mentor['profile_picture']) ?>"
                        style="width:110px;height:110px;border-radius:50%;object-fit:cover;">

                    <?php else: ?>

                        <img
                        src="<?= base_url('assets/images/default-user.png') ?>"
                        style="width:110px;height:110px;border-radius:50%;object-fit:cover;">

                    <?php endif; ?>

                    <h4 class="mt-3">

                        <?= esc($mentor['fullname']) ?>

                    </h4>

                    <span class="badge bg-primary">

                        <?= esc($mentor['specialization']) ?>

                    </span>

                    <div class="mt-3">

                        <p class="mb-1">

                            🎓 <?= esc($mentor['qualification']) ?>

                        </p>

                        <p class="mb-1">

                            💼 <?= esc($mentor['years_experience']) ?> Years Experience

                        </p>

                        <p class="mb-1">

                            🟢 <?= esc($mentor['availability']) ?>

                        </p>

                    </div>

                    <h2 class="text-success mt-3">

                        RM <?= number_format($mentor['consultation_fee'],2) ?>

                    </h2>

                    <div class="form-check mt-4">

                        <input
                        class="form-check-input"
                        type="radio"
                        name="mentor_id"
                        value="<?= $mentor['mentor_id']; ?>"
                        required>

                        <label class="form-check-label">

                            Select Mentor

                        </label>

                    </div>

                </div>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>


<!-- ===========================================
     Message
=========================================== -->

<div class="glass-card mb-4">

    <h4 class="mb-3">

        💬 Message to Mentor

    </h4>

    <textarea

    name="message"

    rows="5"

    class="form-control"

    placeholder="Explain what kind of guidance or consultation you need..."

    required></textarea>

</div>


<!-- ===========================================
     Submit
=========================================== -->

<div class="glass-card">

    <button
    class="btn btn-primary btn-lg">

        <i class="bi bi-send-fill"></i>

        Continue

    </button>

</div>

</form>

<?= $this->include('layouts/dashboard_footer') ?>