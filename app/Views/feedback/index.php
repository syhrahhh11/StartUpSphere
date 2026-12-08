<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            ⭐ Feedback & Reviews

        </h1>

        <p>

            View all consultation reviews and ratings.

        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Feedback">

    </div>

</section>

<?php if(session()->getFlashdata('success')): ?>

<div class="alert alert-success">

<?= session()->getFlashdata('success') ?>

</div>

<?php endif; ?>

<div class="glass-card mt-5 shadow-lg">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Startup</th>

<th>Mentor</th>

<th>Reviewer</th>

<th>Rating</th>

<th>Comment</th>

<th width="120">

Action

</th>

</tr>

</thead>

<tbody>

<?php if(!empty($feedbacks)): ?>

<?php foreach($feedbacks as $row): ?>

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

<?php

for($i=1;$i<=$row['rating'];$i++)
{
    echo "⭐";
}

?>

</td>

<td>

<?= esc($row['comment']) ?>

</td>

<td>

<a
href="<?= base_url('feedback/delete/'.$row['id']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete feedback?')">

Delete

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="7" class="text-center py-5">

No feedback available.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>