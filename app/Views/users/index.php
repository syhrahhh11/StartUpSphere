<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            👥 User Management

        </h1>

        <p>

            View and manage all registered users on the platform.

        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="User Management">

    </div>

</section>

<div class="glass-card mt-4 mb-5">

<form method="GET">

<div class="row g-3">

<div class="col-md-7">

<input
type="text"
name="search"
class="form-control"
placeholder="Search name or email..."
value="<?= esc($search ?? '') ?>">

</div>

<div class="col-md-3">

<select
name="role"
class="form-select">

<option value="">All Roles</option>

<option value="admin"
<?= (($role ?? '')=="admin")?'selected':'' ?>>

Admin

</option>

<option value="founder"
<?= (($role ?? '')=="founder")?'selected':'' ?>>

Founder

</option>

<option value="mentor"
<?= (($role ?? '')=="mentor")?'selected':'' ?>>

Mentor

</option>

</select>

</div>

<div class="col-md-2">

<button
class="btn btn-primary w-100">

Filter

</button>

</div>

</div>

</form>

</div>

<div class="glass-card">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>

<th>Profile</th>

<th>Name</th>

<th>Email</th>

<th>Role</th>

<th width="220">

Action

</th>

</tr>

</thead>

<tbody>

<?php foreach($users as $user): ?>

<tr>

<td>

<?= $user['id'] ?>

</td>

<td>

<?php if(!empty($user['profile_picture'])): ?>

<img
src="<?= base_url('uploads/profile/'.$user['profile_picture']) ?>"
style="width:55px;height:55px;border-radius:50%;object-fit:cover;">

<?php else: ?>

<img
src="<?= base_url('assets/images/default-user.png') ?>"
style="width:55px;height:55px;border-radius:50%;">

<?php endif; ?>

</td>

<td>

<strong>

<?= esc($user['fullname']) ?>

</strong>

</td>

<td>

<?= esc($user['email']) ?>

</td>

<td>

<span class="badge bg-primary">

<?= ucfirst($user['role']) ?>

</span>

</td>

<td>

    <a href="<?= base_url('users/view/'.$user['id']) ?>"
       class="btn btn-info btn-sm">

        <i class="bi bi-eye-fill"></i>

        View

    </a>

    <a href="<?= base_url('users/delete/'.$user['id']) ?>"
       class="btn btn-danger btn-sm delete-btn"
       onclick="return confirm('Delete this user?')">

        <i class="bi bi-trash-fill"></i>

        Delete

    </a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?= $this->include('layouts/dashboard_footer') ?>