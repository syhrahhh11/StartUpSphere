<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>💰 My Earnings</h1>

        <p>
            Track your mentoring income and payment history.
        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Earnings">

    </div>

</section>

<div class="row g-4 mt-4">

    <div class="col-lg-3">

        <div class="dashboard-card card-green">

            <i class="bi bi-cash-stack fs-1"></i>

            <h5>Total Earnings</h5>

            <h2>

                RM <?= number_format($totalEarnings,2) ?>

            </h2>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-purple">

            <i class="bi bi-calendar-event fs-1"></i>

            <h5>This Month</h5>

            <h2>

                RM <?= number_format($monthlyEarnings,2) ?>

            </h2>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-blue">

            <i class="bi bi-check-circle-fill fs-1"></i>

            <h5>Paid Sessions</h5>

            <h2>

                <?= $completedPayments ?>

            </h2>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-warning">

            <i class="bi bi-hourglass-split fs-1"></i>

            <h5>Pending</h5>

            <h2>

                <?= $pendingPayments ?>

            </h2>

        </div>

    </div>

</div>

<div class="glass-card mt-5">

    <h3 class="mb-4">

        Payment History

    </h3>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>Founder</th>

                    <th>Startup</th>

                    <th>Transaction</th>

                    <th>Method</th>

                    <th>Amount</th>

                    <th>Your Income</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php if(!empty($payments)): ?>

                <?php foreach($payments as $row): ?>

                <tr>

                    <td><?= esc($row['founder_name']) ?></td>

                    <td><?= esc($row['startup_name']) ?></td>

                    <td><?= esc($row['transaction_id']) ?></td>

                    <td><?= esc($row['payment_method']) ?></td>

                    <td>

                        RM <?= number_format($row['amount'],2) ?>

                    </td>

                    <td>

                        RM <?= number_format($row['mentor_income'],2) ?>

                    </td>

                    <td>

                        <?php

                        $badge='warning';

                        if($row['status']=="Paid")
                            $badge='success';

                        ?>

                        <span class="badge bg-<?= $badge ?>">

                            <?= esc($row['status']) ?>

                        </span>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="7" class="text-center py-5">

                        <h5 class="mt-3">

                            No payment record found

                        </h5>

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>