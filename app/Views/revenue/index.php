<?= $this->include('layouts/dashboard_header') ?>

<div class="page-header">

<h1 class="page-title">

💰 Revenue Dashboard

</h1>

<p class="page-subtitle">

Monitor all platform income.

</p>

</div>

<div class="row g-4 mb-5">

<div class="col-lg-3">

<div class="dashboard-card card-green">

<h5>Total Revenue</h5>

<h2>

RM <?= number_format($totalRevenue,2) ?>

</h2>

</div>

</div>

<div class="col-lg-3">

<div class="dashboard-card card-blue">

<h5>Platform Income</h5>

<h2>

RM <?= number_format($platformRevenue,2) ?>

</h2>

</div>

</div>

<div class="col-lg-3">

<div class="dashboard-card card-purple">

<h5>Mentor Earnings</h5>

<h2>

RM <?= number_format($mentorRevenue,2) ?>

</h2>

</div>

</div>

<div class="col-lg-3">

<div class="dashboard-card card-orange">

<h5>Transactions</h5>

<h2>

<?= $totalTransaction ?>

</h2>

</div>

</div>

</div>

<div class="glass-card">

<h3 class="mb-4">

Payment History

</h3>

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>

<th>Transaction</th>

<th>Method</th>

<th>Amount</th>

<th>Platform</th>

<th>Mentor</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php if(!empty($payments)): ?>

<?php foreach($payments as $row): ?>

<tr>

<td>

<?= $row['id'] ?>

</td>

<td>

<?= $row['transaction_id'] ?>

</td>

<td>

<?= $row['payment_method'] ?>

</td>

<td>

RM <?= number_format($row['amount'],2) ?>

</td>

<td>

RM <?= number_format($row['platform_fee'],2) ?>

</td>

<td>

RM <?= number_format($row['mentor_income'],2) ?>

</td>

<td>

<span class="badge bg-success">

<?= $row['status'] ?>

</span>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="7" class="text-center">

No transaction found.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>