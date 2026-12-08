<?= $this->include('layouts/dashboard_header') ?>

<div class="page-header">

    <div>

        <h1 class="page-title">

            📅 Consultation Details

        </h1>

        <p class="page-subtitle">

            View complete consultation information.

        </p>

    </div>

</div>

<div class="row">

    <div class="col-lg-8">

        <div class="glass-card">

            <h3 class="mb-4">

                Consultation Information

            </h3>

            <table class="table">

                <tr>

                    <th width="220">Consultation ID</th>

                    <td>#<?= $consultation['id'] ?></td>

                </tr>

                <tr>

                    <th>Startup</th>

                    <td><?= esc($consultation['startup_name']) ?></td>

                </tr>

                <tr>

                    <th>Founder</th>

                    <td><?= esc($consultation['founder_name']) ?></td>

                </tr>

                <tr>

                    <th>Mentor</th>

                    <td><?= esc($consultation['mentor_name']) ?></td>

                </tr>

                <tr>

                    <th>Duration</th>

                    <td><?= $consultation['duration'] ?> Minutes</td>

                </tr>

                <tr>

                    <th>Total Price</th>

                    <td>

                        RM <?= number_format($consultation['total_price'],2) ?>

                    </td>

                </tr>

                <tr>

                    <th>Payment Method</th>

                    <td>

                        <?= esc($consultation['payment_method']) ?>

                    </td>

                </tr>

                <tr>

                    <th>Transaction ID</th>

                    <td>

                        <?= esc($consultation['transaction_id']) ?>

                    </td>

                </tr>

                <tr>

                    <th>Status</th>

                    <td>

                        <span class="badge bg-warning">

                            <?= esc($consultation['status']) ?>

                        </span>

                    </td>

                </tr>

                <tr>

                    <th>Meeting Date</th>

                    <td>

                        <?= $consultation['meeting_date'] ?: 'Not Scheduled Yet' ?>

                    </td>

                </tr>

                <tr>

                    <th>Meeting Time</th>

                    <td>

                        <?= $consultation['meeting_time'] ?: 'Not Scheduled Yet' ?>

                    </td>

                </tr>

                <tr>

                    <th>Meeting Link</th>

                    <td>

                        <?php if(!empty($consultation['meeting_link'])): ?>

                            <a
                            href="<?= $consultation['meeting_link'] ?>"
                            target="_blank">

                                Join Meeting

                            </a>

                        <?php else: ?>

                            Not Available Yet

                        <?php endif; ?>

                    </td>

                </tr>

            </table>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="glass-card text-center">

            <i class="bi bi-calendar-check-fill text-primary"
               style="font-size:80px;"></i>

            <h3 class="mt-3">

                Consultation Status

            </h3>

            <h2>

                <?= esc($consultation['status']) ?>

            </h2>

            <hr>

            <a
            href="<?= base_url('consultations') ?>"
            class="btn btn-primary w-100">

                Back

            </a>

        </div>

    </div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>