<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

<div class="hero-left">

<h1>

📅 Consultation Monitoring

</h1>

<p>

Monitor every consultation session happening in StartUpSphere.

</p>

</div>

<div class="hero-right">

<img
src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>">

</div>

</section>

<div class="glass-card mt-5">

<h3 class="mb-4">

Consultation List

</h3>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Founder</th>

<th>Mentor</th>

<th>Startup</th>

<th>Status</th>

<th>Meeting</th>

<th>Link</th>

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

<?= esc($row['founder_name']) ?>

</td>

<td>

<?= esc($row['mentor_name']) ?>

</td>

<td>

<?= esc($row['startup_name']) ?>

</td>

<td>

<?php

$badge='secondary';

if($row['status']=="Pending")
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

<?php if($row['meeting_link']): ?>

<a

href="<?= esc($row['meeting_link']) ?>"

target="_blank"

class="btn btn-success btn-sm">

Join

</a>

<?php else: ?>

-

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="7" class="text-center py-5">

No consultation available.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>