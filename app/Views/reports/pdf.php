<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>

StartUpSphere Report

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

padding:40px;

font-family:Arial;

}

h1,h2{

text-align:center;

}

table{

margin-top:20px;

}

@media print{

button{

display:none;

}

}

</style>

</head>

<body>

<div class="d-flex justify-content-between mb-4 no-print">

    <a
        href="<?= base_url('reports') ?>"
        class="btn btn-secondary">

        <i class="bi bi-arrow-left"></i>

        Back to Reports

    </a>

    <button
        class="btn btn-primary"
        onclick="window.print()">

        <i class="bi bi-printer-fill"></i>

        Print / Save as PDF

    </button>

</div>

<h1>

🚀 StartUpSphere

</h1>

<h3>

System Report

</h3>

<p class="text-center">

Generated on

<?= date('d M Y H:i') ?>

</p>

<hr>

<h4>

👥 User Summary

</h4>

<table class="table table-bordered">

<tr>

<th>Total Users</th>

<td><?= $totalUsers ?></td>

</tr>

<tr>

<th>Founders</th>

<td><?= $totalFounders ?></td>

</tr>

<tr>

<th>Mentors</th>

<td><?= $totalMentors ?></td>

</tr>

<tr>

<th>Admins</th>

<td><?= $totalAdmins ?></td>

</tr>

</table>

<h4>

🚀 Startup Summary

</h4>

<table class="table table-bordered">

<tr>

<th>Total Startup</th>

<td><?= $totalStartup ?></td>

</tr>

<tr>

<th>Approved</th>

<td><?= $approvedStartup ?></td>

</tr>

<tr>

<th>Pending</th>

<td><?= $pendingStartup ?></td>

</tr>

<tr>

<th>Rejected</th>

<td><?= $rejectedStartup ?></td>

</tr>

</table>

<h4>

📅 Consultation Summary

</h4>

<table class="table table-bordered">

<tr>

<th>Mentor Requests</th>

<td><?= $mentorRequests ?></td>

</tr>

<tr>

<th>Consultations</th>

<td><?= $totalConsultation ?></td>

</tr>

<tr>

<th>Feedback</th>

<td><?= $totalFeedback ?></td>

</tr>

<tr>

<th>Total Revenue</th>

<td>

RM <?= number_format($totalRevenue,2) ?>

</td>

</tr>

</table>

<h4>

👥 Latest Users

</h4>

<table class="table table-striped">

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

<td><?= $user['id'] ?></td>

<td><?= esc($user['fullname']) ?></td>

<td><?= esc($user['email']) ?></td>

<td><?= ucfirst($user['role']) ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<h4>

🚀 Latest Startups

</h4>

<table class="table table-striped">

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

<td><?= esc($row['status']) ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</body>

</html>