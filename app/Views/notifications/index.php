<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            🔔 Notifications

        </h1>

        <p>

            Stay updated with your latest activities and account events.

        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Notifications">

    </div>

</section>

<div class="d-flex justify-content-end mt-4 mb-4">

    <a href="<?= base_url('notifications/read-all') ?>"
       class="btn btn-primary">

        <i class="bi bi-check2-all"></i>

        Mark All as Read

    </a>

</div>

<div class="glass-card mt-5 shadow-lg">

<?php if(session()->getFlashdata('success')): ?>

<div class="alert alert-success">

<?= session()->getFlashdata('success') ?>

</div>

<?php endif; ?>

<div class="glass-card">

<?php if(!empty($notifications)): ?>

<?php foreach($notifications as $item): ?>

<div class="border-bottom py-4">

<div class="d-flex justify-content-between">

<div>

<h5>

<i class="bi bi-bell-fill text-primary"></i>

<?= esc($item['title']) ?>

<?php if(!$item['is_read']): ?>

<span class="badge bg-danger">

New

</span>

<?php endif; ?>

</h5>

<p class="mb-2">

<?= esc($item['message']) ?>

</p>

<small class="text-muted">

<?= date('d M Y H:i', strtotime($item['created_at'])) ?>

</small>

</div>

<div>

<?php if(!$item['is_read']): ?>

<a
href="<?= base_url('notifications/read/'.$item['id']) ?>"
class="btn btn-success btn-sm">

Mark Read

</a>

<?php endif; ?>

<a
href="<?= base_url('notifications/delete/'.$item['id']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete notification?')">

Delete

</a>

</div>

</div>

</div>

<?php endforeach; ?>

<?php else: ?>

<div class="text-center py-5">

<h4>

No notifications yet.

</h4>

<p class="text-muted">

Notifications will appear here automatically.

</p>

</div>

<?php endif; ?>

</div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>