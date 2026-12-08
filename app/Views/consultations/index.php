<?= $this->include('layouts/dashboard_header') ?>

<div class="page-header">

<h1 class="page-title">

📅 My Consultations

</h1>

<p class="page-subtitle">

Manage all consultation sessions.

</p>

</div>

<div class="glass-card">

<div class="table-responsive">

<table class="table align-middle table-hover">

<thead>

<tr>

<th>ID</th>

<th>Startup</th>

<th>Mentor</th>

<th>Founder</th>

<th>Total</th>

<th>Status</th>

<th>Action</th>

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

<?= esc($row['mentor_name']) ?>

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

if($row['status']=="Completed")
$badge='success';

if($row['status']=="Cancelled")
$badge='danger';

?>

<span class="badge bg-<?= $badge ?>">

<?= esc($row['status']) ?>

</span>

</td>

<td>

<a
href="<?= base_url('consultations/view/'.$row['id']) ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-eye-fill"></i>

View

</a>

<?php if($row['status']=="Pending"): ?>

<span class="badge bg-warning ms-2">

Waiting Mentor

</span>

<?php endif; ?>

<?php if($row['status']=="Accepted"): ?>

<a
href="<?= base_url('checkout/'.$row['id']) ?>"
class="btn btn-success btn-sm ms-2">

<i class="bi bi-credit-card-fill"></i>

Pay Now

</a>

<?php endif; ?>

<?php if($row['status']=="Paid"): ?>

<span class="badge bg-info ms-2">

Waiting Mentor Schedule

</span>

<?php endif; ?>

<?php if($row['status']=="Scheduled"): ?>

<a
href="<?= esc($row['meeting_link']) ?>"
target="_blank"
class="btn btn-success btn-sm ms-2">

<i class="bi bi-camera-video-fill"></i>

Join Meeting

</a>

<?php endif; ?>

<?php if($row['status']=="Completed"): ?>

<a
href="<?= base_url('feedback/create?consultation='.$row['id']) ?>"
class="btn btn-warning btn-sm ms-2">

<i class="bi bi-star-fill"></i>

Feedback

</a>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="7" class="text-center">

No consultations found.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>