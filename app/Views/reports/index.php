<?= $this->include('layouts/dashboard_header') ?>

<!-- ================= HERO ================= -->

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            📊 System Reports

        </h1>

        <p>

            Monitor the overall performance of the StartUpSphere platform.

        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Reports">

    </div>

</section>

<!-- ================= STATISTICS ================= -->

<div class="row g-4 mt-4">

    <div class="col-lg-3">

        <div class="dashboard-card card-blue">

            <i class="bi bi-people-fill"></i>

            <h3><?= $totalUsers ?></h3>

            <p>Total Users</p>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-purple">

            <i class="bi bi-rocket-takeoff-fill"></i>

            <h3><?= $totalStartup ?></h3>

            <p>Startups</p>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-green">

            <i class="bi bi-calendar-check-fill"></i>

            <h3><?= $totalConsultation ?></h3>

            <p>Consultations</p>

        </div>

    </div>

    <div class="col-lg-3">

        <div class="dashboard-card card-orange">

            <i class="bi bi-cash-stack"></i>

            <h3>

                RM <?= number_format($totalRevenue,2) ?>

            </h3>

            <p>Revenue</p>

        </div>

    </div>

</div>

<!-- ================= USER REPORT ================= -->

<div class="glass-card mt-5">

<h3 class="mb-4">

👥 User Summary

</h3>

<div class="row g-4">

<div class="col-md-3">

<div class="dashboard-card card-blue">

<i class="bi bi-people-fill fs-1"></i>

<h2><?= $totalUsers ?></h2>

<p>Total Users</p>

</div>

</div>

<div class="col-md-3">

<div class="dashboard-card card-purple">

<i class="bi bi-person-fill fs-1"></i>

<h2><?= $totalFounders ?></h2>

<p>Founders</p>

</div>

</div>

<div class="col-md-3">

<div class="dashboard-card card-green">

<i class="bi bi-person-workspace fs-1"></i>

<h2><?= $totalMentors ?></h2>

<p>Mentors</p>

</div>

</div>

<div class="col-md-3">

<div class="dashboard-card card-orange">

<i class="bi bi-person-gear fs-1"></i>

<h2><?= $totalAdmins ?></h2>

<p>Admins</p>

</div>

</div>

</div>

</div>

<!-- ================= STARTUP REPORT ================= -->

<div class="glass-card mt-5">

    <h3 class="mb-4">

        🚀 Startup Summary

    </h3>

    <div class="row g-4">

        <div class="col-md-3">

            <div class="dashboard-card card-cyan">

                <i class="bi bi-rocket-takeoff-fill fs-1"></i>

                <h2><?= $totalStartup ?></h2>

                <p>Total Startup</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="dashboard-card card-green">

                <i class="bi bi-check-circle-fill fs-1"></i>

                <h2><?= $approvedStartup ?></h2>

                <p>Approved</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="dashboard-card card-warning">

                <i class="bi bi-hourglass-split fs-1"></i>

                <h2><?= $pendingStartup ?></h2>

                <p>Pending</p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="dashboard-card card-danger">

                <i class="bi bi-x-circle-fill fs-1"></i>

                <h2><?= $rejectedStartup ?></h2>

                <p>Rejected</p>

            </div>

        </div>

    </div>

</div>

<!-- ================= CONSULTATION REPORT ================= -->

<div class="glass-card mt-5">

<h3 class="mb-4">

📅 Consultation Summary

</h3>

<div class="row g-4">

<div class="col-md-4">

<div class="dashboard-card card-pink">

<i class="bi bi-send-check-fill fs-1"></i>

<h2><?= $mentorRequests ?></h2>

<p>Mentor Requests</p>

</div>

</div>

<div class="col-md-4">

<div class="dashboard-card card-blue">

<i class="bi bi-calendar-check-fill fs-1"></i>

<h2><?= $totalConsultation ?></h2>

<p>Consultations</p>

</div>

</div>

<div class="col-md-4">

<div class="dashboard-card card-orange">

<i class="bi bi-chat-heart-fill fs-1"></i>

<h2><?= $totalFeedback ?></h2>

<p>Feedback</p>

</div>

</div>

</div>

</div>

<!-- ================= LATEST USERS ================= -->

<div class="glass-card mt-5">

<h3>

👥 Latest Registered Users

</h3>

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Role</th>

</tr>

</thead>

<tbody>

<?php foreach($latestUsers as $user): ?>

<tr>

<td>#<?= $user['id'] ?></td>

<td><?= esc($user['fullname']) ?></td>

<td><?= esc($user['email']) ?></td>

<td>

<span class="badge bg-primary">

<?= ucfirst($user['role']) ?>

</span>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<!-- ================= LATEST STARTUP ================= -->

<div class="glass-card mt-5">

<h3>

🚀 Latest Startup Submission

</h3>

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>Founder</th>

<th>Startup</th>

<th>Category</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php foreach($latestStartup as $row): ?>

<tr>

<td><?= esc($row['fullname']) ?></td>

<td><?= esc($row['startup_name']) ?></td>

<td><?= esc($row['category']) ?></td>

<td>

<?php

$badge='warning';

if($row['status']=="Approved")
$badge='success';

if($row['status']=="Rejected")
$badge='danger';

?>

<span class="badge bg-<?= $badge ?>">

<?= esc($row['status']) ?>

</span>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<!-- ================= EXPORT ================= -->

<div class="glass-card mt-5 text-center">

<h3>

📄 Export Reports

</h3>

<p class="text-muted">

Generate printable reports.

</p>

<a

    href="<?= base_url('reports/export-pdf') ?>"
    target="_blank"
    class="btn btn-danger">

    <i class="bi bi-file-earmark-pdf-fill"></i>

    Export PDF

</a>

<a

    href="<?= base_url('reports/export-excel') ?>"
    class="btn btn-success ms-2">

    <i class="bi bi-file-earmark-excel-fill"></i>

    Export Excel

</a>

</div>

<?= $this->include('layouts/dashboard_footer') ?>