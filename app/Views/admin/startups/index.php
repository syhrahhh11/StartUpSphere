<?= $this->include('layouts/dashboard_header') ?>

<!-- ================= HERO ================= -->

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>🚀 Startup Management</h1>

        <p>
            Review, approve and manage all startup submissions.
        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Startup Management">

    </div>

</section>

<!-- ================= SUCCESS MESSAGE ================= -->

<?php if(session()->getFlashdata('success')): ?>

<div class="alert alert-success mt-4">

    <?= session()->getFlashdata('success') ?>

</div>

<?php endif; ?>

<!-- ================= SEARCH ================= -->

<div class="glass-card mt-4">

<form method="GET">

<div class="row g-3">

<div class="col-lg-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search startup, founder or category..."
value="<?= esc($search ?? '') ?>">

</div>

<div class="col-lg-2">

<button class="btn btn-primary w-100">

<i class="bi bi-search"></i>

Search

</button>

</div>

</div>

</form>

</div>

<!-- ================= STATISTICS ================= -->

<div class="row g-4 mt-4">

<div class="col-lg-3">

<div class="dashboard-card card-blue">

<i class="bi bi-rocket-takeoff-fill"></i>

<h2><?= count($startups) ?></h2>

<p>Total Startup</p>

</div>

</div>

<div class="col-lg-3">

<div class="dashboard-card card-warning">

<i class="bi bi-hourglass-split"></i>

<h2><?= $pending ?></h2>

<p>Pending</p>

</div>

</div>

<div class="col-lg-3">

<div class="dashboard-card card-green">

<i class="bi bi-check-circle-fill"></i>

<h2><?= $approved ?></h2>

<p>Approved</p>

</div>

</div>

<div class="col-lg-3">

<div class="dashboard-card card-danger">

<i class="bi bi-x-circle-fill"></i>

<h2><?= $rejected ?></h2>

<p>Rejected</p>

</div>

</div>

</div>

<!-- ================= TABLE ================= -->

<div class="glass-card mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3>Startup Submission List</h3>

<p class="text-muted mb-0">

Review all startups submitted by founders.

</p>

</div>

</div>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th width="70">ID</th>

<th width="90">Logo</th>

<th>Startup</th>

<th>Founder</th>

<th>Category</th>

<th>Status</th>

<th width="340">Action</th>

</tr>

</thead>

<tbody>

<?php if(!empty($startups)): ?>

<?php foreach($startups as $row): ?>

<tr>

<td>

<strong>#<?= $row['id'] ?></strong>

</td>

<td>

<?php if(!empty($row['startup_logo'])): ?>

<img

src="<?= base_url('uploads/startups/'.$row['startup_logo']) ?>"

style="width:60px;height:60px;object-fit:cover"

class="rounded shadow">

<?php else: ?>

<img

src="<?= base_url('assets/images/default-startup.png') ?>"

style="width:60px;height:60px"

class="rounded shadow">

<?php endif; ?>

</td>

<td>

<strong>

<?= esc($row['startup_name']) ?>

</strong>

<br>

<small class="text-muted">

Startup ID #<?= $row['id'] ?>

</small>

</td>

<td>

    <strong>

        <?= esc($row['fullname']) ?>

    </strong>

</td>

<td>

<span class="badge bg-info">

<?= esc($row['category']) ?>

</span>

</td>

<td>

<?php

$badge='secondary';

$icon='bi-clock-fill';

switch($row['status'])
{
    case 'Approved':
        $badge='success';
        $icon='bi-check-circle-fill';
        break;

    case 'Rejected':
        $badge='danger';
        $icon='bi-x-circle-fill';
        break;

    default:
        $badge='warning';
        $icon='bi-hourglass-split';
}

?>

<span class="badge bg-<?= $badge ?> px-3 py-2">

<i class="bi <?= $icon ?>"></i>

<?= esc($row['status']) ?>

</span>

</td>

<td>

<a
href="<?= base_url('admin/startups/view/'.$row['id']) ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-eye-fill"></i>

View

</a>

<?php if($row['status']=="Pending"): ?>

<a
href="<?= base_url('admin/startups/approve/'.$row['id']) ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Approve this startup?')">

<i class="bi bi-check-circle-fill"></i>

Approve

</a>

<a
href="<?= base_url('admin/startups/reject/'.$row['id']) ?>"
class="btn btn-warning btn-sm"
onclick="return confirm('Reject this startup?')">

<i class="bi bi-x-circle-fill"></i>

Reject

</a>

<?php endif; ?>

<a
href="<?= base_url('admin/startups/delete/'.$row['id']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this startup permanently?')">

<i class="bi bi-trash-fill"></i>

Delete

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="7" class="text-center py-5">

<img

src="<?= base_url('assets/images/empty.png') ?>"

width="180"

class="mb-3">

<h4>No Startup Found</h4>

<p class="text-muted">

No startup submissions available.

</p>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>