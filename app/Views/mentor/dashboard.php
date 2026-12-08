<?= $this->include('layouts/dashboard_header') ?>

<div class="dashboard-page-container">

    <!-- ==========================
        HERO SECTION
    =========================== -->

    <section class="dashboard-hero">

        <div class="hero-left">

            <h1>
                Welcome Back,<br>
                <span><?= esc(session()->get('fullname')) ?></span> 👋
            </h1>

            <p>
                Manage mentor requests, consultations and startups assigned to you.
            </p>

        </div>

        <div class="hero-right">

            <img
                src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
                alt="Mentor Dashboard">

        </div>

    </section>


    <!-- ==========================
        SUCCESS MESSAGE
    =========================== -->

    <?php if(session()->getFlashdata('success')): ?>

        <div class="alert alert-success mt-4">

            <?= session()->getFlashdata('success') ?>

        </div>

    <?php endif; ?>


    <div class="row g-4 mt-4">

    <div class="col-lg-3">

        <div class="dashboard-card card-warning">

            <i class="bi bi-hourglass-split fs-1"></i>

            <h2><?= $pending ?></h2>

            <small>Pending Requests</small>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-pink">

            <i class="bi bi-calendar-event fs-1"></i>

            <h2><?= $scheduled ?></h2>

            <small>Scheduled Meetings</small>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-orange">

            <i class="bi bi-wallet2 fs-1"></i>

            <h2>

                RM <?= number_format($mentorRevenue ?? 0,2) ?>

            </h2>

            <small>Total Earnings</small>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-purple">

            <i class="bi bi-star-fill fs-1"></i>

            <h2>

                <?= number_format($averageRating ?? 0,1) ?>

            </h2>

            <small>Average Rating</small>

        </div>

    </div>

</div>

<div class="glass-card mt-5">

<h3 class="mb-4">

⚡ Quick Actions

</h3>

<div class="row g-4">

<!-- Consultation Requests -->
<div class="col-md-3">

<a
href="<?= base_url('mentor-request') ?>"
class="dashboard-card quick-request text-decoration-none">

<i class="bi bi-person-check-fill fs-1"></i>

<h4>

Requests

</h4>

<p>

Review founder requests

</p>

</a>

</div>

<!-- Consultations -->
<div class="col-md-3">

<a
href="<?= base_url('mentor/consultations') ?>"
class="dashboard-card quick-consultation text-decoration-none">

<i class="bi bi-calendar-check-fill fs-1"></i>

<h4>

Consultations

</h4>

<p>

Schedule meetings

</p>

</a>

</div>

<!-- Packages -->
<div class="col-md-3">

<a
href="<?= base_url('mentor/packages') ?>"
class="dashboard-card quick-package text-decoration-none">

<i class="bi bi-box-seam fs-1"></i>

<h4>

Packages

</h4>

<p>

Manage packages

</p>

</a>

</div>

<!-- Earnings -->
<div class="col-md-3">

<a
href="<?= base_url('revenue') ?>"
class="dashboard-card quick-earning text-decoration-none">

<i class="bi bi-wallet2 fs-1"></i>

<h4>

Earnings

</h4>

<p>

Revenue history

</p>

</a>

</div>

</div>

</div>

<!-- ======================================================
LATEST CONSULTATIONS
====================================================== -->

<div class="glass-card mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3>

Latest Consultations

</h3>

<p class="text-muted mb-0">

Recently paid and scheduled consultations.

</p>

</div>

<a href="<?= base_url('mentor/consultations') ?>"
class="btn btn-success">

View All

</a>

</div>

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>Founder</th>

<th>Startup</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php if(!empty($latestConsultations)): ?>

<?php foreach($latestConsultations as $row): ?>

<tr>

<td>

<?= esc($row['founder_name']) ?>

</td>

<td>

<?= esc($row['startup_name']) ?>

</td>

<td>

<?php

$badge="warning";

if($row['status']=="Paid")
    $badge="info";

elseif($row['status']=="Scheduled")
    $badge="primary";

elseif($row['status']=="Completed")
    $badge="success";

?>

<span class="badge bg-<?= $badge ?>">

<?= esc($row['status']) ?>

</span>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="3" class="text-center">

No consultations yet.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>