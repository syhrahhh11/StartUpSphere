<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            👨‍🏫 Mentor Profile

        </h1>

        <p>

            Learn more about this mentor before requesting a consultation.

        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Mentor">

    </div>

</section>

<div class="row mt-5">

    <div class="col-lg-4">

        <div class="glass-card text-center">

            <?php if(!empty($mentor['profile_picture'])): ?>

                <img
                    src="<?= base_url('uploads/profile/'.$mentor['profile_picture']) ?>"
                    class="rounded-circle mb-3"
                    width="150"
                    height="150"
                    style="object-fit:cover;">

            <?php else: ?>

                <img
                    src="<?= base_url('assets/images/default-user.png') ?>"
                    class="rounded-circle mb-3"
                    width="150">

            <?php endif; ?>

            <h3><?= esc($mentor['fullname']) ?></h3>

            <p class="text-primary fw-bold">

                <?= esc($mentor['specialization']) ?>

            </p>

            <h4 class="text-success">

                RM <?= number_format($mentor['consultation_fee'],2) ?>

            </h4>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="glass-card">

            <table class="table table-borderless">

                <tr>

                    <th width="220">

                        Email

                    </th>

                    <td>

                        <?= esc($mentor['email']) ?>

                    </td>

                </tr>

                <tr>

                    <th>

                        Qualification

                    </th>

                    <td>

                        <?= esc($mentor['qualification']) ?>

                    </td>

                </tr>

                <tr>

                    <th>

                        Years of Experience

                    </th>

                    <td>

                        <?= esc($mentor['years_experience']) ?> Years

                    </td>

                </tr>

                <tr>

                    <th>

                        Availability

                    </th>

                    <td>

                        <?= esc($mentor['availability']) ?>

                    </td>

                </tr>

                <tr>

                    <th>

                        About Mentor

                    </th>

                    <td>

                        <?= esc($mentor['profile_description']) ?>

                    </td>

                </tr>

            </table>

            <div class="mt-4">

                <a
                    href="<?= base_url('mentor-request/create?mentor='.$mentor['mentor_id']) ?>"
                    class="btn btn-primary">

                    🤝 Request Consultation

                </a>

                <a
                    href="<?= base_url('mentor/marketplace') ?>"
                    class="btn btn-secondary">

                    Back

                </a>

            </div>

        </div>

    </div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>