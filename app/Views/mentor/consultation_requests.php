<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            📩 Consultation Requests

        </h1>

        <p>

            Review and manage all consultation requests submitted by founders.

        </p>

    </div>

    <div class="hero-right">

        <img
        src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
        alt="Consultation Requests">

    </div>

</section>

<div class="row g-4 mt-4">

    <div class="col-lg-4">

        <div class="dashboard-card card-warning">

            <i class="bi bi-hourglass-split"></i>

            <h2><?= $pending ?></h2>

            <small>Pending</small>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="dashboard-card card-success">

            <i class="bi bi-check-circle-fill"></i>

            <h2><?= $accepted ?></h2>

            <small>Accepted</small>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="dashboard-card card-danger">

            <i class="bi bi-x-circle-fill"></i>

            <h2><?= $rejected ?></h2>

            <small>Rejected</small>

        </div>

    </div>

</div>

<div class="glass-card mt-5">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>Logo</th>

<th>Startup</th>

<th>Founder</th>

<th>Status</th>

<th width="250">

Action

</th>

</tr>

</thead>

<tbody>

<?php if(!empty($requests)): ?>

<?php foreach($requests as $row): ?>

<tr>

<td>

<?php if($row['startup_logo']): ?>

<img
src="<?= base_url('uploads/startups/'.$row['startup_logo']) ?>"
style="width:60px;height:60px;object-fit:cover;border-radius:10px;">

<?php else: ?>

<img
src="<?= base_url('assets/images/default-startup.png') ?>"
style="width:60px;">

<?php endif; ?>

</td>

<td>

<strong>

<?= esc($row['startup_name']) ?>

</strong>

<br>

<small>

<?= esc($row['category']) ?>

</small>

</td>

<td>

<?= esc($row['founder_name']) ?>

</td>

<td>

<?php

$badge='warning';

if($row['status']=="Accepted")
$badge='success';

elseif($row['status']=="Rejected")
$badge='danger';

?>

<span class="badge bg-<?= $badge ?>">

<?= esc($row['status']) ?>

</span>

</td>

<td>

<a
href="<?= base_url('mentor/requests/view/'.$row['id']) ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-eye-fill"></i>

</a>

<?php if($row['status']=="Pending"): ?>

<a href="<?= base_url('mentor/requests/accept/'.$row['id']) ?>"
   class="btn btn-success btn-sm"
   onclick="return confirm('Accept this request?')">

    <i class="bi bi-check-circle-fill"></i>

    Accept

</a>

<a href="<?= base_url('mentor/requests/reject/'.$row['id']) ?>"
   class="btn btn-danger btn-sm">

    Reject

</a>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="5" class="text-center py-5">

<img
src="<?= base_url('assets/images/empty.png') ?>"
width="180"
class="mb-3">

<h4>

No Consultation Requests

</h4>

<p class="text-muted">

Founder requests will appear here.

</p>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>