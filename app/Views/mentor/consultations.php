<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            📅 My Consultations

        </h1>

        <p>

            Manage all consultation sessions, schedule meetings, and complete mentoring sessions after payment has been received.

        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Consultations">

    </div>

</section>

<div class="glass-card mt-5">

<?php if(session()->getFlashdata('success')): ?>

<div class="alert alert-success">

    <?= session()->getFlashdata('success') ?>

</div>

<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>

<div class="alert alert-danger">

    <?= session()->getFlashdata('error') ?>

</div>

<?php endif; ?>

<div class="row g-4 mt-4">

    <div class="col-lg-3">

        <div class="dashboard-card card-warning">

            <i class="bi bi-credit-card fs-1"></i>

            <h2>

                <?= count(array_filter($consultations, fn($c)=>$c['status']=="Paid")) ?>

            </h2>

            <small>

                Waiting Schedule

            </small>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-primary">

            <i class="bi bi-calendar-event fs-1"></i>

            <h2>

                <?= count(array_filter($consultations, fn($c)=>$c['status']=="Scheduled")) ?>

            </h2>

            <small>

                Scheduled

            </small>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-success">

            <i class="bi bi-check-circle-fill fs-1"></i>

            <h2>

                <?= count(array_filter($consultations, fn($c)=>$c['status']=="Completed")) ?>

            </h2>

            <small>

                Completed

            </small>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-info">

            <i class="bi bi-wallet2 fs-1"></i>

            <h2>

                RM <?= number_format(array_sum(array_column($consultations,'total_price')),2) ?>

            </h2>

            <small>

                Consultation Value

            </small>

        </div>

    </div>

</div>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Startup</th>

<th>Founder</th>

<th>Price</th>

<th>Status</th>

<th>Meeting</th>

<th width="120">

Action

</th>

</tr>

</thead>

<tbody>

<?php if(!empty($consultations)): ?>

<?php foreach($consultations as $row): ?>

<tr>

<td>

#<?= $row['id'] ?>

</td>

<td>

<?= esc($row['startup_name']) ?>

</td>

<td>

<?= esc($row['founder_name']) ?>

</td>

<td>

RM <?= number_format($row['total_price'],2) ?>

</td>

<td>

<?php

$badge='warning';

if($row['status']=="Scheduled")
$badge='primary';

if($row['status']=="Completed")
$badge='success';

?>

<span class="badge bg-<?= $badge ?>">

<?= esc($row['status']) ?>

</span>

</td>

<td>

<?php if($row['meeting_date']): ?>

<?= $row['meeting_date'] ?>

<br>

<small>

<?= $row['meeting_time'] ?>

</small>

<?php else: ?>

-

<?php endif; ?>

</td>

<td>

    <!-- View Consultation -->
    <a href="<?= base_url('mentor/consultations/view/'.$row['id']) ?>"
       class="btn btn-primary btn-sm mb-1">

        <i class="bi bi-eye-fill"></i>

    </a>

    <?php if($row['status'] == 'Paid'): ?>

        <!-- Schedule Meeting -->
        <a
            href="<?= base_url('mentor/consultations/view/'.$row['id']) ?>"
            class="btn btn-warning btn-sm">

            <i class="bi bi-calendar-event"></i>

            Schedule

        </a>

    <?php elseif($row['status'] == 'Scheduled'): ?>

        <!-- Mark Completed -->
        <a href="<?= base_url('mentor/consultation/complete/'.$row['id']) ?>"
           class="btn btn-success btn-sm"
           onclick="return confirm('Mark this consultation as completed?')">

            <i class="bi bi-check-circle-fill"></i>

        </a>

    <?php else: ?>

        <span class="badge bg-success">

            Completed

        </span>

    <?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="7" class="text-center">

No consultations available.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>