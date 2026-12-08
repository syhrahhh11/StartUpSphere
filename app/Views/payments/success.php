<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>
            🎉 Payment Successful
        </h1>

        <p>
            Your payment has been received successfully. Your mentor will now schedule the consultation session.
        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Payment Success">

    </div>

</section>

<div class="glass-card mt-5">

    <div class="text-center">

        <i class="bi bi-check-circle-fill text-success"
           style="font-size:100px;"></i>

        <h2 class="mt-3 text-success">

            Payment Completed

        </h2>

        <p class="text-muted">

            Thank you! Your consultation payment has been confirmed.

        </p>

    </div>

    <hr>

    <div class="row">

        <div class="col-md-6 mb-3">

            <strong>Consultation ID</strong>

            <p>

                #<?= $consultation['id'] ?>

            </p>

        </div>

        <div class="col-md-6 mb-3">

            <strong>Transaction ID</strong>

            <p>

                <?= esc($payment['transaction_id']) ?>

            </p>

        </div>

        <div class="col-md-6 mb-3">

            <strong>Total Paid</strong>

            <p class="text-success fw-bold">

                RM <?= number_format($payment['amount'],2) ?>

            </p>

        </div>

        <div class="col-md-6 mb-3">

            <strong>Payment Method</strong>

            <p>

                <?= esc($payment['payment_method']) ?>

            </p>

        </div>

        <div class="col-md-6 mb-3">

            <strong>Payment Status</strong>

            <p>

                <span class="badge bg-success">

                    <?= esc($payment['status']) ?>

                </span>

            </p>

        </div>

        <div class="col-md-6 mb-3">

            <strong>Payment Date</strong>

            <p>

                <?= date('d M Y H:i') ?>

            </p>

        </div>

    </div>

    <div class="alert alert-info mt-3">

        <i class="bi bi-info-circle-fill"></i>

        Your mentor has been notified that payment has been completed. The mentor can now schedule your consultation.

    </div>

    <div class="d-grid gap-3 mt-4">

        <a
        href="<?= base_url('consultations') ?>"
        class="btn btn-success btn-lg">

            <i class="bi bi-calendar-check-fill"></i>

            My Consultations

        </a>

        <a
        href="<?= base_url('notifications') ?>"
        class="btn btn-outline-primary">

            <i class="bi bi-bell-fill"></i>

            View Notifications

        </a>

        <a
        href="<?= base_url('founder') ?>"
        class="btn btn-outline-secondary">

            <i class="bi bi-house-fill"></i>

            Back to Dashboard

        </a>

    </div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>