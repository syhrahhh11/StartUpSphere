<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            📅 Consultation Details

        </h1>

        <p>

            Review payment information and schedule the consultation session.

        </p>

    </div>

    <div class="hero-right">

        <img
        src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
        alt="Consultation">

    </div>

</section>

<div class="glass-card mt-4">

<div class="row">

<div class="col-lg-6">

<h4 class="mb-4">

Consultation Information

</h4>

<table class="table">

<tr>

<th width="220">

Founder

</th>

<td>

<?= esc($consultation['founder_name']) ?>

</td>

</tr>

<tr>

<th>

Email

</th>

<td>

<?= esc($consultation['email']) ?>

</td>

</tr>

<tr>

<th>

Startup

</th>

<td>

<?= esc($consultation['startup_name']) ?>

</td>

</tr>

<tr>

<th>

Payment Method

</th>

<td>

<?= $consultation['payment_method'] ?? "-" ?>

</td>

</tr>

<tr>

<th>

Transaction ID

</th>

<td>

<?= $consultation['transaction_id'] ?? "-" ?>

</td>

</tr>

<tr>

<th>

Total Paid

</th>

<td>

RM <?= number_format($consultation['amount'] ?? 0,2) ?>

</td>

</tr>

<tr>

<th>

Status

</th>

<td>

<?php

$badge="warning";

if($consultation['status']=="Paid")
    $badge="info";

elseif($consultation['status']=="Scheduled")
    $badge="primary";

elseif($consultation['status']=="Completed")
    $badge="success";

?>

<span class="badge bg-<?= $badge ?>">

<?= esc($consultation['status']) ?>

</span>

</td>

</tr>

</table>

</div>

<div class="col-lg-6">

<?php if($consultation['status']=="Waiting Payment"): ?>

<div class="alert alert-warning">

Founder has not completed payment yet.

</div>

<?php elseif($consultation['status']=="Paid"): ?>

<h4 class="mb-4">

Schedule Meeting

</h4>

<form
method="POST"
action="<?= base_url('mentor/consultations/schedule/'.$consultation['id']) ?>">

<div class="mb-3">

<label>

Meeting Date

</label>

<input
type="date"
name="meeting_date"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Meeting Time

</label>

<input
type="time"
name="meeting_time"
class="form-control"
required>

</div>

<div class="mb-4">

<label>

Google Meet / Zoom Link

</label>

<input
type="url"
name="meeting_link"
class="form-control"
placeholder="https://meet.google.com/..."
required>

</div>

<button
class="btn btn-success">

<i class="bi bi-calendar-check-fill"></i>

Schedule Meeting

</button>

</form>

<?php elseif($consultation['status']=="Scheduled"): ?>

<div class="alert alert-success">

Meeting has already been scheduled.

</div>

<div class="mb-3">

<strong>Date</strong><br>

<?= $consultation['meeting_date'] ?>

</div>

<div class="mb-3">

<strong>Time</strong><br>

<?= $consultation['meeting_time'] ?>

</div>

<div class="mb-4">

<strong>Meeting Link</strong><br>

<a
href="<?= $consultation['meeting_link'] ?>"
target="_blank">

Join Meeting

</a>

</div>

<a
href="<?= base_url('mentor/consultation/complete/'.$consultation['id']) ?>"
class="btn btn-primary"
onclick="return confirm('Complete this consultation?')">

Complete Consultation

</a>

<?php else: ?>

<div class="alert alert-success">

Consultation Completed

</div>

<?php endif; ?>

</div>

</div>

<hr>

<a
href="<?= base_url('mentor/consultations') ?>"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back

</a>

</div>

<?= $this->include('layouts/dashboard_footer') ?>